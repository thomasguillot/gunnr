<?php
/**
 * Adds a shop to the magazine Home. Needs WooCommerce.
 *
 * Run with `wp eval-file` after seed.php. Running it again puts the shop back as
 * written here, without creating duplicates. Orders and customers are left alone.
 *
 * @package Gunnr
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

if ( 'gunnr' !== get_stylesheet() ) {
	WP_CLI::error( 'Activate the gunnr theme first.' );
}

if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::error( 'Install and activate WooCommerce first: wp plugin install woocommerce --activate' );
}

require_once __DIR__ . '/helpers.php';

gunnr_demo_folder( 'home' );
if ( ! gunnr_demo_find( 'page-home', 'page' ) || 'publish' !== get_post_status( gunnr_demo_find( 'page-home', 'page' ) ) || ! gunnr_demo_find_author( 'nadir' ) ) {
	WP_CLI::error( 'The shop belongs to the magazine Home. Run seed.php home first.' );
}

/**
 * Creates or updates a category, tag or attribute value of the shop. One that somebody else has made is used as it is.
 *
 * @param string $name     Name.
 * @param string $taxonomy Taxonomy.
 * @param array  $args     Arguments for wp_insert_term(), with a slug.
 * @return int Term ID.
 */
function gunnr_shop_term( $name, $taxonomy, $args ) {
	$term = get_term_by( 'slug', $args['slug'], $taxonomy );
	if ( $term && ! get_term_meta( $term->term_id, GUNNR_DEMO_META, true ) ) {
		return $term->term_id;
	}
	$result = $term ? wp_update_term( $term->term_id, $taxonomy, array( 'name' => $name ) + $args ) : gunnr_demo_term( $name, $taxonomy, 'shop-term-' . $args['slug'], $args );
	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $name . ': ' . $result->get_error_message() );
	}

	return (int) $result['term_id'];
}

/**
 * Describes a choice or a fact of a product.
 *
 * @param string   $name      Slug of an attribute of the shop, or the name of one that only this product has.
 * @param string[] $values    Values.
 * @param bool     $is_choice Whether the shopper picks one.
 * @return WC_Product_Attribute
 */
function gunnr_shop_attribute( $name, $values, $is_choice = false ) {
	$id        = wc_attribute_taxonomy_id_by_name( $name );
	$taxonomy  = wc_attribute_taxonomy_name( $name );
	$attribute = new WC_Product_Attribute();
	$attribute->set_id( $id );
	$attribute->set_name( $id ? $taxonomy : $name );
	$attribute->set_visible( ! $is_choice );
	$attribute->set_variation( $is_choice );
	$attribute->set_options(
		$id ? array_map(
			static function ( $value ) use ( $taxonomy ) {
				$term = get_term_by( 'name', $value, $taxonomy );
				if ( ! $term ) {
					WP_CLI::error( "The attribute $taxonomy has no value $value. Add it to the attributes in data.php, or give the fact of the product another name." );
				}
				return $term->term_id;
			},
			$values
		) : $values
	);

	return $attribute;
}

/**
 * Lists what a shopper can choose from for one product.
 *
 * @param array $item Product in data.php.
 * @return array[] For each choice its key, the value it has, the price, the sale price, a note, whether it is in stock and the name of its picture.
 */
function gunnr_shop_choices( $item ) {
	$choices = array();
	$sale    = isset( $item['sale'] ) ? $item['sale'] : '';
	foreach ( isset( $item['sizes'] ) ? $item['sizes'] : array() as $size ) {
		$choices[] = array( 'pa_size', $size, $item['price'], $sale, '', ! in_array( $size, isset( $item['out'] ) ? $item['out'] : array(), true ) );
	}
	foreach ( isset( $item['ages'] ) ? $item['ages'] : array() as $age => $price ) {
		$choices[] = array( 'pa_age', $age, $price, '', '', true );
	}
	foreach ( isset( $item['editions'] ) ? $item['editions'] : array() as $edition => list( $price, $note ) ) {
		$choices[] = array( 'edition', $edition, $price, '', $note, true );
	}
	foreach ( isset( $item['colors'] ) ? $item['colors'] : array() as $color => $picture ) {
		$choices[] = array( 'color', $color, $item['price'], $sale, '', true, $picture );
	}

	return $choices;
}

