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
 * VATUSA Academy theme: core renderer.
 *
 * @package    theme_vatusa
 * @copyright  2026 VATUSA
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_vatusa\output;

use moodle_url;

/**
 * Uses the theme's own VATUSA logo files.
 *
 * The site-wide logo settings (Site administration > Appearance > Logos) are ignored on purpose:
 * the brand guide fixes which logo goes on which background, and the old site's logo setting
 * holds the white version, which is invisible on the white login form.
 */
class core_renderer extends \theme_boost\output\core_renderer {
    /**
     * The full-colour logo, for white and light backgrounds (login form).
     *
     * @param int|null $maxwidth Unused.
     * @param int $maxheight Unused.
     * @return moodle_url
     */
    public function get_logo_url($maxwidth = null, $maxheight = 200) {
        return $this->image_url('logo', 'theme');
    }

    /**
     * The navbar logo: the same full-colour logo, as on vatusa.net's header.
     *
     * @param int $maxwidth Unused.
     * @param int $maxheight Unused.
     * @return moodle_url
     */
    public function get_compact_logo_url($maxwidth = 300, $maxheight = 300) {
        return $this->image_url('logo', 'theme');
    }

    /**
     * Always show the logo in the navbar.
     *
     * @return bool
     */
    public function should_display_navbar_logo() {
        return true;
    }

    /**
     * The alternate logo (Red star, Light Blue lettering), for Dark Blue backgrounds.
     *
     * @return moodle_url
     */
    public function get_alt_logo_url() {
        return $this->image_url('logo-alt', 'theme');
    }
}
