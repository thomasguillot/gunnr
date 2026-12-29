<?php
/**
 * Creates a page from every full page pattern for tests/page-patterns.mjs, or with "remove" deletes them again.
 * Prints the addresses as JSON. With "style" and a name, gives the site that style.
 *
 * Usage: wp eval-file tests/page-patterns.php [remove|style <name>]
 *
 * @package Gunnr
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- wp eval-file runs this inside a function.

if ( array( 'remove' ) === $args ) {
	foreach ( get_option( 'gunnr_test_page_patterns', array() ) as $created ) {
		wp_delete_post( $created, true );
	}
	delete_option( 'gunnr_test_page_patterns' );
	return;
}

if ( isset( $args[1] ) && 'style' === $args[0] ) {
	require_once dirname( __DIR__ ) . '/demo/helpers.php';
	wp_set_current_user( 1 );
	gunnr_demo_style( $args[1] );
	delete_option( 'gunnr_demo_before' );
	return;
}

wp_set_current_user( 1 );
$made = array();
foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
	if ( in_array( 'gunnr-pages', $pattern['categories'] ?? array(), true ) ) {
		$made[ $pattern['name'] ] = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_title'   => 'Test ' . $pattern['title'],
				'post_content' => wp_slash( $pattern['content'] ),
				'post_status'  => 'publish',
			)
		);
	}
}
update_option( 'gunnr_test_page_patterns', array_values( $made ) );

echo wp_json_encode( array_map( 'get_permalink', $made ) );
