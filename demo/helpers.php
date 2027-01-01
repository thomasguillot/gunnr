<?php
/**
 * What the demo seeds share.
 *
 * @package Gunnr
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The mark on every post, page, picture, menu, match, live blog entry, comment,
 * writer, section and tag that the seed creates. It changes and deletes nothing without one.
 */
const GUNNR_DEMO_META = '_gunnr_demo_key';

/**
 * Lists the magazines.
 *
 * @return string[] Folder names.
 */
function gunnr_demo_magazines() {
	$names = array_map( 'basename', array_map( 'dirname', glob( __DIR__ . '/*/data.php' ) ) );
	return array_values( array_unique( array_merge( array( 'home' ), $names ) ) );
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
 * Acts as the first administrator, who may save any markup.
 */
function gunnr_demo_sign_in() {
	$admins = get_users(
		array(
			'role'    => 'administrator',
			'orderby' => 'ID',
			'number'  => 1,
			'fields'  => 'ID',
		)
	);
	if ( ! $admins ) {
		WP_CLI::error( 'The site has no administrator.' );
	}
	wp_set_current_user( (int) $admins[0] );
}

/**
 * Notes what a setting was before the first seed, in the option gunnr_demo_before.
 *
 * @param string $name  Name of the setting.
 * @param mixed  $value Its value.
 */
function gunnr_demo_remember( $name, $value ) {
	$before = get_option( 'gunnr_demo_before', array() );
	if ( ! array_key_exists( $name, $before ) ) {
		$before[ $name ] = $value;
		update_option( 'gunnr_demo_before', $before, false );
	}
}

/**
 * Changes settings of the site.
 *
 * @param array $settings Values by option name.
 */
function gunnr_demo_settings( $settings ) {
	foreach ( $settings as $name => $value ) {
		gunnr_demo_remember( $name, get_option( $name ) );
		update_option( $name, $value );
	}
}

/**
 * Makes one of the theme's styles the style of the site.
 *
 * @param string $style File name in styles/ without its number. Home has none: it is what theme.json says.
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
	} elseif ( 'home' !== $style ) {
		WP_CLI::error( 'No such style: ' . $style );
	}

	$saved = WP_Theme_JSON_Resolver::get_user_data_from_wp_global_styles( wp_get_theme(), true );
	gunnr_demo_remember( 'style', $saved['post_content'] );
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
 * It looks at the mark only, never at a name. A section or tag stays while a
 * story of somebody else uses it, and an administrator always stays.
 *
 * @param array $data    What this magazine has.
 * @param int[] $keep    Posts, pages and pictures of this magazine.
 * @param int[] $authors User IDs of its writers.
 */
function gunnr_demo_clean( $data, $keep, $authors ) {
	foreach ( get_comments( array( 'meta_key' => GUNNR_DEMO_META ) ) as $comment ) {
		if ( ! isset( $data['comments'][ get_comment_meta( $comment->comment_ID, GUNNR_DEMO_META, true ) ] ) ) {
			wp_delete_comment( $comment, true );
		}
	}

	$old = array(
		'post_status' => 'any',
		'meta_key'    => GUNNR_DEMO_META,
		'exclude'     => $keep,
		'fields'      => 'ids',
		'numberposts' => -1,
	);
	// The last three also when their plugin is off, or they would be back with it.
	$types = array( 'post', 'page', 'product', 'shop_coupon', 'gaffr_competition' );
	foreach ( get_posts( array( 'post_type' => $types ) + $old ) as $id ) {
		wp_trash_post( $id );
	}
	foreach ( get_posts( array( 'post_type' => 'attachment' ) + $old ) as $id ) {
		wp_delete_attachment( $id, true );
	}

	require_once ABSPATH . 'wp-admin/includes/user.php';
	foreach ( get_users(
		array(
			'meta_key' => GUNNR_DEMO_META,
			'exclude'  => $authors,
		)
	) as $user ) {
		if ( ! $user->has_cap( 'manage_options' ) && ! is_super_admin( $user->ID ) ) {
			wp_delete_user( $user->ID, reset( $authors ) );
		}
	}

	$sections   = array_column( $data['categories'], 0 );
	$taxonomies = array( 'category', 'post_tag' );
	if ( taxonomy_exists( 'product_cat' ) && ! file_exists( gunnr_demo_folder() . '/shop/data.php' ) ) {
		$taxonomies = array_merge( $taxonomies, array( 'product_cat' ), wc_get_attribute_taxonomy_names() );
	}
	foreach ( get_terms(
		array(
			'taxonomy'   => $taxonomies,
			'hide_empty' => false,
			'meta_key'   => GUNNR_DEMO_META,
		)
	) as $term ) {
		$current = 'category' === $term->taxonomy && in_array( $term->slug, $sections, true );
		if ( ! $current && ! gunnr_demo_in_use( $term ) ) {
			wp_delete_term( $term->term_id, $term->taxonomy );
		}
	}
}

/**
 * Tells whether a section or tag holds anything but stories that the seed put in the trash.
 *
 * @param WP_Term $term Section or tag.
 * @return bool True when it has a story, a draft or a section below it.
 */
function gunnr_demo_in_use( $term ) {
	foreach ( get_objects_in_term( $term->term_id, $term->taxonomy ) as $id ) {
		if ( 'trash' !== get_post_status( $id ) || ! get_post_meta( $id, GUNNR_DEMO_META, true ) ) {
			return true;
		}
	}
	return (bool) get_term_children( $term->term_id, $term->taxonomy );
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
 * Finds the matches that seed-gaffr.php has added.
 *
 * @return WP_Post[] The matches, or an empty list before it has run.
 */
function gunnr_demo_matches() {
	return get_posts(
		array(
			'post_status' => 'any',
			'numberposts' => -1,
			'meta_query'  => array(
				array(
					'key'     => GUNNR_DEMO_META,
					'value'   => '^post-live-',
					'compare' => 'REGEXP',
				),
			),
		)
	);
}

/**
 * Lists the products, pages and pictures that seed-shop.php has made.
 *
 * @return int[] Post IDs.
 */
function gunnr_demo_shop_items() {
	$items = array();
	foreach ( array( 'shop-', 'image-shop/' ) as $start ) {
		$items = array_merge(
			$items,
			get_posts(
				array(
					'post_type'   => array( 'product', 'product_variation', 'page', 'attachment', 'shop_coupon' ),
					'post_status' => array( 'publish', 'draft', 'private', 'trash', 'inherit' ),
					'fields'      => 'ids',
					'numberposts' => -1,
					'meta_query'  => array(
						array(
							'key'     => GUNNR_DEMO_META,
							'value'   => '^' . $start,
							'compare' => 'REGEXP',
						),
					),
				)
			)
		);
	}
	return $items;
}

/**
 * Puts the shop at the end of the menu of the demo, once it has products and WooCommerce is active.
 */
function gunnr_demo_shop_link() {
	$menu = gunnr_demo_find( 'menu-primary', 'wp_navigation' );
	if ( ! $menu || ! function_exists( 'wc_get_page_id' ) || ! gunnr_demo_shop_items() ) {
		return;
	}

	$shop = gunnr_demo_find( 'shop-home-shop', 'page' );
	$text = get_post_field( 'post_content', $menu );
	if ( $shop < 1 || str_contains( $text, '"id":' . $shop . ',' ) ) {
		return;
	}

	$link = '<!-- wp:navigation-link ' . wp_json_encode(
		array(
			'label' => get_the_title( $shop ),
			'type'  => 'page',
			'id'    => $shop,
			'url'   => get_permalink( $shop ),
			'kind'  => 'post-type',
		),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
	) . ' /-->';
	wp_update_post(
		wp_slash(
			array(
				'ID'           => $menu,
				'post_content' => $text . "\n" . $link,
			)
		)
	);
}

/**
 * Writes the markup of a shop pattern with products and words of the demo in it.
 *
 * @param string $name     Name of the pattern, without shop-.
 * @param int[]  $products Products in place of those that the pattern picks.
 * @return string
 */
function gunnr_demo_shop_pattern( $name, $products = array() ) {
	$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'gunnr/shop-' . $name );
	$content = $pattern['content'];
	if ( $products ) {
		$content = preg_replace( '/"productId":\d+/', '"productId":' . $products[0], $content );
		$content = str_replace( '"woocommerceHandPickedProducts":[]', '"woocommerceHandPickedProducts":' . wp_json_encode( array_map( 'strval', $products ) ), $content );
	}

	$data = require gunnr_demo_folder() . '/shop/data.php';
	$from = 0;
	foreach ( isset( $data['words'][ $name ] ) ? $data['words'][ $name ] : array() as list( $sample, $words ) ) {
		$place = strpos( $content, $sample, $from );
		if ( false === $place ) {
			WP_CLI::error( "The pattern shop-$name has no text $sample any more. Correct the words in data.php." );
		}
		$content = substr_replace( $content, $words, $place, strlen( $sample ) );
		$from    = $place + strlen( $words );
	}

	return trim( $content );
}

/**
 * Puts products into pages and stories of the magazine, once it has a shop and
 * WooCommerce is active. What is there from an earlier run goes first.
 */
function gunnr_demo_shop_parts() {
	if ( ! class_exists( 'WooCommerce' ) || ! gunnr_demo_shop_items() ) {
		return;
	}

	$data = require gunnr_demo_folder() . '/shop/data.php';
	foreach ( $data['parts'] as list( $key, $type, $pattern, $slugs, $after ) ) {
		$id       = gunnr_demo_find( $key, $type );
		$products = array();
		foreach ( $slugs as $slug ) {
			$products[] = gunnr_demo_find( 'shop-product-' . $slug, 'product' );
		}

		$part  = "\n\n" . gunnr_demo_shop_pattern( $pattern, $products );
		$text  = '';
		$found = false;
		foreach ( parse_blocks( get_post_field( 'post_content', $id, 'raw' ) ) as $block ) {
			if ( null === $block['blockName'] || in_array( 'gunnr-shop-part', gunnr_block_classes( $block ), true ) ) {
				continue;
			}
			$markup = serialize_block( $block );
			$text  .= ( $text ? "\n\n" : '' ) . $markup;
			if ( '' !== $after && str_contains( $markup, $after ) ) {
				$text .= $part;
				$found = true;
			}
		}
		if ( ! $found && '' !== $after ) {
			WP_CLI::error( $key . ' has no block with these words: ' . $after );
		}
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $id,
					'post_content' => $found ? $text : $text . $part,
				)
			)
		);
		gunnr_demo_forget_revisions( array( $id ) );
	}
}

