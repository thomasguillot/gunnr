<?php
/**
 * Title: Key Figures
 * Slug: gunnr/key-figures
 * Categories: gunnr-story-parts, text
 * Keywords: numbers, figures, statistics, data, facts
 * Viewport width: 1280
 * Description: Three large numbers, each with a line that says what it counts. Replace the zeros and the text in brackets.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"wide","className":"gunnr-keys","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group alignwide gunnr-keys"><!-- wp:group {"className":"gunnr-key","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-key"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure">00</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'years since [the last time]', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-key","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-key"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure"><?php esc_html_e( '$0.00', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'for [one of them], the same as [another]', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-key","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-key"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure">000</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( '[people], and room for [more]', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
