# Getting started

Qelvo is a standalone classic WordPress theme that keeps each Gutenberg block
in its own folder. It requires WordPress 6.8+ and PHP 8.3+.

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

Nothing else needs renaming: PHP code lives in the `Qelvo` namespace, blocks
use the `qelvo/` namespace, and strings use the `qelvo` text domain. If you
want project-specific identifiers, change them before any content is saved,
because block names are stored in post content.

## Build and activate

The repository does not include `build/`, so build the theme once before
activating it. Until then WordPress loads the theme without its custom blocks.

Use Node 24 (`nvm use`) and run these commands from the theme directory:

```sh
npm ci
npm run build
```

Activate Qelvo under Appearance → Themes on a development site. Insert
Callout in Gutenberg, enter a message, and preview the page. The example saves
its message as a block attribute and renders it in PHP.

`npm run dev` rebuilds on every change. `build/` is generated and ignored by
Git; [Deploy](deploy.md) explains how to get it onto a server.

To run WordPress locally in Docker, use wp-env as described in
[Quality](quality.md#with-wp-env).
