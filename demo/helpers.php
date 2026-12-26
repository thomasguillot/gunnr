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
			'post_status'      => 'any',
			'meta_key'         => GUNNR_DEMO_META,
			'meta_value'       => $key,
			'fields'           => 'ids',
			'numberposts'      => 1,
			'suppress_filters' => true,
		)
	);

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
 * Adds an image from demo/media/ to the library, or refreshes its file.
 *
 * @param string $name  File name without extension.
 * @param string $title Attachment title.
 * @return int Attachment ID.
 */
function gunnr_demo_image( $name, $title ) {
	$source = __DIR__ . '/media/' . $name . '.jpg';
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
		$upload = wp_upload_bits( 'gunnr-' . basename( $name ) . '.jpg', null, file_get_contents( $source ) );
		if ( $upload['error'] ) {
			WP_CLI::error( $upload['error'] );
		}
		$file = $upload['file'];
		$id   = wp_insert_attachment(
			array(
				'post_title'     => $title,
				'post_mime_type' => 'image/jpeg',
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
 */
function gunnr_demo_avatar( $plugin, $user_id, $file ) {
	$id     = gunnr_demo_image( 'avatars/' . $file, get_userdata( $user_id )->display_name );
	$hash   = get_post_meta( $id, '_gunnr_demo_hash', true );
	$avatar = get_user_meta( $user_id, 'simple_local_avatar', true );

	if ( ! isset( $avatar['media_id'] ) || (int) $avatar['media_id'] !== $id || get_user_meta( $user_id, '_gunnr_demo_avatar_hash', true ) !== $hash ) {
		$plugin->assign_new_user_avatar( $id, $user_id );
		update_user_meta( $user_id, '_gunnr_demo_avatar_hash', $hash );
	}
}

/**
 * Reads a content file, in its Gaffr version once seed-gaffr.php has run, and fills in its {{url:}}, {{image_url:}}, {{image_id:}} and {{image_alt:}} placeholders.
 *
 * Pages that list the live match say that it is on, instead of when it starts.
 *
 * @param string $path   Path relative to demo/content/.
 * @param array  $urls   Page URLs by slug.
 * @param array  $images Attachment IDs by image name.
 * @return string Block markup.
 */
function gunnr_demo_content( $path, $urls = array(), $images = array() ) {
	$file = __DIR__ . '/content/' . $path;
	if ( gunnr_demo_has_gaffr() && is_readable( __DIR__ . '/content/gaffr/' . $path ) ) {
		$file = __DIR__ . '/content/gaffr/' . $path;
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
