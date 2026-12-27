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
 * VATUSA Academy theme: SCSS callbacks.
 *
 * @package    theme_vatusa
 * @copyright  2026 VATUSA
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Returns the main SCSS: the VATUSA variables, Boost's default preset, then the VATUSA fonts and rules.
 *
 * The variables in scss/pre.scss use !default, so the theme's "Raw initial SCSS" setting, which
 * Boost's pre-SCSS callback puts in front of everything, can still override them.
 *
 * @param theme_config $theme The theme config object.
 * @return string
 */
function theme_vatusa_get_main_scss_content($theme): string {
    global $CFG;

    $scss = file_get_contents(__DIR__ . '/scss/pre.scss');
    $scss .= "\n" . file_get_contents($CFG->dirroot . '/theme/boost/scss/preset/default.scss');
    $scss .= "\n" . file_get_contents(__DIR__ . '/scss/fonts.scss');
    $scss .= "\n" . file_get_contents(__DIR__ . '/scss/post.scss');
    return $scss;
}

/**
 * Returns SCSS added after Boost's extra SCSS.
 *
 * Boost's extra SCSS gives the login page's left panel its AI-generated photo and a caption
 * saying so. The VATUSA panel is plain Dark Blue instead (see templates/core/login_panel.mustache).
 *
 * @param theme_config $theme The theme config object.
 * @return string
 */
function theme_vatusa_get_extra_scss($theme): string {
    return "body.pagelayout-login #page .login-layout-left { background-image: none; }\n" .
        "body.pagelayout-login #page .login-layout-left::after { content: none; }\n";
}
