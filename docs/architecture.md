# Architecture

## Source and build

`npm run build` compiles everything under `src/` into `build/`, and the PHP
classes in `inc/` load the compiled files:

| Source | Built to | Loaded by |
| --- | --- | --- |
| `src/styles/main.scss` | `build/styles/main.css` and `main-rtl.css` | `Qelvo\Core\Assets`, on the frontend |
| `src/styles/editor.scss` | `build/styles/editor.css` | `Qelvo\Core\Setup`, with `add_editor_style()` |

[`webpack.config.js`](../webpack.config.js) adds the two style entries to the
default `@wordpress/scripts` config, and removes the empty `.js` files webpack
would otherwise emit for them. The default config also looks for a
`src/index.js` entry; the theme has none, so the build prints
`No entry file discovered in the "src" directory.` and carries on. Add that
file if the theme ever needs a script.

## PHP structure

[`functions.php`](../functions.php) loads [`inc/autoload.php`](../inc/autoload.php),
which registers an autoloader for the `Qelvo` namespace, and calls each
class's `register()` method, which adds its hooks:

| Class | File | Purpose |
| --- | --- | --- |
| `Qelvo\Core\Setup` | [`inc/core/class-setup.php`](../inc/core/class-setup.php) | Translations, theme supports (feed links, post thumbnails, custom logo, HTML5 markup), the `primary` and `footer` menu locations, and the editor stylesheet. |
| `Qelvo\Core\Assets` | [`inc/core/class-assets.php`](../inc/core/class-assets.php) | Enqueues the compiled global stylesheet, `build/styles/main.css`. |

The autoloader maps the namespace after `Qelvo\` to a folder under `inc/` and
the class name to a `class-*.php` file, in lower case with underscores turned
into hyphens: `Qelvo\Some_Dir\Some_Class` → `inc/some-dir/class-some-class.php`.
A new class in the right place needs no `require`; add its `register()` call
to `functions.php` if it hooks into WordPress.

## PHP libraries

The theme itself needs nothing from `vendor/`, so it runs without
`composer install`. To use a library, add it with Composer:

```sh
composer require vendor/package
```

`inc/autoload.php` loads `vendor/autoload.php` whenever it exists, so the
library's classes are available in the theme without a `require`. Once
`require` in `composer.json` lists a library, the theme needs `vendor/` on
every server ([Deploy](deploy.md) has the command). Locally, `vendor/` also
holds the development tools, and their autoloaders load too.

WordPress has no dependency isolation: if a plugin bundles another version of
the same library, whichever loads first wins. For a library that plugins
commonly bundle, prefix its namespace with a tool such as
[Strauss](https://github.com/BrianHenryIE/strauss).
