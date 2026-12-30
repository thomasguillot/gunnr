<?php
/**
 * Title: Footer, Simple
 * Slug: gunnr/footer-simple
 * Categories: footer
 * Keywords: footer, simple, small
 * Block Types: core/template-part/footer
 * Viewport width: 1280
 * Description: The site title, the menu and the credit, on one line when they fit.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"gunnr-footer-simple","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-footer-simple" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:group {"align":"wide","className":"gunnr-small-print","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-small-print"><!-- wp:site-title {"level":0} /-->

<!-- wp:page-list {"className":"gunnr-pages"} /-->

<!-- wp:paragraph {"className":"is-style-small"} -->
<p class="is-style-small">
<?php
printf(
	/* translators: %s: WordPress link. */
	esc_html__( 'Built with %s', 'gunnr' ),
	'<a href="' . esc_url( __( 'https://wordpress.org', 'gunnr' ) ) . '" rel="nofollow">WordPress</a>'
);
?>
</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
