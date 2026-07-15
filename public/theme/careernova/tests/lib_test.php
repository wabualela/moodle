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
 * Unit tests for theme_careernova lib functions.
 *
 * @package   theme_careernova
 * @copyright 2026 Career Nova <wailabualela@alborhan.sa>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_careernova;

/**
 * Tests for the theme SCSS callbacks.
 *
 * @package   theme_careernova
 * @copyright 2026 Career Nova <wailabualela@alborhan.sa>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers ::theme_careernova_get_main_scss_content
 * @covers ::theme_careernova_get_pre_scss
 * @covers ::theme_careernova_get_extra_scss
 */
final class lib_test extends \advanced_testcase {

    /**
     * Loads the theme lib.
     */
    public static function setUpBeforeClass(): void {
        global $CFG;
        parent::setUpBeforeClass();
        require_once($CFG->dirroot . '/theme/careernova/lib.php');
    }

    /**
     * Main SCSS must contain the fonts, tokens, Boost preset and post rules.
     */
    public function test_get_main_scss_content(): void {
        $this->resetAfterTest();
        $theme = \theme_config::load('careernova');
        $scss = theme_careernova_get_main_scss_content($theme);

        // Brand tokens from pre.scss.
        $this->assertStringContainsString('$cn-navy-700: #223E62', $scss);
        // Self-hosted fonts from fonts.scss.
        $this->assertStringContainsString("font-family: 'IBM Plex Sans Arabic'", $scss);
        // Boost preset is included between pre and post.
        $this->assertStringContainsString('@import "moodle"', $scss);
        // Component rules from post.scss.
        $this->assertStringContainsString('.cn-footer-brand', $scss);
    }

    /**
     * Pre SCSS returns the raw setting content.
     */
    public function test_get_pre_scss(): void {
        $this->resetAfterTest();
        set_config('scsspre', '$test-var: red;', 'theme_careernova');
        $theme = \theme_config::load('careernova');

        $this->assertStringContainsString('$test-var: red;', theme_careernova_get_pre_scss($theme));
    }

    /**
     * Extra SCSS always neutralises the Boost default login image and
     * appends the raw SCSS setting.
     */
    public function test_get_extra_scss(): void {
        $this->resetAfterTest();
        set_config('scss', '.custom-rule { color: blue; }', 'theme_careernova');
        $theme = \theme_config::load('careernova');
        $scss = theme_careernova_get_extra_scss($theme);

        $this->assertStringContainsString('background-image: none', $scss);
        $this->assertStringContainsString('.custom-rule { color: blue; }', $scss);
    }
}
