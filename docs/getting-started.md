# Getting started

Qelvo is a standalone WordPress block starter theme. It requires WordPress
6.8+ and PHP 8.3+. Custom blocks go in a plugin, such as one made from
[Qelvo Blocks](https://github.com/dmitri-daranuta/qelvo-blocks); see
[Patterns and blocks](patterns.md).

## Create a theme

Create a new theme from a tagged release with Composer, replacing `my-theme`
with the folder name you want in `wp-content/themes/`:

```sh
composer create-project dmitri-daranuta/qelvo my-theme --repository='{"type":"vcs","url":"https://github.com/dmitri-daranuta/qelvo.git"}'
```

The copy has no link back to Qelvo. Change these before you use it:

- `Theme Name`, `Description`, `Author`, `Author URI` and `Update URI` in
  `style.css`
- `name` in `package.json`
- `name` and `authors` in `composer.json`
- `screenshot.png` (1200×900)

Point `Update URI` at your project's repository. It stops WordPress from
offering a wordpress.org theme with the same folder name as an update that
would overwrite yours.

Nothing else needs renaming: PHP code lives in the `Qelvo` namespace, patterns
use the `qelvo/` prefix, and strings use the `qelvo` text domain. Templates
and parts are stored per theme folder, so a renamed folder starts with the
theme's files, not with copies saved in the Site Editor for another folder.

## Build and activate

The repository does not include `build/`, so build the theme once before
activating it. Until then WordPress loads the theme without its global styles.

Use Node 24 (`nvm use`) and run these commands from the theme directory:

```sh
npm ci
npm run build
```

Activate Qelvo under Appearance → Themes on a development site. Insert the
Intro with action pattern in Gutenberg and preview the page, then open
Appearance → Editor to see the templates and build the header menu under
Navigation.

`npm run dev` rebuilds on every change. `build/` is generated and ignored by
Git; [Deploy](deploy.md) explains how to get it onto a server.

To run WordPress locally in Docker, use wp-env as described in
[Quality](quality.md#with-wp-env).
