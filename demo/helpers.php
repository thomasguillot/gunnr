<?php
/**
 * What the demo seeds share.
 *
 * @package Gunnr
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

const GUNNR_DEMO_META = '_gunnr_demo_key';

/**
 * Lists the magazines.
 *
 * @return string[] Folder names.
 */
function gunnr_demo_magazines() {
	return array_map( 'basename', array_map( 'dirname', glob( __DIR__ . '/*/data.php' ) ) );
}

/**
 * Remembers which magazine is being seeded.
 *
 * @param string $name Folder name. Omit to read it.
 * @return string Path of its folder.
 */
function gunnr_demo_folder( $name = '' ) {
	static $folder = '';
	if ( $name ) {
		if ( ! in_array( $name, gunnr_demo_magazines(), true ) ) {
			WP_CLI::error( 'No such magazine: ' . $name . '. Choose one of ' . implode( ', ', gunnr_demo_magazines() ) . '.' );
		}
		$folder = __DIR__ . '/' . $name;
	}
	return $folder;
}

/**
 * Makes one of the theme's styles the style of the site.
 *
 * @param string $style File name in styles/ without its number. Signal has none: it is what theme.json says.
 */
function gunnr_demo_style( $style ) {
	$json  = array( 'version' => 3 );
	$files = glob( get_theme_root() . '/gunnr/styles/[0-9][0-9]-' . $style . '.json' );
	if ( $files ) {
		$json = array_diff_key(
			wp_json_file_decode( $files[0], array( 'associative' => true ) ),
			array(
				'$schema' => true,
				'title'   => true,
			)
		);
	} elseif ( 'signal' !== $style ) {
		WP_CLI::error( 'No such style: ' . $style );
	}

	$saved = WP_Theme_JSON_Resolver::get_user_data_from_wp_global_styles( wp_get_theme(), true );
	wp_update_post(
		wp_slash(
			array(
				'ID'           => $saved['ID'],
				'post_content' => wp_json_encode( array( 'isGlobalStylesUserThemeJSON' => true ) + $json ),
			)
		)
	);
	wp_clean_theme_json_cache();
}

/**
 * Removes what another magazine, or an earlier version of this one, has left.
 *
 * It knows its own items by their key, writers by their name and address, and
 * sections and tags by their name and by holding no story. Nothing else is touched.
 *
 * @param array $data    What this magazine has.
 * @param int[] $keep    Posts, pages and pictures of this magazine.
 * @param int[] $authors User IDs of its writers, by login.
 */
function gunnr_demo_clean( $data, $keep, $authors ) {
	foreach ( get_comments( array( 'meta_key' => GUNNR_DEMO_META ) ) as $comment ) {
		if ( ! isset( $data['comments'][ get_comment_meta( $comment->comment_ID, GUNNR_DEMO_META, true ) ] ) ) {
			wp_delete_comment( $comment, true );
		}
	}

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

	require_once ABSPATH . 'wp-admin/includes/user.php';
	$images   = array();
	$sections = array();
	$tags     = array();
	foreach ( gunnr_demo_magazines() as $name ) {
		$other     = require __DIR__ . '/' . $name . '/data.php';
		$images    = array_merge( $images, array_keys( $other['images'] ) );
		$sections += $other['categories'];
		$tags      = array_merge( $tags, ...array_values( array_column( $other['posts'], 'tags' ) ) );
		$writers   = isset( $other['former'] ) ? $other['former'] : array();
		if ( basename( gunnr_demo_folder() ) !== $name && file_exists( __DIR__ . '/' . $name . '/gaffr/data.php' ) ) {
			$gaffr    = require __DIR__ . '/' . $name . '/gaffr/data.php';
			$images[] = $gaffr['live']['image'];
		}
		foreach ( $other['authors'] as $login => list( $first, $last ) ) {
			$writers[ $login ] = $first . ' ' . $last;
		}
		foreach ( $writers as $login => $writer ) {
			$images[] = 'avatars/' . sanitize_title( $writer );
			$user     = isset( $authors[ $login ] ) ? null : get_user_by( 'login', $login );
			if ( $user && $login . '@yourgroovydomain.com' === $user->user_email && $writer === $user->display_name ) {
				wp_delete_user( $user->ID, reset( $authors ) );
			}
		}
	}

	foreach ( get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => GUNNR_DEMO_META,
			'exclude'     => $keep,
			'fields'      => 'ids',
			'numberposts' => -1,
		)
	) as $old ) {
		if ( in_array( substr( get_post_meta( $old, GUNNR_DEMO_META, true ), strlen( 'image-' ) ), $images, true ) ) {
			wp_delete_attachment( $old, true );
		}
	}

	foreach ( array_diff_key( $sections, $data['categories'] ) as $name => list( $slug, $description ) ) {
		$term = get_term_by( 'slug', $slug, 'category' );
		if ( $term && $name === $term->name && $description === $term->description && ! $term->count ) {
			wp_delete_term( $term->term_id, 'category' );
		}
	}
	foreach ( array_unique( $tags ) as $tag ) {
		$term = get_term_by( 'name', $tag, 'post_tag' );
		if ( $term && ! $term->count ) {
			wp_delete_term( $term->term_id, 'post_tag' );
		}
	}
}