$data = require gunnr_demo_folder() . '/shop/data.php';
gunnr_demo_sign_in();

gunnr_demo_settings(
	array(
		'woocommerce_coming_soon'                         => 'no',
		'woocommerce_store_address'                       => '14 Tallow Street',
		'woocommerce_store_city'                          => 'Port Ellery',
		'woocommerce_default_country'                     => 'US:OR',
		'woocommerce_store_postcode'                      => '',
		'woocommerce_currency'                            => 'USD',
		'woocommerce_weight_unit'                         => 'lbs',
		'woocommerce_dimension_unit'                      => 'in',
		'woocommerce_calc_taxes'                          => 'yes',
		'woocommerce_enable_coupons'                      => 'yes',
		'woocommerce_enable_guest_checkout'               => 'yes',
		'woocommerce_enable_checkout_login_reminder'      => 'yes',
		'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
		'woocommerce_enable_myaccount_registration'       => 'yes',
		'woocommerce_enable_reviews'                      => 'yes',
		'woocommerce_review_rating_verification_required' => 'no',
		'woocommerce_task_list_hidden'                    => 'yes',
		// Otherwise the checkout offers the same parcel for free and for $6.
		'woocommerce_shipping_hide_rates_when_free'       => 'yes',
		'woocommerce_onboarding_profile'                  => array( 'skipped' => true ),
		'woocommerce_catalog_columns'                     => 4,
		'woocommerce_catalog_rows'                        => 5,
		'woocommerce_notify_low_stock_amount'             => 3,
		'woocommerce_stock_format'                        => 'low_amount',
		'woocommerce_bacs_settings'                       => array(
			'enabled'      => 'yes',
			'title'        => 'Bank transfer',
			'description'  => 'We email you the details, and send the parcel when the money is here.',
			'instructions' => 'Use your order number as the reference.',
		),
		'woocommerce_cheque_settings'                     => array(
			'enabled'      => 'yes',
			'title'        => 'Check',
			'description'  => 'Send it to 14 Tallow Street. Yes, people still do.',
			'instructions' => 'Send your check to Gunnr, 14 Tallow Street, Port Ellery.',
		),
		'woocommerce_cod_settings'                        => array(
			'enabled'            => 'yes',
			'title'              => 'Pay when it arrives',
			'description'        => 'In cash, to the person with the parcel.',
			'instructions'       => 'Have the money ready. The person with the parcel has a bus to catch.',
			'enable_for_methods' => array(),
			'enable_for_virtual' => 'yes',
		),
	)
);

$author = gunnr_demo_find_author( 'nadir' )->ID;
WC_Install::create_pages();
foreach ( array(
	'cart'      => array( 'Cart', 'Your cart' ),
	'myaccount' => array( 'My account', 'Your account' ),
) as $name => list( $given, $wanted ) ) {
	if ( get_the_title( wc_get_page_id( $name ) ) === $given ) {
		wp_update_post(
			array(
				'ID'         => wc_get_page_id( $name ),
				'post_title' => $wanted,
			)
		);
	}
}

// The page Shop of the demo is one of the home pages of the theme, so the list of all products is called Everything.
$catalog = get_post( wc_get_page_id( 'shop' ) );
if ( $catalog && 'Shop' === $catalog->post_title && 'shop' === $catalog->post_name ) {
	wp_update_post(
		array(
			'ID'         => $catalog->ID,
			'post_title' => 'Everything',
			'post_name'  => 'everything',
		)
	);
}
if ( $catalog ) {
	// WooCommerce has read the address before the page got its new name, and the links to all products come from here.
	get_post_type_object( 'product' )->has_archive = urldecode( get_page_uri( $catalog->ID ) );
}