/**
 * Lists the addresses of pages and stories, for gunnr_demo_content().
 *
 * WordPress adds a number to an address that is taken, so they are not made from the slugs.
 *
 * @param int[] $ids Post IDs by slug.
 * @return string[] Addresses by slug.
 */
function gunnr_demo_urls( $ids ) {
	return array_map( 'wp_make_link_relative', array_map( 'get_permalink', $ids ) );
}

/**
 * Removes the revisions of what the seed has written, so that no earlier version
 * of the demo stays behind.
 *
 * @param int[] $ids Posts and pages. One without the mark keeps its revisions.
 */
function gunnr_demo_forget_revisions( $ids ) {
	foreach ( $ids as $id ) {
		if ( ! get_post_meta( $id, GUNNR_DEMO_META, true ) ) {
			continue;
		}
		foreach ( wp_get_post_revisions( $id, array( 'check_enabled' => false ) ) as $revision ) {
			wp_delete_post_revision( $revision );
		}
	}
}

/**
 * Finds something that the seed created by its demo key.
 *
 * @param string $key  Demo key.
 * @param string $type Post type.
 * @return int Post ID, or 0.
 */
function gunnr_demo_find( $key, $type ) {
	$found = get_posts(
		array(
			'post_type'   => $type,
			'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash', 'inherit' ),
			'meta_key'    => GUNNR_DEMO_META,
			'meta_value'  => $key,
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	return $found ? $found[0] : 0;
}

/**
 * Finds a slug for a page or story that nothing else on the site has.
 *
 * Pages, stories and files share the addresses at the top of the site, and WordPress
 * lets a page and a story have the same one. The page then hides the story.
 *
 * @param string $slug Slug.
 * @param int    $id   The page or story, or 0 for a new one.
 * @return string The slug, with a number when it is taken.
 */
function gunnr_demo_free_slug( $slug, $id ) {
	$free   = $slug;
	$number = 1;
	while ( get_posts(
		array(
			'name'        => $free,
			'post_type'   => array( 'page', 'post', 'attachment' ),
			'post_status' => 'any',
			'post_parent' => 0,
			'exclude'     => array( $id ),
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	) ) {
		++$number;
		$free = $slug . '-' . $number;
	}
	return $free;
}

/**
 * Creates or updates a post identified by a demo key.
 *
 * It gets the mark while it is created, so a run that stops halfway leaves
 * nothing behind that the next one does not know. The same goes for everything
 * else that the seed creates.
 *
 * @param string $key  Demo key.
 * @param array  $args Arguments for wp_insert_post().
 * @return int Post ID.
 */
function gunnr_demo_post( $key, $args ) {
	$found = gunnr_demo_find( $key, $args['post_type'] );
	if ( $found && 'trash' === get_post_status( $found ) ) {
		wp_untrash_post( $found );
	}
	$args['post_status'] = 'publish';
	$args['meta_input']  = array( GUNNR_DEMO_META => $key );
	if ( in_array( $args['post_type'], array( 'page', 'post' ), true ) ) {
		$args['post_name'] = gunnr_demo_free_slug( $args['post_name'], $found );
	}

	if ( isset( $args['post_date'] ) ) {
		$args['post_date_gmt'] = get_gmt_from_date( $args['post_date'] );
		$args['edit_date']     = true;
	}

	$args = wp_slash( $args );
	$id   = $found ? wp_update_post( array( 'ID' => $found ) + $args, true ) : wp_insert_post( $args, true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $key . ': ' . $id->get_error_message() );
	}

	return $id;
}

/**
 * Creates or updates a post as gunnr_demo_post() does, and remembers what it wrote.
 *
 * @param string $key  Demo key.
 * @param array  $args Arguments for wp_insert_post().
 * @return int Post ID.
 */
function gunnr_demo_hashed_post( $key, $args ) {
	$found = gunnr_demo_find( $key, $args['post_type'] );
	if ( $found ) {
		// Should the run stop between the text and its hash, the old hash must not make it look edited.
		delete_post_meta( $found, '_gunnr_demo_hash' );
	}
	$id = gunnr_demo_post( $key, $args );
	update_post_meta( $id, '_gunnr_demo_hash', md5( get_post_field( 'post_content', $id, 'raw' ) ) );

	return $id;
}

/**
 * Tells whether somebody has changed what gunnr_demo_hashed_post() wrote.
 *
 * Something in the trash does not count, because its owner has let go of it.
 * Without a hash, a run has stopped while it wrote, so the text is the seed's.
 *
 * @param int $id Post ID, or 0.
 * @return bool
 */
function gunnr_demo_is_edited( $id ) {
	$hash = $id && 'trash' !== get_post_status( $id ) ? get_post_meta( $id, '_gunnr_demo_hash', true ) : '';

	return $hash && md5( get_post_field( 'post_content', $id, 'raw' ) ) !== $hash;
}

/**
 * Gives the magazine a footer with a menu of its own, or takes the one of another magazine away.
 *
 * It is the footer of the theme with a Navigation block in place of its list of
 * all pages. Once somebody has edited the footer or its menu, both are left alone.
 *
 * @param array $data  What this magazine has.
 * @param int[] $pages Page IDs by slug.
 */
function gunnr_demo_footer( $data, $pages ) {
	$menu  = gunnr_demo_find( 'menu-footer', 'wp_navigation' );
	$part  = gunnr_demo_find( 'part-footer', 'wp_template_part' );
	$slugs = isset( $data['footer'] ) ? $data['footer'] : array();
	if ( gunnr_demo_is_edited( $menu ) || gunnr_demo_is_edited( $part ) ) {
		WP_CLI::warning( 'The footer of this site or its menu has been edited, so both stay as they are.' );
		return;
	}
	if ( ! $slugs ) {
		foreach ( array_filter( array( $menu, $part ) ) as $id ) {
			wp_delete_post( $id, true );
		}
		return;
	}

	$current = get_block_template( 'gunnr//footer', 'wp_template_part' );
	if ( $current && $current->wp_id && $current->wp_id !== $part ) {
		WP_CLI::warning( 'The footer of this site has been edited, so it stays as it is.' );
		return;
	}

	if ( gunnr_demo_has_gaffr() && file_exists( gunnr_demo_folder() . '/gaffr/data.php' ) ) {
		$gaffr = require gunnr_demo_folder() . '/gaffr/data.php';
		$slugs = array_merge( $slugs, $gaffr['footer'] );
	}
	if ( class_exists( 'WooCommerce' ) && file_exists( gunnr_demo_folder() . '/shop/data.php' ) ) {
		$shop = require gunnr_demo_folder() . '/shop/data.php';
		foreach ( $shop['footer'] as $slug ) {
			$is_home = isset( $shop['homes'][ $slug ] );
			$id      = gunnr_demo_find( ( $is_home ? 'shop-home-' : 'shop-page-' ) . $slug, 'page' );
			if ( $id && 'publish' === get_post_status( $id ) ) {
				$slugs[]                = $slug;
				$pages[ $slug ]         = $id;
				$data['pages'][ $slug ] = $is_home ? $shop['homes'][ $slug ][0] : $shop['pages'][ $slug ];
			}
		}
	}

	$links = array();
	foreach ( $slugs as $slug ) {
		$links[] = '<!-- wp:navigation-link ' . serialize_block_attributes(
			array(
				'label' => $data['pages'][ $slug ],
				'type'  => 'page',
				'id'    => $pages[ $slug ],
				'url'   => get_permalink( $pages[ $slug ] ),
				'kind'  => 'post-type',
			)
		) . ' /-->';
	}

	// The header shows the newest menu, so this one is old.
	$menu = gunnr_demo_hashed_post(
		'menu-footer',
		array(
			'post_type'    => 'wp_navigation',
			'post_title'   => 'Footer',
			'post_name'    => 'footer',
			'post_date'    => '2026-01-01 12:00:00',
			'post_content' => implode( "\n", $links ),
		)
	);

	$block   = '<!-- wp:navigation ' . serialize_block_attributes(
		array(
			'ref'         => $menu,
			'overlayMenu' => 'never',
			'ariaLabel'   => 'Footer',
			'fontFamily'  => 'sans',
			'fontSize'    => 'base',
			'style'       => array(
				'typography' => array(
					'fontWeight' => '500',
					'lineHeight' => '1.5',
				),
				'spacing'    => array( 'blockGap' => '0.25rem 1.25rem' ),
			),
		)
	) . ' /-->';
	$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( 'gunnr/footer' );
	$content = preg_replace( '#<!-- wp:page-list .*?/-->#', $block, $pattern['content'], -1, $count );
	if ( 1 !== $count ) {
		WP_CLI::error( 'The footer of the theme has no list of pages to replace.' );
	}
	$part = gunnr_demo_hashed_post(
		'part-footer',
		array(
			'post_type'    => 'wp_template_part',
			'post_title'   => 'Footer',
			'post_name'    => 'footer',
			'post_content' => $content,
		)
	);
	wp_set_object_terms( $part, 'gunnr', 'wp_theme' );
	wp_set_object_terms( $part, 'footer', 'wp_template_part_area' );
	gunnr_demo_forget_revisions( array( $menu, $part ) );
}

/**
 * Finds a writer that the seed created.
 *
 * @param string $name Name of the writer in data.php.
 * @return WP_User|null The writer.
 */
function gunnr_demo_find_author( $name ) {
	$found = get_users(
		array(
			'meta_key'   => GUNNR_DEMO_META,
			'meta_value' => 'author-' . $name,
			'number'     => 1,
		)
	);
	return $found ? $found[0] : null;
}

/**
 * Creates or updates a writer. An account that somebody else has made is left
 * alone: when it has the login or the address, the writer gets another one.
 *
 * @param string   $name    Name of the writer in data.php.
 * @param string[] $details First name, last name and biography.
 * @return int User ID.
 */
function gunnr_demo_author( $name, $details ) {
	list( $first, $last, $bio ) = $details;

	$user = gunnr_demo_find_author( $name );
	$args = array(
		'user_nicename' => sanitize_title( $first . ' ' . $last ),
		'first_name'    => $first,
		'last_name'     => $last,
		'display_name'  => $first . ' ' . $last,
		'nickname'      => $first . ' ' . $last,
		'description'   => $bio,
	);
	if ( $user ) {
		$id = wp_update_user( array( 'ID' => $user->ID ) + $args );
	} else {
		$login  = 'gunnr-demo-' . $name;
		$number = 1;
		while ( username_exists( $login ) || email_exists( $login . '@yourgroovydomain.com' ) ) {
			++$number;
			$login = 'gunnr-demo-' . $name . '-' . $number;
		}
		$id = wp_insert_user(
			$args + array(
				'user_login' => $login,
				'user_email' => $login . '@yourgroovydomain.com',
				'user_pass'  => wp_generate_password( 32 ),
				'role'       => 'author',
				'meta_input' => array( GUNNR_DEMO_META => 'author-' . $name ),
			)
		);
	}
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $name . ': ' . $id->get_error_message() );
	}

	return $id;
}

