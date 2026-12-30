<?php
/**
 * Tests the shop, and that a site without WooCommerce sees nothing of it.
 *
 * @package Gunnr
 */

/**
 * Shop tests.
 */
class Gunnr_Shop_Test extends WP_UnitTestCase {

	/**
	 * Leave out the tests that need a store.
	 */
	public function set_up() {
		parent::set_up();
		if ( in_array( 'shop', $this->getGroups(), true ) && ! class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs WooCommerce.' );
		}
		if ( class_exists( 'WooCommerce' ) ) {
			WC_Install::create_terms();
		}
	}

	/**
	 * Create a product.
	 *
	 * @param array  $props    Properties besides the name and the price.
	 * @param string $template Template picked for it.
	 * @return WC_Product
	 */
	private function create_product( $props = array(), $template = '' ) {
		$product = new WC_Product_Simple();
		$product->set_props(
			$props + array(
				'name'          => 'Brass whistle',
				'regular_price' => 12,
			)
		);
		$product->save();
		update_post_meta( $product->get_id(), '_wp_page_template', $template );

		return $product;
	}

	/**
	 * Create a product with one thing to choose.
	 *
	 * @param array[] $choices  Price, description and stock status by choice.
	 * @param string  $template Template picked for it.
	 * @return WC_Product
	 */
	private function create_variable_product( $choices, $template = '' ) {
		$attribute = new WC_Product_Attribute();
		$attribute->set_name( 'Edition' );
		$attribute->set_options( array_keys( $choices ) );
		$attribute->set_visible( true );
		$attribute->set_variation( true );

		$product = new WC_Product_Variable();
		$product->set_props(
			array(
				'name'       => 'Issue 12',
				'attributes' => array( $attribute ),
			)
		);
		$product->save();
		update_post_meta( $product->get_id(), '_wp_page_template', $template );
		foreach ( $choices as $name => list( $price, $note, $stock ) ) {
			$variation = new WC_Product_Variation();
			$variation->set_props(
				array(
					'parent_id'     => $product->get_id(),
					'attributes'    => array( 'edition' => $name ),
					'regular_price' => $price,
					'description'   => $note,
					'stock_status'  => $stock,
				)
			);
			$variation->save();
		}
		WC_Product_Variable::sync( $product->get_id() );

		return wc_get_product( $product->get_id() );
	}

	/**
	 * Say which template shows the page.
	 *
	 * @param string $markup Block markup.
	 */
	private function use_template( $markup ) {
		// phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- WordPress sets it for the template of a page.
		$GLOBALS['_wp_current_template_content'] = $markup;
	}

	/**
	 * Forget the template.
	 */
	public function tear_down() {
		$this->use_template( null );
		parent::tear_down();
	}

	/**
	 * Print a block on the page of a product.
	 *
	 * @param WC_Product $visited The product.
	 * @param string     $markup  Block markup.
	 * @return string
	 */
	private function print_on_product( $visited, $markup ) {
		$this->go_to( get_permalink( $visited->get_id() ) );
		the_post();
		global $product;
		// phpcs:ignore WordPress.WP.GlobalVariablesOverride -- WooCommerce sets it on the page of a product.
		$product = $visited;

		return do_blocks( $markup );
	}

