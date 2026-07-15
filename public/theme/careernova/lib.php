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
 * Theme Career Nova lib functions.
 *
 * @package   theme_careernova
 * @copyright 2026 Career Nova <wailabualela@alborhan.sa>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Returns the main SCSS content for the theme.
 *
 * Composition order: Boost preset (default) wrapped between this theme's
 * pre.scss and post.scss files.
 *
 * @param theme_config $theme The theme config object.
 * @return string SCSS content.
 */
function theme_careernova_get_main_scss_content($theme) {
    global $CFG;

    $fonts = file_get_contents(__DIR__ . '/scss/fonts.scss');
    $pre = file_get_contents(__DIR__ . '/scss/pre.scss');
    $preset = file_get_contents($CFG->dirroot . '/theme/boost/scss/preset/default.scss');
    $post = file_get_contents(__DIR__ . '/scss/post.scss');

    return $fonts . "\n" . $pre . "\n" . $preset . "\n" . $post;
}

/**
 * Get SCSS to prepend before everything else (raw pre SCSS from settings).
 *
 * @param theme_config $theme The theme config object.
 * @return string SCSS content.
 */
function theme_careernova_get_pre_scss($theme) {
    $scss = '';

    // Prepend raw pre SCSS from the theme settings.
    if (!empty($theme->settings->scsspre)) {
        $scss .= $theme->settings->scsspre;
    }

    return $scss;
}

/**
 * Get extra SCSS to append after the main SCSS (raw SCSS from settings).
 *
 * @param theme_config $theme The theme config object.
 * @return string SCSS content.
 */
function theme_careernova_get_extra_scss($theme) {
    $scss = '';

    // Boost's parent callback always runs first and applies its default AI
    // login image + watermark; reset both (design: flat navy panel unless
    // an admin uploads an image).
    $scss .= 'body.pagelayout-login #page .login-layout-left { background-image: none; }';
    $scss .= 'body.pagelayout-login #page .login-layout-left::after { content: none; }';

    // Login page background image from the theme settings, behind a navy
    // scrim so the panel copy stays readable (AA) on any image.
    $loginbackgroundimageurl = $theme->setting_file_url('loginbackgroundimage', 'loginbackgroundimage');
    if (!empty($loginbackgroundimageurl)) {
        $scss .= 'body.pagelayout-login #page .login-layout-left { ';
        $scss .= 'background-image: linear-gradient(rgba(14, 29, 48, 0.72), rgba(14, 29, 48, 0.72)), ';
        $scss .= "url('$loginbackgroundimageurl'); ";
        $scss .= 'background-size: cover; background-position: center;';
        $scss .= ' }';
    }

    // Append raw SCSS from the theme settings.
    if (!empty($theme->settings->scss)) {
        $scss .= "\n" . $theme->settings->scss;
    }

    return $scss;
}

/**
 * Serves any files associated with the theme settings.
 *
 * @param stdClass $course Course object.
 * @param stdClass $cm Course module object.
 * @param context $context Context.
 * @param string $filearea File area.
 * @param array $args Extra arguments.
 * @param bool $forcedownload Whether or not to force download.
 * @param array $options Additional options affecting the file serving.
 * @return bool
 */
function theme_careernova_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    $allowedareas = ['loginbackgroundimage'];
    if ($context->contextlevel == CONTEXT_SYSTEM && in_array($filearea, $allowedareas, true)) {
        $theme = theme_config::load('careernova');
        return $theme->setting_file_serve($filearea, $args, $forcedownload, $options);
    }
    send_file_not_found();
}