/**
 * Creates a section or tag with the mark of the demo.
 *
 * @param string $name     Name.
 * @param string $taxonomy Taxonomy.
 * @param string $key      Demo key.
 * @param array  $args     Arguments for wp_insert_term().
 * @return array|WP_Error What wp_insert_term() returns.
 */
function gunnr_demo_term( $name, $taxonomy, $key, $args = array() ) {
	// wp_insert_term() takes no meta, and this is the first thing that it runs once the term exists.
	$mark = static function ( $id ) use ( $key, &$mark ) {
		remove_action( 'create_term', $mark, 0 );
		add_term_meta( $id, GUNNR_DEMO_META, $key, true );
	};
	add_action( 'create_term', $mark, 0 );
	$result = wp_insert_term( $name, $taxonomy, $args );
	remove_action( 'create_term', $mark, 0 );

	return $result;
}

/**
 * Creates or updates a section. One that somebody else has made is used as it is.
 *
 * @param string $name        Name.
 * @param string $slug        Slug.
 * @param string $description Description.
 * @return int Term ID.
 */
function gunnr_demo_section( $name, $slug, $description ) {
	$term = get_term_by( 'slug', $slug, 'category' );
	if ( $term && ! get_term_meta( $term->term_id, GUNNR_DEMO_META, true ) ) {
		return $term->term_id;
	}

	$args   = array(
		'name'        => $name,
		'slug'        => $slug,
		'description' => $description,
	);
	$result = $term ? wp_update_term( $term->term_id, 'category', $args ) : gunnr_demo_term( $name, 'category', 'section-' . $slug, $args );
	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $name . ': ' . $result->get_error_message() );
	}

	return (int) $result['term_id'];
}

