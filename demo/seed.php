<?php
/**
 * Seeds the Gunnr demo site, a fictional soccer magazine.
 *
 * Run with `wp eval-file` on a site that has Gunnr active. Running it again
 * puts the demo content back as written here, without creating duplicates.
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

$data = require __DIR__ . '/content/data.php';

$admins = get_users(
	array(
		'role'    => 'administrator',
		'orderby' => 'ID',
		'number'  => 1,
		'fields'  => 'ID',
	)
);
wp_set_current_user( (int) $admins[0] );

foreach ( $data['site'] as $option => $value ) {
	update_option( $option, $value );
}
update_option( 'timezone_string', 'America/New_York' );
update_option( 'date_format', 'F j, Y' );
update_option( 'posts_per_page', 10 );
update_option( 'default_comment_status', 'open' );
update_option( 'thread_comments', 1 );
update_option( 'page_comments', 0 );

global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );

foreach ( array(
	'post' => 'hello-world',
	'page' => 'sample-page',
) as $type => $slug ) {
	$default = get_page_by_path( $slug, OBJECT, $type );
	if ( $default && 'publish' === $default->post_status ) {
		wp_update_post(
			array(
				'ID'          => $default->ID,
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
foreach ( $data['authors'] as $login => list( $first, $last, $bio ) ) {
	$user = get_user_by( 'login', $login );
	$args = array(
		'user_login'   => $login,
		'user_email'   => $login . '@yourgroovydomain.com',
		'first_name'   => $first,
		'last_name'    => $last,
		'display_name' => $first . ' ' . $last,
		'nickname'     => $first . ' ' . $last,
		'description'  => $bio,
	);
	if ( $user ) {
		$args['ID'] = $user->ID;
		$id         = wp_update_user( $args );
	} else {
		$args['user_pass'] = wp_generate_password( 32 );
		$args['role']      = 'author';
		$id                = wp_insert_user( $args );
	}
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $login . ': ' . $id->get_error_message() );
	}
	$authors[ $login ] = $id;
}

$avatar_plugin = gunnr_demo_avatar_plugin();
if ( $avatar_plugin ) {
	foreach ( $data['authors'] as $login => list( $first, $last ) ) {
		gunnr_demo_avatar( $avatar_plugin, $authors[ $login ], sanitize_title( $first . ' ' . $last ) );
	}
}

$pages = array();
$urls  = array();
foreach ( $data['pages'] as $slug => $title ) {
	$pages[ $slug ] = gunnr_demo_post(
		'page-' . $slug,
		array(
			'post_type'      => 'page',
			'post_title'     => $title,
			'post_name'      => $slug,
			'comment_status' => 'closed',
			'post_author'    => $authors['marisol'],
		)
	);
	$urls[ $slug ]  = wp_make_link_relative( home_url( '/' . ( 'home' === $slug ? '' : $slug . '/' ) ) );
}
foreach ( $pages as $slug => $id ) {
	wp_update_post(
		wp_slash(
			array(
				'ID'           => $id,
				'post_content' => gunnr_demo_content( 'pages/' . $slug . '.html', $urls, $images ),
			)
		)
	);
	if ( in_array( $slug, $data['plain'], true ) ) {
		update_post_meta( $id, '_wp_page_template', 'page-no-title' );
	}
}

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $pages['home'] );
update_option( 'page_for_posts', $pages['latest'] );

$categories = array();
foreach ( $data['categories'] as $name => list( $slug, $description ) ) {
	$term = get_term_by( 'slug', $slug, 'category' );
	$args = array(
		'slug'        => $slug,
		'description' => $description,
	);
	$term = $term ? wp_update_term( $term->term_id, 'category', array_merge( $args, array( 'name' => $name ) ) ) : wp_insert_term( $name, 'category', $args );
	if ( is_wp_error( $term ) ) {
		WP_CLI::error( $name . ': ' . $term->get_error_message() );
	}
	$categories[ $name ] = (int) $term['term_id'];
}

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
			'post_content'   => gunnr_demo_content( 'posts/' . $slug . '.html', $urls, $images ),
			'post_category'  => array( $categories[ $post['category'] ] ),
		)
	);
	wp_set_post_terms( $posts[ $slug ], $post['tags'], 'post_tag' );
	set_post_thumbnail( $posts[ $slug ], $images[ $post['image'] ] );
	update_post_meta( $posts[ $slug ], '_wp_page_template', isset( $post['template'] ) ? $post['template'] : 'default' );
	if ( ! empty( $post['sticky'] ) ) {
		$sticky[] = $posts[ $slug ];
	}
}
update_option( 'sticky_posts', $sticky );

$comments = array();
foreach ( $data['comments'] as $key => list( $slug, $parent, $name, $date, $text ) ) {
	$found  = get_comments(
		array(
			'meta_key'   => GUNNR_DEMO_META,
			'meta_value' => $key,
			'status'     => 'all',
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

$menu = gunnr_demo_post(
	'menu-primary',
	array(
		'post_type'    => 'wp_navigation',
		'post_title'   => 'Primary',
		'post_name'    => 'primary',
		'post_content' => implode( "\n", $links ),
	)
);

// The theme's Navigation blocks name no menu, so this has to be the only published one.
$others = get_posts(
	array(
		'post_type'   => 'wp_navigation',
		'post_status' => 'publish',
		'exclude'     => array( $menu ),
		'fields'      => 'ids',
		'numberposts' => -1,
	)
);
foreach ( $others as $other ) {
	wp_update_post(
		array(
			'ID'          => $other,
			'post_status' => 'draft',
		)
	);
}

// The live match is all Gaffr blocks, so without the plugin there is nothing to show.
$live = get_posts(
	array(
		'post_status' => 'any',
		'meta_key'    => GUNNR_DEMO_META,
		'meta_value'  => 'post-live-match',
		'numberposts' => 1,
	)
);
foreach ( $live as $item ) {
	wp_update_post(
		array(
			'ID'          => $item->ID,
			'post_status' => gunnr_demo_has_gaffr() ? 'publish' : 'draft',
		)
	);
}

// Items of an earlier version of the demo go to the trash.
$keep = array_merge( array_values( $posts ), array_values( $pages ), array_values( $images ), wp_list_pluck( $live, 'ID' ) );
foreach ( get_posts(
	array(
		'post_type'   => array( 'post', 'page' ),
		'post_status' => 'any',
		'meta_key'    => GUNNR_DEMO_META,
		'exclude'     => $keep,
		'fields'      => 'ids',
		'numberposts' => -1,
	)
) as $old ) {
	wp_trash_post( $old );
}

// Writers of an earlier version are deleted, with their portraits. What they still own goes to the chief reporter.
require_once ABSPATH . 'wp-admin/includes/user.php';
foreach ( $data['former'] as $login => $name ) {
	$user = get_user_by( 'login', $login );
	if ( $user && $login . '@yourgroovydomain.com' === $user->user_email && $name === $user->display_name ) {
		wp_delete_user( $user->ID, $authors['marisol'] );
	}
	foreach ( get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => GUNNR_DEMO_META,
			'meta_value'  => 'image-avatars/' . sanitize_title( $name ),
			'fields'      => 'ids',
			'numberposts' => -1,
		)
	) as $portrait ) {
		wp_delete_attachment( $portrait, true );
	}
}

// export-static.py needs this to choose a style and to leave out the live match.
if ( ! wp_mkdir_p( WPMU_PLUGIN_DIR ) || ! copy( __DIR__ . '/static-export-switch.php', WPMU_PLUGIN_DIR . '/gunnr-static-export-switch.php' ) ) {
	WP_CLI::warning( 'Could not install the static export switch in ' . WPMU_PLUGIN_DIR );
}

$wp_rewrite->flush_rules();
wp_cache_flush();

WP_CLI::success(
	sprintf(
		'Seeded %d pages, %d posts, %d comments, %d images and %d authors.',
		count( $pages ),
		count( $posts ),
		count( $comments ),
		count( $images ),
		count( $authors )
	)
);
