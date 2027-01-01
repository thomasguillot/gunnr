<?php
/**
 * Tests which template a page gets, for visitors and in the Site Editor.
 *
 * @package Gunnr
 */

/**
 * Template tests.
 */
class Gunnr_Templates_Test extends WP_UnitTestCase {

	/**
	 * Leave out the tests that need a store.
	 */
	public function set_up() {
		parent::set_up();
		if ( in_array( 'shop', $this->getGroups(), true ) && ! class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs WooCommerce.' );
		}
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
	}

	/**
	 * Visit a page and name the template WordPress shows it with.
	 *
	 * @param string $url Address.
	 * @return string Slug of the template.
	 */
	private function visited_template( $url ) {
		global $_wp_current_template_id;

		$this->go_to( $url );
		$_wp_current_template_id = null;

		// The order of wp-includes/template-loader.php, for the pages of these tests.
		$getters = array(
			'is_front_page'        => 'get_front_page_template',
			'is_post_type_archive' => 'get_post_type_archive_template',
			'is_page'              => 'get_page_template',
		);
		foreach ( $getters as $is_shown => $get_template ) {
			if ( $is_shown() && $get_template() ) {
				break;
			}
		}
		return preg_replace( '#^.*//#', '', (string) $_wp_current_template_id );
	}

	/**
	 * Name the template the Site Editor opens for the homepage: a listed front
	 * page template, or else the one of the page.
	 *
	 * @return string Slug of the template.
	 */
	private function edited_home_template() {
		$listed = rest_do_request( '/wp/v2/templates' )->get_data();
		if ( in_array( 'front-page', wp_list_pluck( $listed, 'slug' ), true ) ) {
			return 'front-page';
		}

		$request = new WP_REST_Request( 'GET', '/wp/v2/templates/lookup' );
		$request->set_param( 'slug', 'page-' . get_post_field( 'post_name', get_option( 'page_on_front' ) ) );
		return rest_do_request( $request )->get_data()['slug'];
	}

