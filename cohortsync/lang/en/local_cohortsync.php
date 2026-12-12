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
 * English language strings for local_cohortsync.
 *
 * @package    local_cohortsync
 * @copyright  2026 Bernardo Neto <bernardoneto@unifor.br>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['back'] = 'Back';
$string['cleanup_complete'] = '✅ Cleanup complete!';
$string['cleanup_desc'] = 'Automatically removes users who are no longer enrolled in courses in the cohort category or in any of its subcategories.';
$string['cleanup_heading'] = 'Cohort user cleanup';
$string['cleanup_menu'] = '🧹 Cohort cleanup';
$string['cleanup_note'] = '<strong>⚠️ Note:</strong> this action usually happens automatically when users are unenrolled. Use this page only for manual cleanup.';
$string['cleanup_removedfrom'] = 'Cohort <strong>{$a->name}</strong>: {$a->count} user(s) removed';
$string['cleanup_run'] = '🧹 Run manual cleanup';
$string['cleanup_running'] = 'Running cohort cleanup...';
$string['cleanup_title'] = 'Cohort cleanup';
$string['cleanup_tool'] = 'Cleanup tool';
$string['cleanup_usersremoved'] = 'Users removed: <strong>{$a}</strong>';
$string['credits_developedby'] = 'Developed by <strong>{$a}</strong>';
$string['pluginname'] = 'Cohort synchronization and cohort themes';
$string['privacy:metadata'] = 'The local_cohortsync plugin does not store any personal data.';
$string['sync_added'] = '→ {$a} user(s) added';
$string['sync_category'] = 'Category: {$a}';
$string['sync_cohort'] = 'Cohort: <strong>{$a}</strong>';
$string['sync_done'] = 'Done! {$a} user(s) synchronised.';
$string['sync_heading'] = 'Cohort synchronization';
$string['sync_intro'] = 'Synchronise users to cohorts based on the course category. Users enrolled in courses of <strong>subcategories</strong> are also added to the cohorts of the parent categories.';
$string['sync_menu'] = '🔄 Manual synchronization';
$string['sync_run'] = 'Run synchronization';
$string['sync_starting'] = 'Starting synchronization...';
$string['sync_title'] = 'Synchronise cohorts';
$string['theme_col_cohort'] = 'Cohort';
$string['theme_col_cohorttheme'] = 'Cohort theme';
$string['theme_col_members'] = 'Members';
$string['theme_col_plugintheme'] = 'Theme (plugin)';
$string['theme_col_source'] = 'Status/Source';
$string['theme_disabled'] = '⚠️ <strong>Cohort themes</strong> are disabled on this site. Enable them in Site administration → Appearance → Themes → Advanced theme settings → "Allow cohort themes".';
$string['theme_effective'] = '✅ Effective theme (plugin/cohort): <strong>{$a}</strong>';
$string['theme_heading'] = 'Configure cohort themes';
$string['theme_idnumber'] = 'ID: {$a}';
$string['theme_important'] = '💡 <strong>Important:</strong> the "Theme (plugin)" is applied as a <strong>session theme</strong> on login and <strong>does not change</strong> the theme configured on the cohort. For the user to see the change, they must <strong>log out and log back in</strong>.';
$string['theme_intro'] = 'Configure the theme for each cohort. <strong>If set here, the plugin applies it as a session theme on login</strong> (without changing the cohort).';
$string['theme_invalid'] = 'Invalid theme ignored for cohort ID {$a->id}: {$a->theme}';
$string['theme_managecohorts'] = '📋 Manage cohorts';
$string['theme_menu'] = '🎨 Configure cohort themes';
$string['theme_native'] = 'Native';
$string['theme_note1'] = 'If you configure a "Theme (plugin)", it will be applied as a <strong>session theme</strong> on login (without changing the cohort).';
$string['theme_note2'] = 'To see the change, the user must <strong>log out and log back in</strong>.';
$string['theme_note3'] = 'If the user belongs to cohorts of a parent category and of a subcategory, the theme of the <strong>most specific (subcategory) cohort</strong> wins. Different themes at the same level, or in unrelated categories, cancel each other out.';
$string['theme_note4'] = 'If the plugin theme is empty, Moodle may apply the <strong>cohort theme</strong> (if enabled) or the site default theme.';
$string['theme_notes'] = '🎯 Notes';
$string['theme_save'] = '💾 Save plugin settings';
$string['theme_saved'] = '✅ Saved {$a} theme configuration(s) successfully!';
$string['theme_source_cohort'] = '📋 Cohort';
$string['theme_source_cohort_desc'] = 'Native setting';
$string['theme_source_none'] = '❌ No theme';
$string['theme_source_plugin'] = '🔄 Plugin';
$string['theme_source_plugin_desc'] = 'Session theme (login)';
$string['theme_stat_cohort'] = 'Configured in cohort';
$string['theme_stat_plugin'] = 'Overridden in plugin';
$string['theme_stat_total'] = 'Total cohorts';
$string['theme_stat_withtheme'] = 'With theme';
$string['theme_statistics'] = '📊 Theme statistics';
$string['theme_title'] = 'Configure themes';
$string['theme_usecohorttheme'] = '-- Use cohort theme --';
