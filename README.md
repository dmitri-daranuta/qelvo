# Qelvo

A standalone classic WordPress theme that keeps each Gutenberg block in its
own folder.

## Features

- Each block has its own folder under `src/blocks/` and is registered from a
  generated manifest, with no registration list
  ([Blocks](docs/blocks.md)).
- Colors, fonts, font sizes and spacing come from `theme.json`, and core's
  default presets are hidden from the editor ([Theme](docs/theme.md#design-tokens)).
- Global SCSS is split into `abstracts/`, `base/` and `components/`
  ([Theme](docs/theme.md#styles)).
- Blocks and block variations listed in `config/blocks.php` are hidden from
  the inserter ([Hide blocks](docs/blocks.md#hide-blocks)).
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
- [Blocks](docs/blocks.md)
- [Theme](docs/theme.md)
- [Quality](docs/quality.md)
- [Translations](docs/translations.md)
- [Deploy](docs/deploy.md)

The [documentation index](docs/README.md) says what each page covers.

## License

Qelvo is licensed under the GNU General Public License v2 or later. See
`LICENSE`.
