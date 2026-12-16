<?php
/**
 * Title: Page not found
 * Slug: qelvo/hidden-404
 * Inserter: no
 * Description: Heading, message and search form, used by templates/404.html.
 *
 * @package Qelvo
 */

?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Page not found', 'qelvo' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The page you are looking for does not exist. Try a search instead.', 'qelvo' ); ?></p>
<!-- /wp:paragraph -->

<?php
$qelvo_search = array(
	'label'      => __( 'Search', 'qelvo' ),
	'buttonText' => __( 'Search', 'qelvo' ),
);
?>
<!-- wp:search <?php echo serialize_block_attributes( $qelvo_search ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core encodes block attributes as JSON for a block comment. ?> /-->