/**
 * Gives a story its tags, and creates those that the site does not have.
 *
 * @param int      $post_id Story.
 * @param string[] $names   Names of the tags.
 */
function gunnr_demo_tags( $post_id, $names ) {
	$ids = array();
	foreach ( $names as $name ) {
		$term = get_term_by( 'name', $name, 'post_tag' );
		if ( $term ) {
			$ids[] = $term->term_id;
			continue;
		}
		$result = gunnr_demo_term( $name, 'post_tag', 'tag' );
		if ( is_wp_error( $result ) ) {
			WP_CLI::error( $name . ': ' . $result->get_error_message() );
		}
		$ids[] = (int) $result['term_id'];
	}
	wp_set_post_terms( $post_id, $ids, 'post_tag' );
}

/**
 * Creates or updates a comment identified by a demo key.
 *
 * @param string $key  Demo key.
 * @param array  $args Arguments for wp_insert_comment().
 * @return int Comment ID.
 */
function gunnr_demo_comment( $key, $args ) {
	$args['comment_meta'] = array( GUNNR_DEMO_META => $key );

	$found = get_comments(
		array(
			'meta_key'   => GUNNR_DEMO_META,
			'meta_value' => $key,
			'status'     => array( 'all', 'trash', 'post-trashed' ),
			'type'       => isset( $args['comment_type'] ) ? $args['comment_type'] : '',
		)
	);
	if ( $found ) {
		wp_update_comment( wp_slash( array( 'comment_ID' => $found[0]->comment_ID ) + $args ) );
		return (int) $found[0]->comment_ID;
	}
	return (int) wp_insert_comment( wp_slash( $args ) );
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

	$found = gunnr_demo_find( 'image-' . $name, 'attachment' );
	$hash  = md5_file( $source );

	// An earlier version of the demo had JPEG files.
	if ( $found && ! str_ends_with( (string) get_attached_file( $found ), '.webp' ) ) {
		wp_delete_attachment( $found, true );
		$found = 0;
	}

	if ( $found ) {
		$id   = $found;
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
		// The new picture may come in fewer sizes than the old one.
		wp_delete_attachment_files( $id, wp_get_attachment_metadata( $id, true ), get_post_meta( $id, '_wp_attachment_backup_sizes', true ), $file );
		delete_post_meta( $id, '_wp_attachment_backup_sizes' );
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
				'meta_input'     => array(
					GUNNR_DEMO_META            => 'image-' . $name,
					'_wp_attachment_image_alt' => $title,
				),
			),
			$file,
			0,
			true
		);
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id->get_error_message() );
		}
	}

	wp_update_attachment_metadata( $id, gunnr_demo_image_sizes( $id, $file ) );
	update_post_meta( $id, '_gunnr_demo_hash', $hash );

	return $id;
}

