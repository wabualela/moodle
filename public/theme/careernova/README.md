# Career Nova theme (theme_careernova)

Boost child theme for Moodle 5.2 implementing the Career Nova design system
(navy/gold, IBM Plex Sans Arabic, bilingual EN/AR with RTL support).

## Requirements

- Moodle 5.2 (build 2026041000 or later)
- PHP 8.3+
- Parent theme: Boost (core)

## Installation

1. Copy this directory to `public/theme/careernova` in the Moodle root.
2. Run the upgrade: `php admin/cli/upgrade.php --non-interactive`
3. Select the theme: Site administration → Appearance → Themes → Career Nova,
   or `php admin/cli/cfg.php --name=theme --set=careernova`
4. Purge caches: `php admin/cli/purge_caches.php`

## Settings

Site administration → Appearance → Themes → Career Nova settings:

| Tab | Setting | Purpose |
| --- | --- | --- |
| General | Footer text | Optional text in the footer brand strip |
| Front page | Show front page sections | Toggle hero/courses/features/CTA |
| Front page | Hero title / Hero subtitle | Hero copy (defaults from language pack) |
| Front page | Featured courses count | 0 (hide) / 3 / 6 / 9 / 12 |
| Login page | Login background image | Brand panel image on the login page |
| Login page | Login panel text | Welcome text in the login brand panel |
| Advanced | Raw initial SCSS | SCSS injected before everything else |
| Advanced | Raw SCSS | SCSS injected after the stylesheet |

## Design tokens

Design tokens live in `scss/pre.scss` (variables) and `scss/post.scss`
(component rules). Source of truth: the Career Nova Design System package
(`extra/Career Nova Design System/tokens/*.css` in the project repository).
To update tokens, edit `scss/pre.scss` and purge caches.

## Template override watch list

Templates copied or overridden from core (recheck on every Moodle upgrade):

- `templates/theme_boost/footer.mustache` — prepends the Career Nova brand
  strip, then includes the original via `{{> theme_boost/footer! }}` (no
  copied markup; only breaks if Boost renames/moves its footer template).
- `templates/core/login_panel.mustache` — replaces the login brand panel
  content (core designed this template for theme overrides); delegates to
  the theme renderer and `login_panel_content.mustache`.
- `templates/frontpage.mustache` + `layout/frontpage.php` — FULL COPIES of
  `theme_boost/drawers.mustache` / `layout/drawers.php`, used on the front
  page only. Justification: no hook exists to inject full-width marketing
  sections inside `#page`. Diff against Boost's originals on every core
  upgrade.

## Tests

- PHPUnit: `vendor/bin/phpunit --testsuite theme_careernova_testsuite`
  (requires `$CFG->phpunit_prefix`/`$CFG->phpunit_dataroot` and
  `php public/admin/tool/phpunit/cli/init.php`).
- Behat: `tests/behat/login.feature` — Behat is not configured on this
  instance yet; add `$CFG->behat_*` config and init to run it.
- Coding style (when moodle-cs is available):
  `phpcs --standard=moodle public/theme/careernova`

## Changelog

See `CHANGELOG.md`.
