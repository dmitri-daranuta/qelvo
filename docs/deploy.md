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
