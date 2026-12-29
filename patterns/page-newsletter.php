<?php
/**
 * Title: Newsletter Page
 * Slug: gunnr/page-newsletter
 * Categories: gunnr-pages, call-to-action
 * Keywords: newsletter, email, subscribe, sign up, archive, full page
 * Viewport width: 1280
 * Description: A page for your newsletter: a large promise, the way to sign up, a look inside the last one, what is in it and older ones. The button is a link: put the sign-up form of your newsletter plugin in its place.
 *
 * @package Gunnr
 * @since Gunnr 1.1.0
 */

?>
<!-- wp:group {"align":"full","className":"gunnr-page-part gunnr-opening is-style-section-color gunnr-textured gunnr-sign-up-band","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part gunnr-opening is-style-section-color gunnr-textured gunnr-sign-up-band" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","className":"gunnr-sign-up","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide gunnr-sign-up"><!-- wp:column {"width":"58%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:heading {"level":1,"className":"is-style-poster"} -->
<h1 class="wp-block-heading is-style-poster"><?php esc_html_e( 'One email, every Friday', 'gunnr' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'The week’s best stories, the ones we argued about and what to do this weekend. Leave whenever you like.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Sign up', 'gunnr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"is-style-small"} -->
<p class="is-style-small"><?php esc_html_e( 'Replace this button with the form of your newsletter plugin.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-small"} -->
<p class="is-style-small"><?php esc_html_e( '12,300 people get it. We do not lend out the list.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"42%","className":"gunnr-end"} -->
<div class="wp-block-column gunnr-end" style="flex-basis:42%"><!-- wp:group {"className":"gunnr-email","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-email"><!-- wp:group {"className":"gunnr-email-head","style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-email-head"><!-- wp:group {"style":{"spacing":{"blockGap":"0 0.75rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0,"isLink":false} /-->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'Friday, December 18', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"gunnr-subject"} -->
<p class="gunnr-subject"><?php esc_html_e( 'The roof is late, the soup is not', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-email-body","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-email-body"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Good morning. It rained on the market, the market did not mind, and here is what else happened this week.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-numerals"} -->
<ul class="wp-block-list is-style-numerals"><!-- wp:list-item -->
<li><?php esc_html_e( 'The night boat is back', 'gunnr' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'A shop that sells only string', 'gunnr' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'The last hand-painted sign in town', 'gunnr' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-page-part","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"58%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'What is in it', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"is-style-ruled gunnr-ticks"} -->
<ul class="wp-block-list is-style-ruled gunnr-ticks"><!-- wp:list-item -->
<li><?php esc_html_e( 'Five stories worth your weekend', 'gunnr' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'One picture, explained in a paragraph', 'gunnr' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'What to do, with times you can trust', 'gunnr' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'A letter from a reader who disagrees', 'gunnr' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"42%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Older ones', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gunnr-more"} -->
<p class="gunnr-more"><a href="#"><?php esc_html_e( 'All emails', 'gunnr' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"gunnr-older","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group gunnr-older"><!-- wp:heading {"level":3,"fontSize":"lg"} -->
<h3 class="wp-block-heading has-lg-font-size"><a href="#"><?php esc_html_e( 'Eleven hundred umbrellas', 'gunnr' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-small"} -->
<p class="is-style-small"><?php esc_html_e( 'December 11', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-older","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group gunnr-older"><!-- wp:heading {"level":3,"fontSize":"lg"} -->
<h3 class="wp-block-heading has-lg-font-size"><a href="#"><?php esc_html_e( 'What a short menu is for', 'gunnr' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-small"} -->
<p class="is-style-small"><?php esc_html_e( 'December 4', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-older","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group gunnr-older"><!-- wp:heading {"level":3,"fontSize":"lg"} -->
<h3 class="wp-block-heading has-lg-font-size"><a href="#"><?php esc_html_e( 'The bridge, again', 'gunnr' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-small"} -->
<p class="is-style-small"><?php esc_html_e( 'November 20', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
