<?php
/**
 * Theme bootstrap.
 *
 * @package Qelvo
 */

namespace Qelvo;

defined( 'ABSPATH' ) || exit;

require __DIR__ . '/inc/autoload.php';

Core\Setup::register();
Core\Assets::register();
Blocks\Registration::register();
Blocks\Exclusions::register();
