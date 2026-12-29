<?php
/**
 * Title: One Product, Full Width
 * Slug: gunnr/shop-product-band
 * Categories: gunnr-shop, banner
 * Keywords: featured, hero, band, shop, product
 * Viewport width: 1280
 * Description: A band across the page for one product: its picture, its name over the edge of it, and its price as a large numeral.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

$gunnr_one = function_exists( 'gunnr_shop_picks' ) ? (int) current( gunnr_shop_picks( 1 ) ) : 0;

?>
<!-- wp:group {"align":"full","className":"gunnr-shop-part gunnr-one-product is-style-section-color gunnr-textured","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull gunnr-shop-part gunnr-one-product is-style-section-color gunnr-textured" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:woocommerce/single-product {"productId":<?php echo $gunnr_one; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"className":"gunnr-spread"} -->
<div class="wp-block-woocommerce-single-product woocommerce gunnr-spread"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"aspectRatio":"1","className":"gunnr-spread-picture"} /-->

<!-- wp:group {"className":"gunnr-spread-text","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-spread-text"><!-- wp:group {"className":"gunnr-highlight","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-highlight"><!-- wp:post-title {"level":2,"isLink":true,"__woocommerceNamespace":"woocommerce/product-title","className":"is-style-highlight"} /--></div>
<!-- /wp:group -->

<!-- wp:post-excerpt {"excerptLength":34,"__woocommerceNamespace":"woocommerce/product-summary","showMoreOnNewLine":false,"className":"is-style-lead"} /-->

<!-- wp:group {"className":"gunnr-product-price","style":{"spacing":{"blockGap":"0.5rem 1.25rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group gunnr-product-price"><!-- wp:woocommerce/product-price /-->

<!-- wp:group {"className":"gunnr-product-price-note","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-product-price-note"><!-- wp:woocommerce/product-sale-badge /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-button /--></div>
<!-- /wp:group --></div>
<!-- /wp:woocommerce/single-product --></div>
<!-- /wp:group -->
