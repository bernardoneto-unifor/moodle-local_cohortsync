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
 * Plugin version and other meta-data.
 *
 * @package    local_cohortsync
 * @copyright  2026 Bernardo Neto <bernardoneto@unifor.br>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'local_cohortsync';
$plugin->version = 2026111800; // 2026-11-18.
$plugin->requires = 2024100800; // Moodle 5 (LTS).
$plugin->supported = [405, 501]; // Moodle 4.5.x → 5.1.x.
$plugin->maturity = MATURITY_STABLE;
$plugin->release = 'v5.2 (Subcategory inheritance, most specific theme wins)';

$plugin->author = 'Bernardo Neto';
$plugin->authoremail = 'bernardoneto@unifor.br';
$plugin->description = 'Plugin for automatic cohort synchronization and applying cohort-based themes by course category.';
