# Quality

## JavaScript and CSS checks

`npm run lint:css` checks every `.scss` file under `src/`. `npm run format`
applies WordPress formatting to `package.json` and `theme.json`.

`.editorconfig` sets tabs, LF line endings and final newlines for editors.

## PHP checks

PHP follows the WordPress Coding Standards and is checked for PHP 8.3
compatibility. `composer install` adds the tools, then:

```sh
composer lint:php    # report violations
composer format:php  # fix what can be fixed automatically
```

The rules live in [`phpcs.xml.dist`](../phpcs.xml.dist); a local `phpcs.xml`
overrides them.

## Unit tests

Unit tests are optional. [`tests/php/`](../tests/php/) holds a PHPUnit setup
and tests for `Qelvo\Core\Assets` and `Qelvo\Core\Templates`. Tests run without
WordPress: they replace the WordPress functions a class calls with
[Brain Monkey](https://giuseppe-mazzapica.gitbook.io/brain-monkey). Test
classes live in the `Qelvo\Tests` namespace, one `*Test.php` file per class
named after it.

```sh
composer test
```

If a project does not want unit tests, delete `tests/php/`, drop
`autoload-dev` and the `test` script from `composer.json`, and remove
`phpunit/phpunit` and `brain/monkey` with `composer remove --dev`. CI skips the
tests when `tests/php/` is missing.

## Continuous integration

GitHub Actions ([`.github/workflows/ci.yml`](../.github/workflows/ci.yml)) runs
on every push to `main`, every `v*` tag and every pull request. A newer push
to a pull request cancels its older run.

| Job | What it runs |
| --- | --- |
| `assets` | `npm ci`, build and CSS lint. |
| `php` | On PHP 8.3 and 8.4: `composer validate`, `composer install` and `php -l` on every theme PHP file, and the unit tests when `tests/php/` exists. PHPCS runs once, on 8.3; `PHPCompatibilityWP` with `testVersion 8.3-` already checks every newer version. |
| `e2e` | After `assets` passes: the [browser tests](#browser-tests) on wp-env, once with WordPress 6.8 and PHP 8.3 (the minimum supported) and once with the latest WordPress and PHP 8.4. Traces and screenshots are uploaded as an artifact when a run fails. |

## Browser tests

The Playwright tests in [`tests/browser/`](../tests/browser/) run against a
real WordPress site as an administrator and as a visitor. They create the
pages, posts and navigation menus they need through the REST API, delete them
afterwards, and run one at a time.

### With wp-env

`@wordpress/env` starts WordPress in Docker with Qelvo mapped to
`wp-content/themes/qelvo` and activated (`.wp-env.json`). It sets
`WP_DEVELOPMENT_MODE` to `theme`, so WordPress reads `theme.json` and the
pattern files on every request instead of caching them, and new patterns
show up without a cache flush. With Docker running,
from the theme directory:

```sh
npm ci
npm run build
npx playwright install chromium
npm run env:start   # http://localhost:8888, user admin, password password
npm run test:e2e
npm run env:stop
```

`test:e2e` uses wp-env's public local defaults unless `WP_BASE_URL`,
`WP_USERNAME` or `WP_PASSWORD` are set; extra arguments go to Playwright, for
example `npm run test:e2e -- tokens`. `npm run env:clean` resets the
databases. To test other versions, set `WP_ENV_CORE` (a source such as
`https://wordpress.org/wordpress-6.8.13.zip`; empty means the latest release)
and `WP_ENV_PHP_VERSION` (for example `8.4`) before `env:start`, and run
`env:clean` when moving between WordPress versions, because a database from a
newer version asks for an update. Keep personal settings in
`.wp-env.override.json`, which Git ignores.

### Against another site

Use a disposable WordPress site with Qelvo active, an English editor, and an
account that can publish and delete pages:

```sh
PLAYWRIGHT_BROWSERS_PATH=0 npm exec -- playwright install chromium
export WP_BASE_URL=http://localhost:8080/
export WP_USERNAME=admin
read -rsp 'WordPress password: ' WP_PASSWORD
export WP_PASSWORD
PLAYWRIGHT_BROWSERS_PATH=0 npm run test:smoke
```

### What they check

- `gutenberg.spec.cjs` inserts the theme pattern in Gutenberg, publishes the
  page, and checks its heading and link as a visitor.
- `alignment.spec.cjs` checks the widths and positions of a paragraph, a wide
  Group and a full Group at a 1440px viewport, the site title's alignment with
  the content column, and the post width on a search listing.
- `basics.spec.cjs` publishes a navigation menu and checks it in the labelled
  header `<nav>`. It also checks the 404 view, an empty search, the comment
  form on a post with comments open, a category archive, and that every page
  has exactly one `<h1>`, `<main>`, banner and content info landmark.
- `templates.spec.cjs` parses every template, part and theme pattern in the
  editor and expects valid blocks, so markup the Site Editor would flag as
  invalid fails the test. It also fails when the site has a template or part
  saved in the database, because the test would then check that copy instead
  of the file.
- `tokens.spec.cjs` checks that the page uses the theme's color, spacing and
  font-size presets for the background, text, links and buttons, and that the
  editor offers only the theme's presets.
- `accessibility.spec.cjs` scans the content page (the theme pattern and a
  paragraph link), a post with comments open, the blog index on the
  front page, a static front page, a posts page, search results, an empty
  search and a 404 with axe-core (WCAG 2.0, 2.1 and 2.2 A and AA rules) and
  expects no violations; a failure lists each rule, its impact, the elements
  and a help link. It also checks with the keyboard that the first Tab
  focuses a visible skip link and that the next Tab after Enter lands inside
  `<main>`, and that every focused link and button shows an outline or
  shadow.

## Accessibility

The theme targets WCAG 2.2 AA. The rules it relies on are described where
they apply:

- color contrast pairs and focus outlines in [Design tokens](theme.md#design-tokens)
- one `<h1>` per page in [Headings](theme.md#headings)
- the skip link in [Skip link](theme.md#skip-link)

`accessibility.spec.cjs` and `basics.spec.cjs` check them on every CI run.
When you add a pattern or a template, add a page that shows it to
`accessibility.spec.cjs`.
