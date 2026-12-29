<?php
/**
 * Title: Product Catalog, with Filter Rail
 * Slug: gunnr/hidden-shop-catalog-rail
 * Template Types: archive-product, taxonomy-product_cat, taxonomy-product_tag, taxonomy-product_brand, taxonomy-product_attribute
 * Inserter: no
 * Description: The same pages for hundreds of products: the filters beside the list, and four products in a row.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

$gunnr_attributes = function_exists( 'gunnr_has_short_values' ) ? array_slice( wc_get_attribute_taxonomies(), 0, 6 ) : array();

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"full","className":"gunnr-shop","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-shop" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"align":"wide","className":"gunnr-notices","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide gunnr-notices"><!-- wp:woocommerce/store-notices /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/breadcrumbs /-->

<!-- wp:group {"align":"wide","className":"gunnr-shop-title","style":{"spacing":{"blockGap":"0.25rem 1rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide gunnr-shop-title"><!-- wp:query-title {"type":"archive","showPrefix":false,"level":1} /-->

<!-- wp:woocommerce/product-results-count /--></div>
<!-- /wp:group -->

<!-- wp:term-description {"align":"wide"} /-->

<!-- wp:columns {"align":"wide","className":"gunnr-shop-columns","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide gunnr-shop-columns"><!-- wp:column {"width":"16rem","className":"gunnr-shop-rail"} -->
<div class="wp-block-column gunnr-shop-rail" style="flex-basis:16rem"><!-- wp:woocommerce/product-filters {"overlayMode":"mobile","className":"gunnr-filter-rail"} -->
<div class="wp-block-woocommerce-product-filters wc-block-product-filters gunnr-filter-rail"><!-- wp:heading {"className":"gunnr-filters-title"} -->
<h2 class="wp-block-heading gunnr-filters-title"><?php esc_html_e( 'Filters', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-taxonomy {"taxonomy":"product_cat","showCounts":true} -->
<div class="wp-block-woocommerce-product-filter-taxonomy"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Category', 'gunnr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-taxonomy -->

<?php
foreach ( $gunnr_attributes as $gunnr_attribute ) :
	$gunnr_id = (int) $gunnr_attribute->attribute_id;
	if ( gunnr_has_short_values( $gunnr_attribute ) ) :
		?>
<!-- wp:woocommerce/product-filter-attribute {"attributeId":<?php echo $gunnr_id; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"showCounts":true,"displayStyle":"woocommerce/product-filter-chips"} -->
<div class="wp-block-woocommerce-product-filter-attribute"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $gunnr_attribute->attribute_label ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-chips -->
<div class="wp-block-woocommerce-product-filter-chips wc-block-product-filter-chips"></div>
<!-- /wp:woocommerce/product-filter-chips --></div>
<!-- /wp:woocommerce/product-filter-attribute -->
<?php else : ?>
<!-- wp:woocommerce/product-filter-attribute {"attributeId":<?php echo $gunnr_id; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"showCounts":true} -->
<div class="wp-block-woocommerce-product-filter-attribute"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $gunnr_attribute->attribute_label ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-attribute -->
<?php endif; ?>
<?php endforeach; ?>

<!-- wp:woocommerce/product-filter-price -->
<div class="wp-block-woocommerce-product-filter-price"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Price', 'gunnr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-price-slider -->
<div class="wp-block-woocommerce-product-filter-price-slider wc-block-product-filter-price-slider"></div>
<!-- /wp:woocommerce/product-filter-price-slider --></div>
<!-- /wp:woocommerce/product-filter-price -->

<!-- wp:woocommerce/product-filter-rating {"showCounts":true} -->
<div class="wp-block-woocommerce-product-filter-rating"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Rating', 'gunnr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-rating -->

<!-- wp:woocommerce/product-filter-status {"showCounts":true} -->
<div class="wp-block-woocommerce-product-filter-status"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Availability', 'gunnr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:woocommerce/product-filter-checkbox-list -->
<div class="wp-block-woocommerce-product-filter-checkbox-list wc-block-product-filter-checkbox-list"></div>
<!-- /wp:woocommerce/product-filter-checkbox-list --></div>
<!-- /wp:woocommerce/product-filter-status --></div>
<!-- /wp:woocommerce/product-filters --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"gunnr-shop-bar","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-shop-bar"><!-- wp:woocommerce/product-filters {"overlayMode":"off","className":"gunnr-chosen"} -->
<div class="wp-block-woocommerce-product-filters wc-block-product-filters is-filter-drawer-disabled gunnr-chosen"><!-- wp:woocommerce/product-filter-active -->
<div class="wp-block-woocommerce-product-filter-active"><!-- wp:woocommerce/product-filter-removable-chips -->
<div class="wp-block-woocommerce-product-filter-removable-chips wc-block-product-filter-removable-chips"></div>
<!-- /wp:woocommerce/product-filter-removable-chips -->

<!-- wp:woocommerce/product-filter-clear-button -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"wc-block-product-filter-clear-button gunnr-clear"} -->
<div class="wp-block-button wc-block-product-filter-clear-button gunnr-clear"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Clear all', 'gunnr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- /wp:woocommerce/product-filter-clear-button --></div>
<!-- /wp:woocommerce/product-filter-active --></div>
<!-- /wp:woocommerce/product-filters -->

<!-- wp:woocommerce/catalog-sorting /--></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"queryId":0,"query":{"perPage":20,"pages":0,"offset":0,"postType":"product","order":"asc","orderBy":"title","search":"","exclude":[],"inherit":true,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":true,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"queryContextIncludes":["collection"],"className":"gunnr-shop-grid"} -->
<div class="wp-block-woocommerce-product-collection gunnr-shop-grid"><!-- wp:woocommerce/product-template -->
<!-- wp:group {"className":"gunnr-product-card","style":{"spacing":{"blockGap":"0.875rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-product-card"><!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail","aspectRatio":"4/5"} -->
<!-- wp:woocommerce/product-sale-badge {"align":"left"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:group {"className":"gunnr-card-text","style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-card-text"><!-- wp:post-title {"level":2,"isLink":true,"fontSize":"md","__woocommerceNamespace":"woocommerce/product-title"} /-->

<!-- wp:woocommerce/product-price /-->

<!-- wp:woocommerce/product-stock-indicator /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template -->

<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-numbers /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:woocommerce/product-collection-no-results -->
<!-- wp:group {"className":"gunnr-no-products","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-no-products"><!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'Nothing here.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Try another word or fewer filters.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-collection-no-results --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
