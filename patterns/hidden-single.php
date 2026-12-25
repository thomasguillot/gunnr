<?php
/**
 * Title: Article
 * Slug: gunnr/hidden-single
 * Template Types: single
 * Inserter: no
 * Description: A news article: section, headline, standfirst and byline over a wide picture, then the story, its author, related stories and comments.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"wide","className":"gunnr-article-head","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide gunnr-article-head" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:post-terms {"term":"category","className":"is-style-label"} /-->

<!-- wp:post-title {"level":1,"fontSize":"title"} /-->

<!-- wp:group {"className":"gunnr-standfirst","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-standfirst"><!-- wp:post-excerpt {"excerptLength":100,"className":"is-style-lead"} /-->

<!-- wp:group {"className":"gunnr-credits","style":{"spacing":{"blockGap":"0.875rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group gunnr-credits"><!-- wp:avatar {"size":56} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"0 0.3rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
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
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"align":"wide","style":{"color":{"duotone":"unset"}},"className":"gunnr-article-picture"} /-->

<!-- wp:post-content {"align":"full","layout":{"type":"constrained"},"className":"gunnr-story"} /-->

<!-- wp:pattern {"slug":"gunnr/hidden-story-end"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
