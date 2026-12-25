<?php
/**
 * Title: Story Lines
 * Slug: gunnr/hidden-story-lines
 * Inserter: no
 * Description: The stories of the current query as a ruled list with dates and small pictures.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:query {"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"gunnr-ruled","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<!-- wp:group {"className":"gunnr-line","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-line"><!-- wp:post-date /-->

<!-- wp:group {"className":"gunnr-card-text","style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-card-text"><!-- wp:post-terms {"term":"category","className":"is-style-kicker"} /-->

<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"xl"} /-->

<!-- wp:post-excerpt {"excerptLength":40,"showMoreOnNewLine":false} /-->

<!-- wp:post-author-name {"isLink":true} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'Nothing here yet. Try another section, or search for a word from the story.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
