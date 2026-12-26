<?php
/**
 * Seeds a Gunnr demo site with one of three fictional magazines.
 *
 * Run with `wp eval-file` on a site that has Gunnr active, followed by the name
 * of the magazine's folder, such as two-blocks-over. Without a name it is
 * ellery-post. Running it again puts the demo content back as written here,
 * without creating duplicates. Seeding another magazine replaces the one there.
 *
 * @package Gunnr
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

if ( 'gunnr' !== get_stylesheet() ) {
	WP_CLI::error( 'Activate the gunnr theme first.' );
}

require_once __DIR__ . '/helpers.php';

$magazine = isset( $args[0] ) ? $args[0] : 'ellery-post';
$data     = require gunnr_demo_folder( $magazine ) . '/data.php';
if ( ! file_exists( gunnr_demo_folder() . '/gaffr/data.php' ) ) {
	delete_option( 'gunnr_demo_gaffr' );
}

gunnr_demo_sign_in();
gunnr_demo_settings(
	$data['site'] + array(
		'timezone_string'        => 'America/New_York',
		'date_format'            => 'F j, Y',
		'time_format'            => 'g:i A',
		'posts_per_page'         => 10,
		'default_comment_status' => 'open',
		'thread_comments'        => 1,
		'page_comments'          => 0,
		'permalink_structure'    => '/%postname%/',
	)
);

global $wp_rewrite;
$wp_rewrite->init();

// The two that WordPress comes with, as long as nobody has edited them.
foreach ( array(
	1 => 'hello-world',
	2 => 'sample-page',
) as $id => $slug ) {
	$sample = get_post( $id );
	if ( $sample && $slug === $sample->post_name && 'publish' === $sample->post_status && $sample->post_date === $sample->post_modified ) {
		wp_update_post(
			array(
				'ID'          => $id,
				'post_status' => 'draft',
			)
		);
	}
}

$images = array();
foreach ( $data['images'] as $name => $title ) {
	$images[ $name ] = gunnr_demo_image( $name, $title );
}

$authors = array();
foreach ( $data['authors'] as $name => $details ) {
	$authors[ $name ] = gunnr_demo_author( $name, $details );
}

$portraits     = array();
$avatar_plugin = gunnr_demo_avatar_plugin();
if ( $avatar_plugin ) {
	foreach ( $data['authors'] as $name => list( $first, $last ) ) {
		$portraits[] = gunnr_demo_avatar( $avatar_plugin, $authors[ $name ], sanitize_title( $first . ' ' . $last ) );
	}
}

$categories = array();
foreach ( $data['categories'] as $name => list( $slug, $description ) ) {
	$categories[ $name ] = gunnr_demo_section( $name, $slug, $description );
}

$pages = array();
foreach ( $data['pages'] as $slug => $title ) {
	$pages[ $slug ] = gunnr_demo_post(
		'page-' . $slug,
		array(
			'post_type'      => 'page',
			'post_title'     => $title,
			'post_name'      => $slug,
			'comment_status' => 'closed',
			'post_author'    => reset( $authors ),
		)
	);
	update_post_meta( $pages[ $slug ], '_wp_page_template', in_array( $slug, $data['plain'], true ) ? 'page-no-title' : 'default' );
}
gunnr_demo_settings(
	array(
		'show_on_front'  => 'page',
		'page_on_front'  => $pages['home'],
		'page_for_posts' => $pages['latest'],
	)
);

$posts  = array();
$sticky = array();
foreach ( $data['posts'] as $slug => $post ) {
	$posts[ $slug ] = gunnr_demo_post(
		'post-' . $slug,
		array(
			'post_type'      => 'post',
			'comment_status' => 'open',
			'post_title'     => $post['title'],
			'post_name'      => $slug,
			'post_date'      => $post['date'],
			'post_author'    => $authors[ $post['author'] ],
			'post_excerpt'   => $post['excerpt'],
			'post_category'  => array( $categories[ $post['category'] ] ),
		)
	);
	gunnr_demo_tags( $posts[ $slug ], $post['tags'] );
	set_post_thumbnail( $posts[ $slug ], $images[ $post['image'] ] );
	update_post_meta( $posts[ $slug ], '_wp_page_template', isset( $post['template'] ) ? $post['template'] : 'default' );
	if ( ! empty( $post['sticky'] ) ) {
		$sticky[] = $posts[ $slug ];
	}
}

// Stories that somebody else made sticky stay so.
foreach ( get_option( 'sticky_posts', array() ) as $id ) {
	if ( ! get_post_meta( $id, GUNNR_DEMO_META, true ) ) {
		$sticky[] = $id;
	}
}
update_option( 'sticky_posts', $sticky );

// They link to each other, so their text comes once all of them have an address.
$urls = gunnr_demo_urls( $pages + $posts );
foreach ( array(
	'pages/' => $pages,
	'posts/' => $posts,
) as $folder => $ids ) {
	foreach ( $ids as $slug => $id ) {
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $id,
					'post_content' => gunnr_demo_content( $folder . $slug . '.html', $urls, $images ),
				)
			)
		);
	}
}

$comments = array();
foreach ( $data['comments'] as $key => list( $slug, $parent, $name, $date, $text ) ) {
	$found  = get_comments(
		array(
			'meta_key'   => GUNNR_DEMO_META,
			'meta_value' => $key,
			'status'     => array( 'all', 'trash', 'post-trashed' ),
		)
	);
	$author = isset( $authors[ $name ] ) ? get_userdata( $authors[ $name ] ) : null;
	$args   = array(
		'comment_post_ID'      => $posts[ $slug ],
		'comment_parent'       => $parent ? $comments[ $parent ] : 0,
		'comment_author'       => $author ? $author->display_name : $name,
		'comment_author_email' => $author ? $author->user_email : sanitize_title( $name ) . '@yourgroovydomain.com',
		'user_id'              => $author ? $author->ID : 0,
		'comment_content'      => $text,
		'comment_date'         => $date,
		'comment_date_gmt'     => get_gmt_from_date( $date ),
		'comment_approved'     => 1,
	);
	if ( $found ) {
		$args['comment_ID'] = $found[0]->comment_ID;
		wp_update_comment( wp_slash( $args ) );
		$comments[ $key ] = (int) $found[0]->comment_ID;
	} else {
		$comments[ $key ] = wp_insert_comment( wp_slash( $args ) );
		add_comment_meta( $comments[ $key ], GUNNR_DEMO_META, $key );
	}
}

$links = array();
foreach ( $data['menu'] as $slug ) {
	$section = get_term_by( 'slug', $slug, 'category' );
	$links[] = '<!-- wp:navigation-link ' . wp_json_encode(
		array(
			'label' => $section->name,
			'type'  => 'category',
			'id'    => $section->term_id,
			'url'   => get_term_link( $section ),
			'kind'  => 'taxonomy',
		),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
	) . ' /-->';
}

// The theme's Navigation blocks name no menu, and WordPress gives them the newest.
$menu   = gunnr_demo_post(
	'menu-primary',
	array(
		'post_type'    => 'wp_navigation',
		'post_title'   => 'Primary',
		'post_name'    => 'primary',
		'post_date'    => current_time( 'mysql' ),
		'post_content' => implode( "\n", $links ),
	)
);
$newest = get_posts( array( 'post_type' => 'wp_navigation' ) )[0];
if ( $newest->ID !== $menu ) {
	// A menu made just before the time zone changed is ahead of the clock. wp_update_post() would schedule this one.
	global $wpdb;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- See above. The cache is cleared below.
	$wpdb->update( $wpdb->posts, array( 'post_date' => gmdate( 'Y-m-d H:i:s', strtotime( $newest->post_date ) + 1 ) ), array( 'ID' => $menu ) );
	clean_post_cache( $menu );
}

// The live match is all Gaffr blocks, so without the plugin there is nothing to show.
$live = gunnr_demo_live_match();
foreach ( $live as $item ) {
	wp_update_post(
		array(
			'ID'          => $item->ID,
			'post_status' => gunnr_demo_has_gaffr() ? 'publish' : 'draft',
		)
	);
}

$keep = array_merge( array_values( $posts ), array_values( $pages ), array_values( $images ), $portraits );
if ( $live && file_exists( gunnr_demo_folder() . '/gaffr/data.php' ) ) {
	array_push( $keep, $live[0]->ID, get_post_thumbnail_id( $live[0] ) );
}
gunnr_demo_clean( $data, $keep, $authors );
gunnr_demo_style( $data['style'] );

// export-static.py needs this to choose a style and to leave out the live match.
if ( ! wp_mkdir_p( WPMU_PLUGIN_DIR ) || ! copy( __DIR__ . '/static-export-switch.php', WPMU_PLUGIN_DIR . '/gunnr-static-export-switch.php' ) ) {
	WP_CLI::warning( 'Could not install the static export switch in ' . WPMU_PLUGIN_DIR );
}

$wp_rewrite->flush_rules();
wp_cache_flush();

WP_CLI::success(
	sprintf(
		'Seeded ' . $data['site']['blogname'] . ': %d pages, %d posts, %d comments, %d images and %d authors.',
		count( $pages ),
		count( $posts ),
		count( $comments ),
		count( $images ),
		count( $authors )
	)
);
