<?php
/**
 * Tests the shop patterns: which products and categories fill them, and when they hide.
 *
 * The name of the file puts it after shop-test.php. WooCommerce remembers the place of the
 * first list that a process prints, and the tests of upsells there need to print the first.
 *
 * @package Gunnr
 */

/**
 * Shop pattern tests.
 */
class Gunnr_Shop_Patterns_Test extends WP_UnitTestCase {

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
	 * @param array $props Properties besides the name and the price.
	 * @return int Product ID.
	 */
	private function create_product( $props = array() ) {
		$product = new WC_Product_Simple();
		$product->set_props(
			$props + array(
				'name'          => 'Brass whistle',
				'regular_price' => 12,
			)
		);
		$product->save();
		WC_Cache_Helper::get_transient_version( 'product', true );
		WC_Cache_Helper::get_transient_version( 'product_query', true );

		return $product->get_id();
	}

	/**
	 * Create a product category.
	 *
	 * @param string $name  Name.
	 * @param int    $above Category above it.
	 * @return int Term ID.
	 */
	private function create_category( $name, $above = 0 ) {
		return self::factory()->term->create(
			array(
				'taxonomy' => 'product_cat',
				'name'     => $name,
				'parent'   => $above,
			)
		);
	}

	/**
	 * Print a list of products with a place on the page.
	 *
	 * @param string $place Its place.
	 * @param int    $per   Number of products.
	 * @return string[] Names.
	 */
	private function list_products( $place, $per = 5 ) {
		$query = wp_json_encode(
			array(
				'perPage'                  => $per,
				'pages'                    => 1,
				'offset'                   => 0,
				'postType'                 => 'product',
				'order'                    => 'desc',
				'orderBy'                  => 'date',
				'inherit'                  => false,
				'isProductCollectionBlock' => true,
				'gunnrShop'                => $place,
			)
		);
		$html  = do_blocks( '<!-- wp:woocommerce/product-collection {"queryId":' . wp_unique_id() . ',"query":' . $query . '} --><div class="wp-block-woocommerce-product-collection"><!-- wp:woocommerce/product-template --><!-- wp:post-title /--><!-- /wp:woocommerce/product-template --></div><!-- /wp:woocommerce/product-collection -->' );
		preg_match_all( '#wp-block-post-title">([^<]+)#', $html, $names );

		return $names[1];
	}

	/**
	 * Without the plugin, WordPress would print what is left of the blocks.
	 */
	public function test_a_site_without_woocommerce_shows_nothing_of_a_shop_pattern() {
		if ( class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs a site without WooCommerce.' );
		}

		$this->assertFalse( WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( 'gunnr-shop' ) );
		$this->assertSame( '', do_blocks( '<!-- wp:group {"className":"gunnr-shop-part"} --><div class="wp-block-group gunnr-shop-part"><!-- wp:heading --><h2>From the shop</h2><!-- /wp:heading --></div><!-- /wp:group -->' ) );
	}

