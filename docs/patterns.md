# Patterns and blocks

## Patterns

Find Intro with action under Patterns in the inserter. WordPress discovers
the pattern file, [`patterns/intro-with-action.php`](../patterns/intro-with-action.php).
It composes the core Group, Heading, Paragraph, and Buttons blocks so editors
can change the copy and link with the usual block controls. A new pattern is
a new file in `patterns/`.

Patterns belong to the theme because they are layout: inserting one copies
plain block markup into the post, so the content stays when the site changes
theme. Build patterns from core blocks only, so the theme works on its own.

## Custom blocks

The theme ships no blocks of its own. A block saves content into posts, so it
belongs in a plugin: content made with a theme's block stops rendering as
soon as the site changes theme.

[Qelvo Blocks](https://github.com/dmitri-daranuta/qelvo-blocks) is the
companion starter plugin for custom blocks. It keeps each block in its own
folder, styles its blocks with this theme's presets when they exist, and works
with any other theme too. Neither needs the other.

## Hide blocks

Qelvo Blocks also hides blocks and block variations from the inserter. To
hide blocks that this theme does not style, add them from the theme through
the plugin's `qelvo_blocks_exclusions` filter, for example in `functions.php`:

```php
add_filter(
	'qelvo_blocks_exclusions',
	static function ( array $config ) {
		$config['blocks'][] = 'core/pullquote';
		return $config;
	}
);
```

Without the plugin the filter never runs, and the theme still works.

## Coming from an earlier Qelvo release

Earlier releases shipped Callout and Disclosure Group in the theme, and hid
blocks listed in `config/blocks.php`. Qelvo Blocks registers the same blocks
under the same names, so saved content keeps rendering. On a site that uses
them:

1. Install and activate Qelvo Blocks (or your plugin made from it) first.
   Until then a Callout renders nothing, and Disclosure Group shows its
   Details without the expand and collapse button.
2. Move the lists from the theme's `config/blocks.php` to the plugin's
   `config/blocks.php`.
3. Then update the theme.
