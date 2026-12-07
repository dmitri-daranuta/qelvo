<?php
/**
 * Hide blocks and block variations listed in config/blocks.php.
 *
 * @package Qelvo
 */

namespace Qelvo\Blocks;

defined( 'ABSPATH' ) || exit;

/**
 * Loads the editor script that hides the configured blocks and variations.
 */
final class Exclusions {

	/**
	 * Script handle.
	 */
	const HANDLE = 'qelvo-block-exclusions';

	/**
	 * Hook the editor script into WordPress.
	 *
	 * Priority 1 queues the script before the block scripts WordPress adds at
	 * the default priority, so its filter is in place before they register.
	 */
	public static function register() {
		add_action( 'enqueue_block_editor_assets', array( self::class, 'enqueue' ), 1 );
	}

	/**
	 * Read the configured exclusions.
	 *
	 * @return array{blocks: string[], variations: array<string, string[]>}
	 */
	public static function get_config() {
		$config = require get_template_directory() . '/config/blocks.php';

		$blocks     = array_values( array_filter( (array) ( $config['blocks'] ?? array() ), 'is_string' ) );
		$variations = array();

		foreach ( (array) ( $config['variations'] ?? array() ) as $block => $names ) {
			$names = array_values( array_filter( (array) $names, 'is_string' ) );

			if ( is_string( $block ) && $names ) {
				$variations[ $block ] = $names;
			}
		}

		return array(
			'blocks'     => $blocks,
			'variations' => $variations,
		);
	}

	/**
	 * Enqueue build/editor/exclusions.js with the configuration it reads.
	 *
	 * Nothing is enqueued when the configuration is empty or before the
	 * first `npm run build`.
	 */
	public static function enqueue() {
		$config     = self::get_config();
		$asset_file = get_template_directory() . '/build/editor/exclusions.asset.php';

		if ( ( ! $config['blocks'] && ! $config['variations'] ) || ! is_readable( $asset_file ) ) {
			return;
		}

		$asset = require $asset_file;

		wp_enqueue_script(
			self::HANDLE,
			get_template_directory_uri() . '/build/editor/exclusions.js',
			$asset['dependencies'] ?? array(),
			$asset['version'] ?? wp_get_theme()->get( 'Version' ),
			false
		);

		// An empty variations array would encode as [], not {}.
		wp_add_inline_script(
			self::HANDLE,
			'window.qelvoBlockExclusions = ' . wp_json_encode(
				array(
					'blocks'     => $config['blocks'],
					'variations' => (object) $config['variations'],
				)
			) . ';',
			'before'
		);
	}
}
