<?php
/**
 * Title: Top Five
 * Slug: gunnr/top-five
 * Categories: gunnr, query, posts
 * Keywords: ranked, list, numbers, most read, popular
 * Viewport width: 480
 * Description: Five stories ranked with large numerals.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

$gunnr_lead    = gunnr_front_lead();
$gunnr_sticky  = $gunnr_lead['sticky'];
$gunnr_exclude = $gunnr_lead['exclude'];

?>
<!-- wp:group {"className":"gunnr-rail gunnr-filled","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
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
<!-- /wp:group -->
