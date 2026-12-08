<?php
/**
 * Tests for Qelvo\Blocks\Exclusions.
 *
 * @package Qelvo
 */

namespace Qelvo\Tests;

use Brain\Monkey\Functions;
use Qelvo\Blocks\Exclusions;

/**
 * Checks how the configured exclusions are read.
 */
final class ExclusionsTest extends TestCase {

	public function test_get_config_keeps_only_valid_names(): void {
		Functions\when( 'get_template_directory' )->justReturn( __DIR__ . '/fixtures' );

		$this->assertSame(
			array(
				'blocks'     => array( 'core/verse', 'core/freeform' ),
				'variations' => array(
					'core/embed'   => array( 'animoto', 'tumblr' ),
					'core/heading' => array( 'h1' ),
				),
			),
			Exclusions::get_config()
		);
	}
}
