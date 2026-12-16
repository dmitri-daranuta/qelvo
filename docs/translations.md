# Translations

Strings use the `qelvo` text domain. The theme loads PHP translations from
`languages/`. The Composer scripts use WP-CLI's i18n command, which needs
PHP's `mbstring` extension:

```sh
composer make-pot      # update languages/qelvo.pot
composer make-mo       # compile languages/<locale>.po into .mo files
```

`make-pot` collects strings from PHP files, the pattern headers and
`theme.json` (such as the template part titles). Templates and parts are
`.html` files, which cannot hold translatable strings, so their text lives in
patterns ([Text in templates](theme.md#text-in-templates)).

Translate `qelvo.pot` into `languages/<locale>.po` (for example `de_DE.po`),
then run `make-mo`. Commit the `.pot`, `.po` and `.mo` files.

The theme ships no JavaScript, so it has no JSON translation files. Strings
in custom blocks belong to the plugin that registers them.
