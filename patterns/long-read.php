<?php
/**
 * Title: Long Read Band
 * Slug: gunnr/long-read
 * Categories: gunnr, query, posts, banner
 * Keywords: feature, long read, essay, band, full width
 * Viewport width: 1280
 * Description: A long read across the whole page in the main color of the style, with a poster headline under a wide picture.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

$gunnr_feature       = gunnr_front_section( array( 'long-reads', 'features', 'essays', 'stories', 'interviews' ), 0 );
$gunnr_feature_place = $gunnr_feature['place'];
$gunnr_feature_tax   = $gunnr_feature['tax'];

?>
<!-- wp:group {"align":"full","className":"is-style-section-color gunnr-textured gunnr-filled","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-color gunnr-textured gunnr-filled" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:query {"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false,"gunnr":<?php echo $gunnr_feature_place; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"taxQuery":<?php echo $gunnr_feature_tax; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"gunnr-band","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-band"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"21/9","className":"gunnr-band-picture"} /-->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"62%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:post-terms {"term":"category","className":"is-style-label"} /-->

<!-- wp:post-title {"level":2,"isLink":true,"className":"is-style-poster"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"38%","className":"gunnr-end","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column gunnr-end" style="flex-basis:38%"><!-- wp:post-excerpt {"excerptLength":40,"showMoreOnNewLine":false,"className":"is-style-lead"} /-->

<!-- wp:group {"className":"gunnr-byline","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group gunnr-byline"><!-- wp:avatar {"size":40} /-->

<!-- wp:group {"className":"gunnr-meta","style":{"spacing":{"blockGap":"0 0.75rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group gunnr-meta"><!-- wp:group {"style":{"spacing":{"blockGap":"0 0.3rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"gunnr-by"} -->
<p class="gunnr-by"><?php esc_html_e( 'By', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-author-name {"isLink":true} /--></div>
<!-- /wp:group -->

<!-- wp:post-date /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0 0.3rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:post-time-to-read {"displayAsRange":false} /-->

<!-- wp:paragraph {"className":"gunnr-by"} -->
<p class="gunnr-by"><?php esc_html_e( 'to read', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
