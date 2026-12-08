<?php
/**
 * A config/blocks.php with values Exclusions::get_config() must drop.
 *
 * @package Qelvo
 */

return array(
	'blocks'     => array( 'core/verse', 42, null, 'core/freeform' ),
	'variations' => array(
		'core/embed'   => array( 'animoto', false, 'tumblr' ),
		'core/group'   => array(),
		'core/heading' => 'h1',
		7              => array( 'numeric-key' ),
	),
);
