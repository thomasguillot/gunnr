<?php
/**
 * Creates the products that shop.mjs looks at, or removes them.
 *
 * Usage: wp eval-file tests/shop.php [remove]
 *
 * @package Gunnr
 */

$gunnr_ids = get_option( 'gunnr_test_shop', array() );
foreach ( $gunnr_ids as $gunnr_id ) {
	wp_delete_post( $gunnr_id, true );
}
delete_option( 'gunnr_test_shop' );
if ( isset( $args[0] ) && 'remove' === $args[0] ) {
	return;
}

$gunnr_ids      = array();
$gunnr_urls     = array();
$gunnr_category = term_exists( 'Neighborhood encyclopedias', 'product_cat' );
$gunnr_category = $gunnr_category ? $gunnr_category : wp_insert_term( 'Neighborhood encyclopedias', 'product_cat', array( 'description' => 'Everything about one street.' ) );
$gunnr_long     = 'Donaudampfschifffahrtsgesellschaftskapitän and the neighborhood encyclopedia of everything between the harbor, the hill and the last bus home';

foreach ( array(
	'plain'  => array( 'Brass whistle', 12, '', 'instock' ),
	'long'   => array( $gunnr_long, 1234567.89, 1034567.89, 'instock' ),
	'gone'   => array( $gunnr_long . ', second edition', 58, '', 'outofstock' ),
	'toread' => array( $gunnr_long . ', to read', 48, '', 'instock' ),
) as $gunnr_key => list( $gunnr_name, $gunnr_price, $gunnr_sale, $gunnr_stock ) ) {
	$gunnr_product = new WC_Product_Simple();
	$gunnr_product->set_props(
		array(
			'name'              => $gunnr_name,
			'slug'              => 'gunnr-test-' . $gunnr_key,
			'regular_price'     => $gunnr_price,
			'sale_price'        => $gunnr_sale,
			'stock_status'      => $gunnr_stock,
			'category_ids'      => array( (int) $gunnr_category['term_id'] ),
			'short_description' => 'One line about it.',
			'description'       => 'More about it.',
			'virtual'           => true,
		)
	);
	$gunnr_urls[ $gunnr_key ] = get_permalink( $gunnr_product->save() );
	$gunnr_ids[]              = $gunnr_product->get_id();
	if ( 'toread' === $gunnr_key ) {
		update_post_meta( $gunnr_product->get_id(), '_wp_page_template', 'single-product-to-read' );
	}
}

$gunnr_sizes = new WC_Product_Attribute();
$gunnr_sizes->set_name( 'Size' );
$gunnr_sizes->set_options( array( 'S', 'M', 'L' ) );
$gunnr_sizes->set_variation( true );
$gunnr_product = new WC_Product_Variable();
$gunnr_product->set_props(
	array(
		'name'         => 'Shirt with sizes',
		'slug'         => 'gunnr-test-sizes',
		'attributes'   => array( $gunnr_sizes ),
		'category_ids' => array( (int) $gunnr_category['term_id'] ),
	)
);
$gunnr_urls['sizes'] = get_permalink( $gunnr_product->save() );
$gunnr_ids[]         = $gunnr_product->get_id();
foreach ( array(
	'S' => 'outofstock',
	'M' => 'instock',
	'L' => 'instock',
) as $gunnr_size => $gunnr_stock ) {
	$gunnr_variation = new WC_Product_Variation();
	$gunnr_variation->set_props(
		array(
			'parent_id'     => $gunnr_product->get_id(),
			'attributes'    => array( 'size' => $gunnr_size ),
			'regular_price' => 30,
			'stock_status'  => $gunnr_stock,
			'virtual'       => true,
		)
	);
	$gunnr_ids[] = $gunnr_variation->save();
}
WC_Product_Variable::sync( $gunnr_product->get_id() );

/**
 * Draws a picture for a product.
 *
 * @param string $name   Name.
 * @param int    $width  Width in pixels.
 * @param int    $height Height in pixels.
 * @return int Attachment ID.
 */