/**
 * Makes the smaller files of a picture, which takes most of the time of a seed in Playground.
 *
 * GD is faster than Imagick there. The sizes that are left out are almost as large as the picture
 * itself or as another size, and WooCommerce makes the one of its product pages when a page asks for it.
 *
 * @param int    $id   Attachment ID.
 * @param string $file Path of the picture.
 * @return array Metadata for wp_update_attachment_metadata().
 */
function gunnr_demo_image_sizes( $id, $file ) {
	$editors = static function () {
		return array( 'WP_Image_Editor_GD', 'WP_Image_Editor_Imagick' );
	};
	$sizes   = static function ( $all ) {
		unset( $all['1536x1536'], $all['woocommerce_single'] );
		if ( isset( $all['woocommerce_thumbnail'] ) ) {
			unset( $all['medium_large'] );
		}
		return $all;
	};
	add_filter( 'wp_image_editors', $editors );
	add_filter( 'intermediate_image_sizes_advanced', $sizes );
	$metadata = wp_generate_attachment_metadata( $id, $file );
	remove_filter( 'wp_image_editors', $editors );
	remove_filter( 'intermediate_image_sizes_advanced', $sizes );

	return $metadata;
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
 * Reads a content file, in its Gaffr version once seed-gaffr.php has run, and fills in its {{url:}}, {{image_url:}}, {{image_id:}}, {{image_alt:}}, {{author_id:}}, {{author_url:}}, {{crest:}} and {{league}} placeholders.
 *
 * @param string $path   Path in the folder of the magazine.
 * @param array  $urls   Page URLs by slug.
 * @param array  $images Attachment IDs by image name.
 * @param bool   $plain  Whether to leave the Gaffr version aside.
 * @return string Block markup.
 */
function gunnr_demo_content( $path, $urls = array(), $images = array(), $plain = false ) {
	$file = gunnr_demo_folder() . '/' . $path;
	if ( ! $plain && gunnr_demo_has_gaffr() && is_readable( gunnr_demo_folder() . '/gaffr/' . $path ) ) {
		$file = gunnr_demo_folder() . '/gaffr/' . $path;
	}
	if ( ! is_readable( $file ) ) {
		return '';
	}

	$replace = array( '{{league}}' => gunnr_demo_has_gaffr() ? gunnr_demo_find( 'gaffr-league', 'gaffr_competition' ) : 0 );
	foreach ( $urls as $slug => $url ) {
		$replace[ '{{url:' . $slug . '}}' ] = $url;
	}
	foreach ( $images as $name => $id ) {
		$replace[ '{{image_id:' . $name . '}}' ]  = $id;
		$replace[ '{{image_url:' . $name . '}}' ] = wp_get_attachment_url( $id );
		$replace[ '{{image_alt:' . $name . '}}' ] = esc_attr( get_post_meta( $id, '_wp_attachment_image_alt', true ) );
	}

	$content = strtr( trim( file_get_contents( $file ) ), $replace );
	$content = preg_replace_callback(
		'#{{author_(id|url):([a-z]+)}}#',
		static function ( $found ) {
			$author = gunnr_demo_find_author( $found[2] );
			if ( ! $author ) {
				WP_CLI::error( 'No such writer: ' . $found[2] );
			}
			return 'id' === $found[1] ? $author->ID : wp_make_link_relative( get_author_posts_url( $author->ID ) );
		},
		$content
	);
	return preg_replace_callback(
		'#{{crest:([a-z-]+)}}#',
		static function ( $found ) {
			return gunnr_demo_crest( $found[1] );
		},
		$content
	);
}

/**
 * Gets the address of the crest of a club. It stays in the theme, because WordPress takes no SVG files.
 *
 * @param string $club Slug of the club.
 * @return string
 */
function gunnr_demo_crest( $club ) {
	$file = '/home/gaffr/crests/' . $club . '.svg';
	if ( ! is_readable( __DIR__ . $file ) ) {
		WP_CLI::error( 'Missing crest: ' . $file );
	}
	return get_theme_root_uri( 'gunnr' ) . '/gunnr/demo' . $file;
}

/**
 * Writes the text of pages or stories of the magazine.
 *
 * Pages in their Gaffr version keep the other one too, for static-export-switch.php.
 *
 * @param string $folder Folder of the texts, pages or posts.
 * @param int[]  $ids    Post IDs by slug.
 * @param array  $urls   Page URLs by slug.
 * @param array  $images Attachment IDs by image name.
 */
function gunnr_demo_write( $folder, $ids, $urls, $images ) {
	foreach ( $ids as $slug => $id ) {
		$path    = $folder . '/' . $slug . '.html';
		$content = gunnr_demo_content( $path, $urls, $images );
		$plain   = gunnr_demo_content( $path, $urls, $images, true );
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $id,
					'post_content' => $content,
				)
			)
		);
		if ( 'pages' === $folder && $plain !== $content ) {
			update_post_meta( $id, '_gunnr_demo_plain', wp_slash( $plain ) );
		} else {
			delete_post_meta( $id, '_gunnr_demo_plain' );
		}
	}
	gunnr_demo_forget_revisions( $ids );
}
