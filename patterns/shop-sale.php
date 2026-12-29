<?php
/**
 * Title: Sale
 * Slug: gunnr/shop-sale
 * Categories: gunnr-shop, banner
 * Keywords: sale, discount, offer, percent, shop, product
 * Viewport width: 1280
 * Description: Your largest discount as a numeral as large as the page allows, beside three products on sale. It hides while nothing is on sale.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"gunnr-shop-part gunnr-stocked is-style-section-color gunnr-textured","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-shop-part gunnr-stocked is-style-section-color gunnr-textured" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"gunnr-sale","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide gunnr-sale"><!-- wp:group {"className":"gunnr-sale-text","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-sale-text"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label"><?php esc_html_e( 'Up to', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"gunnr/top-discount"}}},"className":"gunnr-figure gunnr-discount"} -->
<p class="gunnr-figure gunnr-discount"></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'On sale now', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( (string) get_post_type_archive_link( 'product' ) ); ?>"><?php esc_html_e( 'Go to the shop', 'gunnr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"queryId":1,"query":{"perPage":3,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":true,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","displayLayout":{"type":"flex","columns":1,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"className":"gunnr-strips"} -->
<div class="wp-block-woocommerce-product-collection gunnr-strips"><!-- wp:woocommerce/product-template -->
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
<!-- /wp:group --></div>
<!-- /wp:group -->
