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
 * Cleanup admin page.
 *
 * @package    local_cohortsync
 * @copyright  2026 Bernardo Neto <bernardoneto@unifor.br>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
 
require_once('../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/cohort/lib.php');

admin_externalpage_setup('local_cohortsync_cleanup');
$PAGE->set_title(get_string('cleanup_title', 'local_cohortsync'));
$PAGE->set_heading(get_string('cleanup_title', 'local_cohortsync'));

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('cleanup_heading', 'local_cohortsync'));

// Removes users who are no longer enrolled in any course in the cohort category.
function local_cohortsync_cleanup_orphaned_users() {
    global $DB;

    $removed_total = 0;

    // Fetch all cohorts that have a plugin theme configured.
    $cohorts = $DB->get_records_sql("
        SELECT c.id, c.name, c.contextid
          FROM {cohort} c
          JOIN {local_cohortsync_config} lc ON lc.cohortid = c.id
         WHERE lc.theme IS NOT NULL AND lc.theme != ''
    ");

    foreach ($cohorts as $cohort) {
        $context = context::instance_by_id($cohort->contextid);

        if ($context->contextlevel == CONTEXT_COURSECAT) {
            $category_id = $context->instanceid;

            // Fetch cohort members.
            $members = $DB->get_records_sql("
                SELECT cm.userid, u.username
                  FROM {cohort_members} cm
                  JOIN {user} u ON u.id = cm.userid
                 WHERE cm.cohortid = ? AND u.deleted = 0
            ", [$cohort->id]);

            $removed_from_cohort = 0;

            foreach ($members as $member) {
                // Check if the user is still enrolled in any course in this category or its subcategories.
                $still_enrolled = \local_cohortsync\helper::count_active_courses_in_tree(
                    (int)$category_id, (int)$member->userid) > 0;

                if (!$still_enrolled) {
                    // Remove user from cohort.
                    cohort_remove_member($cohort->id, $member->userid);
                    $removed_from_cohort++;
                    $removed_total++;
                }
            }

            if ($removed_from_cohort > 0) {
                echo "<div class='alert alert-warning'>";
                echo get_string('cleanup_removedfrom', 'local_cohortsync', (object)['name' => s($cohort->name), 'count' => $removed_from_cohort]);
                echo "</div>";
            }
        }
    }

    return $removed_total;
}

if (isset($_POST['cleanup']) && confirm_sesskey()) {
    echo '<div class="alert alert-info">' . get_string('cleanup_running', 'local_cohortsync') . '</div>';

    $removed = local_cohortsync_cleanup_orphaned_users();

    echo '<div class="alert alert-success">';
    echo '<strong>' . get_string('cleanup_complete', 'local_cohortsync') . '</strong><br>';
    echo get_string('cleanup_usersremoved', 'local_cohortsync', $removed);
    echo '</div>';
}

echo '<div class="card">';
echo '<div class="card-body">';
echo '<h5 class="card-title">' . get_string('cleanup_tool', 'local_cohortsync') . '</h5>';
echo '<p class="card-text">' . get_string('cleanup_desc', 'local_cohortsync') . '</p>';
echo '<div class="alert alert-warning">';
echo get_string('cleanup_note', 'local_cohortsync');
echo '</div>';
echo '<form method="post">';
echo '<input type="hidden" name="sesskey" value="' . sesskey() . '" />';
echo '<button type="submit" name="cleanup" value="1" class="btn btn-warning">' . get_string('cleanup_run', 'local_cohortsync') . '</button>';
echo '</form>';
echo '</div>';
echo '</div>';

echo $OUTPUT->footer();
