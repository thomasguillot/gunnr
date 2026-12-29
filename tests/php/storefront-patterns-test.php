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
	 * Read a shop pattern, which is not registered without WooCommerce.
	 *
	 * @param string $slug Name of its file.
	 * @return string Markup.
	 */
	private function read_pattern( $slug ) {
		if ( class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs a site without WooCommerce.' );
		}
		ob_start();
		require get_theme_file_path( "patterns/$slug.php" );

		return ob_get_clean();
	}

	/**
	 * Print markup on a page called The page, without the white space between blocks.
	 *
	 * @param string $content Markup.
	 * @return string
	 */
	private function print_page( $content ) {
		$id = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_title'   => 'The page',
				'post_excerpt' => 'About the page.',
				'post_content' => $content,
			)
		);
		$this->go_to( get_permalink( $id ) );
		the_post();

		return trim( preg_replace( '/>\s+</', '><', do_blocks( $content ) ) );
	}

	/**
	 * The names of the patterns that hold the texts of the theme.
	 *
	 * @return string[][]
	 */
	public function shop_patterns() {
		$files = glob( dirname( __DIR__, 2 ) . '/patterns/shop-*.php' );

		return array_map(
			static function ( $file ) {
				return array( basename( $file, '.php' ) );
			},
			$files
		);
	}

	/**
	 * Without the plugin, WordPress would print what is left of the blocks.
	 *
	 * @dataProvider shop_patterns
	 *
	 * @param string $slug Name of the file of a pattern.
	 */
	public function test_a_site_without_woocommerce_shows_nothing_of_a_shop_pattern( $slug ) {
		$content = $this->read_pattern( $slug );
		$this->assertFalse( WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( 'gunnr-shop' ) );
		$this->assertStringContainsString( 'gunnr-shop-part', $content );
		$this->assertSame( '', $this->print_page( $content ) );
		$this->assertSame( '', $this->print_page( '<!-- wp:group {"className":"is-style-section-ink"} --><div class="wp-block-group is-style-section-ink">' . $content . '</div><!-- /wp:group -->' ), 'It leaves no empty box around it.' );
	}

	/**
	 * What somebody typed and picked, beside what the shop shows.
	 */
	const OWN = '<!-- wp:heading --><h2 class="wp-block-heading">My heading</h2><!-- /wp:heading --><!-- wp:paragraph --><p>My words.</p><!-- /wp:paragraph --><!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>My point</li><!-- /wp:list-item --></ul><!-- /wp:list --><!-- wp:image --><figure class="wp-block-image"><img src="mine.jpg" alt=""/></figure><!-- /wp:image --><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/mine/">My button</a></div><!-- /wp:button --></div><!-- /wp:buttons -->';

	/**
	 * Expect everything in OWN, once.
	 *
	 * @param string $html    Markup of a page.
	 * @param string $message Where it is.
	 */
	private function assert_shows_own( $html, $message ) {
		foreach ( array( 'My heading', 'My words.', 'My point', 'mine.jpg', 'My button' ) as $own ) {
			$this->assertSame( 1, substr_count( $html, $own ), "$message: $own" );
		}
		$this->assertStringNotContainsString( 'The page', $html, $message );
		$this->assertStringNotContainsString( 'About the page', $html, $message );
		$this->assertDoesNotMatchRegularExpression( '#<(div|p|h\d|figure|ul)\b[^>]*></\1>#', $html, $message );
	}

	/**
	 * Words and pictures of the site owner stay in a section of the theme.
	 *
	 * @dataProvider shop_patterns
	 *
	 * @param string $slug Name of the file of a pattern.
	 */
	public function test_own_blocks_in_a_shop_pattern_stay_without_woocommerce( $slug ) {
		$content = $this->read_pattern( $slug );
		// Before the end of each section, of each product and of each template of a list.
		foreach ( array( '#</div>\s*<!-- /wp:group -->\s*(?:<!-- wp:pattern [^>]*-->\s*)?$#', '#</div>\s*<!-- /wp:woocommerce/single-product -->#', '#<!-- /wp:woocommerce/product-template -->#' ) as $end ) {
			if ( ! preg_match( $end, $content, $found, PREG_OFFSET_CAPTURE ) ) {
				continue;
			}
			$html = $this->print_page( substr_replace( $content, self::OWN, $found[0][1], 0 ) );
			$this->assert_shows_own( $html, $slug );
			// Its texts stay with them: one too many is a smaller mistake than one of the owner that is gone.
			$this->assertStringNotContainsString( 'post-title', $html );
		}
	}

	/**
	 * Without its product, a band has no space at the edges, and the lead leaves its color behind.
	 */
	public function test_own_words_have_space_and_color_without_woocommerce() {
		$band = str_replace( '<!-- /wp:woocommerce/single-product -->', self::OWN . '<!-- /wp:woocommerce/single-product -->', $this->read_pattern( 'shop-product-band' ) );
		$html = $this->print_page( $band );
		$this->assertStringContainsString( 'has-global-padding', $html );
		$this->assertStringContainsString( 'style="margin-top:0;margin-bottom:0;padding-block:var(--wp--preset--spacing--60)"', $html );

		$lead = str_replace( 'Best sellers', 'What we like', $this->read_pattern( 'shop-front' ) );
		$html = $this->print_page( $lead );
		$this->assertStringContainsString( 'What we like', $html );
		$this->assertStringNotContainsString( 'gunnr-lead-band', $html );
	}

	/**
	 * Lists of products that somebody has added without a pattern.
	 *
	 * @return string[][]
	 */
	public function lists_without_a_pattern() {
		$product = '<!-- wp:woocommerce/product-image /--><!-- wp:post-title {"isLink":true,"__woocommerceNamespace":"woocommerce/product-title"} /--><!-- wp:post-excerpt {"__woocommerceNamespace":"woocommerce/product-summary"} /--><!-- wp:woocommerce/product-price /--><!-- wp:woocommerce/product-button /-->';

		return array(
			'one product'                   => array( '<!-- wp:woocommerce/single-product {"productId":7} --><div class="wp-block-woocommerce-single-product"><!-- wp:columns --><div class="wp-block-columns"><!-- wp:column --><div class="wp-block-column">' . $product . '</div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column">%s</div><!-- /wp:column --></div><!-- /wp:columns --></div><!-- /wp:woocommerce/single-product -->' ),
			'a collection'                  => array( '<!-- wp:woocommerce/product-collection {"queryId":1} --><div class="wp-block-woocommerce-product-collection">%s<!-- wp:woocommerce/product-template -->' . $product . '<!-- /wp:woocommerce/product-template --><!-- wp:query-pagination --><!-- wp:query-pagination-numbers /--><!-- /wp:query-pagination --><!-- wp:woocommerce/product-collection-no-results --><!-- wp:group --><div class="wp-block-group"><!-- wp:paragraph --><p><strong>No results found</strong></p><!-- /wp:paragraph --><!-- wp:paragraph --><p>You can try <a href="#" class="wc-link-clear-any-filters">clearing any filters</a> or head to our <a href="#" class="wc-link-stores-home">store\'s home</a></p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- /wp:woocommerce/product-collection-no-results --></div><!-- /wp:woocommerce/product-collection -->' ),
			'each product'                  => array( '<!-- wp:woocommerce/product-collection {"queryId":1} --><div class="wp-block-woocommerce-product-collection"><!-- wp:woocommerce/product-template -->' . $product . '%s<!-- /wp:woocommerce/product-template --></div><!-- /wp:woocommerce/product-collection -->' ),
			'a collection in a colored box' => array( '<!-- wp:group {"className":"is-style-section-ink"} --><div class="wp-block-group is-style-section-ink"><!-- wp:woocommerce/product-collection {"queryId":1} --><div class="wp-block-woocommerce-product-collection"><!-- wp:woocommerce/product-template -->' . $product . '<!-- /wp:woocommerce/product-template --></div><!-- /wp:woocommerce/product-collection -->%s</div><!-- /wp:group -->' ),
			'categories'                    => array( '<!-- wp:terms-query {"termQuery":{"taxonomy":"product_cat"}} --><div class="wp-block-terms-query">%s<!-- wp:term-template --><!-- wp:term-name /--><!-- /wp:term-template --></div><!-- /wp:terms-query -->' ),
		);
	}

	/**
	 * The same outside the sections of the theme, where the page would take the place of the product.
	 *
	 * @dataProvider lists_without_a_pattern
	 *
	 * @param string $content Markup, with a place for more.
	 */
	public function test_own_blocks_beside_a_product_stay_without_woocommerce( $content ) {
		if ( class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs a site without WooCommerce.' );
		}
		$this->assertSame( '', $this->print_page( sprintf( $content, '' ) ) );
		$html = $this->print_page( sprintf( $content, self::OWN ) );
		$this->assert_shows_own( $html, 'A list' );
		$this->assertStringNotContainsString( 'No results', $html );
	}

	/**
	 * A section stays with all of its texts once the site owner has rewritten one.
	 *
	 * @testWith ["shop-end-of-story", {"From the shop": "Wear it to the match"}, "Wear it to the match Everything in the shop"]
	 *           ["shop-table", {">The table<": ">What people wear<"}, "What people wear The more a thing sells, the higher it stands. A new shop starts level."]
	 *           ["shop-shipping", {"$00": "$6", "[amount]": "$80"}, "Shipping and returns $6 to ship, and nothing from $80 00 working days before it leaves us 00 days to change your mind"]
	 *           ["shop-newsstand", {"$60": "$72"}, "Subscribe Digital [Every story] on the site, and [every issue] as a file. $5 a month Sign up Print and digital [Four] issues a year through your door, and all of the above. $72 a year Sign up Everything we print All of the above, and [our book of the year before the shop has it]. $90 a year Sign up"]
	 *           ["shop-newsstand", {"Letters, one of them angry": "Letters about the ferry"}, "12 The first story, and why it comes first 34 The one that people will talk about 58 What something costs, and who pays for it 72 Letters about the ferry Subscribe"]
	 *
	 * @param string   $slug     Name of the file of a pattern.
	 * @param string[] $changes  What somebody has typed in place of what.
	 * @param string   $expected All that shows.
	 */
	public function test_rewritten_texts_stay_without_woocommerce( $slug, $changes, $expected ) {
		$html = $this->print_page( strtr( $this->read_pattern( $slug ), $changes ) );
		$this->assertSame( $expected, trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( str_replace( '<', ' <', $html ) ) ) ) );
	}

	/**
	 * The names of the categories are in the pattern as text, with a link that leads nowhere now.
	 */
	public function test_the_heading_of_a_category_goes_without_woocommerce() {
		if ( class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs a site without WooCommerce.' );
		}
		global $wpdb;
		$term = self::factory()->category->create( array( 'name' => 'Hats & Caps' ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- WordPress changes no taxonomy of a term.
		$wpdb->update( $wpdb->term_taxonomy, array( 'taxonomy' => 'product_cat' ), array( 'term_id' => $term ) );
		clean_term_cache( $term );
		$section = '<!-- wp:group {"className":"gunnr-shop-part"} --><div class="wp-block-group gunnr-shop-part"><!-- wp:heading --><h2 class="wp-block-heading">%s</h2><!-- /wp:heading --><!-- wp:paragraph --><p><a href="/product-category/hats/">All in Hats &amp; Caps</a></p><!-- /wp:paragraph --></div><!-- /wp:group -->';

		$this->assertSame( '', $this->print_page( sprintf( $section, 'Hats &amp; Caps' ) ) );
		$html = $this->print_page( sprintf( $section, 'Hats for the rain' ) );
		$this->assertStringContainsString( 'Hats for the rain', $html );
	}

	/**
	 * Outside the sections of the theme, nothing that somebody may have typed goes.
	 *
	 * @testWith ["<!-- wp:heading --><h2>New arrivals</h2><!-- /wp:heading -->", "New arrivals"]
	 *           ["<!-- wp:heading --><h2>Best sellers</h2><!-- /wp:heading -->", "Best sellers"]
	 *           ["<!-- wp:woocommerce/product-image --><!-- wp:paragraph --><p>Best sellers</p><!-- /wp:paragraph --><!-- wp:woocommerce/product-sale-badge /--><!-- /wp:woocommerce/product-image -->", "Best sellers"]
	 *           ["<!-- wp:woocommerce/product-meta --><div class=\"wp-block-woocommerce-product-meta\"><!-- wp:woocommerce/product-sku /--><!-- wp:post-terms {\"term\":\"product_cat\",\"prefix\":\"Category: \"} /--></div><!-- /wp:woocommerce/product-meta -->", ""]
	 *           ["<!-- wp:woocommerce/product-collection-no-results --><!-- wp:paragraph --><p>Back in spring.</p><!-- /wp:paragraph --><!-- /wp:woocommerce/product-collection-no-results -->", "Back in spring."]
	 *           ["<!-- wp:paragraph {\"metadata\":{\"bindings\":{\"content\":{\"source\":\"woocommerce/product-title\"}}}} --><p>Saved</p><!-- /wp:paragraph -->", ""]
	 *           ["<!-- wp:cover {\"useFeaturedImage\":true} --><div class=\"wp-block-cover\"><span aria-hidden=\"true\" class=\"wp-block-cover__background\"></span><div class=\"wp-block-cover__inner-container\"><!-- wp:post-title /--></div></div><!-- /wp:cover -->", ""]
	 *           ["<!-- wp:query {\"query\":{\"postType\":\"post\",\"perPage\":1}} --><div class=\"wp-block-query\"><!-- wp:post-template --><!-- wp:post-title /--><!-- /wp:post-template --></div><!-- /wp:query -->", "A story"]
	 *
	 * @param string $content  Markup in a list of products.
	 * @param string $expected All that shows.
	 */
	public function test_only_the_product_goes_from_a_list_without_woocommerce( $content, $expected ) {
		if ( class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs a site without WooCommerce.' );
		}
		self::factory()->post->create( array( 'post_title' => 'A story' ) );
		$html = $this->print_page( '<!-- wp:woocommerce/product-collection {"queryId":1} --><div class="wp-block-woocommerce-product-collection"><!-- wp:woocommerce/product-template --><!-- wp:post-title /-->' . $content . '<!-- /wp:woocommerce/product-template --></div><!-- /wp:woocommerce/product-collection -->' );
		$this->assertSame( $expected, trim( wp_strip_all_tags( $html ) ) );
	}

	/**
	 * What somebody sets for a block is in its attributes, and not in its markup.
	 *
	 * @testWith ["<!-- wp:group {\"style\":{\"background\":{\"backgroundImage\":{\"url\":\"https://example.com/mine.jpg\"}},\"dimensions\":{\"minHeight\":\"300px\"}}} --><div class=\"wp-block-group\" style=\"min-height:300px\"></div><!-- /wp:group -->", "mine.jpg"]
	 *           ["<!-- wp:embed {\"url\":\"https://example.com/film\"} --><figure class=\"wp-block-embed\"><div class=\"wp-block-embed__wrapper\">\nhttps://example.com/film\n</div></figure><!-- /wp:embed -->", "example.com/film"]
	 *           ["<!-- wp:social-links --><ul class=\"wp-block-social-links\"><!-- wp:social-link {\"url\":\"https://example.com/me\",\"service\":\"chain\"} /--></ul><!-- /wp:social-links -->", "example.com/me"]
	 *           ["<!-- wp:search {\"label\":\"Find a story\"} /-->", "Find a story"]
	 *           ["<!-- wp:search {\"label\":\"Find a scarf\",\"query\":{\"post_type\":\"product\"}} /-->", "Find a scarf"]
	 *           ["<!-- wp:avatar {\"userId\":1} /-->", "wp-block-avatar"]
	 *
	 * @param string $content  Markup of the block.
	 * @param string $expected A part of what it prints.
	 */
	public function test_what_somebody_has_set_stays_without_woocommerce( $content, $expected ) {
		$band = str_replace( '<!-- /wp:woocommerce/single-product -->', '%s<!-- /wp:woocommerce/single-product -->', $this->read_pattern( 'shop-product-band' ) );
		foreach ( array(
			'a section' => $band,
			'a list'    => '<!-- wp:woocommerce/single-product {"productId":7} --><div class="wp-block-woocommerce-single-product">%s</div><!-- /wp:woocommerce/single-product -->',
		) as $place => $markup ) {
			$this->assertSame( '', $this->print_page( str_replace( '%s', '', $markup ) ), $place );
			$this->assertStringContainsString( $expected, $this->print_page( str_replace( '%s', $content, $markup ) ), $place );
		}
	}

	/**
	 * WordPress prints a synced pattern only when it is published and has no password.
	 *
	 * @testWith ["draft", ""]
	 *           ["private", ""]
	 *           ["trash", ""]
	 *           ["publish", "secret"]
	 *
	 * @param string $status   Status of the pattern.
	 * @param string $password Its password.
	 */
	public function test_a_pattern_that_is_not_public_leaves_nothing_without_woocommerce( $status, $password ) {
		$id      = self::factory()->post->create(
			array(
				'post_type'     => 'wp_block',
				'post_status'   => $status,
				'post_password' => $password,
				'post_content'  => '<!-- wp:paragraph --><p>Not yet</p><!-- /wp:paragraph -->',
			)
		);
		$pattern = '<!-- wp:block {"ref":' . $id . '} /-->';
		foreach ( array( '<!-- /wp:woocommerce/single-product -->', '#</div>\s*<!-- /wp:group -->\s*$#' ) as $end ) {
			$content = $this->read_pattern( 'shop-product-band' );
			$changed = '#' === $end[0] ? preg_replace( $end, $pattern . '$0', $content ) : str_replace( $end, $pattern . $end, $content );
			$this->assertNotSame( $content, $changed );
			$this->assertSame( '', $this->print_page( $changed ) );
		}
	}

	/**
	 * A pattern in a list keeps what is typed in it, also in place of one of its texts.
	 */
	public function test_patterns_in_a_list_keep_their_words_without_woocommerce() {
		if ( class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs a site without WooCommerce.' );
		}
		$list  = '<!-- wp:woocommerce/single-product {"productId":7} --><div class="wp-block-woocommerce-single-product">%s</div><!-- /wp:woocommerce/single-product -->';
		$make  = static function ( $content ) {
			return self::factory()->post->create(
				array(
					'post_type'    => 'wp_block',
					'post_content' => $content,
				)
			);
		};
		$typed = '<!-- wp:group --><div class="wp-block-group"><!-- wp:post-title /--><!-- wp:paragraph {"metadata":{"name":"Words","bindings":{"__default":{"source":"core/pattern-overrides"}}}} --><p>Best sellers</p><!-- /wp:paragraph --></div><!-- /wp:group -->';
		$id    = $make( $typed );
		$this->assertSame( 'Best sellers', wp_strip_all_tags( $this->print_page( sprintf( $list, '<!-- wp:block {"ref":' . $id . '} /-->' ) ) ) );
		$this->assertSame( 'My words', wp_strip_all_tags( $this->print_page( sprintf( $list, '<!-- wp:block {"ref":' . $id . ',"content":{"Words":{"content":"My words"}}} /-->' ) ) ) );

		$this->assertSame( '', $this->print_page( sprintf( $list, '<!-- wp:block {"ref":' . $make( '<!-- wp:post-title /-->' ) . '} /-->' ) ) );

		$loop = $make( '' );
		wp_update_post(
			array(
				'ID'           => $loop,
				'post_content' => '<!-- wp:paragraph --><p>Once</p><!-- /wp:paragraph --><!-- wp:group --><div class="wp-block-group"><!-- wp:block {"ref":' . $loop . '} /--></div><!-- /wp:group -->',
			)
		);
		$this->assertStringStartsWith( 'Once', wp_strip_all_tags( $this->print_page( sprintf( $list, '<!-- wp:block {"ref":' . $loop . '} /-->' ) ) ) );

		register_block_pattern(
			'test/words',
			array(
				'title'   => 'Words',
				'content' => '<!-- wp:post-title /--><!-- wp:paragraph --><p>From a pattern</p><!-- /wp:paragraph -->',
			)
		);
		$html = $this->print_page( sprintf( $list, '<!-- wp:pattern {"slug":"test/words"} /-->' ) );
		unregister_block_pattern( 'test/words' );
		$this->assertSame( 'From a pattern', wp_strip_all_tags( $html ) );
	}

	/**
	 * The saved text of a block with overrides says nothing about what it shows.
	 */
	public function test_a_section_with_overrides_stays_without_woocommerce() {
		$content = str_replace( '<!-- wp:heading {"className":"is-style-section"} -->', '<!-- wp:heading {"className":"is-style-section","metadata":{"name":"Words","bindings":{"__default":{"source":"core/pattern-overrides"}}}} -->', $this->read_pattern( 'shop-end-of-story' ) );
		$this->assertStringContainsString( 'From the shop', $this->print_page( $content ) );
	}

	/**
	 * A page shows its title, and the front page the name of the site, as main heading.
	 */
	public function test_a_kept_heading_is_never_the_second_main_one() {
		$opening = str_replace( '>The table<', '>What people wear<', $this->read_pattern( 'shop-table' ) );
		$this->assertStringContainsString( '<h1', $this->print_page( $opening ) );
		$html = $this->print_page( '<!-- wp:paragraph --><p>First.</p><!-- /wp:paragraph -->' . $opening );
		$this->assertStringNotContainsString( '<h1', $html );
		$this->assertMatchesRegularExpression( '#<h2[^>]*>What people wear</h2>#', $html );

		$id = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => $opening,
			)
		);
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $id );
		$this->go_to( home_url( '/' ) );
		$this->assertTrue( is_front_page() );
		$this->assertStringNotContainsString( '<h1', do_blocks( $opening ) );
	}

	/**
	 * Lists of stories and pages without a shop print as they are.
	 */
	public function test_a_page_without_a_shop_stays_as_it_is() {
		$list = parse_blocks( '<!-- wp:group --><div class="wp-block-group"><!-- wp:heading --><h2>Best sellers</h2><!-- /wp:heading --><!-- wp:query {"query":{"postType":"post"}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title /--><!-- /wp:post-template --></div><!-- /wp:query --></div><!-- /wp:group -->' )[0];
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- A filter of WordPress.
		$this->assertSame( $list, apply_filters( 'render_block_data', $list, $list, null ) );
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
	 * Without the plugin the opening is hidden with its heading, so the title of the page has to
	 * show. With a heading of the site owner, the page would have two.
	 *
	 * @testWith ["<!-- wp:heading {\"level\":1} --><h1>Things in the shop</h1><!-- /wp:heading -->", false]
	 *           ["<!-- wp:post-title {\"level\":1} /-->", false]
	 *           ["<!-- wp:heading {\"level\":1} --><h1>What we sell</h1><!-- /wp:heading -->", true]
	 *
	 * @param string $heading  Markup of the heading.
	 * @param bool   $is_title Whether it stays, as the title of the page.
	 */
	public function test_a_shop_home_page_has_one_title_without_woocommerce( $heading, $is_title ) {
		if ( class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs a site without WooCommerce.' );
		}
		$page = self::factory()->post->create_and_get(
			array(
				'post_type'    => 'page',
				'post_content' => '<!-- wp:group {"className":"gunnr-shop-part gunnr-opening"} --><div class="wp-block-group gunnr-shop-part gunnr-opening">' . $heading . '</div><!-- /wp:group -->',
			)
		);
		$this->assertSame( $is_title, gunnr_page_brings_its_title( $page ) );
	}
}
