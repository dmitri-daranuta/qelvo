<?php
/**
 * Title: Header
 * Slug: qelvo/header
 * Inserter: no
 * Description: Site title and the primary navigation, used by parts/header.html.
 *
 * The site title prints a <p>; Qelvo\Core\Templates makes it the page's <h1>
 * on the front page when it lists the latest posts. The Navigation block has
 * no menu of its own, so it shows the site's navigation menu: the most recent
 * one, or a list of pages when there is none.
 *
 * @package Qelvo
 */

?>
<!-- wp:group {"align":"full","className":"qelvo-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull qelvo-header">
	<!-- wp:group {"className":"qelvo-header__inner","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group qelvo-header__inner">
		<!-- wp:site-title {"level":0,"className":"qelvo-header__title"} /-->

		<!-- wp:navigation <?php echo serialize_block_attributes( array( 'ariaLabel' => __( 'Primary menu', 'qelvo' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core encodes block attributes as JSON for a block comment. ?> /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