$shop_pages = array();
foreach ( $data['pages'] as $slug => $name ) {
	$shop_pages[ $slug ] = gunnr_demo_post(
		'shop-page-' . $slug,
		array(
			'post_type'      => 'page',
			'post_title'     => $name,
			'post_name'      => $slug,
			'post_content'   => gunnr_demo_content( 'shop/pages/' . $slug . '.html' ),
			'comment_status' => 'closed',
			'post_author'    => $author,
		)
	);
}
gunnr_demo_settings(
	array(
		'woocommerce_terms_page_id'          => $shop_pages['shop-terms'],
		'woocommerce_refund_returns_page_id' => $shop_pages['shipping-and-returns'],
	)
);

$zones = wp_list_pluck( WC_Shipping_Zones::get_zones(), 'zone_id', 'zone_name' );
if ( ! isset( $zones['United States'] ) ) {
	$zone = new WC_Shipping_Zone();
	$zone->set_zone_name( 'United States' );
	$zone->add_location( 'US', 'country' );
	$zone->save();
	foreach ( array(
		array(
			'free_shipping',
			'Standard, three to five days',
			array(
				'requires'   => 'min_amount',
				'min_amount' => '80',
			),
		),
		array( 'flat_rate', 'Standard, three to five days', array( 'cost' => '6' ) ),
		array( 'flat_rate', 'Tomorrow', array( 'cost' => '14' ) ),
	) as list( $method, $name, $options ) ) {
		$instance = $zone->add_shipping_method( $method );
		update_option( 'woocommerce_' . $method . '_' . $instance . '_settings', array( 'title' => $name ) + $options );
	}
}
global $wpdb;
// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- WooCommerce has no function that finds a tax rate by its name.
if ( ! $wpdb->get_var( "SELECT tax_rate_id FROM {$wpdb->prefix}woocommerce_tax_rates WHERE tax_rate_name = 'Taxes'" ) ) {
	WC_Tax::_insert_tax_rate(
		array(
			'tax_rate_country'  => 'US',
			'tax_rate_state'    => '',
			'tax_rate'          => '7.0000',
			'tax_rate_name'     => 'Taxes',
			'tax_rate_priority' => 1,
			'tax_rate_compound' => 0,
			'tax_rate_shipping' => 0,
			'tax_rate_order'    => 1,
			'tax_rate_class'    => '',
		)
	);
}

$images = array();
foreach ( $data['images'] as $name => $alt ) {
	$images[ $name ] = gunnr_demo_image( 'shop/' . $name, $alt );
}

$categories = array();
$position   = 0;
foreach ( $data['categories'] as $slug => list( $name, $description, $above ) ) {
	$categories[ $slug ] = gunnr_shop_term(
		$name,
		'product_cat',
		array(
			'slug'        => $slug,
			'description' => $description,
			'parent'      => $above ? $categories[ $above ] : 0,
		)
	);
	update_term_meta( $categories[ $slug ], 'order', $position++ );
}

foreach ( $data['attributes'] as $slug => list( $name, $values ) ) {
	$taxonomy = wc_attribute_taxonomy_name( $slug );
	if ( ! wc_attribute_taxonomy_id_by_name( $slug ) ) {
		wc_create_attribute(
			array(
				'name'         => $name,
				'slug'         => $slug,
				'has_archives' => true,
			)
		);
		delete_transient( 'wc_attribute_taxonomies' );
		WC_Cache_Helper::invalidate_cache_group( 'woocommerce-attributes' );
	}
	if ( ! taxonomy_exists( $taxonomy ) ) {
		register_taxonomy( $taxonomy, array( 'product' ), array( 'hierarchical' => false ) );
	}
	foreach ( $values as $order => $value ) {
		update_term_meta( gunnr_shop_term( $value, $taxonomy, array( 'slug' => sanitize_title( $slug . '-' . $value ) ) ), 'order', $order );
	}
}

// The shop shows them in this order, with the shirt on sale first.
$place = array_flip( array_merge( array( 'the-1987-shirt' ), array_diff( array_keys( $data['products'] ), array( 'the-1987-shirt' ) ) ) );