	/**
	 * A page called Cart is an ordinary page, and the inserter offers no unknown block.
	 */
	public function test_a_site_without_woocommerce_has_no_shop() {
		if ( class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs a site without WooCommerce.' );
		}

		$templates = wp_list_pluck( get_block_templates(), 'slug' );
		$parts     = wp_list_pluck( get_block_templates( array(), 'wp_template_part' ), 'slug' );
		$this->assertContains( 'single', $templates );
		foreach ( array( 'page-cart', 'page-checkout', 'archive-product', 'single-product', 'single-product-to-read', 'order-confirmation', 'coming-soon' ) as $slug ) {
			$this->assertNotContains( $slug, $templates );
		}
		$this->assertNotContains( 'checkout-header', $parts );
		$this->assertNotContains( 'mini-cart', $parts );

		foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
			if ( str_starts_with( $pattern['name'], 'gunnr/' ) ) {
				$this->assertStringNotContainsString( 'wp:woocommerce/', $pattern['content'], $pattern['name'] );
			}
		}
	}

	/**
	 * WooCommerce adds both after the menu of a header that has none.
	 *
	 * @group shop
	 */
	public function test_the_headers_have_one_account_link_and_one_cart() {
		foreach ( array( 'header', 'header-masthead' ) as $slug ) {
			$html = do_blocks( '<!-- wp:pattern {"slug":"gunnr/' . $slug . '"} /-->' );
			$this->assertSame( 1, substr_count( $html, 'wc-block-customer-account__link' ), $slug );
			$this->assertSame( 1, substr_count( $html, 'data-block-name="woocommerce/mini-cart"' ), $slug );
		}

		$checkout = do_blocks( '<!-- wp:pattern {"slug":"gunnr/checkout-header"} /-->' );
		$this->assertStringContainsString( 'Back to the cart', $checkout );
		$this->assertStringNotContainsString( 'wc-block-mini-cart__button', $checkout );
	}

	/**
	 * Data for test_every_shop_page_has_its_template().
	 *
	 * @return array[]
	 */
	public function data_shop_templates() {
		return array_map(
			static function ( $slug ) {
				return array( $slug );
			},
			array( 'archive-product', 'taxonomy-product_cat', 'taxonomy-product_tag', 'taxonomy-product_brand', 'taxonomy-product_attribute', 'product-search-results', 'single-product', 'single-product-to-read', 'page-cart', 'page-checkout', 'page-my-account', 'order-confirmation', 'coming-soon' )
		);
	}

	/**
	 * No page falls back to the look of WooCommerce.
	 *
	 * @group shop
	 * @dataProvider data_shop_templates
	 *
	 * @param string $slug Template.
	 */
	public function test_every_shop_page_has_its_template( $slug ) {
		$template = get_block_template( get_stylesheet() . '//' . $slug );

		$this->assertNotNull( $template );
		$this->assertSame( 'theme', $template->source );
	}

	/**
	 * People pick it for one product, in the panel of the product.
	 *
	 * @group shop
	 */
	public function test_the_second_product_template_is_offered_for_products_only() {
		$this->assertContains( 'Product, to Read', wp_get_theme()->get_page_templates( null, 'product' ) );
		$this->assertNotContains( 'Product, to Read', wp_get_theme()->get_page_templates( null, 'post' ) );
	}

	/**
	 * The Site Editor offers a pattern as the design of a template when it names its type.
	 *
	 * @group shop
	 */
	public function test_both_catalogs_are_offered_as_the_design_of_a_catalog() {
		foreach ( array( 'gunnr/hidden-shop-catalog', 'gunnr/hidden-shop-catalog-rail' ) as $name ) {
			$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( $name );
			$this->assertContains( 'archive-product', $pattern['templateTypes'] );
			$this->assertContains( 'taxonomy-product_cat', $pattern['templateTypes'] );
		}
	}

	/**
	 * Data for test_names_are_shortened_for_the_place_of_a_picture().
	 *
	 * @return array[]
	 */
	public function data_names() {
		return array(
			'a colon'     => array( 'Eight grounds by bus: the folded map', 'Eight grounds by bus' ),
			'a comma'     => array( 'Shirt printing, your name', 'Shirt printing' ),
			'a dash'      => array( 'Tote bag – large', 'Tote bag' ),
			'a compound'  => array( 'Stand-up comb', 'Stand-up comb' ),
			'a short one' => array( 'No. 5, red', 'No. 5' ),
			'too short'   => array( 'A, B and C', 'A, B and C' ),
		);
	}

	/**
	 * What comes before the first comma or colon says what a thing is.
	 *
	 * @group shop
	 * @dataProvider data_names
	 *
	 * @param string $name     Name of the product.
	 * @param string $expected What the block shows.
	 */
	public function test_names_are_shortened_for_the_place_of_a_picture( $name, $expected ) {
		$this->assertSame( $expected, gunnr_short_name( $name ) );
	}

	/**
	 * The stylesheet fits the longest word as it is written in capitals.
	 *
	 * @group shop
	 */
	public function test_the_longest_word_is_counted_in_capitals() {
		$this->assertSame( 7, gunnr_longest_word( 'Straße 5' ) );
	}

	/**
	 * A name can be one word that is too long to count.
	 *
	 * @group shop
	 */
	public function test_a_name_of_one_very_long_word_has_no_word_to_fit() {
		$this->assertSame( 1, gunnr_longest_word( 'Donaudampfschifffahrt' ) );
	}

	/**
	 * The link of a missing picture keeps a text, and a cover is told from a wide photo.
	 *
	 * @group shop
	 */
	public function test_a_product_without_a_picture_shows_its_name() {
		$print = static function ( $product ) {
			return ( new WP_Block( parse_blocks( '<!-- wp:woocommerce/product-image {"aspectRatio":"4/5"} /-->' )[0], array( 'postId' => $product->get_id() ) ) )->render();
		};

		$html = $print( $this->create_product( array( 'name' => 'Whistle & cord, brass' ) ) );
		$this->assertStringContainsString( '<span style="--gunnr-longest:7">Whistle &amp; cord</span>', $html );
		$this->assertStringContainsString( 'aspect-ratio:4/5', $html );
		$this->assertStringNotContainsString( '<img', $html );

		$picture = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/2004-07-22-DSC_0008.jpg' );
		$html    = $print( $this->create_product( array( 'image_id' => $picture ) ) );
		$this->assertStringContainsString( '<img', $html );
		$this->assertStringContainsString( 'gunnr-tall-picture', $html );
		$this->assertStringNotContainsString( 'gunnr-no-picture', $html );
	}

	/**
	 * A row that found nothing would be a heading over an empty space.
	 *
	 * WooCommerce remembers which page the first list of a request is on, so this test
	 * comes before all others that print one.
	 *
	 * @group shop
	 */
	public function test_upsells_take_the_place_of_related_products() {
		$this->use_template( '<!-- wp:pattern {"slug":"gunnr/hidden-shop-product"} /-->' );
		$category = self::factory()->term->create( array( 'taxonomy' => 'product_cat' ) );
		$other    = $this->create_product(
			array(
				'name'         => 'Other whistle',
				'category_ids' => array( $category ),
			)
		);
		$product  = $this->create_product( array( 'category_ids' => array( $category ) ) );
		$html     = $this->print_on_product( $product, '<!-- wp:pattern {"slug":"gunnr/hidden-shop-product"} /-->' );
		$this->assertStringContainsString( 'More like this', $html );
		$this->assertStringNotContainsString( 'Goes with it', $html );

		$product->set_upsell_ids( array( $other->get_id() ) );
		$product->save();
		$html = $this->print_on_product( $product, '<!-- wp:pattern {"slug":"gunnr/hidden-shop-product"} /-->' );
		$this->assertStringNotContainsString( 'More like this', $html );
		$this->assertStringContainsString( 'Goes with it', $html );
	}

	/**
	 * Prices are large numerals, so round ones go without decimals, and a sale says when it ends.
	 *
	 * @group shop
	 */
	public function test_a_sale_says_when_it_ends() {
		$product = $this->create_product(
			array(
				'regular_price'     => '64',
				'sale_price'        => '48.50',
				'date_on_sale_from' => '2020-01-01',
				'date_on_sale_to'   => '2099-01-06',
			)
		);

		$this->assertStringContainsString( '64<', $product->get_price_html() );
		$this->assertStringContainsString( '48.50<', $product->get_price_html() );
		$this->assertStringContainsString( 'Until January 6', $this->print_on_product( $product, '<!-- wp:pattern {"slug":"gunnr/hidden-shop-product"} /-->' ) );
	}

	/**
	 * The stylesheet fits a price to its place by the number of characters that people see.
	 *
	 * @group shop
	 */
	public function test_a_price_says_how_long_it_is() {
		$print = function ( $props ) {
			return $this->print_on_product( $this->create_product( $props ), '<!-- wp:group {"className":"gunnr-product-price"} --><div class="wp-block-group gunnr-product-price"><!-- wp:woocommerce/product-price /--></div><!-- /wp:group -->' );
		};

		$this->assertStringContainsString( '--gunnr-price-length:3', $print( array( 'regular_price' => 48 ) ) );
		$this->assertStringContainsString(
			'--gunnr-price-length:9',
			$print(
				array(
					'regular_price' => '10250.75',
					'sale_price'    => '1250.75',
				)
			)
		);
	}

	/**
	 * The numeral says again what the name says, so it is for the eyes only.
	 *
	 * @group shop
	 */
	public function test_the_number_of_an_issue_comes_from_its_attribute() {
		$markup    = '<!-- wp:pattern {"slug":"gunnr/hidden-shop-product-to-read"} /-->';
		$attribute = new WC_Product_Attribute();
		$attribute->set_name( 'Issue' );
		$attribute->set_options( array( '48' ) );

		$html = $this->print_on_product( $this->create_product( array( 'attributes' => array( $attribute ) ), 'single-product-to-read' ), $markup );
		$this->assertMatchesRegularExpression( '#<p aria-hidden="true"[^>]*gunnr-issue-number[^>]*>48</p>#', $html );

		$html = $this->print_on_product( $this->create_product( array(), 'single-product-to-read' ), $markup );
		$this->assertStringNotContainsString( 'gunnr-issue-number', $html );
	}

	/**
	 * The buttons of WooCommerce hold a name only.
	 *
	 * @group shop
	 */
	public function test_the_ways_to_buy_an_issue_are_listed_with_their_prices() {
		$choices = array(
			'Print'   => array( 12, 'In three days', 'instock' ),
			'Digital' => array( 6, 'A file', 'outofstock' ),
		);
		$markup  = '<!-- wp:woocommerce/add-to-cart-with-options /-->';

		$html = $this->print_on_product( $this->create_variable_product( $choices, 'single-product-to-read' ), $markup );
		preg_match( '#<ul class="gunnr-ways-list">(.*?)</ul>#s', $html, $list );
		$text = wp_strip_all_tags( str_replace( '</span>', ' ', $list[1] ?? '' ) );
		$this->assertStringContainsString( 'In three days', $text );
		$this->assertStringContainsString( '12', $text );
		$this->assertStringContainsString( 'Digital Out of stock', $text );

		$html = $this->print_on_product( $this->create_variable_product( $choices ), $markup );
		$this->assertStringNotContainsString( 'gunnr-ways-list', $html );
		$this->assertStringContainsString( 'Out of stock: Digital', $html );
	}

	/**
	 * WooCommerce shows every attribute in the table, whatever its settings say.
	 *
	 * @group shop
	 */
	public function test_the_facts_leave_out_what_a_shopper_picks() {
		$product = $this->create_variable_product( array( 'Print' => array( 12, '', 'instock' ) ) );
		$fact    = new WC_Product_Attribute();
		$fact->set_name( 'Paper' );
		$fact->set_options( array( 'Thick' ) );
		$fact->set_visible( true );
		$product->set_attributes( array_merge( array_values( $product->get_attributes() ), array( $fact ) ) );
		$product->save();

		$html = $this->print_on_product( $product, '<!-- wp:woocommerce/product-specifications /-->' );
		$this->assertStringContainsString( 'Paper', $html );
		$this->assertStringNotContainsString( 'Edition', $html );
	}

	/**
	 * The band of a category leads to the ones below it, or back to its neighbors.
	 *
	 * @group shop
	 */
	public function test_a_category_shows_its_family() {
		$create  = static function ( $name, $above = 0 ) {
			return self::factory()->term->create(
				array(
					'taxonomy' => 'product_cat',
					'name'     => $name,
					'parent'   => $above,
				)
			);
		};
		$shirts  = $create( 'Shirts' );
		$season  = $create( 'This season', $shirts );
		$earlier = $create( 'From other years', $shirts );
		$books   = $create( 'Books' );
		foreach ( array( $season, $earlier, $books ) as $category ) {
			$this->create_product( array( 'category_ids' => array( $category ) ) );
		}
		$family = '<!-- wp:terms-query {"termQuery":{"perPage":12,"taxonomy":"product_cat","order":"asc","orderBy":"name","include":[],"hideEmpty":true,"showNested":false,"inherit":false},"className":"gunnr-family"} --><div class="wp-block-terms-query gunnr-family"><!-- wp:term-template --><!-- wp:term-name {"isLink":true} /--><!-- /wp:term-template --></div><!-- /wp:terms-query -->';

		foreach ( array( $shirts, $season ) as $category ) {
			$this->go_to( get_term_link( $category ) );
			$html = do_blocks( $family );
			$this->assertStringContainsString( 'All 2', $html );
			$this->assertStringContainsString( 'This season', $html );
			$this->assertStringContainsString( 'From other years', $html );
			$this->assertStringNotContainsString( 'Books', $html );
			$this->assertSame( 1, substr_count( $html, 'aria-current="page"' ) );
		}
	}

	/**
	 * The header leads to these pages. A Navigation block without a menu lists all pages too.
	 *
	 * @group shop
	 */
	public function test_page_lists_leave_out_the_cart_checkout_and_account() {
		foreach ( array( 'cart', 'checkout', 'myaccount' ) as $name ) {
			$page = self::factory()->post->create(
				array(
					'post_type'  => 'page',
					'post_title' => "Utility $name",
				)
			);
			update_option( "woocommerce_{$name}_page_id", $page );
		}
		self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_title'  => 'Opening hours',
				'post_parent' => $page,
			)
		);

		foreach ( array( '<!-- wp:page-list /-->', '<!-- wp:navigation /-->' ) as $block ) {
			$html = do_blocks( $block );
			$this->assertStringContainsString( 'Opening hours', $html );
			$this->assertStringNotContainsString( 'Utility', $html );
		}
	}

	/**
	 * Data for test_pages_load_the_shop_stylesheets_they_use().
	 *
	 * @return array[]
	 */
	public function data_pages_and_stylesheets() {
		$all = array( 'gunnr-woocommerce', 'gunnr-woocommerce-checkout', 'gunnr-woocommerce-account' );
		return array(
			'an ordinary page'          => array( '', 'Hello', array( 'gunnr-woocommerce' ) ),
			'the cart'                  => array( 'woocommerce_is_cart', '', $all ),
			'the checkout'              => array( 'woocommerce_is_checkout', '', $all ),
			'the account'               => array( 'woocommerce_is_account_page', '', array( 'gunnr-woocommerce', 'gunnr-woocommerce-account' ) ),
			'a second page with a cart' => array( '', '<!-- wp:woocommerce/cart /-->', $all ),
		);
	}

	/**
	 * The later ones build on the first.
	 *
	 * @group shop
	 * @dataProvider data_pages_and_stylesheets
	 *
	 * @param string   $filter   WooCommerce filter that says which page this is, or nothing.
	 * @param string   $content  Content of the page.
	 * @param string[] $expected Stylesheets, in order.
	 */
	public function test_pages_load_the_shop_stylesheets_they_use( $filter, $content, $expected ) {
		$page = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => $content,
			)
		);
		if ( $filter ) {
			add_filter( $filter, '__return_true' );
		}
		$this->go_to( get_permalink( $page ) );

		unset( $GLOBALS['wp_styles'] );
		gunnr_enqueue_woocommerce_styles();
		$this->assertSame( $expected, wp_styles()->queue );
	}

	/**
	 * A list of all pages leads people away from what they came to do.
	 *
	 * @group shop
	 */
	public function test_the_checkout_lists_the_pages_that_a_buyer_needs() {
		$pages = array();
		foreach ( array( 'Contact', 'Terms', 'Returns', 'About' ) as $title ) {
			$pages[ $title ] = self::factory()->post->create(
				array(
					'post_type'  => 'page',
					'post_title' => "$title page",
					'post_name'  => strtolower( $title ),
				)
			);
		}
		update_option( 'woocommerce_terms_page_id', $pages['Terms'] );
		update_option( 'woocommerce_refund_returns_page_id', $pages['Returns'] );
		update_option( 'wp_page_for_privacy_policy', 0 );
		$this->assertStringContainsString( 'About page', do_blocks( '<!-- wp:page-list /-->' ) );

		add_filter( 'woocommerce_is_checkout', '__return_true' );
		$html = do_blocks( '<!-- wp:page-list /-->' );
		foreach ( array( 'Contact', 'Terms', 'Returns' ) as $title ) {
			$this->assertStringContainsString( "$title page", $html );
		}
		$this->assertStringNotContainsString( 'About page', $html );
	}

	/**
	 * Create a variable product whose variations have a picture each, and no picture of its own.
	 *
	 * @return WC_Product
	 */
	private function create_product_with_pictures_on_variations() {
		$product = $this->create_variable_product(
			array(
				'Red'  => array( 12, '', 'instock' ),
				'Blue' => array( 12, '', 'instock' ),
			)
		);
		foreach ( $product->get_children() as $id ) {
			$variation = wc_get_product( $id );
			$variation->set_image_id( self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' ) );
			$variation->save();
		}

		return wc_get_product( $product->get_id() );
	}

	/**
	 * Shirts in several colors often have their pictures on the variations only.
	 *
	 * @group shop
	 */
	public function test_the_gallery_shows_the_pictures_of_variations() {
		$markup = '<!-- wp:pattern {"slug":"gunnr/hidden-shop-product"} /-->';

		$html = $this->print_on_product( $this->create_product_with_pictures_on_variations(), $markup );
		$this->assertStringContainsString( 'wc-block-product-gallery-large-image', $html );
		$this->assertStringContainsString( 'canola', $html );
		$this->assertMatchesRegularExpression( '#"imageData":\[[1-9]#', html_entity_decode( $html, ENT_QUOTES ) );
		$this->assertMatchesRegularExpression( '#<li\s[^>]*\bhidden[^>]*>(?:(?!<li\b).)*data-image-id="0"#s', $html );

		$html = $this->print_on_product( $this->create_product(), $markup );
		$this->assertStringNotContainsString( 'wc-block-product-gallery-large-image', $html );
	}

	/**
	 * WooCommerce puts a video in the place of a placeholder picture, so that has to stay in the gallery.
	 *
	 * @group shop
	 */
	public function test_a_placeholder_in_the_gallery_stays_a_picture() {
		$seen = '';
		add_filter(
			'render_block_woocommerce/product-image',
			static function ( $html ) use ( &$seen ) {
				$seen .= $html;
				return $html;
			},
			99
		);
		$this->print_on_product( $this->create_product(), '<!-- wp:woocommerce/product-gallery --><div class="wp-block-woocommerce-product-gallery wc-block-product-gallery"><!-- wp:woocommerce/product-gallery-large-image --><div class="wp-block-woocommerce-product-gallery-large-image wc-block-product-gallery-large-image__inner-blocks"><!-- wp:woocommerce/product-image /--></div><!-- /wp:woocommerce/product-gallery-large-image --></div><!-- /wp:woocommerce/product-gallery -->' );
		$this->assertStringContainsString( '<img', $seen );

		$html = $this->print_on_product( $this->create_product(), '<!-- wp:woocommerce/product-image /-->' );
		$this->assertStringContainsString( 'gunnr-no-picture', $html );
	}

	/**
	 * The table has a heading row for screen readers, which is no fact.
	 *
	 * @group shop
	 */
	public function test_a_table_without_facts_is_left_out() {
		$product = $this->create_variable_product( array( 'Print' => array( 12, '', 'instock' ) ) );

		$this->assertSame( '', trim( $this->print_on_product( $product, '<!-- wp:woocommerce/product-specifications /-->' ) ) );
	}

	/**
	 * An attribute keeps its mark for variations when a variable product becomes a simple one.
	 *
	 * @group shop
	 */
	public function test_a_simple_product_shows_what_was_once_a_choice() {
		$fact = new WC_Product_Attribute();
		$fact->set_name( 'Color' );
		$fact->set_options( array( 'Red' ) );
		$fact->set_visible( true );
		$fact->set_variation( true );

		$html = $this->print_on_product( $this->create_product( array( 'attributes' => array( $fact ) ) ), '<!-- wp:woocommerce/product-specifications /-->' );
		$this->assertStringContainsString( 'Color', $html );
	}

	/**
	 * The template shows them across the page, so the list inside the Cart block would be the second one.
	 *
	 * @group shop
	 */
	public function test_the_cart_leaves_out_the_cross_sells_of_woocommerce_only() {
		$this->use_template( '<!-- wp:pattern {"slug":"gunnr/hidden-shop-cart"} /-->' );
		add_filter( 'woocommerce_is_cart', '__return_true' );
		$list = static function ( $heading ) {
			return array(
				'blockName'   => 'woocommerce/product-collection',
				'innerBlocks' => array( $heading ),
			);
		};
		$ours = array(
			'blockName' => 'core/pattern',
			'attrs'     => array( 'slug' => 'woocommerce/cart-cross-sells-message' ),
		);
		$own  = array(
			'blockName' => 'core/heading',
			'attrs'     => array(),
		);

		$this->assertSame( '', gunnr_drop_cart_cross_sells( 'List', $list( $ours ) ) );
		$this->assertSame( 'List', gunnr_drop_cart_cross_sells( 'List', $list( $own ) ) );
	}

	/**
	 * A shop owner may have a product template from before the theme, or an edited one.
	 *
	 * @group shop
	 */
	public function test_a_template_without_a_row_for_upsells_keeps_those_of_woocommerce() {
		$category = self::factory()->term->create( array( 'taxonomy' => 'product_cat' ) );
		$others   = array();
		foreach ( array( 'Upsell', 'Related' ) as $name ) {
			$others[] = $this->create_product(
				array(
					'name'         => $name,
					'category_ids' => array( $category ),
				)
			)->get_id();
		}
		$product = $this->create_product(
			array(
				'category_ids' => array( $category ),
				'upsell_ids'   => array( $others[0] ),
			)
		);
		$show    = function () use ( $product ) {
			add_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
			$this->print_on_product( $product, '' );
			ob_start();
			do_action( 'woocommerce_after_single_product_summary' );
			return ob_get_clean();
		};
		$group   = '<!-- wp:group {"className":"gunnr-related"} --><div class="wp-block-group gunnr-related">Row</div><!-- /wp:group -->';

		$this->use_template( '<!-- wp:woocommerce/product-details /-->' );
		$this->assertStringContainsString( 'up-sells', $show() );
		$this->assertStringContainsString( 'Row', $this->print_on_product( $product, $group ) );

		$this->use_template( '<!-- wp:pattern {"slug":"gunnr/hidden-shop-product"} /-->' );
		$this->assertStringNotContainsString( 'up-sells', $show() );
		$this->assertStringNotContainsString( 'Row', $this->print_on_product( $product, $group ) );
	}

	/**
	 * An issue can go with a mug, and still lead to the other issues.
	 *
	 * @group shop
	 */
	public function test_a_product_to_read_shows_its_upsells() {
		$content = WP_Block_Patterns_Registry::get_instance()->get_registered( 'gunnr/hidden-shop-product-to-read' )['content'];

		$this->assertStringContainsString( 'gunnr-upsells', $content );
		$this->assertStringNotContainsString( 'gunnr-related', $content );
	}

	/**
	 * Somebody with another header would have no way to the cart otherwise.
	 *
	 * @group shop
	 */
	public function test_page_lists_keep_what_the_header_does_not_lead_to() {
		foreach ( array( 'cart', 'myaccount' ) as $name ) {
			update_option(
				"woocommerce_{$name}_page_id",
				self::factory()->post->create(
					array(
						'post_type'  => 'page',
						'post_title' => "Utility $name",
					)
				)
			);
		}

		$this->use_template( '<!-- wp:site-title /--><!-- wp:page-list /-->' );
		$html = do_blocks( '<!-- wp:page-list /-->' );
		$this->assertStringContainsString( 'Utility cart', $html );
		$this->assertStringContainsString( 'Utility myaccount', $html );

		$this->use_template( '<!-- wp:woocommerce/mini-cart /--><!-- wp:page-list /-->' );
		$html = do_blocks( '<!-- wp:page-list /-->' );
		$this->assertStringNotContainsString( 'Utility cart', $html );
		$this->assertStringContainsString( 'Utility myaccount', $html );

		$this->use_template( '<!-- wp:pattern {"slug":"gunnr/hidden-shop-catalog"} /-->' );
		$this->assertStringNotContainsString( 'Utility', do_blocks( '<!-- wp:page-list /-->' ) );
	}

	/**
	 * The thumbnails of WooCommerce are cut to a square, and a cover has its name at the top.
	 *
	 * @group shop
	 */
	public function test_the_cart_gets_the_whole_picture_of_something_tall() {
		$tall = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/2004-07-22-DSC_0008.jpg' );
		$wide = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );
		$give = static function ( $id ) {
			return gunnr_whole_cart_pictures(
				array(
					(object) array(
						'id'        => $id,
						'thumbnail' => 'square',
					),
				)
			)[0]->thumbnail;
		};
		wp_update_attachment_metadata(
			$tall,
			array(
				'width'  => 600,
				'height' => 800,
			) + (array) wp_get_attachment_metadata( $tall )
		);

		$this->assertStringContainsString( 'DSC_0008', $give( $tall ) );
		$this->assertSame( 'square', $give( $wide ) );
	}

	/**
	 * The editor saves the settings of a template part in braces of their own.
	 *
	 * @group shop
	 */
	public function test_a_header_with_settings_is_read_too() {
		$this->use_template( '<!-- wp:group --><div class="wp-block-group"><!-- wp:template-part {"slug":"header","tagName":"header","style":{"spacing":{"margin":{"top":"0"}}}} /--></div><!-- /wp:group -->' );
		$this->assertStringContainsString( 'wp:woocommerce/mini-cart', gunnr_template_markup() );
	}

	/**
	 * WooCommerce cuts its own thumbnail to a square there.
	 *
	 * @group shop
	 */
	public function test_an_empty_cart_shows_covers_whole_and_names_without_a_picture() {
		$dress = function ( $width, $height ) {
			$image = 0;
			if ( $width ) {
				$image = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );
				$size  = array(
					'width'  => $width,
					'height' => $height,
				);
				wp_update_attachment_metadata( $image, $size + (array) wp_get_attachment_metadata( $image ) );
			}
			$product = $this->create_product(
				array(
					'name'     => 'Tea towel, folded',
					'image_id' => $image,
				)
			);

			return gunnr_dress_grid_item( '<li><a><i>Square</i>Name</a></li>', (object) array( 'image' => '<i>Square</i>' ), $product );
		};

		$this->assertSame( '<li><a><i>Square</i>Name</a></li>', $dress( 800, 600 ) );

		$tall = $dress( 600, 800 );
		$this->assertStringNotContainsString( 'Square', $tall );
		$this->assertStringContainsString( '<img', $tall );
		$this->assertStringContainsString( 'Name</a></li>', $tall );

		$none = $dress( 0, 0 );
		$this->assertStringContainsString( 'gunnr-no-picture', $none );
		$this->assertStringContainsString( '<span style="--gunnr-longest:5">Tea towel</span>', $none );
	}
}
