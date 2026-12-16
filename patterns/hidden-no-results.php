<?php
/**
 * Title: No results
 * Slug: qelvo/hidden-no-results
 * Inserter: no
 * Description: Message and search form for a listing with no posts, used by templates/index.html.
 *
 * @package Qelvo
 */

?>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing found. Try a search with different words.', 'qelvo' ); ?></p>
<!-- /wp:paragraph -->

<?php
$qelvo_search = array(
	'label'      => __( 'Search', 'qelvo' ),
	'buttonText' => __( 'Search', 'qelvo' ),
);
?>
<!-- wp:search <?php echo serialize_block_attributes( $qelvo_search ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core encodes block attributes as JSON for a block comment. ?> /-->
