<?php
/**
 * Prepares the site for tests/axe.mjs and tests/large-text.mjs: stories, products, a menu and a page for each pattern.
 *
 * Usage: wp eval-file tests/axe.php setup [pattern...], and it prints the patterns as JSON
 *        wp eval-file tests/axe.php part <pattern> <area>, which puts it in place of a template part
 *        wp eval-file tests/axe.php clean [part], which removes everything, or the part only
 *
 * @package Gunnr
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound, WordPress.DB.SlowDBQuery -- wp eval-file runs this inside a function, on a site for tests.

$command = array_shift( $args );
$mark    = '_gunnr_axe';
$before  = array( 'permalink_structure', 'woocommerce_coming_soon' );
wp_set_current_user( 1 );

if ( 'part' === $command ) {
	list( $name, $area ) = $args;
	$made                = wp_insert_post(
		array(
			'post_type'    => 'wp_template_part',
			'post_status'  => 'publish',
			'post_name'    => $area,
			'post_title'   => $area,
			'post_content' => wp_slash( WP_Block_Patterns_Registry::get_instance()->get_registered( "gunnr/$name" )['content'] ),
			'meta_input'   => array( $mark => 'part' ),
		)
	);
	wp_set_object_terms( $made, get_stylesheet(), 'wp_theme' );
	wp_set_object_terms( $made, $area, 'wp_template_part_area' );
	return;
}

// Setting up starts with this too, for what a run that was stopped has left behind.
$found = array(
	'post_type'   => array( 'page', 'post', 'product', 'attachment', 'wp_navigation', 'wp_template_part' ),
	'post_status' => 'any',
	'meta_key'    => $mark,
	'numberposts' => -1,
	'fields'      => 'ids',
);
if ( array( 'part' ) === $args ) {
	$found['meta_value'] = 'part';
}
foreach ( get_posts( $found ) as $made ) {
	wp_delete_post( $made, true );
}
if ( array( 'part' ) === $args ) {
	return;
}
foreach ( array( 'category', 'product_cat' ) as $kind ) {
	$terms = taxonomy_exists( $kind ) ? get_terms(
		array(
			'taxonomy'   => $kind,
			'hide_empty' => false,
			'meta_key'   => $mark,
			'fields'     => 'ids',
		)
	) : array();
	foreach ( $terms as $made ) {
		wp_delete_term( $made, $kind );
	}
}
$options = get_option( 'gunnr_test_axe', array() );
foreach ( $options as $name => $value ) {
	update_option( $name, $value );
}
if ( $options ) {
	delete_option( 'rewrite_rules' );
	delete_option( 'gunnr_test_axe' );
}
if ( 'clean' === $command ) {
	return;
}

/**
 * Draws a picture.
 *
 * @param string $name Name.
 * @return int Attachment ID.
 */
function gunnr_axe_picture( $name ) {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	ob_start();
	imagepng( imagecreatetruecolor( 1600, 1067 ) );
	$file = wp_upload_bits( "gunnr-axe-$name.png", null, ob_get_clean() );
	$id   = wp_insert_attachment(
		array(
			'post_title'     => $name,
			'post_mime_type' => 'image/png',
			'meta_input'     => array(
				'_gunnr_axe'               => 1,
				'_wp_attachment_image_alt' => 'A dark picture',
			),
		),
		$file['file']
	);
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file['file'] ) );

	return $id;
}

/**
 * Creates a category.
 *
 * @param string $name     Name.
 * @param string $taxonomy Taxonomy.
 * @return int Term ID.
 */
function gunnr_axe_term( $name, $taxonomy ) {
	$known = term_exists( $name, $taxonomy );
	if ( $known ) {
		return (int) $known['term_id'];
	}
	$id = wp_insert_term( $name, $taxonomy )['term_id'];
	update_term_meta( $id, '_gunnr_axe', 1 );

	return $id;
}

