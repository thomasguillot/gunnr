<?php
/**
 * Title: Subscribe Page, Letter
 * Slug: gunnr/page-subscribe-letter
 * Categories: gunnr-pages, call-to-action, text
 * Keywords: subscribe, subscription, membership, support, donate, letter, compare, pricing, full page
 * Viewport width: 1280
 * Description: A page that asks for support: a letter that says why, one price beside three covers, a table that compares, and three stories to read first. The button is a link: point it at a page or a product. The texts are samples: replace them with yours, above all what is in brackets.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"gunnr-page-part gunnr-opening","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part gunnr-opening" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","className":"gunnr-letter","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide gunnr-letter"><!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column"><!-- wp:heading {"level":1,"className":"is-style-poster gunnr-size-title"} -->
<h1 class="wp-block-heading is-style-poster gunnr-size-title"><?php esc_html_e( 'We would rather owe you than a sponsor', 'gunnr' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"dropCap":true} -->
<p class="has-drop-cap"><?php esc_html_e( 'Two thirds of the money that makes this magazine comes from the people who read it. That is why nobody has ever asked us to change a headline and got an answer.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'It pays for four people, a great many bus tickets and a very old printer. It does not pay for a parking lot. If you have read three stories this month, you are the sort of person we mean.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-small"} -->
<p class="is-style-small"><?php esc_html_e( 'Name of the editor', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"38%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:columns {"isStackedOnMobile":false,"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|20","left":"var:preset|spacing|20"}}}} -->
<div class="wp-block-columns is-not-stacked-on-mobile"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/harbor.jpg' ) ); ?>","dimRatio":0,"isUserOverlayColor":true,"sizeSlug":"full","className":"gunnr-issue","style":{"dimensions":{"aspectRatio":"3/4"}},"layout":{"type":"default"}} -->
<div class="wp-block-cover gunnr-issue"><img class="wp-block-cover__image-background size-full" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/harbor.jpg' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:site-title {"level":0,"isLink":false} /-->

<!-- wp:paragraph {"className":"is-style-number"} -->
<p class="is-style-number">46</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/market.jpg' ) ); ?>","dimRatio":0,"isUserOverlayColor":true,"sizeSlug":"full","className":"gunnr-issue","style":{"dimensions":{"aspectRatio":"3/4"}},"layout":{"type":"default"}} -->
<div class="wp-block-cover gunnr-issue"><img class="wp-block-cover__image-background size-full" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/market.jpg' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:site-title {"level":0,"isLink":false} /-->

<!-- wp:paragraph {"className":"is-style-number"} -->
<p class="is-style-number">47</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/street.jpg' ) ); ?>","dimRatio":0,"isUserOverlayColor":true,"sizeSlug":"full","className":"gunnr-issue","style":{"dimensions":{"aspectRatio":"3/4"}},"layout":{"type":"default"}} -->
<div class="wp-block-cover gunnr-issue"><img class="wp-block-cover__image-background size-full" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/street.jpg' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:site-title {"level":0,"isLink":false} /-->

<!-- wp:paragraph {"className":"is-style-number"} -->
<p class="is-style-number">48</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"className":"gunnr-panel","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-panel"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Four issues, one year', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"gunnr-price","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group gunnr-price"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure"><?php esc_html_e( '$60', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'or $5 a month without paper', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"gunnr-wide-button"} -->
<div class="wp-block-buttons gunnr-wide-button"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Subscribe', 'gunnr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"is-style-small"} -->
<p class="is-style-small"><?php esc_html_e( 'Renews [once a year]. We write to you [two weeks before].', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-page-part is-style-section-paper","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part is-style-section-paper" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'What you get', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:table {"hasFixedLayout":false,"align":"wide","className":"gunnr-compare"} -->
<figure class="wp-block-table alignwide gunnr-compare"><table><thead><tr><th><?php echo esc_html_x( 'What', 'heading in a table that compares subscriptions', 'gunnr' ); ?></th><th><?php echo esc_html_x( 'Free', 'heading in a table that compares subscriptions', 'gunnr' ); ?></th><th><?php echo esc_html_x( 'Digital', 'heading in a table that compares subscriptions', 'gunnr' ); ?></th><th><?php echo esc_html_x( 'Print', 'heading in a table that compares subscriptions', 'gunnr' ); ?></th></tr></thead><tbody><tr><th scope="row"><?php esc_html_e( '[Three] stories a month', 'gunnr' ); ?></th><td><strong><?php echo esc_html_x( 'Yes', 'in a table that compares', 'gunnr' ); ?></strong></td><td><strong><?php echo esc_html_x( 'Yes', 'in a table that compares', 'gunnr' ); ?></strong></td><td><strong><?php echo esc_html_x( 'Yes', 'in a table that compares', 'gunnr' ); ?></strong></td></tr><tr><th scope="row"><?php esc_html_e( '[Every] story', 'gunnr' ); ?></th><td><?php echo esc_html_x( 'No', 'in a table that compares', 'gunnr' ); ?></td><td><strong><?php echo esc_html_x( 'Yes', 'in a table that compares', 'gunnr' ); ?></strong></td><td><strong><?php echo esc_html_x( 'Yes', 'in a table that compares', 'gunnr' ); ?></strong></td></tr><tr><th scope="row"><?php esc_html_e( '[Every issue] as a file', 'gunnr' ); ?></th><td><?php echo esc_html_x( 'No', 'in a table that compares', 'gunnr' ); ?></td><td><strong><?php echo esc_html_x( 'Yes', 'in a table that compares', 'gunnr' ); ?></strong></td><td><strong><?php echo esc_html_x( 'Yes', 'in a table that compares', 'gunnr' ); ?></strong></td></tr><tr><th scope="row"><?php esc_html_e( '[Four] printed issues a year', 'gunnr' ); ?></th><td><?php echo esc_html_x( 'No', 'in a table that compares', 'gunnr' ); ?></td><td><?php echo esc_html_x( 'No', 'in a table that compares', 'gunnr' ); ?></td><td><strong><?php echo esc_html_x( 'Yes', 'in a table that compares', 'gunnr' ); ?></strong></td></tr><tr><th scope="row"><?php esc_html_e( 'Price', 'gunnr' ); ?></th><td><strong><?php esc_html_e( '$0', 'gunnr' ); ?></strong></td><td><strong><?php esc_html_e( '$5', 'gunnr' ); ?></strong> <?php esc_html_e( 'a month', 'gunnr' ); ?></td><td><strong><?php esc_html_e( '$60', 'gunnr' ); ?></strong> <?php esc_html_e( 'a year', 'gunnr' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-page-part gunnr-filled","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part gunnr-filled" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Read one first', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gunnr-more"} -->
<p class="gunnr-more"><a href="#"><?php esc_html_e( 'All stories', 'gunnr' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"gunnr-fit","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"15rem"}} -->
<!-- wp:group {"className":"gunnr-card","style":{"spacing":{"blockGap":"0.875rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"xl"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
