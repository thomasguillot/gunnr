<?php
/**
 * Title: Product, to Read
 * Slug: gunnr/hidden-shop-product-to-read
 * Inserter: no
 * Description: An issue, a book or a subscription: its number as large as the page allows, the cover hanging over the edge of the color, the contents, and the ways to buy it as a list.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"full","className":"is-style-section-color gunnr-textured gunnr-cover-band","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-color gunnr-textured gunnr-cover-band" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","className":"gunnr-notices","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide gunnr-notices"><!-- wp:woocommerce/store-notices /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"gunnr-cover-row","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide gunnr-cover-row"><!-- wp:group {"className":"gunnr-cover-text","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-cover-text"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"gunnr/issue-number"}}},"className":"is-style-number gunnr-issue-number"} -->
<p class="is-style-number gunnr-issue-number"></p>
<!-- /wp:paragraph -->

<!-- wp:post-title {"level":1,"__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:post-excerpt {"excerptLength":100,"__woocommerceNamespace":"woocommerce/product-summary","className":"is-style-lead"} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-image {"showProductLink":false,"showSaleBadge":false,"className":"gunnr-cover"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-to-read gunnr-story","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull gunnr-to-read gunnr-story"><!-- wp:group {"className":"gunnr-product-buy","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-product-buy"><!-- wp:group {"className":"gunnr-product-price","style":{"spacing":{"blockGap":"0.5rem 1.25rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group gunnr-product-price"><!-- wp:woocommerce/product-price /-->

<!-- wp:group {"className":"gunnr-product-price-note","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-product-price-note"><!-- wp:woocommerce/product-sale-badge /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/add-to-cart-with-options /-->

<!-- wp:woocommerce/product-rating /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-description /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-reviews","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-reviews" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%"} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'What people say', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"gunnr-average","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group gunnr-average"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"gunnr/average-rating"}}},"className":"gunnr-average-number"} -->
<p class="gunnr-average-number"></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-out-of-five"} -->
<p class="gunnr-out-of-five"><?php esc_html_e( 'out of 5', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58%"} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:woocommerce/product-reviews -->
<div class="wp-block-woocommerce-product-reviews"><!-- wp:woocommerce/product-review-template -->
<!-- wp:group {"className":"gunnr-shop-review","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-shop-review"><!-- wp:woocommerce/product-review-rating /-->

<!-- wp:woocommerce/product-review-content /-->

<!-- wp:group {"className":"gunnr-review-by","style":{"spacing":{"blockGap":"0 0.75rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group gunnr-review-by"><!-- wp:woocommerce/product-review-author-name /-->

<!-- wp:woocommerce/product-review-date /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-review-template -->

<!-- wp:woocommerce/product-reviews-pagination -->
<!-- wp:woocommerce/product-reviews-pagination-previous /-->

<!-- wp:woocommerce/product-reviews-pagination-numbers /-->

<!-- wp:woocommerce/product-reviews-pagination-next /-->
<!-- /wp:woocommerce/product-reviews-pagination -->

<!-- wp:details {"className":"gunnr-write-review"} -->
<details class="wp-block-details gunnr-write-review"><summary><?php esc_html_e( 'Write a review', 'gunnr' ); ?></summary><!-- wp:woocommerce/product-review-form /--></details>
<!-- /wp:details --></div>
<!-- /wp:woocommerce/product-reviews --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"is-style-section-paper gunnr-stocked gunnr-upsells","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-paper gunnr-stocked gunnr-upsells" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Goes with it', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:post-terms {"term":"product_cat","className":"gunnr-more"} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"queryId":2,"query":{"perPage":4,"pages":1,"offset":0,"postType":"product","order":"asc","orderBy":"title","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"collection":"woocommerce/product-collection/upsells","queryContextIncludes":["collection"],"align":"wide","className":"gunnr-shelf"} -->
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

<!-- wp:group {"align":"full","className":"gunnr-stocked","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-stocked" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Other issues', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:post-terms {"term":"product_cat","className":"gunnr-more"} /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"queryId":1,"query":{"perPage":6,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","displayLayout":{"type":"flex","columns":6,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"collection":"woocommerce/product-collection/related","queryContextIncludes":["collection"],"align":"wide","className":"gunnr-shelf gunnr-rack"} -->
<div class="wp-block-woocommerce-product-collection alignwide gunnr-shelf gunnr-rack"><!-- wp:woocommerce/product-template -->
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
</main>
<!-- /wp:group -->
