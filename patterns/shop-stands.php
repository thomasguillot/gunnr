<?php
/**
 * Title: Shop Home Page, Stands
 * Slug: gunnr/shop-stands
 * Categories: gunnr-shop
 * Keywords: categories, departments, search, large shop, colors, shop, home page
 * Viewport width: 1280
 * Description: A wall of color blocks, one for each of your main categories, up to 24 and the largest first, with its name at poster size and how many products it has. The number of all products and a search field come first. It works without pictures.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"gunnr-shop-part gunnr-opening","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-shop-part gunnr-opening" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","className":"gunnr-total-row","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide gunnr-total-row"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"gunnr/product-count"}}},"className":"gunnr-figure gunnr-total"} -->
<p class="gunnr-figure gunnr-total"></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":1,"className":"is-style-section"} -->
<h1 class="wp-block-heading is-style-section"><?php esc_html_e( 'Things in the shop', 'gunnr' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Search products', 'gunnr' ) ); ?>,"showLabel":false,"placeholder":<?php echo serialize_block_attributes( __( 'What are you looking for?', 'gunnr' ) ); ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'gunnr' ) ); ?>,"query":{"post_type":"product"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-shop-part gunnr-has-stands","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-shop-part gunnr-has-stands" style="margin-top:0;margin-bottom:0"><!-- wp:terms-query {"termQuery":{"perPage":24,"taxonomy":"product_cat","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":false,"inherit":false},"align":"full","className":"gunnr-stands gunnr-wall"} -->
<div class="wp-block-terms-query alignfull gunnr-stands gunnr-wall"><!-- wp:term-template -->
<!-- wp:term-name {"level":2,"isLink":true} /-->

<!-- wp:term-count {"bracketType":"none"} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-shop-part gunnr-stocked","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-shop-part gunnr-stocked" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Just in', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gunnr-more"} -->
<p class="gunnr-more"><a href="<?php echo esc_url( (string) get_post_type_archive_link( 'product' ) ); ?>"><?php esc_html_e( 'Everything in the shop', 'gunnr' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"queryId":1,"query":{"perPage":5,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true},"gunnrShop":"rest"},"tagName":"div","displayLayout":{"type":"flex","columns":5,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"align":"wide","className":"gunnr-five"} -->
<div class="wp-block-woocommerce-product-collection alignwide gunnr-five"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"gunnr-product-card","style":{"spacing":{"blockGap":"0.875rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-product-card"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail","aspectRatio":"3/4"} -->
<!-- wp:woocommerce/product-sale-badge {"align":"left"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:group {"className":"gunnr-card-text","style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-card-text"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"md","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:woocommerce/product-price /-->

<!-- wp:woocommerce/product-stock-indicator /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"gunnr/hidden-shop-returns"} /-->
