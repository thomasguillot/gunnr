<?php
/**
 * Prepares the site for tests/patterns.mjs: stories, products, a menu and a page for each pattern.
 *
 * What it makes has a slug or a title that starts with axe-test-, because these are saved
 * with the post itself. So a run that was killed leaves nothing that the next one misses.
 *
 * Usage: wp eval-file tests/axe.php setup [pattern...], and it prints the patterns as JSON
 *        wp eval-file tests/axe.php page <pattern...>, and it prints the addresses as JSON
 *        wp eval-file tests/axe.php part <pattern> <area>, which puts it in place of a template part
 *        wp eval-file tests/axe.php clean [part], which removes everything, or the part only
 *
 * @package Gunnr
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound, WordPress.DB.DirectDatabaseQuery -- wp eval-file runs this inside a function, on a site for tests.

$command = array_shift( $args );
$before  = array( 'permalink_structure', 'woocommerce_coming_soon' );
wp_set_current_user( 1 );

if ( 'part' === $command ) {
	list( $name, $area ) = $args;
	$made                = wp_insert_post(
		array(
			'post_type'    => 'wp_template_part',
			'post_status'  => 'publish',
			'post_name'    => $area,
			'post_title'   => "axe-test-$area",
			'post_content' => wp_slash( WP_Block_Patterns_Registry::get_instance()->get_registered( "gunnr/$name" )['content'] ),
		)
	);
	wp_set_object_terms( $made, get_stylesheet(), 'wp_theme' );
	wp_set_object_terms( $made, $area, 'wp_template_part_area' );
	return;
}

if ( 'page' === $command ) {
	$addresses = array();
	foreach ( $args as $name ) {
		$pattern            = WP_Block_Patterns_Registry::get_instance()->get_registered( "gunnr/$name" );
		$addresses[ $name ] = get_permalink(
			wp_insert_post(
				array(
					'post_type'     => 'page',
					'post_status'   => 'publish',
					'post_name'     => "axe-test-$name",
					'post_title'    => $pattern['title'],
					'post_content'  => wp_slash( $pattern['content'] ),
					'page_template' => 'page-no-title',
				)
			)
		);
	}
	echo wp_json_encode( $addresses );
	return;
}

// Setting up starts with this too, for what a run that was stopped has left behind.
global $wpdb;
$found = $wpdb->get_results( "SELECT ID, post_type FROM {$wpdb->posts} WHERE post_name LIKE 'axe-test-%' OR post_title LIKE 'axe-test-%'" );
foreach ( $found as $made ) {
	if ( array( 'part' ) !== $args || 'wp_template_part' === $made->post_type ) {
		wp_delete_post( $made->ID, true );
	}
}
if ( array( 'part' ) === $args ) {
	return;
}
array_map( 'wp_delete_file', glob( wp_upload_dir()['path'] . '/axe-test-*' ) );

// The theme knows two sections by their slugs.
$sections    = array(
	'axe-test-news'    => 'News',
	'axe-test-culture' => 'Culture',
	'axe-test-city'    => 'City',
	'opinion'          => 'Opinion',
	'long-reads'       => 'Long Reads',
);
$departments = array(
	'axe-test-hats'   => 'Hats',
	'axe-test-books'  => 'Books',
	'axe-test-prints' => 'Prints',
	'axe-test-mugs'   => 'Mugs',
);
foreach ( array(
	'category'    => $sections,
	'product_cat' => $departments,
) as $kind => $terms ) {
	foreach ( array_keys( $terms ) as $slug ) {
		$made = taxonomy_exists( $kind ) ? get_term_by( 'slug', $slug, $kind ) : null;
		if ( $made ) {
			wp_delete_term( $made->term_id, $kind );
		}
		// A term is saved before its taxonomy.
		$wpdb->query( $wpdb->prepare( "DELETE term FROM {$wpdb->terms} AS term LEFT JOIN {$wpdb->term_taxonomy} AS kind ON kind.term_id = term.term_id WHERE kind.term_id IS NULL AND term.slug = %s", $slug ) );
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
	$file = wp_upload_bits( "axe-test-$name.png", null, ob_get_clean() );
	$id   = wp_insert_attachment(
		array(
			'post_name'      => "axe-test-$name",
			'post_title'     => $name,
			'post_mime_type' => 'image/png',
			'meta_input'     => array( '_wp_attachment_image_alt' => 'A dark picture' ),
		),
		$file['file']
	);
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file['file'] ) );

	return $id;
}

/**
 * Creates categories.
 *
 * @param string[] $terms    Names by slug.
 * @param string   $taxonomy Taxonomy.
 * @return int[] Term IDs.
 */
function gunnr_axe_terms( $terms, $taxonomy ) {
	$made = array();
	foreach ( $terms as $slug => $name ) {
		$made[] = (int) wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) )['term_id'];
	}

	return $made;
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

// As long as the menu of the demo, so that the header is as full as on a real site.
$links = '';
foreach ( array( 'Match Reports', 'News', 'Analysis', 'Long Reads', 'Opinion', 'Women’s Team', 'Academy', 'Off the Field' ) as $name ) {
	$links .= '<!-- wp:navigation-link {"label":"' . $name . '","url":"#","kind":"custom"} /-->';
}
wp_insert_post(
	array(
		'post_type'    => 'wp_navigation',
		'post_status'  => 'publish',
		'post_name'    => 'axe-test-menu',
		'post_title'   => 'Menu',
		'post_content' => wp_slash( $links ),
	)
);

$pictures = array( gunnr_axe_picture( 'one' ), gunnr_axe_picture( 'two' ) );
$sections = gunnr_axe_terms( $sections, 'category' );
for ( $index = 0; $index < 30; $index++ ) {
	$made = wp_insert_post(
		array(
			'post_status'   => 'publish',
			'post_name'     => "axe-test-story-$index",
			'post_title'    => "Story $index about the harbor",
			'post_excerpt'  => 'What happened, and who was there.',
			'post_content'  => '<!-- wp:paragraph --><p>The bus was late again.</p><!-- /wp:paragraph -->',
			'post_category' => array( $sections[ $index % 5 ] ),
			'post_date'     => wp_date( 'Y-m-d H:i:s', time() - ( $index + 1 ) * HOUR_IN_SECONDS ),
			'page_template' => 4 === $index % 5 ? 'single-long-read' : '',
		)
	);
	set_post_thumbnail( $made, $pictures[ $index % 2 ] );
	if ( 0 === $index % 6 ) {
		stick_post( $made );
	}
}

if ( class_exists( 'WooCommerce' ) ) {
	$departments = gunnr_axe_terms( $departments, 'product_cat' );
	for ( $index = 0; $index < 14; $index++ ) {
		$product = new WC_Product_Simple();
		$product->set_props(
			array(
				// Without a picture, a small drawing has the name, and no room for a long word.
				'name'              => 0 === $index % 3 ? "Thing $index" : "Gloves for Goalkeepers $index",
				'slug'              => "axe-test-thing-$index",
				'regular_price'     => 32,
				'sale_price'        => 0 === $index % 4 ? 24 : '',
				'featured'          => 0 === $index,
				'image_id'          => 0 === $index % 3 ? 0 : $pictures[ $index % 2 ],
				'short_description' => 'One line about it.',
				'total_sales'       => $index,
				'category_ids'      => array( $departments[ $index % 4 ] ),
			)
		);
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
	);
}
echo wp_json_encode( $list );
