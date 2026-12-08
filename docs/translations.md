# Translations

Strings use the `qelvo` text domain. The theme loads PHP translations and the
blocks' JavaScript translations from `languages/`. The Composer scripts use
WP-CLI's i18n command, which needs PHP's `mbstring` extension:

```sh
npm run build          # make-pot reads strings from the compiled JavaScript
composer make-pot      # update languages/qelvo.pot
composer make-mo       # compile languages/<locale>.po into .mo files
composer make-json     # create the JSON files the block scripts load
```

Translate `qelvo.pot` into `languages/<locale>.po` (for example `de_DE.po`),
then run `make-mo` and `make-json`. Commit the `.pot`, `.po`, `.mo` and
`.json` files.

Frontend scripts get their translated text from PHP instead of loading
`@wordpress/i18n`; see [Frontend JavaScript](blocks.md#frontend-javascript).
