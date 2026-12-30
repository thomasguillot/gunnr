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
	// A typeset on top, saved as the Site Editor saves it.
	if ( isset( $args[2] ) ) {
		$typeset = wp_list_filter( WP_Theme_JSON_Resolver::get_style_variations(), array( 'title' => ucfirst( $args[2] ) ) );
		if ( ! $typeset ) {
			WP_CLI::error( 'No such typeset: ' . $args[2] );
		}
		$saved = WP_Theme_JSON_Resolver::get_user_data_from_wp_global_styles( wp_get_theme(), true );
		$json  = array_replace_recursive( json_decode( $saved['post_content'], true ), array_diff_key( reset( $typeset ), array( 'title' => true ) ) );
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $saved['ID'],
					'post_content' => wp_json_encode( $json ),
				)
			)
		);
		wp_clean_theme_json_cache();
	}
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