	/**
	 * Create a page.
	 *
	 * @param string $slug Slug.
	 * @return int
	 */
	private function create_page( $slug ) {
		return self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => $slug,
			)
		);
	}

	/**
	 * Save a template the way the Site Editor does.
	 *
	 * @param string $slug Slug.
	 */
	private function save_template( $slug ) {
		$id = self::factory()->post->create(
			array(
				'post_type'    => 'wp_template',
				'post_name'    => $slug,
				'post_content' => '<!-- wp:paragraph --><p>Edited</p><!-- /wp:paragraph -->',
			)
		);
		wp_set_object_terms( $id, get_stylesheet(), 'wp_theme' );
	}

	/**
	 * Make a page the homepage.
	 *
	 * @param int $page_id Page ID.
	 */
	private function set_home( $page_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $page_id );
	}

	/**
	 * The style browser lists the styles by their file names, after the default.
	 */
	public function test_the_styles_come_in_the_order_of_the_kits() {
		$titles = array();
		foreach ( glob( get_theme_file_path( 'styles/*.json' ) ) as $file ) {
			$titles[] = wp_json_file_decode( $file, array( 'associative' => true ) )['title'];
		}

		$this->assertSame( array( 'Away', 'Third', 'Goalkeeper' ), $titles );
	}

	/**
	 * Every typeset brings files that are in the theme.
	 */
	public function test_every_typeset_has_its_font_files() {
		$files = array_merge( array( get_theme_file_path( 'theme.json' ) ), glob( get_theme_file_path( 'styles/typography/*.json' ) ) );
		foreach ( $files as $file ) {
			foreach ( wp_json_file_decode( $file, array( 'associative' => true ) )['settings']['typography']['fontFamilies'] as $family ) {
				foreach ( array_merge( ...array_column( $family['fontFace'], 'src' ) ) as $source ) {
					$this->assertFileExists( get_theme_file_path( str_replace( 'file:./', '', $source ) ), basename( $file ) );
				}
			}
		}
	}

	/**
	 * The file that is loaded early is the one for headlines in the typeset, and again the theme's own after it.
	 */
	public function test_the_preload_follows_the_typeset() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$saved    = WP_Theme_JSON_Resolver::get_user_data_from_wp_global_styles( wp_get_theme(), true );
		$typesets = array_column( WP_Theme_JSON_Resolver::get_style_variations(), null, 'title' );
		$files    = array(
			'Stadium' => 'archivo/archivo-latin-wide-wght-normal.woff2',
			'Fanzine' => 'bricolage-grotesque/bricolage-grotesque-latin-condensed-wght-normal.woff2',
			'Numbers' => 'saira/saira-latin-condensed-wght-normal.woff2',
			'Tabloid' => 'roboto-serif/roboto-serif-latin-condensed-wght-normal.woff2',
			'Encore'  => 'instrument-serif/instrument-serif-latin-400-normal.woff2',
			'Default' => 'mona-sans/mona-sans-latin-wdth-normal.woff2',
		);

		foreach ( $files as $title => $file ) {
			$typeset = array_intersect_key( $typesets[ $title ] ?? array(), array_flip( array( 'settings', 'styles' ) ) );
			wp_update_post(
				wp_slash(
					array(
						'ID'           => $saved['ID'],
						'post_content' => wp_json_encode(
							$typeset + array(
								'version' => 3,
								'isGlobalStylesUserThemeJSON' => true,
							)
						),
					)
				)
			);
			wp_clean_theme_json_cache();

			$this->assertSame(
				array( get_theme_file_uri( "assets/fonts/$file" ) ),
				array_column( gunnr_preload_font( array() ), 'href' ),
				$title
			);
		}
	}

	/**
	 * Pictures are in full color until somebody picks a filter in the Site Editor.
	 */
	public function test_nothing_filters_a_picture() {
		$files = array_merge(
			array( get_theme_file_path( 'theme.json' ) ),
			glob( get_theme_file_path( 'styles/*.json' ) ),
			glob( get_theme_file_path( 'styles/*/*.json' ) )
		);
		foreach ( $files as $file ) {
			$this->assertStringNotContainsString( '"filter"', implode( '', file( $file ) ), basename( $file ) );
		}
		$unset = array();
		foreach ( array( 'patterns/*.php', 'templates/*.html', 'parts/*.html' ) as $folder ) {
			foreach ( glob( get_theme_file_path( $folder ) ) as $file ) {
				$found = preg_match_all( '/"duotone":("[^"]*"|.)/', implode( '', file( $file ) ), $values );
				if ( $found ) {
					$unset[ basename( $file ) ] = $values[1];
				}
			}
		}
		$this->assertSame( array_fill_keys( array( 'hidden-page.php', 'hidden-single-long-read.php', 'hidden-single.php' ), array( '"unset"' ) ), $unset );
	}

	/**
	 * Away, Third, Fourth and Goalkeeper of version 1.0.0 saved a filter for the pictures of lists. Articles and pages had none.
	 */
	public function test_an_article_keeps_its_colors_with_a_saved_style_of_1_0_0() {
		$saved = WP_Theme_JSON_Resolver::get_user_data_from_wp_global_styles( wp_get_theme(), true );
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $saved['ID'],
					'post_content' => wp_json_encode(
						array(
							'version'                     => 3,
							'isGlobalStylesUserThemeJSON' => true,
							'styles'                      => array( 'blocks' => array( 'core/post-featured-image' => array( 'filter' => array( 'duotone' => 'var(--wp--preset--duotone--print)' ) ) ) ),
						)
					),
				)
			)
		);
		wp_clean_theme_json_cache();
		// WordPress looks these up once per request.
		$filtered = new ReflectionProperty( WP_Duotone::class, 'global_styles_block_names' );
		$before   = $filtered->getValue();
		$filtered->setValue( null, null );

		$post = self::factory()->post->create();
		set_post_thumbnail( $post, self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' ) );
		$this->go_to( get_permalink( $post ) );
		the_post();
		$plain = do_blocks( '<!-- wp:post-featured-image /-->' );
		$shown = array();
		foreach ( array( 'single', 'single-long-read', 'page' ) as $template ) {
			$content = WP_Block_Patterns_Registry::get_instance()->get_registered( "gunnr/hidden-$template" )['content'];
			$this->assertSame( 1, preg_match_all( '#<!-- wp:post-featured-image .*?/-->#', $content, $blocks ), $template );
			$shown[ $template ] = do_blocks( $blocks[0][0] );
		}
		$filtered->setValue( null, $before );

		$this->assertStringContainsString( 'wp-duotone-print', $plain );
		foreach ( $shown as $template => $picture ) {
			$this->assertStringContainsString( '<img', $picture, $template );
			$this->assertMatchesRegularExpression( '/ wp-duotone-unset-\d+/', $picture, $template );
		}
	}

	/**
	 * A style can color its labels apart from its accent, and a section with a ground of its own still recolors them.
	 */
	public function test_labels_have_a_color_that_sections_replace() {
		$label = wp_json_file_decode( get_theme_file_path( 'styles/blocks/text-label.json' ), array( 'associative' => true ) );
		$this->assertSame( 'var(--wp--custom--color--label)', $label['styles']['color']['background'] );
		$this->assertSame( 'var(--wp--custom--color--label-ink)', $label['styles']['color']['text'] );

		foreach ( array( 'section-color', 'section-deep' ) as $section ) {
			$css = wp_json_file_decode( get_theme_file_path( "styles/blocks/$section.json" ), array( 'associative' => true ) )['styles']['css'];
			$this->assertStringContainsString( '--wp--custom--color--label:', $css, $section );
			$this->assertStringContainsString( '--wp--custom--color--label-ink:', $css, $section );
		}
	}

	/**
	 * A palette changes the colors of any style, so it has to say which color scheme they are for.
	 */
	public function test_a_palette_brings_the_color_scheme_of_its_style() {
		$schemes = array();
		foreach ( glob( get_theme_file_path( 'styles/*.json' ) ) as $file ) {
			$style                      = wp_json_file_decode( $file, array( 'associative' => true ) );
			$schemes[ $style['title'] ] = $style['settings']['custom']['colorScheme'];
		}
		$schemes['Home'] = wp_get_global_settings( array( 'custom', 'colorScheme' ), array( 'origin' => 'base' ) );

		foreach ( glob( get_theme_file_path( 'styles/colors/*.json' ) ) as $file ) {
			$palette = wp_json_file_decode( $file, array( 'associative' => true ) );
			$this->assertSame( $schemes[ $palette['title'] ], $palette['settings']['custom']['color']['scheme'], $palette['title'] );
		}
	}

	/**
	 * A child theme replaces a variation by its file name, whichever folder it is in.
	 */
	public function test_every_variation_has_a_file_name_of_its_own() {
		$names = array_map( 'basename', array_merge( glob( get_theme_file_path( 'styles/*.json' ) ), glob( get_theme_file_path( 'styles/*/*.json' ) ) ) );

		$this->assertSame( array_unique( $names ), $names );
	}

	/**
	 * A list without stories and a search without results are not the same news.
	 */
	public function test_an_empty_search_does_not_read_like_an_empty_section() {
		$this->go_to( home_url( '/?s=nothing-has-this-word' ) );
		$search = do_blocks( '<!-- wp:pattern {"slug":"gunnr/hidden-search"} /-->' );
		$this->assertStringContainsString( 'Nothing found.', $search );
		$this->assertStringNotContainsString( 'No stories here yet.', $search );
	}

	/**
	 * Readers get to the page with every story through a link of the front page.
	 */
	public function test_the_blog_home_is_called_what_the_link_to_it_says() {
		$html = do_blocks( '<!-- wp:pattern {"slug":"gunnr/hidden-index"} /-->' );
		$this->assertStringContainsString( '>' . gunnr_front_section( 9 )['more'] . '</h1>', $html );
	}

	/**
	 * Any page but the shop keeps the front page template.
	 */
	public function test_an_ordinary_homepage_uses_the_front_page_template() {
		$this->set_home( $this->create_page( 'welcome' ) );

		$this->assertSame( 'front-page', $this->visited_template( home_url( '/' ) ) );
		$this->assertSame( 'front-page', $this->edited_home_template() );
	}

	/**
	 * The front page template does not show products, so the catalog takes its place.
	 *
	 * @group shop
	 */
	public function test_the_shop_as_homepage_shows_the_catalog_to_visitors_and_in_the_editor() {
		$shop = $this->create_page( 'store' );
		update_option( 'woocommerce_shop_page_id', $shop );
		$this->set_home( $shop );

		$this->assertSame( 'archive-product', $this->visited_template( home_url( '/' ) ) );
		$this->assertSame( 'archive-product', $this->edited_home_template() );
	}

	/**
	 * A front page template the site owner edited wins over the catalog.
	 *
	 * @group shop
	 */
	public function test_an_edited_front_page_template_wins_when_the_shop_is_the_homepage() {
		$shop = $this->create_page( 'store' );
		update_option( 'woocommerce_shop_page_id', $shop );
		$this->set_home( $shop );
		$this->save_template( 'front-page' );

		$this->assertSame( 'front-page', $this->visited_template( home_url( '/' ) ) );
		$this->assertSame( 'front-page', $this->edited_home_template() );
	}
}
