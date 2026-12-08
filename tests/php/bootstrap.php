<?php
/**
 * PHPUnit bootstrap: loads the theme's classes without WordPress.
 *
 * Tests replace the WordPress functions a class calls with Brain Monkey
 * (see TestCase), so no database or WordPress install is needed.
 *
 * @package Qelvo
 */

define( 'ABSPATH', __DIR__ . '/' );

require dirname( __DIR__, 2 ) . '/inc/autoload.php';
