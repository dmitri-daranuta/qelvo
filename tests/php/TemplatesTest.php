<?php
/**
 * Tests for Qelvo\Core\Templates.
 *
 * @package Qelvo
 */

namespace Qelvo\Tests;

use Brain\Monkey\Functions;
use Qelvo\Core\Templates;

/**
 * Checks the heading rules and page links the block templates rely on.
 */
final class TemplatesTest extends TestCase {

	/**
	 * Set what the main query is.
	 *
	 * @param bool $is_home        Whether the view lists posts.
	 * @param bool $is_front_page  Whether the view is the front page.
	 */
	private function view( bool $is_home, bool $is_front_page ): void {
		Functions\when( 'is_home' )->justReturn( $is_home );
		Functions\when( 'is_front_page' )->justReturn( $is_front_page );
	}

	/**
	 * A parsed Site Title block.
	 *
	 * @param string $class_name Value of the className attribute.
	 */
	private function site_title( string $class_name ): array {
		return array(
			'blockName' => 'core/site-title',
			'attrs'     => array(
				'level'     => 0,
				'className' => $class_name,
			),
		);
	}

	/**
	 * A parsed heading bound to the posts page title.
	 */
	private function posts_page_heading(): array {
		return array(
			'blockName' => 'core/heading',
			'attrs'     => array(
				'level'    => 1,
				'metadata' => array(
					'bindings' => array(
						'content' => array( 'source' => Templates::POSTS_PAGE_TITLE ),
					),
				),
			),
		);
	}

	public function test_the_header_site_title_is_the_h1_on_the_front_page_listing_posts(): void {
		$this->view( true, true );

		$block = Templates::set_site_title_level( $this->site_title( 'is-style-x qelvo-header__title' ) );

		$this->assertSame( 1, $block['attrs']['level'] );
	}

	public function test_the_site_title_stays_a_paragraph_on_other_views(): void {
		$this->view( true, false );

		$block = Templates::set_site_title_level( $this->site_title( 'qelvo-header__title' ) );

		$this->assertSame( 0, $block['attrs']['level'] );
	}

	public function test_other_site_titles_are_left_alone(): void {
		$this->view( true, true );

		$block = Templates::set_site_title_level( $this->site_title( 'qelvo-footer__title' ) );

		$this->assertSame( 0, $block['attrs']['level'] );
	}

	public function test_the_posts_page_heading_shows_the_escaped_page_title(): void {
		$this->view( true, false );
		Functions\when( 'single_post_title' )->justReturn( 'News & <notes>' );
		Functions\when( 'esc_html' )->alias( 'htmlspecialchars' );

		$this->assertSame( 'News &amp; &lt;notes&gt;', Templates::get_posts_page_title() );
		$this->assertNull( Templates::skip_posts_page_title( null, $this->posts_page_heading() ) );
	}

	public function test_the_posts_page_heading_prints_nothing_on_other_views(): void {
		$this->view( true, true );

		$this->assertSame( '', Templates::get_posts_page_title() );
		$this->assertSame( '', Templates::skip_posts_page_title( null, $this->posts_page_heading() ) );
	}

	public function test_other_blocks_render_as_usual(): void {
		$this->view( false, false );
		$paragraph = array(
			'blockName' => 'core/paragraph',
			'attrs'     => array(),
		);

		$this->assertNull( Templates::skip_posts_page_title( null, $paragraph ) );
		$this->assertSame( '<p>x</p>', Templates::skip_posts_page_title( '<p>x</p>', $this->posts_page_heading() ) );
	}

	public function test_page_links_follow_the_post_content(): void {
		Functions\expect( 'wp_link_pages' )
			->once()
			->with( array( 'echo' => false ) )
			->andReturn( '<p class="post-nav-links">1 2</p>' );

		$this->assertSame(
			'<div>Page one</div><p class="post-nav-links">1 2</p>',
			Templates::append_page_links( '<div>Page one</div>' )
		);
	}
}
