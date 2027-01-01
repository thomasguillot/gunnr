<?php
/**
 * Adds the Gaffr plugin to the home magazine: the league with its matches, two
 * live blogs, and Gaffr's blocks on the front page, in two pages and in two
 * stories.
 *
 * Run with `wp eval-file` after seed.php, with Gaffr active. Without the plugin
 * it does nothing. Running it again starts the matches over, without creating
 * duplicates.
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

$data  = require gunnr_demo_folder( 'home' ) . '/data.php';
$gaffr = require gunnr_demo_folder() . '/gaffr/data.php';
if ( 'gunnr' !== get_stylesheet() || ! gunnr_demo_find_author( 'marisol' ) || ! gunnr_demo_find( 'page-home', 'page' ) ) {
	WP_CLI::error( 'Activate the gunnr theme and seed home first.' );
}

gunnr_demo_sign_in();
update_option( 'gunnr_demo_gaffr', 1 );

$images = array();
foreach ( array_keys( $data['images'] ) as $name ) {
	$images[ $name ] = gunnr_demo_find( 'image-' . $name, 'attachment' );
}

$now     = time();
$teams   = array();
$columns = array( 'played', 'won', 'drawn', 'lost', 'for', 'against', 'points' );
foreach ( $gaffr['league']['teams'] as $slug => $row ) {
	$name    = array_shift( $row );
	$teams[] = array(
		'id'    => $slug,
		'name'  => $name,
		'crest' => array(
			'url' => gunnr_demo_crest( $slug ),
			'alt' => '',
		),
		'start' => array_combine( $columns, $row ),
	);
}
$zones = array();
foreach ( $gaffr['league']['zones'] as list( $label, $from, $to ) ) {
	$zones[] = compact( 'label', 'from', 'to' );
}
$league = gunnr_demo_post(
	'gaffr-league',
	array(
		'post_type'    => 'gaffr_competition',
		'post_title'   => $gaffr['league']['title'],
		'post_name'    => $gaffr['league']['slug'],
		'post_content' => get_comment_delimited_block_content( 'gaffr/competition', compact( 'teams', 'zones' ), '' ),
	)
);

// Gaffr creates the matches and entries, so the mark comes from here.
add_action(
	'wp_insert_post',
	static function ( $id, $post, $update ) {
		if ( ! $update && in_array( $post->post_type, array( 'gaffr_match', 'gaffr_entry' ), true ) ) {
			add_post_meta( $id, GUNNR_DEMO_META, str_replace( '_', '-', $post->post_type ), true );
		}
	},
	0,
	3
);

// Matches and entries start over, because their times count back from now. Those without the mark stay.
$clear = static function ( $type, $parent_id ) {
	foreach ( get_posts(
		array(
			'post_type'   => $type,
			'post_parent' => $parent_id,
			'post_status' => array( 'publish', 'trash' ),
			'meta_key'    => GUNNR_DEMO_META,
			'fields'      => 'ids',
			'numberposts' => -1,
		)
	) as $old_id ) {
		wp_delete_post( $old_id, true );
	}
};
$clear( 'gaffr_match', $league );
$skip = static function ( $error ) {
	if ( 'gaffr_team_busy' !== $error->get_error_code() ) {
		WP_CLI::error( $error );
	}
	WP_CLI::warning( $error->get_error_message() . ' It stays, and the demo goes without its own.' );
};

// One count at the end of each live blog is enough, and much faster in Playground.
remove_action( 'gaffr_entry_saved', 'gaffr_sync_match_of_entry', 20 );
remove_action( 'gaffr_entry_deleted', 'gaffr_sync_match_of_entry', 20 );
// A story that looks for its match would take one of somebody else with the same teams.
remove_action( 'wp_after_insert_post', 'gaffr_sync_matches_of_post', 10 );

$entries = 0;
foreach ( $gaffr['matches'] as $key => $game ) {
	if ( ! isset( $images[ $game['image'] ] ) ) {
		$images[ $game['image'] ] = gunnr_demo_image( $game['image'], $game['alt'] );
	}
	$kickoff = $now - $game['kickoff'] * MINUTE_IN_SECONDS;
	$post_id = gunnr_demo_post(
		'post-' . $key,
		array(
			'post_type'      => 'post',
			'comment_status' => 'closed',
			'post_title'     => $game['title'],
			'post_name'      => $game['slug'],
			'post_date'      => wp_date( 'Y-m-d H:i:s', $now - $game['posted'] * MINUTE_IN_SECONDS ),
			'post_author'    => gunnr_demo_find_author( $game['author'] )->ID,
			'post_excerpt'   => $game['excerpt'],
			'post_content'   => str_replace( '{{kickoff}}', $kickoff, gunnr_demo_content( 'posts/' . $game['slug'] . '.html', array(), $images ) ),
			'post_category'  => array( get_term_by( 'slug', $game['category'], 'category' )->term_id ),
		)
	);
	gunnr_demo_tags( $post_id, $game['tags'] );
	set_post_thumbnail( $post_id, $images[ $game['image'] ] );
	gunnr_demo_forget_revisions( array( $post_id ) );

	// An earlier version of the demo put no mark on its entries. Their text says which they are.
	$texts = array_map( 'gaffr_kses_entry', array_column( $game['entries'], 2 ) );
	foreach ( get_posts(
		array(
			'post_type'   => 'gaffr_entry',
			'post_parent' => $post_id,
			'post_status' => array( 'publish', 'trash' ),
			'numberposts' => -1,
			'meta_query'  => array(
				array(
					'key'     => GUNNR_DEMO_META,
					'compare' => 'NOT EXISTS',
				),
			),
		)
	) as $unmarked ) {
		if ( in_array( $unmarked->post_content, $texts, true ) ) {
			add_post_meta( $unmarked->ID, GUNNR_DEMO_META, 'gaffr-entry', true );
		}
	}
	$clear( 'gaffr_entry', $post_id );

	foreach ( $game['entries'] as $row ) {
		list( $minute, $kind, $text, $pinned, $ago, $team, $player, $off ) = array_pad( $row, 8, '' );

		$entry = gaffr_save_entry(
			$post_id,
			$game['liveblog'],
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
		++$entries;
	}

	$last = $now - end( $game['entries'] )[4] * MINUTE_IN_SECONDS;
	update_post_meta(
		$post_id,
		'_gaffr_liveblog_' . $game['liveblog'],
		array(
			'status'   => $game['status'],
			'started'  => $now - $game['entries'][0][4] * MINUTE_IN_SECONDS,
			'ended'    => 'ended' === $game['status'] ? $last : 0,
			'modified' => $last,
		)
	);
	delete_post_meta( $post_id, '_gaffr_liveblog_score_' . $game['liveblog'] );

	$link  = gaffr_get_liveblog_link( get_post_field( 'post_content', $post_id, 'raw' ), $game['liveblog'] );
	$added = gaffr_create_match( $league, array( 'round' => $gaffr['league']['round'] ) + $link, 'liveblog' );
	if ( is_wp_error( $added ) ) {
		$skip( $added );
		continue;
	}
	gaffr_write_match(
		$added['id'],
		array(
			'liveblog' => $post_id . '/' . $game['liveblog'],
			'asked'    => $kickoff,
		)
	);
	gaffr_sync_match( $post_id, $game['liveblog'] );
}

foreach ( $gaffr['typed'] as list( $home, $away, $ago, $changes ) ) {
	$added = gaffr_create_match(
		$league,
		array(
			'home'    => $home,
			'away'    => $away,
			'kickoff' => $now - $ago * MINUTE_IN_SECONDS,
			'round'   => $gaffr['league']['round'],
		)
	);
	if ( is_wp_error( $added ) ) {
		$skip( $added );
		continue;
	}
	$changed = gaffr_update_match( $league, $added['id'], $changes );
	if ( is_wp_error( $changed ) ) {
		WP_CLI::error( $changed );
	}
}

// The pages show the league, so they come after it.
$ids = array();
foreach ( array( 'pages', 'posts' ) as $folder ) {
	$ids[ $folder ] = array();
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
	foreach ( array_keys( $found ) as $slug ) {
		if ( ! is_readable( gunnr_demo_folder() . '/gaffr/' . $folder . '/' . $slug . '.html' ) ) {
			unset( $found[ $slug ] );
		}
	}
	gunnr_demo_write( $folder, $found, $urls, $images );
}
gunnr_demo_shop_parts();
gunnr_demo_footer( $data, $ids['pages'] );

wp_cache_flush();

WP_CLI::success( sprintf( 'Seeded the league, %1$d live blogs with %2$d entries, and the pages and stories that show them. The live match is at %3$s', count( $gaffr['matches'] ), $entries, get_permalink( $post_id ) ) );
