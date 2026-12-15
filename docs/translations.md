# Translations

Strings use the `qelvo` text domain. The theme loads PHP translations from
`languages/`. The Composer scripts use WP-CLI's i18n command, which needs
PHP's `mbstring` extension:

```sh
composer make-pot      # update languages/qelvo.pot
composer make-mo       # compile languages/<locale>.po into .mo files
```

Translate `qelvo.pot` into `languages/<locale>.po` (for example `de_DE.po`),
then run `make-mo`. Commit the `.pot`, `.po` and `.mo` files.

The theme ships no JavaScript, so it has no JSON translation files. Strings
in custom blocks belong to the plugin that registers them.
