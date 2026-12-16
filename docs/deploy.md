# Deploy

`build/` and `vendor/` are not in Git, so the server needs them built.

Run `npm ci && npm run build` in your deployment pipeline, or commit `build/`
in the project repository if the server has no build step. Deploy `build/`
with the theme and leave `node_modules/` out.

If `require` in `composer.json` lists a library (see
[PHP libraries](architecture.md#php-libraries)), also run:

```sh
composer install --no-dev --optimize-autoloader
```

`--no-dev` leaves the development tools out. Without libraries the theme
needs no `vendor/` folder.

When a site used the Callout or Disclosure Group blocks from an earlier Qelvo
release, deploy and activate the plugin that now registers them before this
theme; see [Coming from an earlier Qelvo release](patterns.md#coming-from-an-earlier-qelvo-release).

## Templates saved in the database

A template or part saved in the Site Editor is stored in the database and
replaces the theme's file on that site ([Changes made in the Site Editor](theme.md#changes-made-in-the-site-editor)).
After a deploy, list those copies to see which changed files the site does
not show:

```sh
wp post list --post_type=wp_template,wp_template_part --fields=ID,post_name,post_type,post_modified
```

An empty list means the site uses the theme's files. To go back to a file,
open the template or part in the Site Editor and choose Reset. The
`templates.spec.cjs` browser test fails when the test site has such a copy.

## Coming from the classic theme

Earlier Qelvo releases were a classic theme; the menus and the logo need
setting up again after the update. See [From the classic theme](patterns.md#from-the-classic-theme).
