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
 * Plugin settings.
 *
 * @package    local_cohortsync
 * @copyright  2026 Bernardo Neto <bernardoneto@unifor.br>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    // Main plugin category.
    $ADMIN->add('localplugins', new admin_category('local_cohortsync_category',
        get_string('pluginname', 'local_cohortsync')));

    // Configuration pages.
    $ADMIN->add('local_cohortsync_category', new admin_externalpage(
        'local_cohortsync_themeconfig',
        get_string('theme_menu', 'local_cohortsync'),
        new moodle_url('/local/cohortsync/admin_themeconfig.php')
    ));

    $ADMIN->add('local_cohortsync_category', new admin_externalpage(
        'local_cohortsync_sync',
        get_string('sync_menu', 'local_cohortsync'),
        new moodle_url('/local/cohortsync/admin_sync.php')
    ));

    $ADMIN->add('local_cohortsync_category', new admin_externalpage(
        'local_cohortsync_cleanup',
        get_string('cleanup_menu', 'local_cohortsync'),
        new moodle_url('/local/cohortsync/admin_cleanup.php')
    ));
}
