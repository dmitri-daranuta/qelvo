<?php
/**
 * Theme setup.
 *
 * @package Qelvo
 */

namespace Qelvo\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Loads translations and registers the theme supports a block theme still needs.
 *
 * Block themes get title-tag, post-thumbnails, responsive-embeds, html5,
 * automatic-feed-links and editor-styles from core. Menus are Navigation
 * blocks, so there are no menu locations.
 */
final class Setup {

	/**
	 * Hook the setup into WordPress.
	 */
	public static function register() {
		add_action( 'after_setup_theme', array( self::class, 'setup' ) );
	}

	/**
	 * Load translations, opt in to core block styles and add the editor styles.
	 */
	public static function setup() {
		load_theme_textdomain( 'qelvo', get_template_directory() . '/languages' );

		add_theme_support( 'wp-block-styles' );

		// Load the compiled global base styles into the block editor canvas.
		add_editor_style( 'build/styles/editor.css' );
	}
}
