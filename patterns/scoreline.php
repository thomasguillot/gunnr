<?php
/**
 * Title: Scoreline
 * Slug: gunnr/scoreline
 * Categories: gunnr-match-day, banner, header
 * Keywords: score, result, match, versus, final, header
 * Viewport width: 1280
 * Description: Two sides, a big score and the status, on the pitch color. Works for any contest with two sides, a vote or a debate included.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-pitch gunnr-marked","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-pitch gunnr-marked" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"0.5rem 1rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label"><?php esc_html_e( 'Final score', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-small"} -->
<p class="is-style-small"><?php esc_html_e( 'Seaboard League, matchday 17', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"gunnr-scoreline","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide gunnr-scoreline"><!-- wp:group {"className":"gunnr-side","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-side"><!-- wp:heading {"fontSize":"xxxl"} -->
<h2 class="wp-block-heading has-xxxl-font-size"><?php esc_html_e( 'Port Ellery', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gunnr-scorers"} -->
<p class="gunnr-scorers"><?php esc_html_e( 'Brandvold 12, 88. Venn 54.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-number gunnr-score"} -->
<p class="is-style-number gunnr-score">3<span aria-hidden="true">–</span>2</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"gunnr-side","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-side"><!-- wp:heading {"fontSize":"xxxl"} -->
<h2 class="wp-block-heading has-xxxl-font-size"><?php esc_html_e( 'Fort Adeline', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gunnr-scorers"} -->
<p class="gunnr-scorers"><?php esc_html_e( 'Ruiz-Hale 31. Okonski 76.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"align":"wide","className":"is-style-small"} -->
<p class="alignwide is-style-small"><?php esc_html_e( 'Lantern Yard, Port Ellery. Attendance 18,204.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
