<?php
/**
 * Title: Order Confirmation
 * Slug: gunnr/hidden-shop-order
 * Template Types: order-confirmation
 * Inserter: no
 * Description: What a shopper sees after paying: the thanks and the order on the main color of the style, what was bought, where it goes and a story to read.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"full","className":"is-style-section-color gunnr-textured gunnr-order-band","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-color gunnr-textured gunnr-order-band" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:woocommerce/order-confirmation-status {"fontSize":"lg"} /-->

<!-- wp:woocommerce/order-confirmation-summary /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-order","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-order" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"align":"wide","className":"gunnr-order-columns","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide gunnr-order-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:woocommerce/order-confirmation-totals-wrapper -->
<!-- wp:group {"className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'What you ordered', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/order-confirmation-totals {"lock":{"remove":true}} /-->
<!-- /wp:woocommerce/order-confirmation-totals-wrapper -->

<!-- wp:woocommerce/order-confirmation-downloads-wrapper -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Downloads', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/order-confirmation-downloads {"lock":{"remove":true}} /-->
<!-- /wp:woocommerce/order-confirmation-downloads-wrapper -->

<!-- wp:woocommerce/order-confirmation-additional-fields-wrapper -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Also in your order', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/order-confirmation-additional-fields /-->
<!-- /wp:woocommerce/order-confirmation-additional-fields-wrapper -->

<!-- wp:woocommerce/order-confirmation-additional-information /--></div>
<!-- /wp:column -->

<!-- wp:column {"width":"25rem"} -->
<div class="wp-block-column" style="flex-basis:25rem"><!-- wp:woocommerce/order-confirmation-shipping-wrapper -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Goes to', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/order-confirmation-shipping-address {"lock":{"remove":true}} /-->
<!-- /wp:woocommerce/order-confirmation-shipping-wrapper -->

<!-- wp:woocommerce/order-confirmation-billing-wrapper -->
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Paid by', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/order-confirmation-billing-address {"lock":{"remove":true}} /-->
<!-- /wp:woocommerce/order-confirmation-billing-wrapper -->

<!-- wp:woocommerce/order-confirmation-create-account {"className":"gunnr-panel"} -->
<div class="wp-block-woocommerce-order-confirmation-create-account alignwide gunnr-panel"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php /* translators: %s: Site title. */ echo esc_html( sprintf( __( 'Create an account with %s', 'gunnr' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'See where your order is', 'gunnr' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Fill in your address once', 'gunnr' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:woocommerce/order-confirmation-create-account -->

<!-- wp:query {"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false},"className":"gunnr-panel gunnr-wait","layout":{"type":"default"}} -->
<div class="wp-block-query gunnr-panel gunnr-wait"><!-- wp:post-template {"layout":{"type":"default"}} -->
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label"><?php esc_html_e( 'While you wait', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"xl"} /-->

<!-- wp:post-excerpt {"excerptLength":20,"showMoreOnNewLine":false} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
