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

    /**
     * Renders the Career Nova login brand panel.
     *
     * Panel text priority: theme setting, then site auth instructions,
     * then the theme's default welcome copy.
     *
     * @return string HTML for the login panel content.
     */
    public function careernova_login_panel(): string {
        global $CFG, $SITE;

        $theme = $this->page->theme;
        $paneltext = get_config('theme_careernova', 'loginpaneltext');
        if (empty($paneltext) && !empty($CFG->auth_instructions)) {
            $paneltext = $CFG->auth_instructions;
        }

        $context = [
            'logourl' => (string) $theme->image_url('logo', 'theme_careernova'),
            'sitename' => format_string($SITE->fullname, true, ['context' => \context_system::instance()]),
            'welcometitle' => get_string('loginwelcometitle', 'theme_careernova'),
            'hasdefaultcopy' => empty($paneltext),
            'welcomedescription' => get_string('loginwelcomedescription', 'theme_careernova'),
            'paneltext' => $paneltext ? format_text($paneltext, FORMAT_HTML, ['noclean' => false]) : '',
        ];

        return $this->render_from_template('theme_careernova/login_panel_content', $context);
    }

    /**
     * Renders the front page marketing sections (hero, featured courses,
     * USP strip, CTA band).
     *
     * @return string HTML, or an empty string outside the front page.
     */
    public function careernova_frontpage_sections(): string {
        if ($this->page->pagelayout !== 'frontpage') {
            return '';
        }
        if (get_config('theme_careernova', 'showfrontpagesections') === '0') {
            return '';
        }

        $ctaurl = isloggedin() && !isguestuser()
            ? new \core\url('/my/')
            : new \core\url('/login/index.php');
        $ctalabel = isloggedin() && !isguestuser()
            ? get_string('herocta_loggedin', 'theme_careernova')
            : get_string('herocta_guest', 'theme_careernova');

        $herotitle = get_config('theme_careernova', 'herotitle');
        $herosubtitle = get_config('theme_careernova', 'herosubtitle');

        $features = [];
        foreach ([
            ['fa-certificate', 'feature1'],
            ['fa-users', 'feature2'],
            ['fa-globe', 'feature3'],
        ] as [$icon, $key]) {
            $features[] = [
                'icon' => $icon,
                'title' => get_string($key . 'title', 'theme_careernova'),
                'text' => get_string($key . 'text', 'theme_careernova'),
            ];
        }

        $context = [
            'herotitle' => $herotitle ?: get_string('herotitle_default', 'theme_careernova'),
            'herosubtitle' => $herosubtitle ?: get_string('herosubtitle_default', 'theme_careernova'),
            'ctaurl' => $ctaurl->out(false),
            'ctalabel' => $ctalabel,
            'coursesheading' => get_string('coursesheading', 'theme_careernova'),
            'allcoursesurl' => (new \core\url('/course/index.php'))->out(false),
            'allcourseslabel' => get_string('allcourses', 'theme_careernova'),
            'courses' => $this->careernova_featured_courses(),
            'featuresheading' => get_string('featuresheading', 'theme_careernova'),
            'features' => $features,
            'ctabandtitle' => get_string('ctabandtitle', 'theme_careernova'),
            'ctabandtext' => get_string('ctabandtext', 'theme_careernova'),
            'ctabandurl' => $ctaurl->out(false),
            'ctabandlabel' => $ctalabel,
        ];
        $context['hascourses'] = !empty($context['courses']);

        return $this->render_from_template('theme_careernova/frontpage_sections', $context);
    }

    /**
     * Fetches the featured courses shown on the front page.
     *
     * @return array[] Template context for each course card.
     */
    protected function careernova_featured_courses(): array {
        $config = get_config('theme_careernova', 'showcasecourses');
        if ($config !== false && (int) $config === 0) {
            // Admin explicitly selected "None"; unset config means default.
            return [];
        }
        $limit = (int) $config ?: 6;

        $courses = \core_course_category::top()->get_courses([
            'recursive' => true,
            'limit' => $limit,
            'sort' => ['sortorder' => 1],
        ]);

        $cards = [];
        foreach ($courses as $course) {
            $coursecontext = \context_course::instance($course->id);
            // Mustache escapes on output, so request unescaped strings here.
            $name = format_string($course->fullname, true, ['context' => $coursecontext, 'escape' => false]);

            $imageurl = '';
            foreach ($course->get_course_overviewfiles() as $file) {
                if ($file->is_valid_image()) {
                    $imageurl = (string) \core\url::make_pluginfile_url(
                        $file->get_contextid(),
                        $file->get_component(),
                        $file->get_filearea(),
                        null,
                        $file->get_filepath(),
                        $file->get_filename()
                    );
                    break;
                }
            }

            $summary = '';
            if ($course->has_summary()) {
                $summary = shorten_text(
                    content_to_text(format_text($course->summary, $course->summaryformat), false),
                    120
                );
            }

            $category = \core_course_category::get($course->category, IGNORE_MISSING);

            $cards[] = [
                'url' => (new \core\url('/course/view.php', ['id' => $course->id]))->out(false),
                'name' => $name,
                'category' => $category ? $category->get_formatted_name(['escape' => false]) : '',
                'imageurl' => $imageurl,
                'monogram' => \core_text::strtoupper(\core_text::substr($name, 0, 1)),
                'summary' => $summary,
            ];
        }

        return $cards;
    }
}
