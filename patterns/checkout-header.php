<?php
/**
 * Title: Header, Checkout
 * Slug: gunnr/checkout-header
 * Inserter: no
 * Description: The site title and a link back to the cart, with nothing else to click.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"gunnr-header gunnr-checkout-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-header gunnr-checkout-header"><!-- wp:group {"align":"wide","className":"gunnr-bar-row","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-bar-row"><!-- wp:group {"className":"gunnr-wordmark","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group gunnr-wordmark"><!-- wp:site-logo {"width":56,"shouldSyncIcon":false} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/cart-link {"cartIcon":"bag","content":<?php echo serialize_block_attributes( __( 'Back to the cart', 'gunnr' ) ); ?>} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
