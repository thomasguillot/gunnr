<?php
/**
 * Title: Long Read
 * Slug: gunnr/hidden-single-long-read
 * Inserter: no
 * Description: A long read: the picture fills the screen with the headline on a block of color across it, and the text opens with a drop cap.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"full","className":"gunnr-opener","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-opener"><!-- wp:post-featured-image {"align":"full","style":{"color":{"duotone":"unset"}},"className":"gunnr-opener-picture"} /-->

<!-- wp:group {"align":"wide","className":"gunnr-opener-title","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide gunnr-opener-title"><!-- wp:post-terms {"term":"category","className":"is-style-label"} /-->

<!-- wp:group {"className":"gunnr-highlight","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-highlight"><!-- wp:post-title {"level":1,"className":"is-style-highlight"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-long-intro","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-long-intro" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:post-excerpt {"excerptLength":100,"className":"is-style-lead"} /-->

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
<!-- /wp:group -->

<!-- wp:post-content {"align":"full","layout":{"type":"constrained"},"className":"gunnr-story gunnr-long-story"} /-->

<!-- wp:pattern {"slug":"gunnr/hidden-story-end"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
