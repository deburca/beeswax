---
type: task
tags: [beeswax/task]
status: done
priority: medium
project:
area: theme
created: 2026-12-12
branch: feature/0025-port-mercury-1.0.6
release: 1.10.0
depends-on:
blocked-by:
---
# Task: Port the Mercury 1.0.6 fixes

## Context
Beeswax was forked from Mercury 1.0.5. Mercury 1.0.6 has about 30 fixes: Canvas compatibility, translation, accessibility, Drupal 12 support and the removal of the CVA module dependency. Beeswax should stay compatible with Mercury and comparable to it.

## Acceptance criteria
- [x] Every 1.0.5..1.0.6 change is ported, adapted to Beeswax's markup, or skipped with a reason below
- [x] `npm run format:check`, `check:build`, `check:twig`, `check:colours` and phpcs pass
- [x] Kernel and functional tests pass on a Drupal 11.4 site with Canvas
- [x] HiveLog pages render with the same status codes and no new log errors

## Implementation notes
- **Applied as in Mercury:** card-testimonial quote translatable (its catch-all `pattern` removed); six list-shaped prop defaults made plain values (card-pricing, grid, group, section); `min-w:` (not a Tailwind class) removed from icon; group sets the animation attributes only when there is an animation; hover scaling and slides (card, card-icon, card-logo, image, heading, button icon) only with `motion-safe:`; focus ring class order in badge and button; `lib/component.js` detach fix; translatable video fallback and social menu label; hero-blog date via `format_date` (locale-aware) instead of `m.d.Y`; branding link to `path('<front>')` (keeps the language prefix); `Choice` constraint written with `choices:`; `version: VERSION` dropped from libraries; `core_version_requirement: ^11.4 || ^12`.
- **Canvas instead of CVA:** core 11.4 provides `html_cva` (`Twig\Extra\Html\HtmlExtension`), so `beeswax.info.yml` now depends on `canvas:canvas`. `composer.json` keeps `drupal/cva` (as Mercury does) and moves `drupal/canvas` to `require`.
- **Adapted:** `ThemeHooks::preprocessPage()` hides the page head for any entity type rendered by a content template, not only nodes; Beeswax's memoised `hasCanvasTemplate()` now takes the entity type. The `--ring` token is `var(--bw-accent)`, so it follows dark mode and print; before this, `ring-ring` and `border-ring` on button and badge produced no CSS because `--color-ring` was undefined. The `npm run dev` script watches Tailwind and the motion bundle together.
- **Skipped:** Mercury's `post_update` that uninstalls the CVA module (sites may have other themes that still declare `cva:cva`, such as Byte Theme on vdg); `text-accent` to `text-primary` in `main.css` (Beeswax had already moved those rules); the starter kit files and `StarterKitTest`/`SchemesTest` (Mercury-only); the `CUSTOMIZING.md` starter kit wording.
- **Tests:** `BeeswaxTestTrait` (from `MercuryTestTrait`), `IconsTest`, `CanvasCompatibilityTest`, `RenderedByCanvasTest` (asserts on `main .beeswax-page-head`); `FooterMetaTest` uses the trait instead of installing `cva`. `RenderedByCanvasTest` fails on the 1.9.5 `ThemeHooks` (user pages) and passes now.
- Key files: `src/Hook/ThemeHooks.php`, `beeswax.info.yml`, `composer.json`, `src/theme.css`, `src/main.css`, `components/*`, `tests/`.

## Related
- Project::
- Decisions::
- Commits::

## Outcome (2026-12-12)
Checked on the Verdigris DDEV multisite (Drupal 11.4.14, Canvas 1.14.1) with HiveLog's 20 public paths, compared with `main`: same status codes, no new watchdog errors. The HTML differs only in the button class order, `motion-safe:` on the button icon, and the removed `min-w:` icon wrappers. Kernel tests: 6 passed. Functional tests: 2 passed; their 20 deprecation notices come from webform, not Beeswax.
