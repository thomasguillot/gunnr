<?php
/**
 * Title: Subscribe Page, One Price
 * Slug: gunnr/page-subscribe-price
 * Categories: gunnr-pages, call-to-action
 * Keywords: subscribe, subscription, membership, price, pricing, plans, support, full page
 * Viewport width: 1280
 * Description: A page that sells a subscription: one offer with a very large price, two others beside it, then questions and a quote. The buttons are links: point them at a page or a product. A price of up to three characters looks best. The texts are samples: replace them with yours, above all what is in brackets.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"gunnr-page-part gunnr-opening","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part gunnr-opening" style="margin-top:0;margin-bottom:0;padding-top:0;padding-bottom:0"><!-- wp:columns {"align":"full","className":"gunnr-offers","style":{"spacing":{"blockGap":{"top":"0","left":"0"}}}} -->
<div class="wp-block-columns alignfull gunnr-offers"><!-- wp:column {"width":"58.33%","className":"is-style-section-color gunnr-textured gunnr-offer-main","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column is-style-section-color gunnr-textured gunnr-offer-main" style="flex-basis:58.33%"><!-- wp:heading {"level":1,"className":"is-style-poster gunnr-size-headline"} -->
<h1 class="wp-block-heading is-style-poster gunnr-size-headline"><?php esc_html_e( 'Every story, for a coffee a month', 'gunnr' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-number gunnr-offer-price"} -->
<p class="is-style-number gunnr-offer-price"><?php esc_html_e( '$5', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'a month, for [everything on the site] and [every issue] as a file. [Stop when you like.]', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-ruled gunnr-ticks"} -->
<ul class="wp-block-list is-style-ruled gunnr-ticks"><!-- wp:list-item -->
<li><?php esc_html_e( '[Every story], on every day', 'gunnr' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( '[Every issue], to read or download', 'gunnr' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( '[No ads] between the paragraphs', 'gunnr' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Subscribe for $5 a month', 'gunnr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"41.66%","className":"is-style-section-paper gunnr-offer-others","style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
<div class="wp-block-column is-style-section-paper gunnr-offer-others" style="flex-basis:41.66%"><!-- wp:group {"className":"gunnr-other-offer","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-other-offer"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'With the magazine', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"gunnr-price","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group gunnr-price"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure"><?php esc_html_e( '$60', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'a year', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '[Four] printed issues through your door, and [everything on the site].', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Get the magazine', 'gunnr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-other-offer","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-other-offer"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'For two', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"gunnr-price","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group gunnr-price"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure"><?php esc_html_e( '$90', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'a year', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The same for you and somebody you like. We send them [a card].', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Get it for two', 'gunnr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-page-part","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"58%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Good questions', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:details {"showContent":true} -->
<details class="wp-block-details" open><summary><?php esc_html_e( 'Can I stop?', 'gunnr' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes, [from your account, in two clicks]. You keep what you paid for [until the end of the month].', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Do you ship to other countries?', 'gunnr' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. The magazine takes [about a week], and costs [$3 more] an issue.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Is there a price for students?', 'gunnr' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( '[Half.] Write to us from the address of your school.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Can I give it to somebody?', 'gunnr' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. We send them [a card] that does not say what it cost.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"42%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:quote {"className":"is-style-loud"} -->
<blockquote class="wp-block-quote is-style-loud"><!-- wp:paragraph -->
<p><?php esc_html_e( 'I came for one story. That was six years ago.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'A reader, in a letter', 'gunnr' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
