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
 * Theme configuration admin page.
 *
 * @package    local_cohortsync
 * @copyright  2026 Bernardo Neto <bernardoneto@unifor.br>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
 
require_once('../../config.php');
require_once($CFG->libdir . '/adminlib.php');

// -----------------------------------------------------------------------------
// Admin page
// -----------------------------------------------------------------------------
admin_externalpage_setup('local_cohortsync_themeconfig');
$PAGE->set_title(get_string('pluginname', 'local_cohortsync') . ' - ' . get_string('theme_title', 'local_cohortsync'));
$PAGE->set_heading(get_string('pluginname', 'local_cohortsync'));

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('theme_heading', 'local_cohortsync'));

// List of available themes (for validation and for the select).
$available_themes = core_component::get_plugin_list('theme');
ksort($available_themes);

// Warning: cohort themes disabled on the site.
if (empty($CFG->allowcohortthemes)) {
    \core\notification::warning(get_string('theme_disabled', 'local_cohortsync'));
}

\core\notification::info(get_string('theme_important', 'local_cohortsync'));

// -----------------------------------------------------------------------------
// Process form (saves ONLY the plugin table)
// -----------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && confirm_sesskey()) {
    $themes = isset($_POST['theme']) ? $_POST['theme'] : [];
    $saved = 0;

    foreach ($themes as $cohortid => $theme) {
        $cohortid = (int)$cohortid;
        $theme = trim((string)$theme);

        if ($cohortid <= 0) {
            continue;
        }

        if ($theme !== '') {
            // Basic validation: does the theme exist?
            if (!array_key_exists($theme, $available_themes)) {
                \core\notification::warning(get_string('theme_invalid', 'local_cohortsync', (object)['id' => $cohortid, 'theme' => s($theme)]));
                continue;
            }

            // Insert / update plugin config.
            $existing = $DB->get_record('local_cohortsync_config', ['cohortid' => $cohortid]);

            if ($existing) {
                $existing->theme = $theme;
                $existing->timemodified = time();
                $DB->update_record('local_cohortsync_config', $existing);
            } else {
                $new = new stdClass();
                $new->cohortid = $cohortid;
                $new->theme = $theme;
                $new->timecreated = time();
                $new->timemodified = time();
                $DB->insert_record('local_cohortsync_config', $new);
            }

            $saved++;
        } else {
            // "-- Use cohort theme --" => remove plugin override.
            $DB->delete_records('local_cohortsync_config', ['cohortid' => $cohortid]);
        }
    }

    \core\notification::success(get_string('theme_saved', 'local_cohortsync', $saved));
}