function gunnr_test_picture( $name, $width, $height ) {
	ob_start();
	imagepng( imagecreatetruecolor( $width, $height ) );
	$file = wp_upload_bits( "gunnr-test-$name.png", null, ob_get_clean() );
	$id   = wp_insert_attachment(
		array(
			'post_title'     => $name,
			'post_mime_type' => 'image/png',
		),
		$file['file']
	);
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file['file'] ) );

	return $id;
}

$gunnr_product = new WC_Product_Simple();
$gunnr_product->set_props(
	array(
		'name'              => 'Issue with a cover',
		'slug'              => 'gunnr-test-cover',
		'regular_price'     => 12,
		'image_id'          => gunnr_test_picture( 'cover', 900, 1200 ),
		'gallery_image_ids' => array( gunnr_test_picture( 'back', 900, 1200 ) ),
		'virtual'           => true,
	)
);
$gunnr_urls['cover'] = get_permalink( $gunnr_product->save() );
array_push( $gunnr_ids, $gunnr_product->get_id(), $gunnr_product->get_image_id(), ...$gunnr_product->get_gallery_image_ids() );

// Its pictures are on the variations only, and Green has none.
$gunnr_colors = new WC_Product_Attribute();
$gunnr_colors->set_name( 'Color' );
$gunnr_colors->set_options( array( 'Red', 'Blue', 'Green' ) );
$gunnr_colors->set_variation( true );
$gunnr_product = new WC_Product_Variable();
$gunnr_product->set_props(
	array(
		'name'       => 'Scarf in three colors',
		'slug'       => 'gunnr-test-colors',
		'attributes' => array( $gunnr_colors ),
	)
);
$gunnr_urls['colors'] = get_permalink( $gunnr_product->save() );
$gunnr_ids[]          = $gunnr_product->get_id();
foreach ( array( 'Red', 'Blue', 'Green' ) as $gunnr_color ) {
	$gunnr_variation = new WC_Product_Variation();
	$gunnr_variation->set_props(
		array(
			'parent_id'     => $gunnr_product->get_id(),
			'attributes'    => array( 'color' => $gunnr_color ),
			'regular_price' => 18,
			'image_id'      => 'Green' === $gunnr_color ? 0 : gunnr_test_picture( $gunnr_color, 900, 900 ),
		)
	);
	$gunnr_ids[] = $gunnr_variation->save();
	if ( $gunnr_variation->get_image_id() ) {
		$gunnr_ids[] = $gunnr_variation->get_image_id();
	}
}
WC_Product_Variable::sync( $gunnr_product->get_id() );

WC_Install::create_pages();
update_option( 'woocommerce_coming_soon', 'no' );
update_option( 'woocommerce_default_country', 'US:OR' );
update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
update_option(
	'woocommerce_cheque_settings',
	array(
		'enabled' => 'yes',
		'title'   => 'Check',
	)
);

// The design with the filter rail, for one of the pages that can have it.
$gunnr_rail = wp_insert_post(
	array(
		'post_type'    => 'wp_template',
		'post_status'  => 'publish',
		'post_name'    => 'taxonomy-product_cat-' . get_term( (int) $gunnr_category['term_id'] )->slug,
		'post_title'   => 'Filter rail',
		'post_content' => '<!-- wp:pattern {"slug":"gunnr/hidden-shop-catalog-rail"} /-->',
	)
);
wp_set_object_terms( $gunnr_rail, get_stylesheet(), 'wp_theme' );
$gunnr_ids[] = $gunnr_rail;

$gunnr_product = new WC_Product_Simple();
$gunnr_product->set_props(
	array(
		'name'          => "Goalkeepers' gloves",
		'slug'          => 'gunnr-test-gloves',
		'regular_price' => 45,
		'virtual'       => true,
	)
);
$gunnr_ids[] = $gunnr_product->save();

// A list whose products have a button, and products across the page.
foreach ( array(
	'table'  => 'shop-table',
	'things' => 'shop-five-things',
) as $gunnr_key => $gunnr_pattern ) {
	$gunnr_ids[]              = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $gunnr_key,
			'post_name'    => "gunnr-test-$gunnr_key",
			'post_content' => wp_slash( WP_Block_Patterns_Registry::get_instance()->get_registered( "gunnr/$gunnr_pattern" )['content'] ),
		)
	);
	$gunnr_urls[ $gunnr_key ] = get_permalink( end( $gunnr_ids ) );
}

