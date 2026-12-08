<?php
/**
 * Class loading for the theme and its Composer libraries.
 *
 * @package Qelvo
 */

namespace Qelvo;

defined( 'ABSPATH' ) || exit;

/*
 * Map Qelvo\Blocks\Registration → inc/blocks/class-registration.php.
 * Underscores become hyphens in folder and file names, so
 * Qelvo\Some_Dir\Some_Class → inc/some-dir/class-some-class.php.
 */
spl_autoload_register(
	static function ( $class_name ) {
		if ( 0 !== strpos( $class_name, __NAMESPACE__ . '\\' ) ) {
			return;
		}

		$parts = explode( '\\', substr( $class_name, strlen( __NAMESPACE__ ) + 1 ) );
		$name  = array_pop( $parts );
		$dir   = $parts ? strtolower( str_replace( '_', '-', implode( '/', $parts ) ) ) . '/' : '';
		$file  = __DIR__ . '/' . $dir . 'class-' . strtolower( str_replace( '_', '-', $name ) ) . '.php';

		if ( is_readable( $file ) ) {
			require $file;
		}
	}
);

/*
 * Load the libraries added with `composer require`, when vendor/ exists.
 * The theme itself needs nothing from vendor/, so it runs without it.
 */
if ( is_readable( dirname( __DIR__ ) . '/vendor/autoload.php' ) ) {
	require_once dirname( __DIR__ ) . '/vendor/autoload.php';
}
