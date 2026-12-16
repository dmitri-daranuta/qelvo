<?php
/**
 * Title: Footer
 * Slug: qelvo/footer
 * Inserter: no
 * Description: Copyright line, used by parts/footer.html.
 *
 * The year and site name are read when the page renders. A footer saved from
 * the Site Editor keeps the text it had when it was saved.
 *
 * @package Qelvo
 */

?>
<!-- wp:group {"align":"full","className":"qelvo-footer","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull qelvo-footer" style="margin-top:var(--wp--preset--spacing--60)">
	<!-- wp:group {"className":"qelvo-footer__inner","fontSize":"small","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group qelvo-footer__inner has-small-font-size">
		<!-- wp:paragraph -->
		<?php
		$qelvo_copyright = sprintf(
			/* translators: 1: current year, 2: site name. */
			__( '© %1$s %2$s', 'qelvo' ),
			wp_date( 'Y' ),
			get_bloginfo( 'name' )
		);
		?>
		<p><?php echo esc_html( $qelvo_copyright ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
