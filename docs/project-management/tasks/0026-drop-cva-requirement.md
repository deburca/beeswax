---
type: task
tags: [beeswax/task]
status: done
priority: low
project:
area: theme
created: 2026-12-12
branch: feature/0026-drop-cva-requirement
release: 1.10.1
depends-on: ["[[0025-port-mercury-1.0.6]]"]
blocked-by:
---
# Task: Drop the drupal/cva Composer requirement

## Context
Since 1.10.0 the theme requires Drupal 11.4, which provides `html_cva()` in core (`Twig\Extra\Html\HtmlExtension`). [[0025-port-mercury-1.0.6]] kept `drupal/cva` in `composer.json`, as Mercury 1.0.6 does, so that sites updating from 1.9.x did not lose the code of an installed module. The Verdigris sites have uninstalled the CVA module, so the requirement is no longer needed.

## Acceptance criteria
- [x] `drupal/cva` removed from `composer.json`
- [x] `drupal/core: ^11.4 || ^12` in `composer.json`, so Composer does not install the theme where core lacks `html_cva()`

## Implementation notes
- Upgrade note for 1.10.1: uninstall the CVA module before updating if no other extension needs it. Composer removes its code when nothing else requires it, and Drupal then reports an installed module whose code is missing.
- Key files: `composer.json`.

## Related
- Project::
- Decisions::
- Commits::
