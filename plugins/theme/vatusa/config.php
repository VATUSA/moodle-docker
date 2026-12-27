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
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * VATUSA Academy theme: theme configuration.
 *
 * A child of Boost. Page layouts, templates and JavaScript come from Boost; this theme adds the
 * VATUSA Brand Guide's colours, fonts and logos, a navbar that matches vatusa.net, and a branded
 * login panel.
 *
 * @package    theme_vatusa
 * @copyright  2026 VATUSA
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/lib.php');

$THEME->name = 'vatusa';
$THEME->parents = ['boost'];
$THEME->sheets = [];
$THEME->editor_sheets = [];
$THEME->usefallback = true;
$THEME->scss = function ($theme) {
    return theme_vatusa_get_main_scss_content($theme);
};
// Boost's pre- and extra-SCSS callbacks also run for this theme (Moodle calls each parent's
// callbacks first). They apply this theme's "Raw initial SCSS" and "Raw SCSS" settings. Ours
// runs after them.
$THEME->extrascsscallback = 'theme_vatusa_get_extra_scss';
$THEME->rendererfactory = 'theme_overridden_renderer_factory';
$THEME->requiredblocks = '';
$THEME->addblockposition = BLOCK_ADDBLOCK_POSITION_FLATNAV;
$THEME->iconsystem = \core\output\icon_system::FONTAWESOME;
$THEME->haseditswitch = true;
$THEME->usescourseindex = true;
$THEME->activityheaderconfig = ['notitle' => true];
$THEME->enable_dock = false;
$THEME->yuicssmodules = [];