	/**
	 * They have a group of their own, and the others stay as they are.
	 *
	 * @group shop
	 */
	public function test_shop_patterns_are_listed_in_their_own_group() {
		$found = 0;
		foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
			if ( ! str_starts_with( $pattern['name'], 'gunnr/shop-' ) ) {
				$this->assertNotContains( 'gunnr-shop', $pattern['categories'] ?? array(), $pattern['name'] );
				continue;
			}
			++$found;
			$this->assertContains( 'gunnr-shop', $pattern['categories'] );
			$this->assertSame( array(), array_intersect( array( 'gunnr', 'gunnr-pages', 'gunnr-story-parts' ), $pattern['categories'] ) );
		}
		$this->assertSame( 11, $found );
	}

	/**
	 * Nobody has bought anything yet, so nothing is a best seller.
	 *
	 * @group shop
	 */
	public function test_best_sellers_need_three_products_that_have_sold() {
		foreach ( array( 5, 9, 0, 0 ) as $index => $sales ) {
			$this->create_product(
				array(
					'name'         => "Thing $index",
					'total_sales'  => $sales,
					'date_created' => time() - $index * HOUR_IN_SECONDS,
				)
			);
		}
		$this->assertSame( array(), $this->list_products( 'sellers' ) );
		$this->assertSame( array( 'Thing 0', 'Thing 1', 'Thing 2', 'Thing 3' ), $this->list_products( 'others' ) );
	}

	/**
	 * The numerals beside them say an order, so it has to be that of the sales.
	 *
	 * @group shop
	 */
	public function test_best_sellers_come_in_the_order_of_their_sales() {
		foreach ( array( 5, 9, 7, 0 ) as $index => $sales ) {
			$this->create_product(
				array(
					'name'        => "Seller $index",
					'total_sales' => $sales,
				)
			);
		}
		$this->assertSame( array( 'Seller 1', 'Seller 2', 'Seller 0' ), $this->list_products( 'sellers' ) );
		$this->assertSame( array(), $this->list_products( 'others' ) );
	}

	/**
	 * A page leads with what the owner has marked, and shows nothing twice.
	 *
	 * @group shop
	 */
	public function test_the_lead_is_the_featured_product_and_does_not_come_again() {
		$this->create_product( array( 'name' => 'Newest' ) );
		$this->create_product(
			array(
				'name'         => 'Marked, gone',
				'featured'     => true,
				'stock_status' => 'outofstock',
			)
		);
		$this->create_product(
			array(
				'name'         => 'Marked',
				'featured'     => true,
				'date_created' => time() - DAY_IN_SECONDS,
			)
		);

		$this->assertSame( array( 'Marked' ), $this->list_products( 'lead', 1 ) );
		$rest = $this->list_products( 'rest' );
		$this->assertContains( 'Newest', $rest );
		$this->assertNotContains( 'Marked', $rest );
	}

	/**
	 * A category counts what is in the ones below it, and its row lists those too.
	 *
	 * @group shop
	 */
	public function test_categories_come_with_the_products_of_the_ones_below() {
		$shirts = $this->create_category( 'Shirts' );
		$season = $this->create_category( 'This season', $shirts );
		$books  = $this->create_category( 'Books' );
		$this->create_category( 'Empty' );
		$this->create_product( array( 'category_ids' => array( $books ) ) );
		$this->create_product( array( 'category_ids' => array( $season ) ) );
		$this->create_product( array( 'category_ids' => array( $season ) ) );

		$rows = gunnr_shop_rows( 5 );
		$this->assertSame( array( 'Shirts', 'Books' ), wp_list_pluck( $rows, 'name' ) );
		$this->assertSame( array( 'product_cat' => array( $shirts, $season ) ), json_decode( $rows[0]['tax'], true ) );

		$html = do_blocks( '<!-- wp:pattern {"slug":"gunnr/shop-category-row"} /-->' );
		$text = preg_replace( '/\s+/', ' ', wp_strip_all_tags( str_replace( '<', ' <', $html ) ) );
		$this->assertStringContainsString( 'Shirts 2 2 products Books 1 1 product', $text );
	}

	/**
	 * A band without a product or a category would be a strip of color.
	 *
	 * @group shop
	 * @testWith ["shop-front"]
	 *           ["shop-five-things"]
	 *           ["shop-product-band"]
	 *           ["shop-product-panel"]
	 *           ["shop-end-of-story"]
	 *           ["shop-category-row"]
	 *           ["shop-sale"]
	 *
	 * @param string $slug Pattern.
	 */
	public function test_an_empty_shop_shows_nothing_empty( $slug ) {
		$html = do_blocks( WP_Block_Patterns_Registry::get_instance()->get_registered( "gunnr/$slug" )['content'] );
		$this->assertStringNotContainsString( 'gunnr-shop-part', $html );
	}

	/**
	 * The number is that of the shop, so nobody has to type it.
	 *
	 * @group shop
	 */
	public function test_a_sale_shows_the_largest_discount() {
		$this->create_product();
		$this->create_product(
			array(
				'regular_price' => 30,
				'sale_price'    => 20,
			)
		);
		$this->create_product(
			array(
				'regular_price' => 30,
				'sale_price'    => 10,
				'stock_status'  => 'outofstock',
			)
		);
		delete_transient( 'wc_products_onsale' );

		$this->assertSame( 33, gunnr_top_discount() );
	}

	/**
	 * Small shops do without the sections that would only repeat their products.
	 *
	 * @group shop
	 */
	public function test_a_section_can_wait_for_a_larger_shop() {
		$group = '<!-- wp:group {"className":"gunnr-over-1"} --><div class="wp-block-group gunnr-over-1">More</div><!-- /wp:group -->';
		$this->create_product();
		$this->assertSame( '', do_blocks( $group ) );
		$this->create_product();
		$this->assertStringContainsString( 'More', do_blocks( $group ) );
	}

	/**
	 * Data for test_a_home_page_has_one_main_heading().
	 *
	 * @return array[]
	 */
	public function data_homes() {
		return array(
			array( 'shop-front' ),
			array( 'shop-table' ),
			array( 'shop-stands' ),
			array( 'shop-five-things' ),
			array( 'shop-newsstand' ),
		);
	}

	/**
	 * The template leaves the title of the page out only when the pattern has a heading in its place.
	 *
	 * @group shop
	 * @dataProvider data_homes
	 *
	 * @param string $slug Pattern.
	 */
	public function test_a_home_page_has_one_main_heading( $slug ) {
		foreach ( array( false, true ) as $has_product ) {
			if ( $has_product ) {
				$this->create_product();
			}
			$registry = WP_Block_Patterns_Registry::get_instance();
			ob_start();
			include $registry->get_registered( "gunnr/$slug" )['filePath'] ?? get_theme_file_path( "patterns/$slug.php" );
			$content = ob_get_clean();
			$page    = self::factory()->post->create_and_get(
				array(
					'post_type'    => 'page',
					'post_content' => wp_slash( $content ),
				)
			);

			$headings = substr_count( do_blocks( $content ), '<h1' );
			$this->assertSame( $headings, (int) gunnr_page_brings_its_title( $page ), $has_product ? 'With a product' : 'In an empty shop' );
			if ( $has_product ) {
				$this->assertSame( 1, $headings );
			}
		}
	}

	/**
	 * A product behind a password is not for everybody, so no pattern leads with it.
	 *
	 * @group shop
	 */
	public function test_a_product_with_a_password_is_never_picked() {
		$open   = $this->create_product( array( 'date_created' => time() - DAY_IN_SECONDS ) );
		$secret = $this->create_product(
			array(
				'name'          => 'Secret',
				'featured'      => true,
				'total_sales'   => 9,
				'post_password' => 'pie',
			)
		);
		$this->assertSame( 'pie', get_post( $secret )->post_password );

		$this->assertSame( array( $open ), gunnr_shop_picks( 5 ) );
		$this->assertSame( array(), gunnr_best_sellers( 5 ) );
		$this->assertSame( $open, gunnr_newest_issue() );
		$this->assertNotContains( 'Secret', $this->list_products( 'all' ) );
		$this->assertNotContains( 'Secret', $this->list_products( 'rest' ) );
	}

	/**
	 * A product can get a password after somebody has chosen it for a pattern.
	 *
	 * @group shop
	 */
	public function test_a_chosen_product_with_a_password_hides_its_band() {
		$id      = $this->create_product();
		$opening = '<!-- wp:group {"className":"gunnr-shop-part gunnr-one-product gunnr-opening"} --><div class="wp-block-group gunnr-shop-part gunnr-one-product gunnr-opening"><!-- wp:woocommerce/single-product {"productId":' . $id . '} --><div class="wp-block-woocommerce-single-product woocommerce"><!-- wp:post-title {"level":1} /--></div><!-- /wp:woocommerce/single-product --></div><!-- /wp:group -->';
		$page    = self::factory()->post->create_and_get(
			array(
				'post_type'    => 'page',
				'post_content' => $opening,
			)
		);
		$this->assertStringContainsString( '<h1', do_blocks( $opening ) );
		$this->assertTrue( gunnr_page_brings_its_title( $page ) );

		wp_update_post(
			array(
				'ID'            => $id,
				'post_password' => 'pie',
			)
		);
		$this->assertSame( '', do_blocks( $opening ) );
		$this->assertFalse( gunnr_page_brings_its_title( $page ) );
	}

	/**
	 * The number stands above a wall of categories that leaves these products out too.
	 *
	 * @group shop
	 */
	public function test_the_total_follows_the_setting_for_products_without_stock() {
		$this->create_product();
		$this->create_product( array( 'stock_status' => 'outofstock' ) );
		$this->assertSame( 2, gunnr_shop_total() );

		update_option( 'woocommerce_hide_out_of_stock_items', 'yes' );
		$this->assertSame( 1, gunnr_shop_total() );
	}

	/**
	 * Somebody else's list of categories stays as WordPress prints it.
	 *
	 * @group shop
	 */
	public function test_only_the_lists_of_the_theme_say_what_they_count() {
		$this->create_product( array( 'category_ids' => array( $this->create_category( 'Hats' ) ) ) );
		$list = '<!-- wp:terms-query {"termQuery":{"perPage":4,"taxonomy":"product_cat","order":"asc","orderBy":"name","include":[],"hideEmpty":true,"showNested":false,"inherit":false}%s} --><div class="wp-block-terms-query"><!-- wp:term-template --><!-- wp:term-count /--><!-- /wp:term-template --></div><!-- /wp:terms-query -->';

		$this->assertStringContainsString( '(1)', do_blocks( sprintf( $list, '' ) ) );
		$this->assertStringContainsString( '1 product', do_blocks( sprintf( $list, ',"className":"gunnr-stands"' ) ) );
		$this->assertStringContainsString( '(1)', do_blocks( sprintf( $list, '' ) ) );
	}

	/**
	 * Plugins for search engines render the content of a page before the page does.
	 *
	 * @group shop
	 */
	public function test_every_rendering_of_a_page_starts_with_all_products() {
		$this->create_product( array( 'name' => 'Whistle' ) );
		$show = function () {
			return $this->list_products( 'rest' );
		};
		$seen = array();
		add_filter(
			'the_content',
			static function ( $content ) use ( &$seen, $show ) {
				$seen[] = $show();
				$seen[] = $show();
				return $content;
			}
		);
		apply_filters( 'the_content', 'Once' );
		apply_filters( 'the_content', 'Twice' );
		$this->assertSame( array( array( 'Whistle' ), array(), array( 'Whistle' ), array() ), $seen );

		$this->assertSame( array( 'Whistle' ), $show() );
		$this->assertSame( array(), $show() );
		$this->go_to( home_url( '/' ) );
		$this->assertSame( array( 'Whistle' ), $show() );
	}

	/**
	 * What the pattern cannot list must not say how large the discount is.
	 *
	 * @group shop
	 */
	public function test_the_discount_counts_what_the_pattern_can_list() {
		$sale = static function ( $price ) {
			return array(
				'regular_price' => 100,
				'sale_price'    => $price,
			);
		};
		$this->create_product( $sale( 80 ) );
		$trashed = $this->create_product( $sale( 10 ) );
		$this->create_product( $sale( 20 ) + array( 'catalog_visibility' => 'hidden' ) );
		$this->create_product( $sale( 30 ) + array( 'status' => 'draft' ) );
		$this->create_product( $sale( 40 ) + array( 'post_password' => 'pie' ) );
		$this->create_product( $sale( 50 ) + array( 'stock_status' => 'outofstock' ) );

		$this->assertSame( 90, gunnr_top_discount() );
		wp_trash_post( $trashed );
		$this->assertSame( 20, gunnr_top_discount() );
	}

	/**
	 * A variation is as visible as the product it belongs to.
	 *
	 * @group shop
	 */
	public function test_the_discount_of_a_variation_follows_its_product() {
		$attribute = new WC_Product_Attribute();
		$attribute->set_name( 'Size' );
		$attribute->set_options( array( 'S' ) );
		$attribute->set_variation( true );
		$product = new WC_Product_Variable();
		$product->set_props(
			array(
				'name'       => 'Shirt',
				'attributes' => array( $attribute ),
			)
		);
		$product->save();
		$variation = new WC_Product_Variation();
		$variation->set_props(
			array(
				'parent_id'     => $product->get_id(),
				'attributes'    => array( 'size' => 'S' ),
				'regular_price' => 100,
				'sale_price'    => 75,
			)
		);
		$variation->save();
		WC_Product_Variable::sync( $product->get_id() );
		$this->assertSame( 25, gunnr_top_discount() );

		$product = wc_get_product( $product->get_id() );
		$product->set_catalog_visibility( 'hidden' );
		$product->save();
		$this->assertSame( 0, gunnr_top_discount() );
	}

	/**
	 * A busy shop would look for it again all day otherwise.
	 *
	 * @group shop
	 */
	public function test_the_discount_is_kept_until_a_price_changes() {
		$asked = 0;
		add_filter(
			'query',
			static function ( $query ) use ( &$asked ) {
				$asked += (int) str_contains( $query, 'SELECT MAX( 100' );
				return $query;
			}
		);
		$id = $this->create_product(
			array(
				'regular_price'  => 100,
				'sale_price'     => 80,
				'manage_stock'   => true,
				'stock_quantity' => 9,
			)
		);
		$this->assertSame( 20, gunnr_top_discount() );
		$this->assertSame( 1, $asked );

		wc_update_product_stock( $id, 1, 'decrease' );
		$this->assertSame( 20, gunnr_top_discount() );
		$this->assertSame( 1, $asked );

		$product = wc_get_product( $id );
		$product->set_sale_price( 60 );
		$product->save();
		$this->assertSame( 40, gunnr_top_discount() );
	}

	/**
	 * Somebody can look at the shop while WooCommerce still writes the change.
	 *
	 * @testWith ["save_post_product"]
	 *           ["woocommerce_product_set_stock_status"]
	 *           ["woocommerce_variation_set_stock_status"]
	 *
	 * @group shop
	 *
	 * @param string $change Action after the change.
	 */
	public function test_the_discount_is_dropped_again_at_the_end_of_the_request( $change ) {
		remove_action( 'shutdown', 'gunnr_forget_top_discount' );
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound -- the actions of WordPress and WooCommerce above.
		do_action( $change, 1, get_post( self::factory()->post->create() ), true );
		$this->assertNotFalse( has_action( 'shutdown', 'gunnr_forget_top_discount' ) );
	}

	/**
	 * The table has a column for the stock, which WooCommerce leaves empty when nobody counts.
	 *
	 * @group shop
	 */
	public function test_the_table_says_that_a_product_is_in_stock() {
		$print = function ( $props, $css_class ) {
			$block = parse_blocks( '<!-- wp:woocommerce/product-stock-indicator {"className":"' . $css_class . '"} /-->' )[0];
			$id    = $this->create_product( $props );
			// The block reads the global product, which a list sets.
			$GLOBALS['product'] = wc_get_product( $id );
			$html               = ( new WP_Block( $block, array( 'postId' => $id ) ) )->render();
			unset( $GLOBALS['product'] );
			return wp_strip_all_tags( $html );
		};

		$this->assertSame( 'In stock', trim( $print( array(), 'gunnr-says-in-stock' ) ) );
		$this->assertSame( '', trim( $print( array(), 'other' ) ) );
		$this->assertStringContainsString( 'Out of stock', $print( array( 'stock_status' => 'outofstock' ), 'gunnr-says-in-stock' ) );
	}

	/**
	 * Without the plugin the opening is hidden with its heading, so the title of the page has to show.
	 *
	 * @testWith ["<h1>Things in the shop</h1>"]
	 *           ["<!-- wp:post-title {\"level\":1} /-->"]
	 *
	 * @param string $heading Markup of the heading.
	 */
	public function test_a_shop_home_page_keeps_its_title_without_woocommerce( $heading ) {
		if ( class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs a site without WooCommerce.' );
		}
		$page = self::factory()->post->create_and_get(
			array(
				'post_type'    => 'page',
				'post_content' => '<!-- wp:group {"className":"gunnr-shop-part gunnr-opening"} --><div class="wp-block-group gunnr-shop-part gunnr-opening">' . $heading . '</div><!-- /wp:group -->',
			)
		);
		$this->assertFalse( gunnr_page_brings_its_title( $page ) );
	}
}
