<?php
/**
 * Title: Review
 * Slug: gunnr/review
 * Categories: gunnr-story-parts, text
 * Keywords: review, rating, score, stars, verdict, film, book, restaurant, album
 * Viewport width: 720
 * Description: A verdict with a score, the case for and against, and the details of the thing reviewed. The texts are samples: replace them with yours.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"className":"gunnr-panel gunnr-review","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-panel gunnr-review"><!-- wp:group {"className":"gunnr-verdict","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-verdict"><!-- wp:paragraph {"className":"is-style-number"} -->
<p class="is-style-number">4 <span class="gunnr-out-of"><?php esc_html_e( 'out of 5', 'gunnr' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"className":"is-style-label"} -->
<h2 class="wp-block-heading is-style-label"><?php esc_html_e( 'The verdict', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'A quiet film that trusts you to keep up. It is at its best when nobody is talking.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"lg"} -->
<h3 class="wp-block-heading has-lg-font-size"><?php echo esc_html_x( 'For', 'heading of the points in favor in a review', 'gunnr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-ruled"} -->
<ul class="wp-block-list is-style-ruled"><!-- wp:list-item -->
<li><?php esc_html_e( 'The light, in every scene', 'gunnr' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Two leads who listen to each other', 'gunnr' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'An ending that does not explain itself', 'gunnr' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":3,"fontSize":"lg"} -->
<h3 class="wp-block-heading has-lg-font-size"><?php echo esc_html_x( 'Against', 'heading of the points against in a review', 'gunnr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-ruled"} -->
<ul class="wp-block-list is-style-ruled"><!-- wp:list-item -->
<li><?php esc_html_e( 'A slow first half hour', 'gunnr' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'One storm too many', 'gunnr' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-facts"} -->
<figure class="wp-block-table is-style-facts"><table><tbody><tr><td><?php esc_html_e( 'Director', 'gunnr' ); ?></td><td><?php esc_html_e( 'Name of the director', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'Length', 'gunnr' ); ?></td><td><?php esc_html_e( '104 minutes', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'In theaters', 'gunnr' ); ?></td><td><?php esc_html_e( 'Friday', 'gunnr' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->
