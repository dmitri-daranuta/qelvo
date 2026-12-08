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
