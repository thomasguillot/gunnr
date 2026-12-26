<?php
/**
 * Title: Footer
 * Slug: gunnr/footer
 * Categories: footer
 * Keywords: footer, sections, about, small print
 * Block Types: core/template-part/footer
 * Viewport width: 1280
 * Description: The site title at poster size over three columns: about, the most used sections and the latest stories. Small print below.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-ink gunnr-footer","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-ink gunnr-footer" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"46%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:46%"><!-- wp:site-title {"level":0,"className":"gunnr-footer-title"} /-->

<!-- wp:site-tagline {"className":"gunnr-footer-line"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"20%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:20%"><!-- wp:heading {"className":"gunnr-footer-head"} -->
<h2 class="wp-block-heading gunnr-footer-head"><?php esc_html_e( 'Sections', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:terms-query {"termQuery":{"perPage":8,"taxonomy":"category","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":false,"inherit":false}} -->
<div class="wp-block-terms-query"><!-- wp:term-template {"className":"gunnr-sections"} -->
<!-- wp:term-name {"isLink":true} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"34%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:34%"><!-- wp:heading {"className":"gunnr-footer-head"} -->
<h2 class="wp-block-heading gunnr-footer-head"><?php esc_html_e( 'Latest', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:latest-posts {"postsToShow":4} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"gunnr-small-print","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-small-print"><!-- wp:page-list {"className":"gunnr-pages"} /-->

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
