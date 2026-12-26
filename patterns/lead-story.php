<?php
/**
 * Title: Lead Story with Top Five
 * Slug: gunnr/lead-story
 * Categories: gunnr, query, posts
 * Keywords: hero, lead, front page, top stories, ranked, magazine
 * Viewport width: 1280
 * Description: The lead story with its headline on a block of color across the picture, beside a ranked list of five stories.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

$gunnr_lead    = gunnr_front_lead();
$gunnr_sticky  = $gunnr_lead['sticky'];
$gunnr_exclude = $gunnr_lead['exclude'];

?>
<!-- wp:group {"align":"full","className":"gunnr-lead-band gunnr-filled","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"bottom":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-lead-band gunnr-filled" style="margin-top:0;margin-bottom:0;padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:columns {"align":"wide","className":"gunnr-lead-row","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide gunnr-lead-row"><!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:query {"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":<?php echo $gunnr_sticky; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"inherit":false,"gunnr":"lead"},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"className":"gunnr-lead","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-lead"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/10","className":"gunnr-lead-picture"} /-->

<!-- wp:group {"className":"gunnr-highlight","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-highlight"><!-- wp:post-title {"level":2,"isLink":true,"className":"is-style-highlight"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-lead-text","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-lead-text"><!-- wp:post-excerpt {"excerptLength":34,"showMoreOnNewLine":false,"className":"is-style-lead"} /-->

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
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:group {"className":"gunnr-rail gunnr-filled","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-rail gunnr-filled"><!-- wp:heading {"className":"is-style-label"} -->
<h2 class="wp-block-heading is-style-label"><?php esc_html_e( 'Top stories', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":<?php echo $gunnr_exclude; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"sticky":"ignore","inherit":false,"gunnr":"top"},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"gunnr-numbered","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<!-- wp:group {"className":"gunnr-ranked","style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-ranked"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"gunnr-ranked-picture"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"xl"} /-->

<!-- wp:post-date /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
