# Career Nova theme — build log

| Phase | Date | Result | Notes |
| --- | --- | --- | --- |
| 0 — Recon | 2026-07-15 | PASS | Moodle 5.2.1+ (502), PHP 8.3.32, /public docroot layout, active theme boost, design system found in extra/. Theme name confirmed: theme_careernova. |
| 1 — Skeleton | 2026-07-15 | PASS | Installed via CLI upgrade, activated, caches purged. QA: php -l clean on all files; login + front page render with DEBUG_DEVELOPER on and zero warnings/notices; styles.php?theme=careernova compiles (HTTP 200). Boost-identical baseline confirmed. |

| 2 — Design tokens → SCSS | 2026-07-15 | PASS | Palette/typography/radii/shadows/focus mapped to Bootstrap 5 vars in pre.scss; 23 woff2 fonts self-hosted in fonts/ with unicode-range subsets; CSS custom props exposed in post.scss. QA: build_theme_css 0 warnings (fixed $black override that broke color-contrast AA fallback); 14/14 token contrast pairs AA PASS; login + dashboard render on-brand with zero debug output. |

## Open issues

- Logos are raster PNG only — vector originals requested from brand owner (design system caveat).
- Fonts are Google Fonts substitutes (IBM Plex Sans Arabic, Lora) per design system; swap licensed binaries if provided.