/**
 * Tells whether the demo should use Gaffr's blocks.
 *
 * @return bool True when seed-gaffr.php has run and the plugin is active.
 */
function gunnr_demo_has_gaffr() {
	return get_option( 'gunnr_demo_gaffr' ) && function_exists( 'gaffr_save_entry' );
}

/**
 * Finds the live match.
 *
 * @return WP_Post[] The match, or an empty list before seed-gaffr.php has run.
 */
function gunnr_demo_live_match() {
	return get_posts(
		array(
			'post_status' => 'any',
			'meta_key'    => GUNNR_DEMO_META,
			'meta_value'  => 'post-live-match',
			'numberposts' => 1,
		)
	);
}

/**
 * Lists the addresses of the pages, for gunnr_demo_content().
 *
 * @param string[] $slugs Page slugs.
 * @return string[] Page URLs by slug.
 */
function gunnr_demo_urls( $slugs ) {
	$urls = array();
	foreach ( $slugs as $slug ) {
		$urls[ $slug ] = wp_make_link_relative( home_url( '/' . ( 'home' === $slug ? '' : $slug . '/' ) ) );
	}
	return $urls;
}

/**
 * Creates or updates a post identified by a demo key.
 *
 * @param string $key  Demo key.
 * @param array  $args Arguments for wp_insert_post().
 * @return int Post ID.
 */
function gunnr_demo_post( $key, $args ) {
	$found = get_posts(
		array(
			'post_type'        => $args['post_type'],
			'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
			'meta_key'         => GUNNR_DEMO_META,
			'meta_value'       => $key,
			'fields'           => 'ids',
			'numberposts'      => 1,
			'suppress_filters' => true,
		)
	);

	if ( $found && 'trash' === get_post_status( $found[0] ) ) {
		wp_untrash_post( $found[0] );
	}
	$args['ID']          = $found ? $found[0] : 0;
	$args['post_status'] = isset( $args['post_status'] ) ? $args['post_status'] : 'publish';

	if ( isset( $args['post_date'] ) ) {
		$args['post_date_gmt'] = get_gmt_from_date( $args['post_date'] );
		$args['edit_date']     = true;
	}

	$id = wp_insert_post( wp_slash( $args ), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $key . ': ' . $id->get_error_message() );
	}
	update_post_meta( $id, GUNNR_DEMO_META, $key );

	return $id;
}

/**
 * Adds a picture of the magazine to the library, or refreshes its file.
 *
 * @param string $name  File name without extension.
 * @param string $title Attachment title.
 * @return int Attachment ID.
 */
function gunnr_demo_image( $name, $title ) {
	$source = gunnr_demo_folder() . '/media/' . $name . '.webp';
	if ( ! is_readable( $source ) ) {
		WP_CLI::error( 'Missing image: ' . $source );
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';

	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => GUNNR_DEMO_META,
			'meta_value'  => 'image-' . $name,
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	$hash  = md5_file( $source );

	// An earlier version of the demo had JPEG files.
	if ( $found && ! str_ends_with( (string) get_attached_file( $found[0] ), '.webp' ) ) {
		wp_delete_attachment( $found[0], true );
		$found = array();
	}

	if ( $found ) {
		$id   = $found[0];
		$file = get_attached_file( $id );
		wp_update_post(
			array(
				'ID'         => $id,
				'post_title' => $title,
			)
		);
		update_post_meta( $id, '_wp_attachment_image_alt', $title );
		if ( get_post_meta( $id, '_gunnr_demo_hash', true ) === $hash && file_exists( $file ) ) {
			return $id;
		}
		wp_mkdir_p( dirname( $file ) );
		copy( $source, $file );
	} else {
		$upload = wp_upload_bits( 'gunnr-' . basename( $name ) . '.webp', null, file_get_contents( $source ) );
		if ( $upload['error'] ) {
			WP_CLI::error( $upload['error'] );
		}
		$file = $upload['file'];
		$id   = wp_insert_attachment(
			array(
				'post_title'     => $title,
				'post_mime_type' => 'image/webp',
				'post_status'    => 'inherit',
			),
			$file,
			0,
			true
		);
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id->get_error_message() );
		}
		update_post_meta( $id, GUNNR_DEMO_META, 'image-' . $name );
		update_post_meta( $id, '_wp_attachment_image_alt', $title );
	}

	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file ) );
	update_post_meta( $id, '_gunnr_demo_hash', $hash );

	return $id;
}