// Counting and writing once for all products is much faster than after each of them.
wp_defer_term_counting( true );
wc_transaction_query( 'start' );
$by_nadir = static function ( $post ) use ( $author ) {
	return array( 'post_author' => $author ) + $post;
};
add_filter( 'woocommerce_new_product_data', $by_nadir );

$products = array();
foreach ( $data['products'] as $slug => $item ) {
	$key     = 'shop-product-' . $slug;
	$found   = gunnr_demo_find( $key, 'product' );
	$choices = gunnr_shop_choices( $item );
	if ( $found && 'trash' === get_post_status( $found ) ) {
		wp_untrash_post( $found );
	}

	$product = $choices ? new WC_Product_Variable( $found ) : new WC_Product_Simple( $found );
	$text    = gunnr_demo_content( 'shop/products/' . $slug . '.html', array(), array( 'barber' => gunnr_demo_find( 'image-barber', 'attachment' ) ) );
	if ( '' === $text ) {
		foreach ( $item['text'] as $paragraph ) {
			$text .= "<!-- wp:paragraph -->\n<p>$paragraph</p>\n<!-- /wp:paragraph -->\n\n";
		}
	}
	$sku = $item['sku'];
	if ( ! wc_product_has_unique_sku( $found, $sku ) ) {
		WP_CLI::warning( sprintf( 'Another product of this site has the SKU %1$s, so “%2$s” goes without one.', $sku, $item['name'] ) );
		$sku = '';
	}
	$pictures = array();
	foreach ( $item['images'] as $name ) {
		$pictures[] = $images[ $name ];
	}

	$product->set_name( $item['name'] );
	$product->set_slug( $slug );
	$product->set_status( 'publish' );
	$product->set_sku( $sku );
	$product->set_short_description( $item['summary'] );
	$product->set_description( trim( $text ) );
	$product->set_category_ids(
		array_map(
			static function ( $name ) use ( $categories ) {
				return $categories[ $name ];
			},
			$item['categories']
		)
	);
	$product->set_image_id( $pictures ? $pictures[0] : '' );
	$product->set_gallery_image_ids( array_slice( $pictures, 1 ) );
	$product->set_featured( ! empty( $item['featured'] ) );
	$product->set_date_created( time() - $item['days'] * DAY_IN_SECONDS );
	$product->set_menu_order( $place[ $slug ] );
	$product->set_reviews_allowed( true );
	$product->set_virtual( ! empty( $item['virtual'] ) );
	$product->set_total_sales( $item['sales'] );
	$product->update_meta_data( GUNNR_DEMO_META, $key );

	$attributes = array();
	foreach ( array(
		'size' => isset( $item['sizes'] ) ? $item['sizes'] : array(),
		'age'  => isset( $item['ages'] ) ? array_keys( $item['ages'] ) : array(),
	) as $name => $values ) {
		if ( $values ) {
			$attributes[] = gunnr_shop_attribute( $name, $values, true );
		}
	}
	if ( isset( $item['printing'] ) ) {
		$attributes[] = gunnr_shop_attribute( 'Printing', $item['printing'], true );
	}
	if ( isset( $item['editions'] ) ) {
		$attributes[] = gunnr_shop_attribute( 'Edition', array_keys( $item['editions'] ), true );
	}
	if ( isset( $item['colors'] ) ) {
		$attributes[] = gunnr_shop_attribute( 'Color', array_keys( $item['colors'] ), true );
	}
	if ( isset( $item['issue'] ) ) {
		$attributes[] = gunnr_shop_attribute( 'Issue', array( $item['issue'] ) );
	}
	foreach ( isset( $item['facts'] ) ? $item['facts'] : array() as $name => $value ) {
		$attributes[] = gunnr_shop_attribute( $name, array( $value ) );
	}
	foreach ( array( 'season', 'player' ) as $name ) {
		if ( isset( $item[ $name ] ) ) {
			$attributes[] = gunnr_shop_attribute( $name, $item[ $name ] );
		}
	}
	$product->set_attributes( $attributes );

	if ( ! $choices ) {
		$product->set_regular_price( $item['price'] );
		$product->set_sale_price( isset( $item['sale'] ) ? $item['sale'] : '' );
	}
	$product->set_manage_stock( isset( $item['stock'] ) );
	if ( isset( $item['stock'] ) ) {
		$product->set_stock_quantity( $item['stock'] );
	} else {
		$product->set_stock_status( 'instock' );
	}

	$defaults = array();
	if ( isset( $item['chosen'] ) ) {
		$defaults['pa_size'] = sanitize_title( 'size-' . $item['chosen'] );
	}
	if ( isset( $item['printing'] ) ) {
		$defaults['printing'] = $item['printing'][0];
	}
	if ( isset( $item['editions'] ) ) {
		$defaults['edition'] = array_key_first( $item['editions'] );
	}
	if ( isset( $item['colors'] ) ) {
		$defaults['color'] = array_key_first( $item['colors'] );
	}
	$product->set_default_attributes( $defaults );

	$products[ $slug ] = $product->save();
	if ( (int) get_post_field( 'post_author', $products[ $slug ] ) !== $author ) {
		wp_update_post(
			array(
				'ID'          => $products[ $slug ],
				'post_author' => $author,
			)
		);
	}
	update_post_meta( $products[ $slug ], '_wp_page_template', empty( $item['read'] ) ? 'default' : 'single-product-to-read' );

	$kept = array();
	foreach ( $choices as $choice ) {
		list( $attribute, $value, $price, $sale, $note, $in_stock ) = $choice;

		$variation_key = 'shop-variation-' . $slug . '-' . sanitize_title( $value );
		$variation     = new WC_Product_Variation( gunnr_demo_find( $variation_key, 'product_variation' ) );
		$is_shared     = str_starts_with( $attribute, 'pa_' );
		$variation->set_parent_id( $products[ $slug ] );
		$variation->set_attributes(
			array( $attribute => $is_shared ? sanitize_title( substr( $attribute, 3 ) . '-' . $value ) : $value ) + ( isset( $item['printing'] ) ? array( 'printing' => '' ) : array() )
		);
		$variation->set_regular_price( $price );
		$variation->set_sale_price( $sale );
		$variation->set_date_on_sale_to( isset( $item['until'] ) ? wp_date( 'Y-m-d', time() + $item['until'] * DAY_IN_SECONDS ) : '' );
		$variation->set_image_id( isset( $choice[6] ) ? $images[ $choice[6] ] : '' );
		$variation->set_description( $note );
		$variation->set_virtual( 'Digital' === $value );
		$variation->set_stock_status( $in_stock ? 'instock' : 'outofstock' );
		$variation->set_status( 'publish' );
		$variation->update_meta_data( GUNNR_DEMO_META, $variation_key );
		$kept[] = $variation->save();
	}
	if ( $choices ) {
		foreach ( array_diff( wc_get_product( $products[ $slug ] )->get_children(), $kept ) as $id ) {
			if ( get_post_meta( $id, GUNNR_DEMO_META, true ) ) {
				wp_delete_post( $id, true );
			}
		}
		WC_Product_Variable::sync( $products[ $slug ] );
	}
}

