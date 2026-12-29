<?php
/**
 * Title: Shop Home Page, Front Page
 * Slug: gunnr/shop-front
 * Categories: gunnr-shop
 * Keywords: lead, featured, best sellers, new, shop, home page
 * Viewport width: 1280
 * Description: A shop edited like a magazine: one product leads with its name on a block of color, the best sellers are numbered beside it, then come the newest products and rows for your two largest categories.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

$gunnr_rows       = function_exists( 'gunnr_shop_rows' ) ? gunnr_shop_rows( 2, 0, true ) : array();
$gunnr_first_tax  = isset( $gunnr_rows[0] ) ? $gunnr_rows[0]['tax'] : '{}';
$gunnr_second_tax = isset( $gunnr_rows[1] ) ? $gunnr_rows[1]['tax'] : '{}';

?>
<!-- wp:group {"align":"full","className":"gunnr-shop-part gunnr-stocked gunnr-opening gunnr-lead-band","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-shop-part gunnr-stocked gunnr-opening gunnr-lead-band" style="margin-top:0;margin-bottom:0;padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","className":"gunnr-lead-row","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide gunnr-lead-row"><!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:woocommerce/product-collection {"queryId":1,"query":{"perPage":1,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true},"gunnrShop":"lead"},"tagName":"div","displayLayout":{"type":"flex","columns":1,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"className":"gunnr-one"} -->
<div class="wp-block-woocommerce-product-collection gunnr-one"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"gunnr-lead gunnr-lead-product","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-lead gunnr-lead-product"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"aspectRatio":"16/10","className":"gunnr-lead-picture"} /-->

<!-- wp:group {"className":"gunnr-highlight","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-highlight"><!-- wp:post-title {"level":1,"isLink":true,"__woocommerceNamespace":"woocommerce/product-title","className":"is-style-highlight"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-lead-text","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-lead-text"><!-- wp:post-excerpt {"excerptLength":34,"__woocommerceNamespace":"woocommerce/product-summary","showMoreOnNewLine":false,"className":"is-style-lead"} /-->

<!-- wp:group {"className":"gunnr-buy-line gunnr-lead-buy","style":{"spacing":{"blockGap":"0.75rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group gunnr-buy-line gunnr-lead-buy"><!-- wp:woocommerce/product-price /-->

<!-- wp:woocommerce/product-button /-->

<!-- wp:post-terms {"term":"product_cat","className":"gunnr-more"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:group {"className":"gunnr-rail gunnr-stocked","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-rail gunnr-stocked"><!-- wp:heading {"className":"is-style-label"} -->
<h2 class="wp-block-heading is-style-label"><?php esc_html_e( 'Best sellers', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-collection {"queryId":2,"query":{"perPage":5,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"popularity","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true},"gunnrShop":"sellers"},"tagName":"div","displayLayout":{"type":"flex","columns":1,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"className":"gunnr-ranked"} -->
<div class="wp-block-woocommerce-product-collection gunnr-ranked"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"gunnr-product-card gunnr-card-text","style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-product-card gunnr-card-text"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"xl","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:woocommerce/product-price /--></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-rail gunnr-stocked","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-rail gunnr-stocked"><!-- wp:heading {"className":"is-style-label"} -->
<h2 class="wp-block-heading is-style-label"><?php esc_html_e( 'Also in the shop', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-collection {"queryId":3,"query":{"perPage":4,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true},"gunnrShop":"others"},"tagName":"div","displayLayout":{"type":"flex","columns":1,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"className":"gunnr-strips"} -->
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
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-shop-part gunnr-has-stands gunnr-over-100","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-shop-part gunnr-has-stands gunnr-over-100" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Departments', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gunnr-more"} -->
<p class="gunnr-more"><a href="<?php echo esc_url( (string) get_post_type_archive_link( 'product' ) ); ?>"><?php esc_html_e( 'Everything in the shop', 'gunnr' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:terms-query {"termQuery":{"perPage":24,"taxonomy":"product_cat","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":false,"inherit":false},"align":"wide","className":"gunnr-stands gunnr-stand-line"} -->
<div class="wp-block-terms-query alignwide gunnr-stands gunnr-stand-line"><!-- wp:term-template -->
<!-- wp:term-name {"level":2,"isLink":true} /-->

<!-- wp:term-count {"bracketType":"none"} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-shop-part gunnr-stocked is-style-section-color gunnr-textured","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-shop-part gunnr-stocked is-style-section-color gunnr-textured" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%","style":{"spacing":{"blockGap":"var:preset|spacing|40"}}} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:heading {"className":"is-style-poster"} -->
<h2 class="wp-block-heading is-style-poster"><?php esc_html_e( 'New in the shop', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'What came in last. Everything else is one click away.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( (string) get_post_type_archive_link( 'product' ) ); ?>"><?php esc_html_e( 'See everything', 'gunnr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58%","className":"gunnr-end"} -->
<div class="wp-block-column gunnr-end" style="flex-basis:58%"><!-- wp:woocommerce/product-collection {"queryId":4,"query":{"perPage":3,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true},"gunnrShop":"rest"},"tagName":"div","displayLayout":{"type":"flex","columns":3,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"className":"gunnr-three"} -->
<div class="wp-block-woocommerce-product-collection gunnr-three"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"gunnr-product-card","style":{"spacing":{"blockGap":"0.875rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-product-card"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail","aspectRatio":"4/5"} -->
<!-- wp:woocommerce/product-sale-badge {"align":"left"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:group {"className":"gunnr-card-text","style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-card-text"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"lg","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:woocommerce/product-price /-->

<!-- wp:woocommerce/product-stock-indicator /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<?php if ( $gunnr_rows ) : ?>
<!-- wp:group {"align":"full","className":"gunnr-shop-part gunnr-stocked","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-shop-part gunnr-stocked" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php echo esc_html( $gunnr_rows[0]['name'] ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gunnr-more"} -->
<p class="gunnr-more"><a href="<?php echo esc_url( $gunnr_rows[0]['url'] ); ?>"><?php echo esc_html( $gunnr_rows[0]['more'] ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"gunnr-shop-row","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignwide gunnr-shop-row"><!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:woocommerce/product-collection {"queryId":5,"query":{"perPage":1,"pages":1,"offset":0,"postType":"product","order":"asc","orderBy":"menu_order","search":"","exclude":[],"inherit":false,"taxQuery":<?php echo $gunnr_first_tax; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true},"gunnrShop":"rest"},"tagName":"div","displayLayout":{"type":"flex","columns":1,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"className":"gunnr-one"} -->
<div class="wp-block-woocommerce-product-collection gunnr-one"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"gunnr-product-card","style":{"spacing":{"blockGap":"0.875rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-product-card"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"aspectRatio":"3/2"} /-->

<!-- wp:group {"className":"gunnr-card-text","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-card-text"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"xxl","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:post-excerpt {"excerptLength":30,"__woocommerceNamespace":"woocommerce/product-summary","showMoreOnNewLine":false} /-->

<!-- wp:woocommerce/product-price /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:woocommerce/product-collection {"queryId":6,"query":{"perPage":4,"pages":1,"offset":0,"postType":"product","order":"asc","orderBy":"menu_order","search":"","exclude":[],"inherit":false,"taxQuery":<?php echo $gunnr_first_tax; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true},"gunnrShop":"rest"},"tagName":"div","displayLayout":{"type":"flex","columns":1,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"className":"gunnr-strips"} -->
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
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
<?php endif; ?>

<?php if ( isset( $gunnr_rows[1] ) ) : ?>
<!-- wp:group {"align":"full","className":"gunnr-shop-part gunnr-stocked is-style-section-paper","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-shop-part gunnr-stocked is-style-section-paper" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php echo esc_html( $gunnr_rows[1]['name'] ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gunnr-more"} -->
<p class="gunnr-more"><a href="<?php echo esc_url( $gunnr_rows[1]['url'] ); ?>"><?php echo esc_html( $gunnr_rows[1]['more'] ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"queryId":7,"query":{"perPage":4,"pages":1,"offset":0,"postType":"product","order":"asc","orderBy":"menu_order","search":"","exclude":[],"inherit":false,"taxQuery":<?php echo $gunnr_second_tax; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true},"gunnrShop":"rest"},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"align":"wide","className":"gunnr-shelf"} -->
<div class="wp-block-woocommerce-product-collection alignwide gunnr-shelf"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"gunnr-product-card","style":{"spacing":{"blockGap":"0.875rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-product-card"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail","aspectRatio":"4/5"} -->
<!-- wp:woocommerce/product-sale-badge {"align":"left"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:group {"className":"gunnr-card-text","style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-card-text"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"lg","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:woocommerce/product-price /-->

<!-- wp:woocommerce/product-stock-indicator /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:group -->
<?php endif; ?>

<!-- wp:pattern {"slug":"gunnr/hidden-shop-returns"} /-->
