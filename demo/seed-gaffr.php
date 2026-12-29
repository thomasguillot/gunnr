<?php
/**
 * Adds the Gaffr plugin's blocks to the home magazine: a live match, a match
 * report and the league table.
 *
 * Run with `wp eval-file` after seed.php, with Gaffr active. Without the plugin
 * it does nothing. Running it again starts the live match over, without
 * creating duplicates.
 *
 * @package Gunnr
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

if ( ! function_exists( 'gaffr_save_entry' ) ) {
	WP_CLI::warning( 'Gaffr is not active. Nothing was changed.' );
	return;
}

require_once __DIR__ . '/helpers.php';

$data    = require gunnr_demo_folder( 'home' ) . '/data.php';
$gaffr   = require gunnr_demo_folder() . '/gaffr/data.php';
$live    = $gaffr['live'];
$author  = gunnr_demo_find_author( $live['author'] );
$section = get_term_by( 'slug', $live['category'], 'category' );
if ( 'gunnr' !== get_stylesheet() || ! $author || ! $section ) {
	WP_CLI::error( 'Activate the gunnr theme and seed home first.' );
}

gunnr_demo_sign_in();
update_option( 'gunnr_demo_gaffr', 1 );

$images = array();
foreach ( $data['images'] as $name => $title ) {
	$images[ $name ] = gunnr_demo_image( $name, $title );
}
$images[ $live['image'] ] = gunnr_demo_image( $live['image'], $live['alt'] );

$now     = time();
$post_id = gunnr_demo_post(
	'post-live-match',
	array(
		'post_type'      => 'post',
		'comment_status' => 'closed',
		'post_title'     => $live['title'],
		'post_name'      => $live['slug'],
		'post_date'      => wp_date( 'Y-m-d H:i:s', $now - 100 * MINUTE_IN_SECONDS ),
		'post_author'    => $author->ID,
		'post_excerpt'   => $live['excerpt'],
		'post_content'   => gunnr_demo_content( 'posts/' . $live['slug'] . '.html', array(), $images ),
		'post_category'  => array( $section->term_id ),
	)
);
gunnr_demo_tags( $post_id, $live['tags'] );
set_post_thumbnail( $post_id, $images[ $live['image'] ] );

// The pages say that the match is on, so they come after it.
$ids = array();
foreach ( array( 'pages', 'posts' ) as $folder ) {
	foreach ( array_keys( $data[ $folder ] ) as $slug ) {
		$type = rtrim( $folder, 's' );
		$id   = gunnr_demo_find( $type . '-' . $slug, $type );
		if ( $id ) {
			$ids[ $folder ][ $slug ] = $id;
		}
	}
}
$urls = gunnr_demo_urls( $ids['pages'] + $ids['posts'] );
foreach ( $ids as $folder => $found ) {
	foreach ( $found as $slug => $id ) {
		$path = $folder . '/' . $slug . '.html';
		if ( 'pages' === $folder || is_readable( gunnr_demo_folder() . '/gaffr/' . $path ) ) {
			wp_update_post(
				wp_slash(
					array(
						'ID'           => $id,
						'post_content' => gunnr_demo_content( $path, $urls, $images ),
					)
				)
			);
		}
	}
}

gunnr_demo_forget_revisions( array_merge( array( $post_id ), array_values( $ids['pages'] ), array_values( $ids['posts'] ) ) );

gunnr_demo_footer( $data, $ids['pages'] );

$old = get_posts(
	array(
		'post_type'   => 'gaffr_entry',
		'post_parent' => $post_id,
		'post_status' => array( 'publish', 'trash' ),
		'fields'      => 'ids',
		'numberposts' => -1,
	)
);
foreach ( $old as $entry_id ) {
	wp_delete_post( $entry_id, true );
}
foreach ( $gaffr['entries'] as $row ) {
	list( $minute, $kind, $text, $pinned, $ago, $team, $player, $off ) = array_pad( $row, 8, '' );

	$entry = gaffr_save_entry(
		$post_id,
		$gaffr['liveblog'],
		array(
			'minute'    => $minute,
			'kind'      => $kind,
			'content'   => $text,
			'pinned'    => $pinned,
			'team'      => $team,
			'player'    => $player,
			'playerOff' => $off,
			'date'      => $now - $ago * MINUTE_IN_SECONDS,
		)
	);
	if ( is_wp_error( $entry ) ) {
		WP_CLI::error( $entry );
	}
}
gaffr_update_state( $post_id, $gaffr['liveblog'], array( 'status' => 'live' ) );
delete_post_meta( $post_id, '_gaffr_liveblog_score_' . $gaffr['liveblog'] );

wp_cache_flush();

WP_CLI::success( sprintf( 'Seeded a live match with %d entries, a match report and the league table. The match is at %s', count( $gaffr['entries'] ), get_permalink( $post_id ) ) );
