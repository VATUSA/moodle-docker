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
 * VATUSA Academy theme: settings.
 *
 * @package    theme_vatusa
 * @copyright  2026 VATUSA
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Moodle 5.3 creates this page hidden and lists it only if the theme replaces or unhides it.
$settings = new admin_settingpage('themesettingvatusa', get_string('configtitle', 'theme_vatusa'));

if ($ADMIN->fulltree) {
    // Boost's SCSS callbacks read these two settings from the active theme, so they apply here.
    $setting = new admin_setting_scsscode(
        'theme_vatusa/scsspre',
        get_string('rawscsspre', 'theme_vatusa'),
        get_string('rawscsspre_desc', 'theme_vatusa'),
        '',
        PARAM_RAW
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);

    $setting = new admin_setting_scsscode(
        'theme_vatusa/scss',
        get_string('rawscss', 'theme_vatusa'),
        get_string('rawscss_desc', 'theme_vatusa'),
        '',
        PARAM_RAW
    );
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);
}
