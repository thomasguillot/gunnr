<?php
/**
 * Title: Products at the End of a Story
 * Slug: gunnr/shop-end-of-story
 * Categories: gunnr-shop
 * Keywords: story, related, three, end, shop, product
 * Viewport width: 1280
 * Description: Three products under a rule, with small pictures.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"wide","className":"gunnr-shop-part gunnr-stocked","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide gunnr-shop-part gunnr-stocked"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'From the shop', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gunnr-more"} -->
<p class="gunnr-more"><a href="<?php echo esc_url( (string) get_post_type_archive_link( 'product' ) ); ?>"><?php esc_html_e( 'Everything in the shop', 'gunnr' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"queryId":1,"query":{"perPage":3,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true},"gunnrShop":"rest"},"tagName":"div","displayLayout":{"type":"flex","columns":3,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"align":"wide","className":"gunnr-story-products"} -->
<div class="wp-block-woocommerce-product-collection alignwide gunnr-story-products"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"gunnr-product-card gunnr-product-strip","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group gunnr-product-card gunnr-product-strip"><!-- wp:group {"className":"gunnr-card-text","style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-card-text"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"lg","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:woocommerce/product-price /-->

<!-- wp:woocommerce/product-stock-indicator /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-image {"showSaleBadge":false,"aspectRatio":"1","imageSizing":"thumbnail"} /--></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:group -->
