<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle. If not, see <https://www.gnu.org/licenses/>.

/**
 * Category tree and theme resolution helpers.
 *
 * @package    local_cohortsync
 * @copyright  2026 Bernardo Neto <bernardoneto@unifor.br>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_cohortsync;

defined('MOODLE_INTERNAL') || die();

/**
 * Helpers shared by the observers and the admin pages.
 *
 * Membership rule: a cohort created in the context of category X contains every
 * user with an active enrolment in a course of X OR of any subcategory of X.
 */
class helper {

    /**
     * Returns the category id followed by all its ancestors (most specific first).
     *
     * @param int $categoryid
     * @return int[]
     */
    public static function get_category_and_ancestors(int $categoryid): array {
        global $DB;

        $path = $DB->get_field('course_categories', 'path', ['id' => $categoryid]);
        if (empty($path)) {
            return [$categoryid];
        }

        $ids = array_map('intval', array_filter(explode('/', $path), 'strlen'));
        return array_reverse($ids);
    }

    /**
     * SQL condition matching a category and all its subcategories.
     *
     * @param int $categoryid
     * @param string $alias Alias of the {course_categories} table in the query.
     * @return array [sql, params] using positional (?) parameters.
     */
    public static function category_tree_sql(int $categoryid, string $alias = 'cat'): array {
        global $DB;

        $path = (string)$DB->get_field('course_categories', 'path', ['id' => $categoryid]);
        if ($path === '') {
            return ["{$alias}.id = ?", [$categoryid]];
        }

        $like = $DB->sql_like("{$alias}.path", '?', false, false);
        return ["({$alias}.id = ? OR {$like})", [$categoryid, $DB->sql_like_escape($path) . '/%']];
    }

    /**
     * Cohorts created in the context of the given category (not inherited).
     *
     * @param int $categoryid
     * @return \stdClass[]
     */
    public static function get_category_cohorts(int $categoryid): array {
        global $DB;

        $context = \context_coursecat::instance($categoryid, IGNORE_MISSING);
        if (!$context) {
            return [];
        }
        return $DB->get_records('cohort', ['contextid' => $context->id], 'id', 'id, name, contextid');
    }

    /**
     * Number of courses in the category tree where the user has an active enrolment.
     *
     * @param int $categoryid Root of the tree (the cohort category).
     * @param int $userid
     * @return int
     */
    public static function count_active_courses_in_tree(int $categoryid, int $userid): int {
        global $DB;

        [$treesql, $params] = self::category_tree_sql($categoryid, 'cat');
        $params[] = $userid;

        return (int)$DB->count_records_sql(
            "SELECT COUNT(DISTINCT c.id)
               FROM {course} c
               JOIN {course_categories} cat ON cat.id = c.category
               JOIN {enrol} e ON e.courseid = c.id
               JOIN {user_enrolments} ue ON ue.enrolid = e.id
              WHERE {$treesql}
                AND ue.userid = ?
                AND ue.status = 0",
            $params
        );
    }

    /**
     * Users with an active enrolment in any course of the category tree (admins excluded).
     *
     * @param int $categoryid
     * @return \stdClass[] keyed by user id.
     */
    public static function get_active_users_in_tree(int $categoryid): array {
        global $DB;

        [$treesql, $params] = self::category_tree_sql($categoryid, 'cat');

        $users = $DB->get_records_sql(
            "SELECT DISTINCT u.id, u.username
               FROM {user} u
               JOIN {user_enrolments} ue ON ue.userid = u.id
               JOIN {enrol} e ON e.id = ue.enrolid
               JOIN {course} c ON c.id = e.courseid
               JOIN {course_categories} cat ON cat.id = c.category
              WHERE {$treesql}
                AND ue.status = 0
                AND u.deleted = 0",
            $params
        );

        foreach (array_keys($users) as $userid) {
            if (is_siteadmin($userid)) {
                unset($users[$userid]);
            }
        }
        return $users;
    }

    /**
     * Picks the theme to apply from the cohorts a user belongs to.
     *
     * Rule: the most specific cohort wins. A cohort whose context is an ancestor of
     * another candidate's context (e.g. "Graduação EAD" vs. "Graduação EAD / Direito")
     * is discarded. If the remaining cohorts still disagree (e.g. two unrelated
     * categories, or two cohorts in the same category), no theme is forced.
     *
     * @param \stdClass[] $candidates Records with ->theme and ->path (context path).
     * @return string|null
     */
    public static function resolve_theme(array $candidates): ?string {
        $candidates = array_values($candidates);

        $specific = [];
        foreach ($candidates as $candidate) {
            $isancestor = false;
            foreach ($candidates as $other) {
                if ($other->path !== $candidate->path && strpos($other->path, $candidate->path . '/') === 0) {
                    $isancestor = true;
                    break;
                }
            }
            if (!$isancestor) {
                $specific[] = (string)$candidate->theme;
            }
        }

        $themes = array_values(array_unique(array_filter($specific, 'strlen')));
        return count($themes) === 1 ? $themes[0] : null;
    }
}
