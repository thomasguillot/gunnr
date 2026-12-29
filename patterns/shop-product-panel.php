<?php
/**
 * Title: Product in a Story
 * Slug: gunnr/shop-product-panel
 * Categories: gunnr-shop
 * Keywords: story, inline, panel, buy, shop, product
 * Viewport width: 720
 * Description: The product that a story is about, in a panel: a small picture, a few words, the price and a button.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

$gunnr_one = function_exists( 'gunnr_shop_picks' ) ? (int) current( gunnr_shop_picks( 1 ) ) : 0;

?>
<!-- wp:group {"className":"gunnr-shop-part gunnr-one-product gunnr-panel","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-shop-part gunnr-one-product gunnr-panel"><!-- wp:woocommerce/single-product {"productId":<?php echo $gunnr_one; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>} -->
<div class="wp-block-woocommerce-single-product woocommerce"><!-- wp:group {"className":"gunnr-panel-row","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-panel-row"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"aspectRatio":"1","imageSizing":"thumbnail"} /-->

<!-- wp:group {"className":"gunnr-card-text","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-card-text"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"xl","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:post-excerpt {"excerptLength":24,"__woocommerceNamespace":"woocommerce/product-summary","showMoreOnNewLine":false} /-->

<!-- wp:group {"className":"gunnr-buy-line","style":{"spacing":{"blockGap":"0.5rem 1rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group gunnr-buy-line"><!-- wp:woocommerce/product-price /-->

<!-- wp:woocommerce/product-button /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:woocommerce/single-product --></div>
<!-- /wp:group -->
