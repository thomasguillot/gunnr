<?php
/**
 * Plugin Name: Gunnr Static Export Switch
 * Description: Demo only. Lets demo/export-static.py, or a browser, ask for the site in another kit.
 *
 * It does nothing unless the request has the cookie wp_static_export, which
 * holds the name of a file in the theme's styles folder without its number,
 * for example wp_static_export=banana. It changes nothing that is saved.
 * The name starts with "wp" so that page caches leave such requests alone.
 *
 * @package Gunnr
 */

if ( ! defined( 'ABSPATH' ) || ! isset( $_COOKIE['wp_static_export'] ) ) {
	return;
}

( static function () {
	$asked = preg_replace( '/[^a-z-]/', '', (string) wp_unslash( $_COOKIE['wp_static_export'] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$files = glob( get_theme_root() . '/gunnr/styles/[0-9][0-9]-' . $asked . '.json' );
	if ( '' === $asked || ( 'home' !== $asked && ! $files ) ) {
		return;
	}

	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	if ( ! headers_sent() ) {
		header( 'X-Static-Export: ' . $asked );
	}
	add_action( 'init', 'nocache_headers' );

	// Home is what theme.json says on its own, so the saved style is left out.
	$style = $files ? wp_json_file_decode( $files[0], array( 'associative' => true ) ) : array( 'version' => 3 );
	add_filter(
		'wp_theme_json_data_user',
		static function () use ( $style ) {
			return new WP_Theme_JSON_Data( $style, 'custom' );
		}
	);
} )();