remove_filter( 'woocommerce_new_product_data', $by_nadir );

foreach ( $data['products'] as $slug => $item ) {
	$product = wc_get_product( $products[ $slug ] );
	$find    = static function ( $names ) use ( $products ) {
		return array_map(
			static function ( $name ) use ( $products ) {
				return $products[ $name ];
			},
			$names
		);
	};
	$product->set_upsell_ids( $find( isset( $item['upsells'] ) ? $item['upsells'] : array() ) );
	$product->set_cross_sell_ids( $find( isset( $item['crosssells'] ) ? $item['crosssells'] : array() ) );
	$product->save();
}

foreach ( $data['reviews'] as $index => list( $slug, $name, $stars, $date, $text ) ) {
	$review = gunnr_demo_comment(
		'shop-review-' . $index,
		array(
			'comment_post_ID'      => $products[ $slug ],
			'comment_author'       => $name,
			'comment_author_email' => sanitize_title( $name ) . '@yourgroovydomain.com',
			'comment_content'      => $text,
			'comment_date'         => $date,
			'comment_date_gmt'     => get_gmt_from_date( $date ),
			'comment_type'         => 'review',
			'comment_approved'     => 1,
		)
	);
	update_comment_meta( $review, 'rating', $stars );
	update_comment_meta( $review, 'verified', 1 );
}
foreach ( $products as $id ) {
	$product = wc_get_product( $id );
	$product->set_rating_counts( WC_Comments::get_rating_counts_for_product( $product ) );
	$product->set_average_rating( WC_Comments::get_average_rating_for_product( $product ) );
	$product->set_review_count( WC_Comments::get_review_count_for_product( $product ) );
	$product->save();
}

