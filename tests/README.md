# Tests

`tests/src/Kernel/FooterMetaTest.php` covers the footer small print that `ThemeHooks` builds (the app label, the versions switch, the safe-URL check, and the cache metadata with the New Year expiry).

Ported from Mercury 1.0.6:

- `tests/src/Kernel/IconsTest.php`: every SVG in `icons/phosphor` is discoverable as a `phosphor:` icon.
- `tests/src/Functional/CanvasCompatibilityTest.php`: Canvas accepts every component except the obsolete `hero-blog`. A prop shape Canvas has no widget for (a custom `pattern` on a link, for example) disables the component, and this test fails.
- `tests/src/Functional/RenderedByCanvasTest.php`: the page head (breadcrumb and title) is hidden on the page of any entity that a Canvas content template renders, and shown otherwise.

Functional tests also need a web server that `SIMPLETEST_BASE_URL` points at.

Kernel tests need a Drupal codebase with `drupal/core-dev`, so CI does not run them. To run them, make the theme available as `web/themes/contrib/beeswax` (or `custom`) of a Drupal 11.4+ project that has the `canvas` module and PHPUnit, then from that project's root:

```bash
SIMPLETEST_DB=sqlite://localhost/:memory: SIMPLETEST_BASE_URL=https://example.test BROWSERTEST_OUTPUT_DIRECTORY=/tmp vendor/bin/phpunit -c web/core --group beeswax web/themes/contrib/beeswax/tests
```

The PHP coding standard (`phpcs --standard=Drupal,DrupalPractice --extensions=php src tests`) runs in CI for `src`.