/**
 * Activates Simple Local Avatars when it is installed.
 *
 * @return Simple_Local_Avatars|null The plugin instance, or null when it is not available.
 */
function gunnr_demo_avatar_plugin() {
	global $simple_local_avatars;

	require_once ABSPATH . 'wp-admin/includes/plugin.php';
	$plugin = 'simple-local-avatars/simple-local-avatars.php';
	if ( ! file_exists( WP_PLUGIN_DIR . '/' . $plugin ) ) {
		WP_CLI::warning( 'Simple Local Avatars is not installed. Skipping avatars.' );
		return null;
	}
	$activated = activate_plugin( $plugin );
	if ( is_wp_error( $activated ) ) {
		WP_CLI::error( $activated );
	}
	return $simple_local_avatars;
}

/**
 * Gives a user the portrait in media/avatars/.
 *
 * @param Simple_Local_Avatars $plugin  Plugin instance.
 * @param int                  $user_id User ID.
 * @param string               $file    File name without extension.
 * @return int Attachment ID of the portrait.
 */
function gunnr_demo_avatar( $plugin, $user_id, $file ) {
	$id     = gunnr_demo_image( 'avatars/' . $file, get_userdata( $user_id )->display_name );
	$hash   = get_post_meta( $id, '_gunnr_demo_hash', true );
	$avatar = get_user_meta( $user_id, 'simple_local_avatar', true );

	if ( ! isset( $avatar['media_id'] ) || (int) $avatar['media_id'] !== $id || get_user_meta( $user_id, '_gunnr_demo_avatar_hash', true ) !== $hash ) {
		$plugin->assign_new_user_avatar( $id, $user_id );
		update_user_meta( $user_id, '_gunnr_demo_avatar_hash', $hash );
	}

	return $id;
}

/**
 * Reads a content file, in its Gaffr version once seed-gaffr.php has run, and fills in its {{url:}}, {{image_url:}}, {{image_id:}} and {{image_alt:}} placeholders.
 *
 * Pages that list the live match say that it is on, instead of when it starts.
 *
 * @param string $path   Path in the folder of the magazine.
 * @param array  $urls   Page URLs by slug.
 * @param array  $images Attachment IDs by image name.
 * @return string Block markup.
 */
function gunnr_demo_content( $path, $urls = array(), $images = array() ) {
	$file = gunnr_demo_folder() . '/' . $path;
	if ( gunnr_demo_has_gaffr() && is_readable( gunnr_demo_folder() . '/gaffr/' . $path ) ) {
		$file = gunnr_demo_folder() . '/gaffr/' . $path;
	}
	if ( ! is_readable( $file ) ) {
		return '';
	}

	$replace = array();
	foreach ( $urls as $slug => $url ) {
		$replace[ '{{url:' . $slug . '}}' ] = $url;
	}
	foreach ( $images as $name => $id ) {
		$replace[ '{{image_id:' . $name . '}}' ]  = $id;
		$replace[ '{{image_url:' . $name . '}}' ] = wp_get_attachment_url( $id );
		$replace[ '{{image_alt:' . $name . '}}' ] = esc_attr( get_post_meta( $id, '_wp_attachment_image_alt', true ) );
	}

	$content = strtr( trim( file_get_contents( $file ) ), $replace );
	if ( str_starts_with( $path, 'pages/' ) && gunnr_demo_has_gaffr() && gunnr_demo_live_match() ) {
		$content = preg_replace( '#(<td>Lakemont Athletic(?: v Port Ellery|, away)</td><td>)3:00[^<]*#', '$1Live now', $content );
	}

	return $content;
}
