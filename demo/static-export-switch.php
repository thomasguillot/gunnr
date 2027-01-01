<?php
/**
 * Plugin Name: Gunnr Static Export Switch
 * Description: Demo only. Lets demo/export-static.py, or a browser, ask for the site in another style or without its live matches.
 *
 * It does nothing unless the request has the cookie wp_static_export. That holds
 * the name of a file in the theme's styles folder without its number, "nolive",
 * or both, for example wp_static_export=away.nolive. It changes nothing that
 * is saved.
 * The name starts with "wp" so that page caches leave such requests alone.
 *
 * @package Gunnr
 */

if ( ! defined( 'ABSPATH' ) || ! isset( $_COOKIE['wp_static_export'] ) ) {
	return;
}

( static function () {
	$asked  = explode( '.', preg_replace( '/[^a-z.-]/', '', (string) wp_unslash( $_COOKIE['wp_static_export'] ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- Checked above, and reduced to letters.
	$wanted = array();
	$style  = null;
	foreach ( $asked as $word ) {
		if ( 'nolive' === $word ) {
			$wanted[] = $word;
		} elseif ( 'home' === $word ) {
			// Home is what theme.json says on its own, so the saved style is left out.
			$wanted[] = $word;
			$style    = array( 'version' => 3 );
		} elseif ( '' !== $word ) {
			$files = glob( get_theme_root() . '/gunnr/styles/[0-9][0-9]-' . $word . '.json' );
			if ( $files ) {
				$wanted[] = $word;
				$style    = wp_json_file_decode( $files[0], array( 'associative' => true ) );
			}
		}
	}
	if ( ! $wanted ) {
		return;
	}

	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- Page cache plugins read it.
	}
	if ( ! headers_sent() ) {
		header( 'X-Static-Export: ' . implode( '.', $wanted ) );
	}
	add_action( 'init', 'nocache_headers' );

	if ( $style ) {
		add_filter(
			'wp_theme_json_data_user',
			static function () use ( $style ) {
				return new WP_Theme_JSON_Data( $style, 'custom' );
			}
		);
	}

	if ( ! in_array( 'nolive', $wanted, true ) ) {
		return;
	}

	// Live scores and the table ask the server for news, so the pages with them go back to typed ones.
	add_filter(
		'the_content',
		static function ( $content ) {
			$plain = is_page() ? get_post_meta( get_the_ID(), '_gunnr_demo_plain', true ) : '';
			return $plain ? $plain : $content;
		},
		1
	);

	// Entries keep arriving from the server, which a static copy does not have.
	add_action(
		'pre_get_posts',
		static function ( $query ) {
			global $wpdb;
			static $live = null;
			if ( null === $live ) {
				$live = array_map( 'intval', $wpdb->get_col( "SELECT post_id FROM $wpdb->postmeta WHERE meta_key = '_gunnr_demo_key' AND meta_value LIKE 'post-live-%'" ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			}
			if ( ! $live ) {
				return;
			}
			$query->set( 'post__not_in', array_merge( (array) $query->get( 'post__not_in' ), $live ) );
			if ( $query->get( 'post__in' ) ) {
				$left = array_diff( array_map( 'intval', (array) $query->get( 'post__in' ) ), $live );
				$query->set( 'post__in', $left ? $left : array( 0 ) );
			}
		}
	);
} )();
