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
 * Event observers definition for the plugin.
 *
 * @package    local_cohortsync
 * @copyright  2026 Bernardo Neto <bernardoneto@unifor.br>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
 
defined('MOODLE_INTERNAL') || die();

$observers = [
    // Course enrolment.
    [
        'eventname' => '\core\event\user_enrolment_created',
        'callback' => '\local_cohortsync\observer::user_enrolled',
        'internal' => false,
    ],

    // Course unenrolment.
    [
        'eventname' => '\core\event\user_enrolment_deleted',
        'callback' => '\local_cohortsync\observer::user_unenrolled',
        'internal' => false,
    ],

    // Login: apply the plugin theme as a SESSION theme (without changing cohort theme).
    [
        'eventname' => '\core\event\user_loggedin',
        'callback' => '\local_cohortsync\observer::user_loggedin',
        'internal' => false,
    ],
];