$options = array();
foreach ( $before as $name ) {
	$options[ $name ] = get_option( $name, 'no' );
}
update_option( 'gunnr_test_axe', $options );
// With plain permalinks, an address such as /sample-page/ opens the front page.
update_option( 'permalink_structure', '/%postname%/' );
delete_option( 'rewrite_rules' );
update_option( 'woocommerce_coming_soon', 'no' );

$links = '';
foreach ( array( 'News', 'Contact' ) as $name ) {
	$links .= '<!-- wp:navigation-link {"label":"' . $name . '","url":"#","kind":"custom"} /-->';
}
wp_insert_post(
	array(
		'post_type'    => 'wp_navigation',
		'post_status'  => 'publish',
		'post_title'   => 'Menu',
		'post_content' => wp_slash( $links ),
		'meta_input'   => array( $mark => 1 ),
	)
);

$pictures = array( gunnr_axe_picture( 'one' ), gunnr_axe_picture( 'two' ) );
$sections = array( 'News', 'Culture', 'City', 'Opinion', 'Long Reads' );
for ( $index = 0; $index < 30; $index++ ) {
	$made = wp_insert_post(
		array(
			'post_status'   => 'publish',
			'post_title'    => "Story $index about the harbor",
			'post_excerpt'  => 'What happened, and who was there.',
			'post_content'  => '<!-- wp:paragraph --><p>The bus was late again.</p><!-- /wp:paragraph -->',
			'post_category' => array( gunnr_axe_term( $sections[ $index % 5 ], 'category' ) ),
			'post_date'     => wp_date( 'Y-m-d H:i:s', time() - ( $index + 1 ) * HOUR_IN_SECONDS ),
			'page_template' => 4 === $index % 5 ? 'single-long-read' : '',
			'meta_input'    => array( $mark => 1 ),
		)
	);
	set_post_thumbnail( $made, $pictures[ $index % 2 ] );
	if ( 0 === $index % 6 ) {
		stick_post( $made );
	}
}

if ( class_exists( 'WooCommerce' ) ) {
	$departments = array( 'Hats', 'Books', 'Prints', 'Mugs' );
	for ( $index = 0; $index < 14; $index++ ) {
		$product = new WC_Product_Simple();
		$product->set_props(
			array(
				'name'              => "Thing $index",
				'regular_price'     => 32,
				'sale_price'        => 0 === $index % 4 ? 24 : '',
				'featured'          => 0 === $index,
				'image_id'          => 0 === $index % 3 ? 0 : $pictures[ $index % 2 ],
				'short_description' => 'One line about it.',
				'total_sales'       => $index,
				'category_ids'      => array( gunnr_axe_term( $departments[ $index % 4 ], 'product_cat' ) ),
			)
		);
		$product->add_meta_data( $mark, 1 );
		$product->save();
	}
}

$list = array();
foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
	$name = substr( $pattern['name'], strlen( 'gunnr/' ) );
	if ( ! str_starts_with( $pattern['name'], 'gunnr/' ) || ( $args ? ! in_array( $name, $args, true ) : ! ( $pattern['inserter'] ?? true ) ) ) {
		continue;
	}
	$area = '';
	foreach ( $pattern['blockTypes'] ?? array() as $block_type ) {
		if ( str_starts_with( $block_type, 'core/template-part/' ) ) {
			$area = substr( $block_type, strlen( 'core/template-part/' ) );
		}
	}
	$list[] = array(
		'name'  => $name,
		'area'  => $area,
		'opens' => str_contains( $pattern['content'], 'gunnr-opening' ),
		'url'   => $area ? home_url( '/' ) : get_permalink(
			wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $pattern['title'],
					'post_content' => wp_slash( $pattern['content'] ),
					'meta_input'   => array(
						$mark               => 1,
						'_wp_page_template' => 'page-no-title',
					),
				)
			)
		),
	);
}
echo wp_json_encode( $list );