list( $code, $amount, $note ) = $data['coupon'];
$found                        = gunnr_demo_find( 'shop-coupon', 'shop_coupon' );
if ( wc_get_coupon_id_by_code( $code, $found ) ) {
	WP_CLI::warning( sprintf( 'This site has a coupon %s of its own, which stays as it is.', strtoupper( $code ) ) );
} else {
	if ( $found && 'trash' === get_post_status( $found ) ) {
		wp_untrash_post( $found );
	}
	$coupon = new WC_Coupon( $found );
	$coupon->set_code( $code );
	$coupon->set_status( 'publish' );
	$coupon->set_description( $note );
	$coupon->set_discount_type( 'percent' );
	$coupon->set_amount( $amount );
	$coupon->update_meta_data( GUNNR_DEMO_META, 'shop-coupon' );
	$coupon->save();
}

wc_transaction_query( 'commit' );
wp_defer_term_counting( false );
wc_update_product_lookup_tables();
wc_delete_product_transients();
WC_Cache_Helper::get_transient_version( 'product', true );
wp_update_term_count_now( array_values( $categories ), 'product_cat' );
_wc_recount_terms_by_product( array_values( $products ) );

foreach ( $data['homes'] as $slug => list( $name, $patterns ) ) {
	$text = implode( "\n\n", array_map( 'gunnr_demo_shop_pattern', $patterns ) );
	if ( 'newsstand' === $slug ) {
		// Books in place of the largest category.
		$row   = gunnr_shop_rows( 1, gunnr_newest_issue() )[0];
		$books = gunnr_shop_row( get_term( $categories['books'], 'product_cat' ) );
		$text  = strtr(
			$text,
			array(
				$row['tax']                              => $books['tax'],
				esc_url( $row['url'] )                   => esc_url( $books['url'] ),
				esc_html( $row['more'] )                 => esc_html( $books['more'] ),
				'>' . esc_html( $row['name'] ) . '</h2>' => '>' . esc_html( $books['name'] ) . '</h2>',
				'href="#"'                               => 'href="' . esc_url( get_permalink( gunnr_demo_find( 'page-subscribe', 'page' ) ) ) . '"',
			)
		);
	}
	$home = gunnr_demo_post(
		'shop-home-' . $slug,
		array(
			'post_type'      => 'page',
			'post_title'     => $name,
			'post_name'      => $slug,
			'post_content'   => $text,
			'comment_status' => 'closed',
			'post_author'    => $author,
		)
	);
	gunnr_demo_forget_revisions( array( $home ) );
}

$magazine = require gunnr_demo_folder() . '/data.php';
$written  = array();
foreach ( array_keys( $magazine['pages'] ) as $slug ) {
	$written[ $slug ] = gunnr_demo_find( 'page-' . $slug, 'page' );
}
gunnr_demo_footer( $magazine, $written );
gunnr_demo_shop_link();
gunnr_demo_shop_parts();
flush_rewrite_rules();
wp_cache_flush();

WP_CLI::success( sprintf( 'Seeded %d products, %d categories, %d reviews. The coupon is %s.', count( $products ), count( $categories ), count( $data['reviews'] ), strtoupper( $code ) ) );
