<?php
/**
 * Creates what tests/pages.mjs looks at, or with "remove" deletes it again. Prints the addresses as JSON.
 * With "sections", puts the stories in sections, which the first checks have to do without.
 * With "menu" and a name, adds that pattern to the menu that opens on a small screen.
 * With "header" and three values, changes the Block Spacing of the header: of its row, of the tools and of the menu.
 *
 * Usage: wp eval-file tests/pages.php [remove|sections|menu <name>|header <row> <tools> <menu>]
 *
 * @package Gunnr
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- wp eval-file runs this inside a function.

$gunnr_menu = get_option( 'gunnr_test_menu' );
if ( $gunnr_menu ) {
	wp_delete_post( $gunnr_menu, true );
	delete_option( 'gunnr_test_menu' );
}

if ( isset( $args[1] ) && 'menu' === $args[0] ) {
	$patterns   = WP_Block_Patterns_Registry::get_instance();
	$gunnr_menu = wp_insert_post(
		array(
			'post_type'    => 'wp_template_part',
			'post_status'  => 'publish',
			'post_name'    => 'navigation-overlay',
			'post_title'   => 'Navigation Overlay',
			'post_content' => wp_slash( $patterns->get_registered( 'gunnr/navigation-overlay' )['content'] . $patterns->get_registered( "gunnr/$args[1]" )['content'] ),
		)
	);
	wp_set_object_terms( $gunnr_menu, get_stylesheet(), 'wp_theme' );
	wp_set_object_terms( $gunnr_menu, 'navigation-overlay', 'wp_template_part_area' );
	update_option( 'gunnr_test_menu', $gunnr_menu );
	return;
}

if ( isset( $args[3] ) && 'header' === $args[0] ) {
	$content = WP_Block_Patterns_Registry::get_instance()->get_registered( 'gunnr/header' )['content'];
	foreach ( array( '"gunnr-bar-row"', '"gunnr-tools"', '"ariaLabel":"Menu"' ) as $index => $part ) {
		$content = preg_replace( '/(' . preg_quote( $part, '/' ) . '[^\n]*?"blockGap":")[^"]*/', '${1}' . $args[ $index + 1 ], $content, 1 );
	}
	$gunnr_menu = wp_insert_post(
		array(
			'post_type'    => 'wp_template_part',
			'post_status'  => 'publish',
			'post_name'    => 'header',
			'post_title'   => 'Header',
			'post_content' => wp_slash( $content ),
		)
	);
	wp_set_object_terms( $gunnr_menu, get_stylesheet(), 'wp_theme' );
	wp_set_object_terms( $gunnr_menu, 'header', 'wp_template_part_area' );
	update_option( 'gunnr_test_menu', $gunnr_menu );
	return;
}

if ( array( 'remove' ) === $args ) {
	foreach ( get_option( 'gunnr_test_pages', array() ) as $created ) {
		wp_delete_post( $created, true );
	}
	delete_option( 'gunnr_test_pages' );
	foreach ( array( 'news', 'long-reads' ) as $slug ) {
		$section = get_term_by( 'slug', $slug, 'category' );
		if ( $section ) {
			wp_delete_term( $section->term_id, 'category' );
		}
	}
	update_option( 'blogname', 'Gunnr' );
	$writer = get_user_by( 'login', 'gunnr-test-writer' );
	if ( $writer ) {
		wp_delete_user( $writer->ID );
	}
	return;
}

if ( array( 'sections' ) === $args ) {
	foreach ( get_option( 'gunnr_test_pages', array() ) as $created ) {
		$template = get_page_template_slug( $created );
		if ( 'post' === get_post_type( $created ) ) {
			wp_set_object_terms( $created, 'single-long-read' === $template ? 'Long Reads' : 'News', 'category' );
		}
	}
	return;
}

$writer = wp_insert_user(
	array(
		'user_login'   => 'gunnr-test-writer',
		'user_pass'    => wp_generate_password(),
		'display_name' => 'Nikoletta Papadimitropoulos',
		'role'         => 'author',
	)
);
$story  = wp_insert_post(
	array(
		'post_title'    => 'A story without a picture',
		'post_content'  => '<!-- wp:paragraph --><p>The first paragraph of a long read.</p><!-- /wp:paragraph -->',
		'post_status'   => 'publish',
		'post_author'   => $writer,
		'page_template' => 'single-long-read',
	)
);
$older  = array();
for ( $days = 1; $days <= 8; $days++ ) {
	$older[] = wp_insert_post(
		array(
			'post_title'  => 'An older story',
			'post_status' => 'publish',
			'post_author' => $writer,
			'post_date'   => gmdate( 'Y-m-d H:i:s', time() - $days * DAY_IN_SECONDS ),
		)
	);
}
$file = wp_tempnam( 'gunnr-test.jpg' );
imagejpeg( imagecreatetruecolor( 2400, 1600 ), $file );
$opener  = wp_insert_post(
	array(
		'post_title'    => 'A story with a picture',
		'post_status'   => 'publish',
		'post_author'   => $writer,
		'page_template' => 'single-long-read',
	)
);
$picture = media_handle_sideload(
	array(
		'name'     => 'gunnr-test.jpg',
		'tmp_name' => $file,
	),
	$opener
);
set_post_thumbnail( $opener, $picture );
$checkout = wp_insert_post(
	array(
		'post_type'    => 'page',
		'post_title'   => 'Test checkout',
		'post_content' => '<!-- wp:woocommerce/checkout --><div class="wp-block-woocommerce-checkout alignwide wc-block-checkout is-loading"></div><!-- /wp:woocommerce/checkout -->',
		'post_status'  => 'publish',
	)
);
$masthead = wp_insert_post(
	array(
		'post_type'    => 'page',
		'post_title'   => 'Test masthead',
		'post_content' => '<!-- wp:pattern {"slug":"gunnr/header-masthead"} /-->',
		'post_status'  => 'publish',
	)
);
$product  = new WC_Product_Simple();
$product->set_name( 'Mug' );
$product->set_regular_price( '12' );
$product->set_sale_price( '9' );
$product->save();

update_option( 'gunnr_test_pages', array_merge( $older, array( $story, $opener, $picture, $checkout, $masthead, $product->get_id() ) ) );
update_option( 'woocommerce_coming_soon', 'no' );
update_option( 'blogname', 'The Harbor Post' );

echo wp_json_encode(
	array(
		'writer'   => get_author_posts_url( $writer ),
		'story'    => get_permalink( $story ),
		'opener'   => get_permalink( $opener ),
		'masthead' => get_permalink( $masthead ),
		'product'  => $product->get_permalink(),
		'checkout' => add_query_arg( 'add-to-cart', $product->get_id(), get_permalink( $checkout ) ),
	)
);
