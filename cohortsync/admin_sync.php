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
 * Manual cohort synchronization admin page.
 *
 * @package    local_cohortsync
 * @copyright  2026 Bernardo Neto <bernardoneto@unifor.br>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
 
require_once('../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/cohort/lib.php');

admin_externalpage_setup('local_cohortsync_sync');
$PAGE->set_title(get_string('sync_title', 'local_cohortsync'));
$PAGE->set_heading(get_string('sync_title', 'local_cohortsync'));

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('sync_heading', 'local_cohortsync'));

if (isset($_POST['sync']) && confirm_sesskey()) {
    echo '<div class="alert alert-info">' . get_string('sync_starting', 'local_cohortsync') . '</div>';

    $total_added = 0;

    // Fetch categories that have cohorts.
    $categories = $DB->get_records_sql("
        SELECT DISTINCT cat.id, cat.name
          FROM {course_categories} cat
          JOIN {context} ctx ON ctx.instanceid = cat.id AND ctx.contextlevel = 40
          JOIN {cohort} co ON co.contextid = ctx.id
         WHERE cat.id > 0
    ");

    foreach ($categories as $category) {
        echo '<h4>' . get_string('sync_category', 'local_cohortsync', format_string($category->name)) . '</h4>';

        $cohorts = \local_cohortsync\helper::get_category_cohorts((int)$category->id);

        // Active users of this category AND of all its subcategories (admins excluded).
        $users = \local_cohortsync\helper::get_active_users_in_tree((int)$category->id);

        foreach ($cohorts as $cohort) {
            echo get_string('sync_cohort', 'local_cohortsync', s($cohort->name)) . '<br>';

            $added = 0;
            foreach ($users as $user) {
                if (!$DB->record_exists('cohort_members', ['cohortid' => $cohort->id, 'userid' => $user->id])) {
                    cohort_add_member($cohort->id, $user->id);
                    $added++;
                }
            }

            echo get_string('sync_added', 'local_cohortsync', $added) . '<br>';
            $total_added += $added;
        }
    }

    echo '<div class="alert alert-success mt-3">';
    echo '<strong>' . get_string('sync_done', 'local_cohortsync', $total_added) . '</strong>';
    echo '</div>';
} else {
    echo '<div class="card">';
    echo '<div class="card-body">';
    echo '<p>' . get_string('sync_intro', 'local_cohortsync') . '</p>';
    echo '<form method="post">';
    echo '<input type="hidden" name="sesskey" value="' . sesskey() . '" />';
    echo '<button type="submit" name="sync" value="1" class="btn btn-primary">' . get_string('sync_run', 'local_cohortsync') . '</button>';
    echo '</form>';
    echo '</div>';
    echo '</div>';
}

echo $OUTPUT->footer();
