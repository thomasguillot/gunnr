<?php
/**
 * Title: Shop Home Page, Five Things
 * Slug: gunnr/shop-five-things
 * Categories: gunnr-shop
 * Keywords: single products, featured, small shop, band, fan shop, shop, home page
 * Viewport width: 1280
 * Description: No list: each product has a place of its own, with its price as large as the page allows and a button to buy it. For a shop with up to eight products, or for the five that matter.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

list( $gunnr_one, $gunnr_two, $gunnr_three, $gunnr_four, $gunnr_five ) = array_pad( function_exists( 'gunnr_shop_picks' ) ? gunnr_shop_picks( 5 ) : array(), 5, 0 );

?>
<!-- wp:group {"align":"full","className":"gunnr-shop-part gunnr-one-product gunnr-opening is-style-section-color gunnr-textured","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull gunnr-shop-part gunnr-one-product gunnr-opening is-style-section-color gunnr-textured" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:woocommerce/single-product {"productId":<?php echo $gunnr_one; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"className":"gunnr-spread"} -->
<div class="wp-block-woocommerce-single-product woocommerce gunnr-spread"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"aspectRatio":"1","className":"gunnr-spread-picture"} /-->

<!-- wp:group {"className":"gunnr-spread-text","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-spread-text"><!-- wp:group {"className":"gunnr-highlight","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-highlight"><!-- wp:post-title {"level":1,"isLink":true,"__woocommerceNamespace":"woocommerce/product-title","className":"is-style-highlight"} /--></div>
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

<?php if ( $gunnr_two ) : ?>
<!-- wp:group {"align":"full","className":"gunnr-shop-part gunnr-one-product","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","right":"0","bottom":"0","left":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull gunnr-shop-part gunnr-one-product" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:woocommerce/single-product {"productId":<?php echo $gunnr_two; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"className":"gunnr-spread gunnr-spread-flip"} -->
<div class="wp-block-woocommerce-single-product woocommerce gunnr-spread gunnr-spread-flip"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"aspectRatio":"1","className":"gunnr-spread-picture"} /-->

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
<?php endif; ?>

<?php if ( $gunnr_three ) : ?>
<!-- wp:group {"align":"full","className":"gunnr-shop-part gunnr-shop-panels","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull gunnr-shop-part gunnr-shop-panels" style="margin-top:0;margin-bottom:0"><!-- wp:group {"className":"gunnr-one-product gunnr-shop-panel is-style-section-paper","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-one-product gunnr-shop-panel is-style-section-paper"><!-- wp:woocommerce/single-product {"productId":<?php echo $gunnr_three; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>} -->
<div class="wp-block-woocommerce-single-product woocommerce"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"aspectRatio":"3/4"} /-->

<!-- wp:group {"className":"gunnr-panel-text","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-panel-text"><!-- wp:post-title {"level":2,"isLink":true,"fontSize":"xxl","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:post-excerpt {"excerptLength":20,"__woocommerceNamespace":"woocommerce/product-summary","showMoreOnNewLine":false} /-->

<!-- wp:group {"className":"gunnr-panel-buy","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group gunnr-panel-buy"><!-- wp:group {"className":"gunnr-product-price","style":{"spacing":{"blockGap":"0.5rem 1.25rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group gunnr-product-price"><!-- wp:woocommerce/product-price /-->

<!-- wp:group {"className":"gunnr-product-price-note","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-product-price-note"><!-- wp:woocommerce/product-sale-badge /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-button /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:woocommerce/single-product --></div>
<!-- /wp:group -->

	<?php if ( $gunnr_four ) : ?>
<!-- wp:group {"className":"gunnr-one-product gunnr-shop-panel is-style-section-deep","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-one-product gunnr-shop-panel is-style-section-deep"><!-- wp:woocommerce/single-product {"productId":<?php echo $gunnr_four; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>} -->
<div class="wp-block-woocommerce-single-product woocommerce"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"aspectRatio":"3/4"} /-->

<!-- wp:group {"className":"gunnr-panel-text","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-panel-text"><!-- wp:post-title {"level":2,"isLink":true,"fontSize":"xxl","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:post-excerpt {"excerptLength":20,"__woocommerceNamespace":"woocommerce/product-summary","showMoreOnNewLine":false} /-->

<!-- wp:group {"className":"gunnr-panel-buy","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group gunnr-panel-buy"><!-- wp:group {"className":"gunnr-product-price","style":{"spacing":{"blockGap":"0.5rem 1.25rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group gunnr-product-price"><!-- wp:woocommerce/product-price /-->

<!-- wp:group {"className":"gunnr-product-price-note","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-product-price-note"><!-- wp:woocommerce/product-sale-badge /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-button /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:woocommerce/single-product --></div>
<!-- /wp:group -->
	<?php endif; ?>

	<?php if ( $gunnr_five ) : ?>
<!-- wp:group {"className":"gunnr-one-product gunnr-shop-panel is-style-section-paper","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-one-product gunnr-shop-panel is-style-section-paper"><!-- wp:woocommerce/single-product {"productId":<?php echo $gunnr_five; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>} -->
<div class="wp-block-woocommerce-single-product woocommerce"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"aspectRatio":"3/4"} /-->

<!-- wp:group {"className":"gunnr-panel-text","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-panel-text"><!-- wp:post-title {"level":2,"isLink":true,"fontSize":"xxl","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:post-excerpt {"excerptLength":20,"__woocommerceNamespace":"woocommerce/product-summary","showMoreOnNewLine":false} /-->

<!-- wp:group {"className":"gunnr-panel-buy","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group gunnr-panel-buy"><!-- wp:group {"className":"gunnr-product-price","style":{"spacing":{"blockGap":"0.5rem 1.25rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group gunnr-product-price"><!-- wp:woocommerce/product-price /-->

<!-- wp:group {"className":"gunnr-product-price-note","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-product-price-note"><!-- wp:woocommerce/product-sale-badge /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-button /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:woocommerce/single-product --></div>
<!-- /wp:group -->
	<?php endif; ?></div>
<!-- /wp:group -->
<?php endif; ?>

<!-- wp:pattern {"slug":"gunnr/hidden-shop-returns"} /-->
