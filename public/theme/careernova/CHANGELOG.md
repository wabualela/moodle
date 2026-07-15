# Changelog — theme_careernova

## 1.0.0 (2026-07-15)

First production release for Moodle 5.2.

- Boost child theme implementing the Career Nova design system
  (navy/gold palette, IBM Plex Sans Arabic + Lora, 4px spacing scale,
  restrained radii, navy-tinted shadows, gold focus ring).
- Self-hosted webfonts (23 woff2 files with unicode-range subsets).
- Branded navbar (64px, gold active indicator) and navy footer brand
  strip with admin-editable footer text.
- Login page: branded panel on the native 5.2 side-by-side layout with
  settings for background image (navy scrim) and panel text.
- Front page: hero, featured-course showcase, USP strip and CTA band —
  all copy admin-editable with language-pack defaults.
- Dashboard and course pages: navy course index drawer, carded sections,
  gold secondary-nav indicator, token-styled overview cards.
- RTL verified (Arabic); all token contrast pairs pass WCAG AA.
- PHPUnit tests for SCSS callbacks; Behat feature for the login page.
