# Career Nova theme — build log

| Phase | Date | Result | Notes |
| --- | --- | --- | --- |
| 0 — Recon | 2026-07-15 | PASS | Moodle 5.2.1+ (502), PHP 8.3.32, /public docroot layout, active theme boost, design system found in extra/. Theme name confirmed: theme_careernova. |
| 1 — Skeleton | 2026-07-15 | PASS | Installed via CLI upgrade, activated, caches purged. QA: php -l clean on all files; login + front page render with DEBUG_DEVELOPER on and zero warnings/notices; styles.php?theme=careernova compiles (HTTP 200). Boost-identical baseline confirmed. |

| 2 — Design tokens → SCSS | 2026-07-15 | PASS | Palette/typography/radii/shadows/focus mapped to Bootstrap 5 vars in pre.scss; 23 woff2 fonts self-hosted in fonts/ with unicode-range subsets; CSS custom props exposed in post.scss. QA: build_theme_css 0 warnings (fixed $black override that broke color-contrast AA fallback); 14/14 token contrast pairs AA PASS; login + dashboard render on-brand with zero debug output. |
| 3 — Header, navbar, footer | 2026-07-15 | PASS | Navbar: 64px, white with 1px border, gold active-tab indicator, site logos installed via core_admin file areas (no template change). Footer: brand strip via renderer method + own template; Boost footer included unmodified with 5.2 override-skip `{{> theme_boost/footer! }}`. QA: lint clean, 0 build warnings, login/dashboard/admin pages zero debug output, user menu + notifications + edit toggle intact. |
| 4 — Login page | 2026-07-15 | PASS | Native 5.2 side-by-side layout kept; core/login_panel overridden (renderer + own template): logo on white chip, sitename, welcome copy with priority theme setting → auth instructions → default strings. Default panel = flat navy-950 (design: no photography); Boost's default AI image + watermark neutralised in extra SCSS; uploaded images get navy scrim for AA. QA: 0 build warnings, 0 debug output, 0 console errors, 1440px verified in browser; <lg panel hiding rides on untouched core classes. Behat feature added (tests/behat/login.feature) — Behat not configured on this instance yet, run deferred to Phase 7. |
| 5 — Front page | 2026-07-15 | PASS | Marketing sections (navy hero, featured-course cards with monogram fallback, USP strip, CTA band) injected via frontpage-only layout+template copy of Boost drawers (logged in README watch list). Hero copy admin-editable (settings with lang-pack defaults); featured count configurable; CTA adapts to login state. Site config: forcelogin off + enablemyhome on (guests were login-gated), frontpage course lists disabled (duplication). Fixed double-escaped category names and unset-setting sentinel bug. QA: 6 cards render for guests, 0 debug, 0 build warnings. NOTE: design system contains no homepage mockup — sections built from CLAUDE.md section list + design foundations; testimonials omitted (not in design). |

## Open issues

- Logos are raster PNG only — vector originals requested from brand owner (design system caveat).
- Fonts are Google Fonts substitutes (IBM Plex Sans Arabic, Lora) per design system; swap licensed binaries if provided.
