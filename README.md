# Qelvo

A standalone WordPress block starter theme. Custom blocks live in its
companion starter plugin, [Qelvo Blocks](https://github.com/dmitri-daranuta/qelvo-blocks);
each works without the other.

## Features

- Block templates and parts that editors can also change in the Site Editor,
  with one `<h1>` per page ([Theme](docs/theme.md#templates)).
- Colors, fonts, font sizes and spacing come from `theme.json`, and core's
  default presets are hidden from the editor ([Theme](docs/theme.md#design-tokens)).
- Global SCSS for what `theme.json` cannot express, split into `abstracts/`,
  `base/` and `components/` ([Theme](docs/theme.md#styles)).
- Patterns use core blocks only, so content survives a theme change
  ([Patterns and blocks](docs/patterns.md)).
- Composer libraries load when `vendor/` exists
  ([PHP libraries](docs/architecture.md#php-libraries)).
- CI runs the linters, optional PHP unit tests, and Playwright browser tests
  with axe-core on WordPress 6.8 and the latest release
  ([Quality](docs/quality.md)).

## Requirements

- WordPress 6.8+
- PHP 8.3+
- Composer, to create a theme and install the PHP tools
- Node.js 24+ and npm 11+, to build the theme

## Quick start

Create a new theme from a tagged release, replacing `my-theme` with the
folder name you want in `wp-content/themes/`:

```sh
composer create-project dmitri-daranuta/qelvo my-theme --repository='{"type":"vcs","url":"https://github.com/dmitri-daranuta/qelvo.git"}'
```

Then build it with Node 24 (`nvm use`) from the theme directory:

```sh
npm ci
npm run build
```

Rename the theme before you use it; [Getting started](docs/getting-started.md)
lists what to change.

## Documentation

- [Getting started](docs/getting-started.md)
- [Architecture](docs/architecture.md)
- [Patterns and blocks](docs/patterns.md)
- [Theme](docs/theme.md)
- [Quality](docs/quality.md)
- [Translations](docs/translations.md)
- [Deploy](docs/deploy.md)

The [documentation index](docs/README.md) says what each page covers.

## License

Qelvo is licensed under the GNU General Public License v2 or later. See
`LICENSE`.
