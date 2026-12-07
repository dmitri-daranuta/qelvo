<?php
/**
 * Blocks and block variations hidden from the editor.
 *
 * Hidden blocks disappear from the inserter and from the "Transform to"
 * menu. Content that already uses them keeps rendering on the site and stays
 * editable in Gutenberg, so hiding a block never breaks saved posts.
 * Hidden variations are removed from the block, so they leave the inserter
 * too; a block saved from one keeps working as the plain block.
 *
 * Find a block's name in its block.json or with
 * `wp.blocks.getBlockTypes()` in the editor's browser console, and a
 * block's variations with `wp.blocks.getBlockVariations( 'core/embed' )`.
 *
 * The values below are examples: change them for each project.
 *
 * @package Qelvo
 */

defined( 'ABSPATH' ) || exit;

return array(
	// Block names, for example 'core/verse'.
	'blocks'     => array(
		'core/freeform',
		'core/verse',
	),

	// Variation names, keyed by the block that registers them.
	'variations' => array(
		'core/embed' => array( 'animoto', 'tumblr' ),
	),
);
