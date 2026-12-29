<?php
/**
 * Fills the shop with products for tests/shop-patterns.mjs and creates a page from every shop pattern, or with
 * "remove" deletes them again. Prints the addresses as JSON.
 *
 * Usage: wp eval-file tests/shop-patterns.php <number of products>|remove
 *
 * @package Gunnr
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- wp eval-file runs this inside a function.

wp_set_current_user( 1 );
foreach ( get_option( 'gunnr_test_shop_patterns', array() ) as $created ) {
	wp_delete_post( $created, true );
}
foreach ( get_option( 'gunnr_test_shop_terms', array() ) as $created ) {
	wp_delete_term( $created, 'product_cat' );
}
delete_option( 'gunnr_test_shop_patterns' );
delete_option( 'gunnr_test_shop_terms' );
if ( 'remove' === $args[0] ) {
	return;
}

$number = (int) $args[0];
$made   = array();
$terms  = array();
$long   = 'Donaudampfschifffahrtsgesellschaftskapitän and the encyclopedia of everything between the harbor and the hill';
$labels = array( 'Shirts', 'Neighborhood encyclopedias', 'Prints', 'Donaudampfschifffahrt', 'Books', 'Hats', 'Small things', 'Tea', 'Back issues', 'Wool', 'For children' );
foreach ( array_slice( $labels, 0, max( 1, min( count( $labels ), intdiv( $number, 5 ) + 1 ) ) ) as $name ) {
	$known   = term_exists( $name, 'product_cat' );
	$terms[] = (int) ( $known ? $known : wp_insert_term( $name, 'product_cat' ) )['term_id'];
}

for ( $index = 0; $index < $number; $index++ ) {
	// The second one has a range of prices.
	$product = 1 === $index ? new WC_Product_Grouped() : new WC_Product_Simple();
	$product->set_props(
		array(
			'name'              => 0 === $index % 3 ? "$long, number $index" : "Thing $index",
			'regular_price'     => 0 === $index ? '1250.50' : ( 1 === $index % 7 ? '1234567.89' : 10 + $index ),
			'sale_price'        => 1 === $index % 4 ? 8 + intdiv( $index, 2 ) : '',
			'short_description' => 'One line about it, and a little more than that.',
			'stock_status'      => 4 === $index % 6 ? 'outofstock' : 'instock',
			'total_sales'       => $number > 10 ? $index : 0,
			'featured'          => 0 === $index,
			'category_ids'      => $terms ? array( $terms[ $index % count( $terms ) ] ) : array(),
			'date_created'      => time() - $index * HOUR_IN_SECONDS,
		)
	);
	$made[] = $product->save();
}
if ( $number > 3 ) {
	$group = wc_get_product( $made[1] );
	$group->set_children( array( $made[2], $made[3] ) );
	$group->save();
}
wc_update_product_lookup_tables();
wc_delete_product_transients();
WC_Cache_Helper::get_transient_version( 'product', true );
WC_Cache_Helper::get_transient_version( 'product_query', true );
_wc_recount_terms_by_product( $made );
update_option( 'woocommerce_coming_soon', 'no' );

$shown = array();
foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
	if ( in_array( 'gunnr-shop', $pattern['categories'] ?? array(), true ) ) {
		$shown[ $pattern['name'] ] = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_title'   => 'Test ' . $pattern['title'],
				'post_content' => wp_slash( $pattern['content'] ),
				'post_status'  => 'publish',
			)
		);
	}
}
update_option( 'gunnr_test_shop_patterns', array_merge( $made, array_values( $shown ) ) );
update_option( 'gunnr_test_shop_terms', $terms );

echo wp_json_encode( array_map( 'get_permalink', $shown ) );