// -----------------------------------------------------------------------------
// Fetch themes from both sources (native cohort + plugin)
// -----------------------------------------------------------------------------
$cohorts_with_themes = $DB->get_records_sql("
    SELECT
        c.id,
        c.name,
        c.idnumber,
        c.theme AS cohort_theme,
        cc.theme AS plugin_theme,
        cc.timemodified AS plugin_modified,
        (SELECT COUNT(*) FROM {cohort_members} cm WHERE cm.cohortid = c.id) AS member_count,
        CASE
            WHEN cc.theme IS NOT NULL AND cc.theme <> '' THEN cc.theme
            WHEN c.theme IS NOT NULL AND c.theme <> '' THEN c.theme
            ELSE NULL
        END AS effective_theme,
        CASE
            WHEN cc.theme IS NOT NULL AND cc.theme <> '' THEN 'plugin'
            WHEN c.theme IS NOT NULL AND c.theme <> '' THEN 'cohort'
            ELSE 'none'
        END AS theme_source
    FROM {cohort} c
    LEFT JOIN {local_cohortsync_config} cc ON cc.cohortid = c.id
    ORDER BY c.name ASC
");

// Statistics.
$total_cohorts = count($cohorts_with_themes);
$cohorts_with_theme = 0;
$cohorts_with_cohort_theme = 0;
$cohorts_with_plugin_theme = 0;

foreach ($cohorts_with_themes as $cohort) {
    if (!empty($cohort->effective_theme)) {
        $cohorts_with_theme++;
        if ($cohort->theme_source === 'cohort') {
            $cohorts_with_cohort_theme++;
        } else if ($cohort->theme_source === 'plugin') {
            $cohorts_with_plugin_theme++;
        }
    }
}

echo '<div class="card mb-4">';
echo '<div class="card-body">';
echo '<h5 class="card-title">' . get_string('theme_statistics', 'local_cohortsync') . '</h5>';
echo '<div class="row">';
echo '<div class="col-md-3 text-center"><div class="alert alert-info"><h4>' . $total_cohorts . '</h4><small>' . get_string('theme_stat_total', 'local_cohortsync') . '</small></div></div>';
echo '<div class="col-md-3 text-center"><div class="alert alert-success"><h4>' . $cohorts_with_theme . '</h4><small>' . get_string('theme_stat_withtheme', 'local_cohortsync') . '</small></div></div>';
echo '<div class="col-md-3 text-center"><div class="alert alert-warning"><h4>' . $cohorts_with_cohort_theme . '</h4><small>' . get_string('theme_stat_cohort', 'local_cohortsync') . '</small></div></div>';
echo '<div class="col-md-3 text-center"><div class="alert alert-primary"><h4>' . $cohorts_with_plugin_theme . '</h4><small>' . get_string('theme_stat_plugin', 'local_cohortsync') . '</small></div></div>';
echo '</div>';
echo '</div>';
echo '</div>';

echo '<div class="card">';
echo '<div class="card-body">';
echo '<p>' . get_string('theme_intro', 'local_cohortsync') . '</p>';

echo '<form method="post">';
echo '<input type="hidden" name="sesskey" value="' . sesskey() . '" />';

echo '<table class="table table-bordered table-striped">';
echo '<thead class="thead-dark">';
echo '<tr>';
echo '<th width="25%">' . get_string('theme_col_cohort', 'local_cohortsync') . '</th>';
echo '<th width="25%">' . get_string('theme_col_plugintheme', 'local_cohortsync') . '</th>';
echo '<th width="15%" class="text-center">' . get_string('theme_col_members', 'local_cohortsync') . '</th>';
echo '<th width="20%" class="text-center">' . get_string('theme_col_source', 'local_cohortsync') . '</th>';
echo '<th width="15%" class="text-center">' . get_string('theme_col_cohorttheme', 'local_cohortsync') . '</th>';
echo '</tr>';
echo '</thead>';
echo '<tbody>';

foreach ($cohorts_with_themes as $cohort) {
    $current_plugin_theme = $cohort->plugin_theme;
    $current_cohort_theme = $cohort->cohort_theme;
    $effective_theme = $cohort->effective_theme;
    $theme_source = $cohort->theme_source;
    $member_count = (int)$cohort->member_count;

    echo '<tr>';

    echo '<td>';
    echo '<strong>' . s($cohort->name) . '</strong>';
    if (!empty($cohort->idnumber)) {
        echo '<br><small class="text-muted">' . get_string('theme_idnumber', 'local_cohortsync', s($cohort->idnumber)) . '</small>';
    }
    echo '</td>';

    echo '<td>';
    echo '<select name="theme[' . (int)$cohort->id . ']" class="form-control">';
    echo '<option value="">' . get_string('theme_usecohorttheme', 'local_cohortsync') . '</option>';

    foreach ($available_themes as $theme_name => $theme_path) {
        $selected = ($current_plugin_theme === $theme_name) ? 'selected' : '';
        echo '<option value="' . s($theme_name) . '" ' . $selected . '>' . s($theme_name) . '</option>';
    }

    echo '</select>';

    if (!empty($effective_theme)) {
        echo '<small class="text-success mt-1 d-block">' . get_string('theme_effective', 'local_cohortsync', s($effective_theme)) . '</small>';
    }
    echo '</td>';

    echo '<td class="text-center">';
    echo '<span class="badge badge-' . ($member_count > 0 ? 'success' : 'secondary') . '">' . $member_count . '</span>';
    echo '</td>';

    echo '<td class="text-center">';
    if ($theme_source === 'plugin') {
        echo '<span class="badge badge-primary">' . get_string('theme_source_plugin', 'local_cohortsync') . '</span><br><small class="text-muted">' . get_string('theme_source_plugin_desc', 'local_cohortsync') . '</small>';
    } else if ($theme_source === 'cohort') {
        echo '<span class="badge badge-warning">' . get_string('theme_source_cohort', 'local_cohortsync') . '</span><br><small class="text-muted">' . get_string('theme_source_cohort_desc', 'local_cohortsync') . '</small>';
    } else {
        echo '<span class="badge badge-secondary">' . get_string('theme_source_none', 'local_cohortsync') . '</span>';
    }
    echo '</td>';

    echo '<td class="text-center">';
    if (!empty($current_cohort_theme)) {
        echo '<span class="badge badge-info">' . s($current_cohort_theme) . '</span><br><small class="text-muted">' . get_string('theme_native', 'local_cohortsync') . '</small>';
    } else {
        echo '<span class="text-muted">--</span>';
    }
    echo '</td>';

    echo '</tr>';
}

echo '</tbody>';
echo '</table>';

echo '<div class="alert alert-info">';
echo '<strong>' . get_string('theme_notes', 'local_cohortsync') . '</strong><br>';
echo '• ' . get_string('theme_note1', 'local_cohortsync') . '<br>';
echo '• ' . get_string('theme_note2', 'local_cohortsync') . '<br>';
echo '• ' . get_string('theme_note3', 'local_cohortsync') . '<br>';
echo '• ' . get_string('theme_note4', 'local_cohortsync');
echo '</div>';

echo '<div class="text-center">';
echo '<button type="submit" class="btn btn-primary btn-lg">' . get_string('theme_save', 'local_cohortsync') . '</button>';
echo ' <a href="' . (new moodle_url('/cohort/index.php'))->out() . '" class="btn btn-info">' . get_string('theme_managecohorts', 'local_cohortsync') . '</a>';
echo ' <a href="' . (new moodle_url('/admin/category.php', ['category' => 'localplugins']))->out() . '" class="btn btn-secondary">' . get_string('back', 'local_cohortsync') . '</a>';
echo '</div>';

echo '</form>';
echo '</div>';
echo '</div>';

// Credits.
echo '<div class="mt-4 text-center text-muted">';
echo '<hr>';
echo '<small><strong>🔄 Cohort Sync v5.2</strong><br>' . get_string('credits_developedby', 'local_cohortsync', 'Bernardo Neto (DTec)') . '</small>';
echo '</div>';

echo $OUTPUT->footer();