// Product in a Story, with each label of its button, alone and in a narrow column.
$gunnr_panels = '';
$gunnr_panel  = WP_Block_Patterns_Registry::get_instance()->get_registered( 'gunnr/shop-product-panel' )['content'];
foreach ( array( 'plain', 'long', 'gone', 'sizes' ) as $gunnr_key ) {
	$gunnr_panels .= preg_replace( '/"productId":\d+/', '"productId":' . get_page_by_path( "gunnr-test-$gunnr_key", OBJECT, 'product' )->ID, $gunnr_panel );
}
$gunnr_ids[]          = wp_insert_post(
	array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'panels',
		'post_name'    => 'gunnr-test-panels',
		'post_content' => wp_slash( $gunnr_panels . '<!-- wp:columns {"isStackedOnMobile":false} --><div class="wp-block-columns is-not-stacked-on-mobile"><!-- wp:column {"width":"60%"} --><div class="wp-block-column" style="flex-basis:60%">' . $gunnr_panels . '</div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"></div><!-- /wp:column --></div><!-- /wp:columns -->' ),
	)
);
$gunnr_urls['panels'] = get_permalink( end( $gunnr_ids ) );

// Patterns with a width of their own to lose, each in a Stack and in a Row, directly and in a Group.
$gunnr_flex = '';
foreach ( array( '"orientation":"vertical"', '"flexWrap":"nowrap"' ) as $gunnr_layout ) {
	foreach ( array( false, true ) as $gunnr_nested ) {
		foreach ( array( 'shop-product-panel', 'shop-product-band', 'shop-category-row', 'shop-sale', 'shop-shipping', 'page-subscribe-price', 'header-masthead', 'key-figures', 'story-grid' ) as $gunnr_pattern ) {
			// The page has two parts, which would share a Row.
			if ( 'page-subscribe-price' === $gunnr_pattern && ! $gunnr_nested && str_contains( $gunnr_layout, 'nowrap' ) ) {
				continue;
			}
			$gunnr_content = WP_Block_Patterns_Registry::get_instance()->get_registered( "gunnr/$gunnr_pattern" )['content'];
			if ( $gunnr_nested ) {
				$gunnr_content = '<!-- wp:group {"layout":{"type":"default"}} --><div class="wp-block-group">' . $gunnr_content . '</div><!-- /wp:group -->';
			}
			$gunnr_flex .= '<!-- wp:group {"align":"wide","className":"gunnr-test-flex","layout":{"type":"flex",' . $gunnr_layout . '}} --><div class="wp-block-group alignwide gunnr-test-flex">' . $gunnr_content . '</div><!-- /wp:group -->';
		}
	}
}
$gunnr_ids[]        = wp_insert_post(
	array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'flex',
		'post_name'    => 'gunnr-test-flex',
		'post_content' => wp_slash( $gunnr_flex ),
	)
);
$gunnr_urls['flex'] = get_permalink( end( $gunnr_ids ) );

update_option( 'gunnr_test_shop', $gunnr_ids );
flush_rewrite_rules();
$gunnr_urls += array(
	'shop'     => wc_get_page_permalink( 'shop' ),
	'rail'     => get_term_link( (int) $gunnr_category['term_id'], 'product_cat' ),
	'search'   => home_url( '/?post_type=product&s=neighborhood' ),
	'cart'     => wc_get_cart_url(),
	'checkout' => wc_get_checkout_url(),
	'account'  => wc_get_page_permalink( 'myaccount' ),
	'address'  => wc_get_endpoint_url( 'edit-address', '', wc_get_page_permalink( 'myaccount' ) ),
	'form'     => wc_get_endpoint_url( 'edit-address', 'billing', wc_get_page_permalink( 'myaccount' ) ),
);
echo wp_json_encode( $gunnr_urls );
