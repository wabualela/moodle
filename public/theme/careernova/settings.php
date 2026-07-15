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
 * Theme Career Nova settings.
 *
 * @package   theme_careernova
 * @copyright 2026 Career Nova <wailabualela@alborhan.sa>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings = new theme_boost_admin_settingspage_tabs('themesettingcareernova',
        get_string('configtitle', 'theme_careernova'));

    // General settings tab.
    $page = new admin_settingpage('theme_careernova_general',
        get_string('generalsettings', 'theme_careernova'));

    // Footer text shown in the brand strip.
    $name = 'theme_careernova/footertext';
    $title = get_string('footertext', 'theme_careernova');
    $description = get_string('footertext_desc', 'theme_careernova');
    $setting = new admin_setting_confightmleditor($name, $title, $description, '');
    $page->add($setting);

    $settings->add($page);

    // Login page settings tab.
    $page = new admin_settingpage('theme_careernova_login',
        get_string('loginsettings', 'theme_careernova'));

    // Login page background image.
    $name = 'theme_careernova/loginbackgroundimage';
    $title = get_string('loginbackgroundimage', 'theme_careernova');
    $description = get_string('loginbackgroundimage_desc', 'theme_careernova');
    $setting = new admin_setting_configstoredfile($name, $title, $description, 'loginbackgroundimage');
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    // Login panel welcome text.
    $name = 'theme_careernova/loginpaneltext';
    $title = get_string('loginpaneltext', 'theme_careernova');
    $description = get_string('loginpaneltext_desc', 'theme_careernova');
    $setting = new admin_setting_confightmleditor($name, $title, $description, '');
    $page->add($setting);

    $settings->add($page);

    // Front page settings tab.
    $page = new admin_settingpage('theme_careernova_frontpage',
        get_string('frontpagesettings', 'theme_careernova'));

    // Show or hide the marketing sections.
    $name = 'theme_careernova/showfrontpagesections';
    $title = get_string('showfrontpagesections', 'theme_careernova');
    $description = get_string('showfrontpagesections_desc', 'theme_careernova');
    $setting = new admin_setting_configcheckbox($name, $title, $description, 1);
    $page->add($setting);

    // Hero title.
    $name = 'theme_careernova/herotitle';
    $title = get_string('herotitle', 'theme_careernova');
    $description = get_string('herotitle_desc', 'theme_careernova');
    $setting = new admin_setting_configtext($name, $title, $description, '');
    $page->add($setting);

    // Hero subtitle.
    $name = 'theme_careernova/herosubtitle';
    $title = get_string('herosubtitle', 'theme_careernova');
    $description = get_string('herosubtitle_desc', 'theme_careernova');
    $setting = new admin_setting_configtextarea($name, $title, $description, '');
    $page->add($setting);

    // Number of featured courses.
    $name = 'theme_careernova/showcasecourses';
    $title = get_string('showcasecourses', 'theme_careernova');
    $description = get_string('showcasecourses_desc', 'theme_careernova');
    $setting = new admin_setting_configselect($name, $title, $description, 6,
        [0 => get_string('none'), 3 => 3, 6 => 6, 9 => 9, 12 => 12]);
    $page->add($setting);

    $settings->add($page);

    // Advanced SCSS settings tab.
    $page = new admin_settingpage('theme_careernova_advanced',
        get_string('advancedsettings', 'theme_careernova'));

    // Raw SCSS to include before the content.
    $setting = new admin_setting_scsscode('theme_careernova/scsspre',
        get_string('rawscsspre', 'theme_careernova'),
        get_string('rawscsspre_desc', 'theme_careernova'), '', PARAM_RAW);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    // Raw SCSS to include after the content.
    $setting = new admin_setting_scsscode('theme_careernova/scss',
        get_string('rawscss', 'theme_careernova'),
        get_string('rawscss_desc', 'theme_careernova'), '', PARAM_RAW);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    $settings->add($page);
}
