<?php
/**
 * Tests for Qelvo\Core\Assets.
 *
 * @package Qelvo
 */

namespace Qelvo\Tests;

use Brain\Monkey\Functions;
use Qelvo\Core\Assets;

/**
 * Checks how the global stylesheet is enqueued.
 */
final class AssetsTest extends TestCase {

	public function test_enqueues_the_built_stylesheet_with_its_version(): void {
		Functions\when( 'get_template_directory' )->justReturn( __DIR__ . '/fixtures' );
		Functions\when( 'get_template_directory_uri' )->justReturn( 'https://example.test/wp-content/themes/qelvo' );

		Functions\expect( 'wp_enqueue_style' )
			->once()
			->with( 'qelvo', 'https://example.test/wp-content/themes/qelvo/build/styles/main.css', array(), 'test-version' );
		Functions\expect( 'wp_style_add_data' )
			->once()
			->with( 'qelvo', 'rtl', 'replace' );

		Assets::enqueue_styles();
	}

	public function test_enqueues_nothing_before_the_first_build(): void {
		Functions\when( 'get_template_directory' )->justReturn( __DIR__ . '/fixtures/no-build' );

		Functions\expect( 'wp_enqueue_style' )->never();
		Functions\expect( 'wp_style_add_data' )->never();

		Assets::enqueue_styles();
	}
}
