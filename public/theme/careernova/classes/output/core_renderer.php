<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Core renderer for theme_careernova.
 *
 * @package   theme_careernova
 * @copyright 2026 Career Nova <wailabualela@alborhan.sa>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_careernova\output;

/**
 * Extends the Boost core renderer with Career Nova brand output.
 *
 * @copyright 2026 Career Nova <wailabualela@alborhan.sa>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends \theme_boost\output\core_renderer {

    /**
     * Renders the Career Nova brand strip shown above the standard footer.
     *
     * @return string HTML for the footer brand strip.
     */
    public function careernova_footer_brand(): string {
        global $SITE;

        $theme = $this->page->theme;
        $footertext = get_config('theme_careernova', 'footertext');

        $context = [
            'logourl' => (string) $theme->image_url('logo', 'theme_careernova'),
            'sitename' => format_string($SITE->fullname, true, ['context' => \context_system::instance()]),
            'tagline' => get_string('footertagline', 'theme_careernova'),
            'footertext' => $footertext ? format_text($footertext, FORMAT_HTML, ['noclean' => false]) : '',
            'copyright' => get_string('footercopyright', 'theme_careernova', (object) [
                'year' => userdate(time(), '%Y'),
                'sitename' => format_string($SITE->fullname, true, ['context' => \context_system::instance()]),
            ]),
        ];

        return $this->render_from_template('theme_careernova/footer_brand', $context);
    }
}
