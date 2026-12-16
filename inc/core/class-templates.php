<?php
/**
 * Behaviour the block templates cannot express in markup.
 *
 * @package Qelvo
 */

namespace Qelvo\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Keeps one <h1> per view and the page links of paginated posts.
 *
 * Every view prints its own <h1> inside <main>: the post title, the archive or
 * search title, or the posts page title. The one view without a title of its
 * own, the front page when it lists the latest posts, gets the site title as
 * its <h1> instead.
 */
final class Templates {

	/**
	 * Block bindings source for the posts page title in templates/index.html.
	 */
	const POSTS_PAGE_TITLE = 'qelvo/posts-page-title';

	/**
	 * Class on the header's Site Title block, the one that may become the <h1>.
	 */
	const SITE_TITLE_CLASS = 'qelvo-header__title';

	/**
	 * Hook the filters into WordPress.
	 */
	public static function register() {
		add_action( 'init', array( self::class, 'register_bindings' ) );
		add_filter( 'render_block_data', array( self::class, 'set_site_title_level' ) );
		add_filter( 'pre_render_block', array( self::class, 'skip_posts_page_title' ), 10, 2 );
		add_filter( 'render_block_core/post-content', array( self::class, 'append_page_links' ) );
	}

	/**
	 * Register the block bindings source for the posts page title.
	 */
	public static function register_bindings() {
		register_block_bindings_source(
			self::POSTS_PAGE_TITLE,
			array(
				'label'              => __( 'Posts page title', 'qelvo' ),
				'get_value_callback' => array( self::class, 'get_posts_page_title' ),
			)
		);
	}

	/**
	 * Whether the current view is the posts page set in Settings → Reading.
	 *
	 * @return bool
	 */
	public static function is_posts_page() {
		return is_home() && ! is_front_page();
	}

	/**
	 * Title of the posts page, for the bound heading in templates/index.html.
	 *
	 * @return string Escaped title, or an empty string on any other view.
	 */
	public static function get_posts_page_title() {
		return self::is_posts_page() ? esc_html( single_post_title( '', false ) ) : '';
	}

	/**
	 * Make the header's site title the <h1> on the front page that lists posts.
	 *
	 * @param array $parsed_block Block being rendered.
	 * @return array
	 */
	public static function set_site_title_level( $parsed_block ) {
		if (
			'core/site-title' === ( $parsed_block['blockName'] ?? '' ) &&
			in_array( self::SITE_TITLE_CLASS, explode( ' ', $parsed_block['attrs']['className'] ?? '' ), true ) &&
			is_front_page() &&
			is_home()
		) {
			$parsed_block['attrs']['level'] = 1;
		}

		return $parsed_block;
	}

	/**
	 * Print nothing for the posts page heading on every other view.
	 *
	 * @param string|null $pre_render   Markup to use instead of rendering, or null.
	 * @param array       $parsed_block Block being rendered.
	 * @return string|null
	 */
	public static function skip_posts_page_title( $pre_render, $parsed_block ) {
		$source = $parsed_block['attrs']['metadata']['bindings']['content']['source'] ?? '';

		if ( null === $pre_render && self::POSTS_PAGE_TITLE === $source && ! self::is_posts_page() ) {
			return '';
		}

		return $pre_render;
	}

	/**
	 * Add the page links of a post split with the Page Break block.
	 *
	 * The Post Content block prints only the current page of such a post.
	 *
	 * @param string $block_content Rendered Post Content block.
	 * @return string
	 */
	public static function append_page_links( $block_content ) {
		return $block_content . wp_link_pages( array( 'echo' => false ) );
	}
}
