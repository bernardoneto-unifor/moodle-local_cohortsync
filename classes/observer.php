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
 * Event observers for local_cohortsync.
 *
 * @package    local_cohortsync
 * @copyright  2026 Bernardo Neto <bernardoneto@unifor.br>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_cohortsync;

defined('MOODLE_INTERNAL') || die();

/**
 * Event observers for local_cohortsync.
 *
 * Cohorts created in a category context include the users enrolled in courses of
 * that category AND of all its subcategories.
 */
class observer {

    /**
     * When a user is enrolled into a course, add them to the cohorts of the course
     * category and of every parent category.
     */
    public static function user_enrolled(\core\event\user_enrolment_created $event): void {
        global $CFG, $DB;

        try {
            $data = $event->get_data();
            $courseid = (int)($data['courseid'] ?? 0);
            $userid = (int)($data['relateduserid'] ?? 0);

            if (empty($courseid) || empty($userid) || \is_siteadmin($userid)) {
                return;
            }

            $categoryid = (int)$DB->get_field('course', 'category', ['id' => $courseid]);
            if (empty($categoryid)) {
                return;
            }

            require_once($CFG->dirroot . '/cohort/lib.php');

            foreach (helper::get_category_and_ancestors($categoryid) as $catid) {
                foreach (helper::get_category_cohorts($catid) as $cohort) {
                    if ($DB->record_exists('cohort_members', ['cohortid' => (int)$cohort->id, 'userid' => $userid])) {
                        continue;
                    }
                    \cohort_add_member((int)$cohort->id, $userid);
                    error_log("COHORTSYNC: user $userid ADDED to cohort '{$cohort->name}' (category $catid)");
                }
            }
        } catch (\Throwable $e) {
            error_log('COHORTSYNC: error on enrolment: ' . $e->getMessage());
        }
    }

    /**
     * When a user is unenrolled from a course, remove them from the cohorts of the course
     * category and of every parent category, but only where they no longer have an active
     * enrolment in any course of that cohort's category tree.
     *
     * Moodle triggers user_enrolment_deleted after deleting the enrolment record, so the
     * course being left is no longer counted (other enrolment methods in it still are).
     */
    public static function user_unenrolled(\core\event\user_enrolment_deleted $event): void {
        global $CFG, $DB;

        try {
            $data = $event->get_data();
            $courseid = (int)($data['courseid'] ?? 0);
            $userid = (int)($data['relateduserid'] ?? 0);

            if (empty($courseid) || empty($userid)) {
                return;
            }

            $categoryid = (int)$DB->get_field('course', 'category', ['id' => $courseid]);
            if (empty($categoryid)) {
                return;
            }

            require_once($CFG->dirroot . '/cohort/lib.php');

            foreach (helper::get_category_and_ancestors($categoryid) as $catid) {
                $cohorts = helper::get_category_cohorts($catid);
                if (empty($cohorts)) {
                    continue;
                }

                $remaining = null;
                foreach ($cohorts as $cohort) {
                    if (!$DB->record_exists('cohort_members', ['cohortid' => (int)$cohort->id, 'userid' => $userid])) {
                        continue;
                    }

                    if ($remaining === null) {
                        $remaining = helper::count_active_courses_in_tree($catid, $userid);
                    }

                    if ($remaining === 0) {
                        \cohort_remove_member((int)$cohort->id, $userid);
                        error_log("COHORTSYNC: user $userid REMOVED from cohort '{$cohort->name}' (category $catid)");
                    } else {
                        error_log("COHORTSYNC: user $userid KEPT in cohort '{$cohort->name}' ($remaining active course(s) in category tree)");
                    }
                }
            }
        } catch (\Throwable $e) {
            error_log('COHORTSYNC: error on unenrolment: ' . $e->getMessage());
        }
    }

    /**
     * Gets the effective theme for a cohort, prioritising the plugin configuration.
     */
    public static function get_cohort_theme(int $cohortid): ?string {
        global $DB;

        // 1. Plugin config has top priority.
        $plugintheme = $DB->get_field('local_cohortsync_config', 'theme', ['cohortid' => $cohortid]);
        if (!empty($plugintheme)) {
            return (string)$plugintheme;
        }

        // 2. Cohort native theme field (if present).
        try {
            $cohorttheme = $DB->get_field('cohort', 'theme', ['id' => $cohortid]);
            if (!empty($cohorttheme)) {
                return (string)$cohorttheme;
            }
        } catch (\Throwable $e) {
            // Ignore if the field does not exist in the current Moodle version.
        }

        return null;
    }

    /**
     * Apply the plugin configured theme (per cohort) as a SESSION theme on login.
     *
     * When the user belongs to cohorts at different levels of the same category branch,
     * the most specific (deepest) cohort wins. See helper::resolve_theme().
     *
     * IMPORTANT: this does NOT change cohort.theme. When no plugin theme applies, Moodle uses
     * its normal theme resolution order.
     */
    public static function user_loggedin(\core\event\user_loggedin $event): void {
        global $DB, $SESSION;

        $userid = (int)$event->userid;

        // Do not force themes for admins.
        if (empty($userid) || \is_siteadmin($userid)) {
            self::clear_session_theme();
            return;
        }

        $candidates = $DB->get_records_sql(
            "SELECT cc.cohortid, cc.theme, ctx.path
               FROM {local_cohortsync_config} cc
               JOIN {cohort_members} cm ON cm.cohortid = cc.cohortid
               JOIN {cohort} co ON co.id = cc.cohortid
               JOIN {context} ctx ON ctx.id = co.contextid
              WHERE cm.userid = ?
                AND cc.theme IS NOT NULL
                AND cc.theme <> ''",
            [$userid]
        );

        $theme = helper::resolve_theme($candidates);

        if ($theme === null || !array_key_exists($theme, \core_component::get_plugin_list('theme'))) {
            self::clear_session_theme();
            return;
        }

        $SESSION->theme = $theme;
        $SESSION->local_cohortsync_theme = $theme;
        // Force reload on next request.
        $SESSION->themerev = time();
    }

    /**
     * Removes the session theme, but only if this plugin set it.
     */
    private static function clear_session_theme(): void {
        global $SESSION;

        if (!empty($SESSION->local_cohortsync_theme)) {
            unset($SESSION->theme);
            unset($SESSION->local_cohortsync_theme);
            unset($SESSION->themerev);
        }
    }
}
