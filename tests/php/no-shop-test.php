<?php
/**
 * Tests what is left of a store in saved pages when WooCommerce is off.
 *
 * @package Gunnr
 */

/**
 * Tests without a store.
 *
 * @group no-shop
 */
class Gunnr_No_Shop_Test extends WP_UnitTestCase {

	/**
	 * Leave the tests out on a site with a store.
	 */
	public function set_up() {
		parent::set_up();
		if ( class_exists( 'WooCommerce' ) ) {
			$this->markTestSkipped( 'Needs a site without WooCommerce.' );
		}
	}

	/**
	 * Read the markup that a pattern had when it was inserted.
	 *
	 * @param string $slug Slug of the pattern, without the name of the theme.
	 * @return string
	 */
	private function saved_pattern( $slug ) {
		ob_start();
		include get_theme_file_path( "patterns/$slug.php" );
		return ob_get_clean();
	}

	/**
	 * Show a page the way a visitor sees its content.
	 *
	 * @param string $content  Content.
	 * @param string $template Template of the page.
	 * @param bool   $is_front Whether it is the front page.
	 * @return string
	 */
	private function shown( $content, $template = '', $is_front = false ) {
		$page = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_title'   => 'Our page',
				'post_content' => wp_slash( $content ),
			)
		);
		update_post_meta( $page, '_wp_page_template', $template );
		if ( $is_front ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page );
		}
		$this->go_to( $is_front ? home_url( '/' ) : get_permalink( $page ) );
		the_post();

		return trim( do_blocks( get_the_content() ) );
	}

	/**
	 * Data for test_a_saved_shop_pattern_shows_nothing().
	 *
	 * @return array[]
	 */
	public function data_shop_patterns() {
		$slugs = array();
		foreach ( glob( dirname( __DIR__, 2 ) . '/patterns/shop-*.php' ) as $file ) {
			$slugs[ basename( $file, '.php' ) ] = array( basename( $file, '.php' ) );
		}

		return $slugs;
	}

	/**
	 * WordPress prints the title of the page in the place of the product. This also
	 * finds a text of a pattern that is missing in gunnr_shop_words().
	 *
	 * @dataProvider data_shop_patterns
	 *
	 * @param string $slug Slug of the pattern, without the name of the theme.
	 */
	public function test_a_saved_shop_pattern_shows_nothing( $slug ) {
		$this->assertSame( '', $this->shown( $this->saved_pattern( $slug ) ) );
	}

	/**
	 * These pages show their title nowhere else, and a page needs a main heading. The front
	 * page has the name of the site.
	 *
	 * @testWith ["shop-front"]
	 *           ["shop-five-things"]
	 *           ["shop-newsstand"]
	 *           ["shop-table"]
	 *           ["shop-stands"]
	 *
	 * @param string $slug Slug of the pattern, without the name of the theme.
	 */
	public function test_a_page_without_its_product_keeps_a_main_heading( $slug ) {
		$html = $this->shown( $this->saved_pattern( $slug ), 'page-no-title' );
		$this->assertSame( 1, substr_count( $html, '<h1' ) );
		$this->assertSame( 'Our page', trim( wp_strip_all_tags( $html ) ) );
		$this->assertStringNotContainsString( '<a ', $html );

		$this->assertSame( '', $this->shown( $this->saved_pattern( $slug ), '', true ) );
	}

	/**
	 * Data for test_words_of_the_owner_stay().
	 *
	 * @return array[]
	 */
	public function data_changes() {
		$own = '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->';

		return array(
			'their own terms'        => array( 'shop-shipping', '#\$00#', 'Owner', array( 'Shipping and returns', 'to ship', 'days to change' ), array() ),
			'their own price'        => array( 'shop-newsstand', '#\$60#', 'Owner', array( 'Subscribe', 'Print and digital', 'a year', 'Sign up' ), array( 'Our page', 'The first story' ) ),
			'their own contents'     => array( 'shop-newsstand', '#Letters, one of them angry#', 'Owner', array( '12', 'The first story' ), array( 'Our page', 'Sign up' ) ),
			'another heading'        => array( 'shop-end-of-story', '#From the shop#', 'Owner', array(), array( 'Everything in the shop', 'Our page' ) ),
			'another main heading'   => array( 'shop-table', '#The table(?=<)#', 'Owner', array( 'A new shop starts level.' ), array( 'Our page', 'Rank' ) ),
			'a text beside a list'   => array( 'shop-front', '#(?=<!-- wp:heading \{"className":"is-style-poster"\})#', $own, array( 'New in the shop', 'What came in last.' ), array( 'See everything', 'Best sellers' ) ),
			'their own sale'         => array( 'shop-sale', '#On sale now#', 'Owner', array( 'Up to' ), array( 'Go to the shop' ) ),
			'another button'         => array( 'shop-sale', '#Go to the shop#', 'Owner', array( 'On sale now' ), array( 'Our page' ) ),
			'a search of their own'  => array( 'shop-stands', '#Search products#', 'Owner', array( 'Things in the shop' ), array( 'Our page', 'Just in' ) ),
			'a text beside a count'  => array( 'shop-category-row', '#(?=<!-- wp:terms-query)#', $own, array(), array( 'Our page' ) ),
			'a text in a product'    => array( 'shop-product-panel', '#(?=</div>\s*<!-- /wp:woocommerce/single-product -->)#', $own, array(), array( 'Our page' ) ),
			'text outside a block'   => array( 'shop-shipping', '#</div>\s*<!-- /wp:group -->\s*$#', '<p>Owner</p>$0', array( 'Shipping and returns' ), array() ),
			'a picture as a heading' => array( 'shop-end-of-story', '#From the shop#', '<img src="oak.jpg" alt="Owner"/>', array(), array( 'Our page' ) ),
		);
	}

	/**
	 * Only what the theme says about the shop goes with the shop.
	 *
	 * @dataProvider data_changes
	 *
	 * @param string   $slug   Slug of the pattern, without the name of the theme.
	 * @param string   $place  What the owner replaced.
	 * @param string   $change What is there now.
	 * @param string[] $stays  Words of the theme that stay.
	 * @param string[] $goes   Words that do not show.
	 */
	public function test_words_of_the_owner_stay( $slug, $place, $change, $stays, $goes ) {
		$saved = preg_replace( $place, $change, $this->saved_pattern( $slug ), 1, $count );
		$this->assertSame( 1, $count );

		$html = $this->shown( $saved );
		foreach ( array( 'Owner', ...$stays ) as $words ) {
			$this->assertStringContainsString( $words, $html );
		}
		foreach ( $goes as $words ) {
			$this->assertStringNotContainsString( $words, $html );
		}
	}

	/**
	 * Products that the owner put in themselves show the title of the page too.
	 */
	public function test_products_in_other_blocks_go_alone() {
		preg_match( '#<!-- wp:woocommerce/product-collection.*<!-- /wp:woocommerce/product-collection -->#s', $this->saved_pattern( 'shop-end-of-story' ), $list );
		$group  = '<!-- wp:group --><div class="wp-block-group"><!-- wp:heading --><h2 class="wp-block-heading">New arrivals</h2><!-- /wp:heading -->' . $list[0] . '</div><!-- /wp:group -->';
		$synced = self::factory()->post->create(
			array(
				'post_type'    => 'wp_block',
				'post_content' => wp_slash( $group ),
			)
		);

		foreach ( array( $group, '<!-- wp:block {"ref":' . $synced . '} /-->' ) as $saved ) {
			$this->assertSame( 'New arrivals', trim( wp_strip_all_tags( $this->shown( $saved ) ) ) );
		}
		$this->assertSame( '', $this->shown( $list[0] ) );
	}

	/**
	 * Put blocks into a list of products or a product.
	 *
	 * @param string $name  Name of the block, without woocommerce/.
	 * @param string $inner Blocks.
	 * @return string
	 */
	private function shop_block( $name, $inner ) {
		if ( 'product-collection' === $name ) {
			$inner = "<!-- wp:woocommerce/product-template -->\n$inner\n<!-- /wp:woocommerce/product-template -->";
		}

		return "<!-- wp:woocommerce/$name --><div class=\"wp-block-woocommerce-$name\">$inner</div><!-- /wp:woocommerce/$name -->";
	}

	/**
	 * Data for tests of what somebody typed in a list.
	 *
	 * @return array[]
	 */
	public function data_typed_blocks() {
		$typed = array(
			'a paragraph'            => array( '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->', 'Owner</p>' ),
			'a heading'              => array( '<!-- wp:heading --><h2 class="wp-block-heading">Owner</h2><!-- /wp:heading -->', 'Owner</h2>' ),
			'a list'                 => array( '<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li>Owner</li><!-- /wp:list-item --></ul><!-- /wp:list -->', '<li>Owner</li>' ),
			'a picture'              => array( '<!-- wp:image --><figure class="wp-block-image"><img src="oak.jpg" alt="Oak"/></figure><!-- /wp:image -->', 'oak.jpg' ),
			'a button'               => array( '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/visit/">Owner</a></div><!-- /wp:button --></div><!-- /wp:buttons -->', 'href="/visit/"' ),
			'a picture in a text'    => array( '<!-- wp:paragraph --><p><img class="wp-image-7" src="oak.jpg" alt=""/></p><!-- /wp:paragraph -->', 'oak.jpg' ),
			'a picture in a heading' => array( '<!-- wp:heading --><h2 class="wp-block-heading"><img src="oak.jpg" alt="Oak"/></h2><!-- /wp:heading -->', 'oak.jpg' ),
			'a picture in a button'  => array( '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/visit/"><img src="oak.jpg" alt="Oak"/></a></div><!-- /wp:button --></div><!-- /wp:buttons -->', 'oak.jpg' ),
			'a quote'                => array( '<!-- wp:quote --><blockquote class="wp-block-quote"><!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph --></blockquote><!-- /wp:quote -->', 'Owner</p>' ),
		);
		$cases = array();
		foreach ( array( 'single-product', 'product-collection' ) as $block ) {
			foreach ( $typed as $name => $case ) {
				$cases[ "$name in $block" ] = array( $block, ...$case );
			}
		}

		return $cases;
	}

	/**
	 * What the site owner typed beside a product is theirs, on any page.
	 *
	 * @dataProvider data_typed_blocks
	 *
	 * @param string $name  Name of the block, without woocommerce/.
	 * @param string $typed Block of the owner.
	 * @param string $stays Markup that has to show.
	 */
	public function test_what_somebody_typed_in_a_list_stays( $name, $typed, $stays ) {
		$product = '<!-- wp:post-title {"level":3,"isLink":true} /--><!-- wp:post-excerpt /--><!-- wp:post-featured-image /--><!-- wp:post-terms {"term":"category"} /--><!-- wp:post-date /--><!-- wp:woocommerce/product-price /--><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"core/post-data","args":{"field":"date"}}}}} --><p>A bound text</p><!-- /wp:paragraph -->';
		$group   = '<!-- wp:group {"className":"box"} --><div class="wp-block-group box">%s</div><!-- /wp:group -->';
		$column  = '<!-- wp:column --><div class="wp-block-column">%s</div><!-- /wp:column -->';
		$columns = '<!-- wp:columns --><div class="wp-block-columns">' . sprintf( $column, sprintf( $group, $product ) . '<!-- wp:separator --><hr class="wp-block-separator"/><!-- /wp:separator -->' ) . sprintf( $column, sprintf( $group, $product . $typed ) ) . '</div><!-- /wp:columns -->';
		$before  = '<!-- wp:paragraph --><p>Before</p><!-- /wp:paragraph -->';

		$html = $this->shown( $before . $this->shop_block( $name, $product . $typed ) );
		$this->assertStringContainsString( 'Before', $html );
		$this->assertStringContainsString( $stays, $html );
		$this->assert_nothing_of_the_page( $html );

		$html = $this->shown( $before . $this->shop_block( $name, $columns ) );
		$this->assertStringContainsString( $stays, $html );
		$this->assertStringNotContainsString( 'wp-block-column', $html, 'One column is no column.' );
		$this->assertSame( 1, preg_match_all( '#class="wp-block-group box#', $html ), 'A group is empty.' );
		$this->assert_nothing_of_the_page( $html );

		$this->assertSame( 'Before', trim( wp_strip_all_tags( $this->shown( $before . $this->shop_block( $name, sprintf( $group, $product ) ) ) ) ) );
		$this->assertSame( '', $this->shown( $this->shop_block( $name, sprintf( $group, $product ) ) ) );

		$html = $this->shown( $this->shop_block( $name, '<!-- wp:post-title {"level":1} /-->' . $typed ), 'page-no-title' );
		$this->assertSame( 1, substr_count( $html, '<h1' ) );
		$this->assertStringContainsString( $stays, $html );
	}

	/**
	 * A Cover is a box with a picture of its own, or with the one of the product.
	 */
	public function test_a_cover_in_a_product_keeps_only_a_picture_of_its_own() {
		$cover = '<!-- wp:cover %s --><div class="wp-block-cover">%s<div class="wp-block-cover__inner-container"><!-- wp:post-title /--></div></div><!-- /wp:cover -->';
		$html  = $this->shown( $this->shop_block( 'single-product', sprintf( $cover, '{"url":"oak.jpg"}', '<img class="wp-block-cover__image-background" src="oak.jpg" alt=""/>' ) ) );
		$this->assertStringContainsString( 'oak.jpg', $html );
		$this->assertStringNotContainsString( 'Our page', $html );

		$this->assertSame( '', $this->shown( $this->shop_block( 'single-product', sprintf( $cover, '{"useFeaturedImage":true}', '<span aria-hidden="true" class="wp-block-cover__background"></span>' ) ) ) );
	}

	/**
	 * Check that no block printed the page in the place of a product.
	 *
	 * @param string $html Markup.
	 */
	private function assert_nothing_of_the_page( $html ) {
		foreach ( array( 'Our page', 'wp-block-post-', '<hr', 'bound', gmdate( 'Y' ) ) as $words ) {
			$this->assertStringNotContainsString( $words, $html );
		}
	}

	/**
	 * A Query Loop shows posts, with or without a shop, also inside a product.
	 */
	public function test_a_query_loop_of_posts_stays_as_it_is() {
		self::factory()->post->create( array( 'post_title' => 'A cold kiln' ) );
		$loop = '<!-- wp:query {"queryId":1,"query":{"perPage":3,"postType":"post","inherit":false}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title {"isLink":true} /--><!-- wp:group --><div class="wp-block-group"><!-- wp:post-date /--><!-- wp:paragraph --><p>Price</p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- /wp:post-template --></div><!-- /wp:query -->';

		$show  = function ( $content ) {
			return preg_replace( array( '#-\d+(?=[" ])|wp-container-\S+#', '#\s+#' ), array( '', ' ' ), $this->shown( $content ) );
		};
		$alone = $show( $loop );
		$this->assertStringContainsString( 'A cold kiln', $alone );
		$this->assertStringContainsString( 'wp-block-post-date', $alone );
		$this->assertStringContainsString( 'Price', $alone );

		remove_filter( 'render_block_data', 'gunnr_hide_shop_content' );
		$this->assertSame( $show( $loop ), $alone );
		add_filter( 'render_block_data', 'gunnr_hide_shop_content' );
		$this->assertStringContainsString( $alone, $show( $this->shop_block( 'single-product', $loop ) ) );

		$first = str_replace( '"isLink":true', '"isLink":true,"level":1', $loop );
		$this->assertStringNotContainsString( 'Our page', $this->shown( $this->shop_block( 'single-product', $first ), 'page-no-title' ) );
	}

	/**
	 * On a page of their own, somebody can write what the theme writes too.
	 */
	public function test_texts_of_the_theme_stay_outside_of_its_sections() {
		$texts = array( 'Best sellers', 'From the shop', 'Subscribe', 'Shipping and returns', 'Everything in the shop', 'New arrivals', 'Price', '$5' );
		$typed = '';
		foreach ( $texts as $text ) {
			$typed .= "<!-- wp:heading --><h2 class=\"wp-block-heading\">$text</h2><!-- /wp:heading -->";
		}
		foreach ( array( 'single-product', 'product-collection' ) as $name ) {
			$this->assertSame( implode( '', $texts ), $this->text( $this->shop_block( $name, $typed . '<!-- wp:post-title /-->' ) ) );
		}
	}

	/**
	 * Show a page without its markup.
	 *
	 * @param string $content  Content.
	 * @param string $template Template of the page.
	 * @return string
	 */
	private function text( $content, $template = '' ) {
		return preg_replace( '#\s*\n\s*#', '', wp_strip_all_tags( $this->shown( $content, $template ) ) );
	}

	/**
	 * These hold blocks of WordPress, and so what somebody put beside the product.
	 */
	public function test_words_in_blocks_of_the_shop_stay() {
		$own = '<!-- wp:group --><div class="wp-block-group"><!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- wp:post-title /-->';
		foreach ( array( 'product-image', 'product-meta', 'add-to-cart-with-options', 'product-gallery-large-image' ) as $name ) {
			$box = "<!-- wp:woocommerce/$name --><div class=\"box\">%s<!-- wp:woocommerce/product-sku /--></div><!-- /wp:woocommerce/$name -->";
			$this->assertSame( 'Owner', $this->text( $this->shop_block( 'single-product', sprintf( $box, $own ) ) ), $name );
			$this->assertSame( '', $this->shown( $this->shop_block( 'single-product', sprintf( $box, '' ) ) ), $name );
		}

		$this->assertSame( '', $this->shown( '<!-- wp:woocommerce/product-collection --><div class="wp-block-woocommerce-product-collection"><!-- wp:woocommerce/product-collection-no-results -->' . $own . '<!-- /wp:woocommerce/product-collection-no-results --></div><!-- /wp:woocommerce/product-collection -->' ) );
	}

	/**
	 * Create a synced pattern.
	 *
	 * @param string $content Content.
	 * @return string The block that shows it.
	 */
	private function synced( $content ) {
		$id = self::factory()->post->create(
			array(
				'post_type'    => 'wp_block',
				'post_content' => wp_slash( $content ),
			)
		);

		return '<!-- wp:block {"ref":' . $id . '} /-->';
	}

	/**
	 * A pattern in a product shows the page too, and holds words of somebody.
	 */
	public function test_patterns_in_a_product_lose_only_the_product() {
		$own     = '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->';
		$product = '<!-- wp:group --><div class="wp-block-group"><!-- wp:post-title /--><!-- wp:woocommerce/product-price /--></div><!-- /wp:group -->';
		$show    = function ( $inner ) {
			return $this->shown( $this->shop_block( 'single-product', $inner ) );
		};
		register_block_pattern(
			'gunnr-test/card',
			array(
				'title'   => 'Card',
				'content' => $own . $product,
			)
		);
		register_block_pattern(
			'gunnr-test/product',
			array(
				'title'   => 'Product',
				'content' => $product,
			)
		);
		$registered = '<!-- wp:pattern {"slug":"gunnr-test/%s"} /-->';
		foreach ( array( $this->synced( $own . $product ), $this->synced( $this->synced( $own . $product ) ), sprintf( $registered, 'card' ), $this->synced( sprintf( $registered, 'card' ) ) ) as $pattern ) {
			$html = $show( $pattern );
			$this->assertSame( 'Owner', trim( wp_strip_all_tags( $html ) ) );
			$this->assertStringNotContainsString( 'wp-block-group', $html );
		}
		foreach ( array( $this->synced( $product ), sprintf( $registered, 'product' ), '<!-- wp:block {"ref":999999} /-->', '<!-- wp:pattern {"slug":"gunnr-test/none"} /-->' ) as $pattern ) {
			$this->assertSame( '', $show( '<!-- wp:group --><div class="wp-block-group">' . $pattern . '</div><!-- /wp:group -->' ) );
		}
		$this->assertStringContainsString( 'Our page', $this->shown( $this->synced( $product ) ) );

		$itself = $this->synced( $own );
		$id     = parse_blocks( $itself )[0]['attrs']['ref'];
		wp_update_post(
			array(
				'ID'           => $id,
				'post_content' => wp_slash( $own . $itself ),
			)
		);
		$this->assertSame( 'Owner', trim( wp_strip_all_tags( $show( $itself ) ) ) );

		unregister_block_pattern( 'gunnr-test/card' );
		unregister_block_pattern( 'gunnr-test/product' );
	}

	/**
	 * What is saved in a block with a bound text is not what it shows.
	 */
	public function test_a_bound_text_is_not_judged_by_what_is_saved() {
		$pattern = $this->synced( '<!-- wp:paragraph {"metadata":{"name":"Line","bindings":{"__default":{"source":"core/pattern-overrides"}}}} --><p>Price</p><!-- /wp:paragraph --><!-- wp:post-title /-->' );
		$changed = str_replace( '} /-->', ',"content":{"Line":{"content":"Owner"}}} /-->', $pattern );
		$this->assertSame( 'Owner', $this->text( $this->shop_block( 'single-product', $changed ) ) );
		$this->assertSame( 'Owner', $this->text( '<!-- wp:group {"className":"gunnr-shop-part"} --><div class="wp-block-group gunnr-shop-part">' . $this->shop_block( 'single-product', $changed ) . '</div><!-- /wp:group -->' ) );

		register_block_bindings_source(
			'gunnr-test/words',
			array(
				'label'              => 'Words',
				'get_value_callback' => static function () {
					return 'Owner';
				},
			)
		);
		$bound = '<!-- wp:heading {"metadata":{"bindings":{"content":{"source":"%s","args":{"key":"x"}}}}} --><h2 class="wp-block-heading">Shipping</h2><!-- /wp:heading -->';
		$mine  = sprintf( $bound, 'gunnr-test/words' );
		$this->assertSame( 'Owner', $this->text( $this->shop_block( 'single-product', $mine ) ) );
		$this->assertSame( 'Owner', $this->text( '<!-- wp:group {"className":"gunnr-shop-part"} --><div class="wp-block-group gunnr-shop-part">' . $mine . '</div><!-- /wp:group -->' ) );
		$this->assertSame( '', $this->shown( $this->shop_block( 'single-product', sprintf( $bound, 'core/post-meta' ) ) ) );
		unregister_block_bindings_source( 'gunnr-test/words' );
	}

	/**
	 * A product can hold a list of related ones.
	 */
	public function test_a_list_in_a_list_brings_no_second_main_heading() {
		$title  = '<!-- wp:post-title {"level":1} /-->';
		$typed  = '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->';
		$inside = $this->shop_block( 'product-collection', $title . $typed );
		foreach ( array( $title . $inside, $inside, $title . $this->shop_block( 'product-collection', $title ), $this->synced( $title ) . $inside ) as $inner ) {
			$this->assertSame( 1, substr_count( $this->shown( $this->shop_block( 'single-product', $inner ), 'page-no-title' ), '<h1' ) );
		}
	}

	/**
	 * Data for test_a_box_keeps_what_somebody_set_on_it().
	 *
	 * @return array[]
	 */
	public function data_boxes_around_a_product() {
		$group = '<!-- wp:group {"style":{"background":%s}} --><div class="wp-block-group">%%s</div><!-- /wp:group -->';
		$cover = '<!-- wp:cover %s --><div class="wp-block-cover">%s<div class="wp-block-cover__inner-container">%%s</div></div><!-- /wp:cover -->';

		return array(
			'a background picture'    => array( sprintf( $group, '{"backgroundImage":{"url":"https://example.com/oak.jpg","id":7,"source":"file"}}' ), 'oak.jpg' ),
			'a picture as a text'     => array( sprintf( $group, '{"backgroundImage":"url(https://example.com/oak.jpg)"}' ), 'oak.jpg' ),
			'a gradient on a picture' => array( sprintf( $group, '{"backgroundImage":"linear-gradient(red,blue), url(https://example.com/oak.jpg)"}' ), 'oak.jpg' ),
			'a picture on a gradient' => array( sprintf( $group, '{"backgroundImage":"url(https://example.com/oak.jpg), linear-gradient(red,blue)"}' ), 'oak.jpg' ),
			'a gradient'              => array( sprintf( $group, '{"gradient":"linear-gradient(red,blue)"}' ), '' ),
			'a gradient as a picture' => array( sprintf( $group, '{"backgroundImage":"linear-gradient(red,blue)"}' ), '' ),
			'a video of a Cover'      => array( sprintf( $cover, '{"url":"https://example.com/oak.mp4","backgroundType":"video"}', '<video class="wp-block-cover__video-background" autoplay muted loop playsinline src="https://example.com/oak.mp4"></video>' ), 'oak.mp4' ),
			'an embed of a Cover'     => array( sprintf( $cover, '{"url":"https://example.com/oak","backgroundType":"embed-video"}', '<figure class="wp-block-embed wp-block-cover__embed-background"><div class="wp-block-embed__wrapper">https://example.com/oak</div></figure>' ), 'example.com/oak' ),
			'a fixed picture'         => array( sprintf( $cover, '{"url":"https://example.com/oak.jpg","hasParallax":true}', '<div class="wp-block-cover__image-background has-parallax" style="background-image:url(https://example.com/oak.jpg)"></div>' ), 'oak.jpg' ),
			'a color of a Cover'      => array( sprintf( $cover, '{"customOverlayColor":"#aa3311"}', '<span aria-hidden="true" class="wp-block-cover__background" style="background-color:#aa3311"></span>' ), '' ),
			'a summary of Details'    => array( '<!-- wp:details --><details class="wp-block-details"><summary>Owner</summary>%s</details><!-- /wp:details -->', 'Owner' ),
			'a menu item'             => array( '<!-- wp:navigation {"overlayMenu":"never"} --><!-- wp:navigation-submenu {"label":"Owner","url":"/visit/"} -->%s<!-- /wp:navigation-submenu --><!-- /wp:navigation -->', 'Owner' ),
			'a box of a plugin'       => array( '<!-- wp:example/box {"words":"Owner"} --><div class="example-box">%s</div><!-- /wp:example/box -->', 'example-box' ),
		);
	}

	/**
	 * WordPress saves some of what a person chooses only in the attributes of a block.
	 *
	 * @dataProvider data_boxes_around_a_product
	 *
	 * @param string $box   Box, with a place for the product.
	 * @param string $stays Markup that has to show, or nothing when the box goes.
	 */
	public function test_a_box_keeps_what_somebody_set_on_it( $box, $stays ) {
		$inside  = $this->shop_block( 'single-product', sprintf( $box, '<!-- wp:post-title /-->' ) );
		$section = '<!-- wp:group {"className":"gunnr-shop-part"} --><div class="wp-block-group gunnr-shop-part">' . sprintf( $box, $this->shop_block( 'single-product', '<!-- wp:post-title /-->' ) ) . '</div><!-- /wp:group -->';
		foreach ( array( $inside, $section ) as $saved ) {
			$html = $this->shown( $saved );
			$this->assertStringNotContainsString( 'Our page', $html );
			if ( $stays ) {
				$this->assertStringContainsString( $stays, $html );
			} else {
				$this->assertSame( '', $html );
			}
		}
	}

	/**
	 * The picture can also be on the section itself.
	 */
	public function test_a_section_of_the_theme_keeps_its_background_picture() {
		$saved = str_replace( '"className":"gunnr-shop-part ', '"style":{"background":{"backgroundImage":{"url":"https://example.com/oak.jpg"}}},"className":"gunnr-shop-part ', $this->saved_pattern( 'shop-product-panel' ), $count );
		$this->assertSame( 1, $count );
		$html = $this->shown( $saved );
		$this->assertStringContainsString( 'oak.jpg', $html );
		$this->assertStringNotContainsString( 'Our page', $html );
	}

	/**
	 * Data for test_a_block_without_a_saved_text_stays().
	 *
	 * @return array[]
	 */
	public function data_blocks_without_a_text() {
		return array(
			'an embed'     => array( '<!-- wp:embed {"url":"https://example.com/oak","type":"rich"} --><figure class="wp-block-embed"><div class="wp-block-embed__wrapper">https://example.com/oak</div></figure><!-- /wp:embed -->', 'example.com/oak' ),
			'a file'       => array( '<!-- wp:file {"href":"https://example.com/oak.pdf","showDownloadButton":false} --><div class="wp-block-file"><a href="https://example.com/oak.pdf"></a></div><!-- /wp:file -->', 'oak.pdf' ),
			'social icons' => array( '<!-- wp:social-links --><ul class="wp-block-social-links"><!-- wp:social-link {"url":"https://example.com/oak","service":"chain"} /--></ul><!-- /wp:social-links -->', 'example.com/oak' ),
			'a search'     => array( '<!-- wp:search {"label":"Owner"} /-->', 'Owner' ),
			'a shortcode'  => array( "<!-- wp:shortcode -->\n[owner]\n<!-- /wp:shortcode -->", '[owner]' ),
			'custom HTML'  => array( '<!-- wp:html --><hr class="owner"><!-- /wp:html -->', 'class="owner"' ),
		);
	}

	/**
	 * These show something, although no text of them is saved.
	 *
	 * @dataProvider data_blocks_without_a_text
	 *
	 * @param string $block Block of the owner.
	 * @param string $stays Markup that has to show.
	 */
	public function test_a_block_without_a_saved_text_stays( $block, $stays ) {
		$group = '<!-- wp:group {"className":"%1$s"} --><div class="wp-block-group %1$s">%2$s</div><!-- /wp:group -->';
		$this->assertStringContainsString( $stays, $this->shown( $this->shop_block( 'single-product', sprintf( $group, 'box', $block . '<!-- wp:post-title /-->' ) ) ) );
		$this->assertStringContainsString( $stays, $this->shown( sprintf( $group, 'gunnr-shop-part', $block ) ) );
	}

	/**
	 * An Avatar shows the author of the page, or a person that somebody chose.
	 */
	public function test_only_an_avatar_of_a_chosen_person_stays() {
		$user   = self::factory()->user->create( array( 'display_name' => 'Owner' ) );
		$avatar = '<!-- wp:avatar %s/-->';
		$this->assertStringContainsString( 'wp-block-avatar', $this->shown( $this->shop_block( 'single-product', sprintf( $avatar, '{"userId":' . $user . '} ' ) ) ) );
		$this->assertSame( '', $this->shown( $this->shop_block( 'single-product', sprintf( $avatar, '' ) ) ) );
	}

	/**
	 * Data for test_a_synced_pattern_that_is_not_public_shows_nothing().
	 *
	 * @return array[]
	 */
	public function data_patterns_that_are_not_public() {
		return array(
			'a draft'          => array( array( 'post_status' => 'draft' ) ),
			'private'          => array( array( 'post_status' => 'private' ) ),
			'in the trash'     => array( array( 'post_status' => 'trash' ) ),
			'with a password'  => array( array( 'post_password' => 'secret' ) ),
			'an ordinary page' => array( array( 'post_type' => 'page' ) ),
		);
	}

	/**
	 * WordPress shows only a published synced pattern, and a product must not open another way to one.
	 *
	 * @dataProvider data_patterns_that_are_not_public
	 *
	 * @param array $change What is different from a synced pattern that shows.
	 */
	public function test_a_synced_pattern_that_is_not_public_shows_nothing( $change ) {
		$block = $this->synced( '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->' );
		$saved = $this->shop_block( 'single-product', $block );
		$this->assertStringContainsString( 'Owner', $this->shown( $saved ) );

		$id = wp_update_post( array( 'ID' => parse_blocks( $block )[0]['attrs']['ref'] ) + $change );
		$this->assertGreaterThan( 0, $id );
		$this->assertSame( '', $this->shown( $saved ) );
	}

	/**
	 * The pages of a product list would be those of the posts of the site.
	 */
	public function test_a_product_list_brings_no_pages_of_posts() {
		self::factory()->post->create_many( 3 );
		update_option( 'posts_per_page', 1 );
		$pages = '<!-- wp:query-pagination --><!-- wp:query-pagination-previous /--><!-- wp:query-pagination-numbers /--><!-- wp:query-pagination-next /--><!-- /wp:query-pagination -->';
		$list  = $this->shop_block( 'product-collection', '<!-- wp:post-title /-->' );
		$typed = '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->';
		$this->go_to( home_url( '/' ) );
		$this->assertStringContainsString( 'page-numbers', do_blocks( $pages ) );

		$this->assertSame( '', trim( do_blocks( str_replace( '</div>', $pages . '</div>', $list ) ) ) );
		$this->assertSame( 'Owner', trim( wp_strip_all_tags( do_blocks( str_replace( '</div>', $typed . $pages . '</div>', $list ) ) ) ) );

		$loop = '<!-- wp:query {"queryId":1,"query":{"perPage":1,"postType":"post","inherit":false}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title /--><!-- /wp:post-template -->' . $pages . '</div><!-- /wp:query -->';
		$this->assertStringContainsString( 'page-numbers', do_blocks( $this->shop_block( 'single-product', $loop ) ) );
	}

	/**
	 * Data for test_the_last_column_takes_the_whole_width().
	 *
	 * @return array[]
	 */
	public function data_columns_with_a_product() {
		return array(
			'plain columns'             => array( '', '', '', '', '' ),
			'a class on the columns'    => array( ',"className":"mine"', ' mine', '', '', 'mine' ),
			'a class on the column'     => array( '', '', ',"className":"mine"', ' mine', 'mine' ),
			'a color on the column'     => array( '', '', ',"backgroundColor":"well"', ' has-well-background-color has-background', 'has-well-background-color' ),
			'a picture on the columns'  => array( ',"style":{"background":{"backgroundImage":{"url":"https://example.com/oak.jpg"}}}', '', '', '', 'oak.jpg' ),
			'an anchor on the columns'  => array( '', '" id="mine', '', '', 'id="mine"' ),
			'the wide width on columns' => array( ',"align":"wide"', ' alignwide', '', '', 'alignwide' ),
		);
	}

	/**
	 * Beside a product that is gone, words would stand next to an empty half.
	 *
	 * @dataProvider data_columns_with_a_product
	 *
	 * @param string $columns_set   More attributes of the columns.
	 * @param string $columns_class More classes of the columns.
	 * @param string $column_set    More attributes of the column.
	 * @param string $column_class  More classes of the column.
	 * @param string $stays         What a person gave to one of them, or nothing.
	 */
	public function test_the_last_column_takes_the_whole_width( $columns_set, $columns_class, $column_set, $column_class, $stays ) {
		$column  = '<!-- wp:column {"width":"%1$s"%2$s} --><div class="wp-block-column%3$s" style="padding-top:1px;flex-basis:%1$s">%4$s</div><!-- /wp:column -->';
		$typed   = '<!-- wp:heading --><h2 class="wp-block-heading">Owner</h2><!-- /wp:heading --><!-- wp:paragraph --><p>More</p><!-- /wp:paragraph -->';
		$columns = '<!-- wp:columns {"verticalAlignment":"center"' . $columns_set . '} --><div class="wp-block-columns are-vertically-aligned-center' . $columns_class . '">%s</div><!-- /wp:columns -->';
		$mine    = sprintf( $column, '40%', $column_set, $column_class, $typed );
		$product = sprintf( $column, '60%', '', '', '<!-- wp:post-title /-->' );
		foreach ( array( $product . $mine, $mine . $product, $product . $mine . $product ) as $inside ) {
			$html = $this->shown( $this->shop_block( 'single-product', sprintf( $columns, $inside ) ) );
			$this->assertStringContainsString( 'Owner', $html );
			$this->assertStringContainsString( 'More', $html );
			$this->assertStringNotContainsString( 'flex-basis', $html );
			if ( $stays ) {
				$this->assertStringContainsString( $stays, $html );
				$this->assertSame( 1, preg_match_all( '#class="wp-block-column[ "]#', $html ) );
				$this->assertStringContainsString( 'padding-top:1px', $html );
			} else {
				$this->assertStringNotContainsString( 'wp-block-column', $html );
			}
		}

		$two = $this->shown( $this->shop_block( 'single-product', sprintf( $columns, $mine . $product . $mine ) ) );
		$this->assertSame( 2, substr_count( $two, 'flex-basis:40%' ) );
		$one = $this->shown( $this->shop_block( 'single-product', sprintf( $columns, $mine ) ) );
		$this->assertStringContainsString( 'flex-basis:40%', $one );
	}

	/**
	 * Columns without a product have the layout that somebody gave them.
	 */
	public function test_columns_without_a_product_stay_as_they_are() {
		$column  = '<!-- wp:column {"width":"%1$s"} --><div class="wp-block-column" style="flex-basis:%1$s">%2$s</div><!-- /wp:column -->';
		$typed   = sprintf( $column, '40%', '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->' );
		$group   = '<!-- wp:group {"className":"%1$s"} --><div class="wp-block-group %1$s">%2$s</div><!-- /wp:group -->';
		$product = '<!-- wp:post-title /-->';
		$show    = function ( $content ) {
			return preg_replace( '#(wp-container-[a-z-]+-layout-)\S+?(?=[ "])#', '$1', $this->shown( $content ) );
		};
		foreach ( array( '<!-- wp:spacer --><div style="height:100px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->', '<!-- wp:separator --><hr class="wp-block-separator has-alpha-channel-opacity"/><!-- /wp:separator -->' ) as $space ) {
			$columns = '<!-- wp:columns --><div class="wp-block-columns">' . $typed . sprintf( $column, '60%', $space ) . '</div><!-- /wp:columns -->';
			foreach ( array( $this->shop_block( 'single-product', $columns ), sprintf( $group, 'gunnr-shop-part', $columns ) ) as $saved ) {
				$html = $show( $saved );
				$this->assertStringContainsString( 'flex-basis:60%', $html );

				remove_filter( 'render_block_data', 'gunnr_hide_shop_content' );
				$this->assertSame( $show( $saved ), $html );
				add_filter( 'render_block_data', 'gunnr_hide_shop_content' );
			}
			$this->assertStringContainsString( 'flex-basis:60%', $this->shown( $this->shop_block( 'single-product', $columns . $product ) ) );

			$empty = str_replace( '<p>Owner</p>', '<p></p>', $columns );
			$this->assertSame( '', $this->shown( $this->shop_block( 'single-product', sprintf( $group, 'box', $empty . $product ) ) ) );
		}
	}

	/**
	 * A Cover without the picture of the product and without words is an empty gray box.
	 */
	public function test_a_cover_with_only_the_picture_of_the_product_goes() {
		$cover = '<!-- wp:cover {"useFeaturedImage":true,"dimRatio":50} --><div class="wp-block-cover"><span aria-hidden="true" class="wp-block-cover__background has-background-dim"></span><div class="wp-block-cover__inner-container">%s</div></div><!-- /wp:cover -->';
		$text  = '<!-- wp:paragraph --><p>%s</p><!-- /wp:paragraph -->';
		foreach ( array( sprintf( $text, '' ), '' ) as $inside ) {
			$this->assertSame( '', $this->shown( $this->shop_block( 'single-product', '<!-- wp:post-title /-->' . sprintf( $cover, $inside ) ) ) );
		}

		$html = $this->shown( $this->shop_block( 'single-product', '<!-- wp:post-title /-->' . sprintf( $cover, sprintf( $text, 'Owner' ) ) ) );
		$this->assertStringContainsString( 'wp-block-cover', $html );
		$this->assertStringContainsString( 'Owner', $html );
	}

	/**
	 * Data for test_the_title_of_the_page_comes_once_at_most().
	 *
	 * @return array[]
	 */
	public function data_main_headings() {
		$product = $this->shop_block( 'single-product', '<!-- wp:post-title {"level":1} /-->' );
		$section = $this->section( '<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">The table</h1><!-- /wp:heading -->' );
		$typed   = '<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Owner</h1><!-- /wp:heading -->';
		$group   = '<!-- wp:group --><div class="wp-block-group">%s</div><!-- /wp:group -->';

		return array(
			'two products'                    => array( $product . $product, 'Our page' ),
			'two products in a group'         => array( sprintf( $group, $product . $product ), 'Our page' ),
			'a product and a section'         => array( $product . $section, 'Our page' ),
			'a section and a product'         => array( $section . $product, 'Our page' ),
			'typed before a product'          => array( $typed . $product, 'Owner' ),
			'typed after a product'           => array( $product . $typed, 'Owner' ),
			'typed in a group after it'       => array( $product . sprintf( $group, $typed ), 'Owner' ),
			'typed in the product'            => array( $this->shop_block( 'single-product', '<!-- wp:post-title {"level":1} /-->' . $typed ), 'Owner' ),
			'typed in the second product'     => array( $product . $this->shop_block( 'single-product', $typed ), 'Owner' ),
			'typed after a section'           => array( $section . $typed, 'Owner' ),
			'a title that somebody has added' => array( $product . '<!-- wp:post-title {"level":1} /-->', 'Our page' ),
			'typed at another level'          => array( $product . str_replace( array( '"level":1', 'h1' ), array( '"level":3', 'h3' ), $typed ), 'Our pageOwner' ),
		);
	}

	/**
	 * With the template Page, No Title, the content has one main heading, whatever it held.
	 *
	 * @dataProvider data_main_headings
	 *
	 * @param string $content  Content.
	 * @param string $expected All that shows.
	 */
	public function test_the_title_of_the_page_comes_once_at_most( $content, $expected ) {
		$html = $this->shown( $content, 'page-no-title' );
		$this->assertSame( 1, substr_count( $html, '<h1' ) );
		$this->assertSame( $expected, preg_replace( '#\s*\n\s*#', '', trim( wp_strip_all_tags( $html ) ) ) );
	}

	/**
	 * A level 1 heading in a synced pattern is one too.
	 */
	public function test_a_main_heading_in_a_pattern_is_enough() {
		$product = $this->shop_block( 'single-product', '<!-- wp:post-title {"level":1} /-->' );
		$pattern = $this->synced( '<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Owner</h1><!-- /wp:heading -->' );
		$this->assertSame( 'Owner', $this->text( $product . $pattern, 'page-no-title' ) );
	}

	/**
	 * Plugins for search engines render the content of a page before the page does.
	 */
	public function test_every_rendering_of_a_page_has_its_main_heading() {
		$this->shown( $this->shop_block( 'single-product', '<!-- wp:post-title {"level":1} /-->' ), 'page-no-title' );
		for ( $time = 0; $time < 3; $time++ ) {
			$this->assertSame( 1, substr_count( apply_filters( 'the_content', get_the_content() ), '<h1' ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- A filter of WordPress.
		}
	}

	/**
	 * Put blocks into a section of the theme.
	 *
	 * @param string $inner Blocks.
	 * @return string
	 */
	private function section( $inner ) {
		return '<!-- wp:group {"className":"gunnr-shop-part"} --><div class="wp-block-group gunnr-shop-part">' . $inner . '</div><!-- /wp:group -->';
	}

	/**
	 * Create a category of products, as WooCommerce has left it.
	 *
	 * @param string $name Name.
	 * @param string $slug Slug.
	 */
	private function shop_category( $name, $slug ) {
		global $wpdb;
		$term = self::factory()->category->create( compact( 'name', 'slug' ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- WordPress changes no taxonomy of a term.
		$wpdb->update( $wpdb->term_taxonomy, array( 'taxonomy' => 'product_cat' ), array( 'term_id' => $term ) );
		clean_term_cache( $term );
	}

	/**
	 * The name of a category is a text of the theme only where a pattern has written it.
	 */
	public function test_only_a_category_name_of_a_pattern_goes() {
		$this->shop_category( 'Hats & Caps', 'hats' );
		$this->shop_category( 'Shipping', 'shipping' );
		$head  = '<!-- wp:group {"className":"gunnr-head"} --><div class="wp-block-group gunnr-head"><!-- wp:heading --><h2 class="wp-block-heading">%s</h2><!-- /wp:heading --><!-- wp:paragraph --><p><a href="/product-category/hats/">All in Hats &amp; Caps</a></p><!-- /wp:paragraph --></div><!-- /wp:group -->';
		$table = '<!-- wp:group {"className":"gunnr-department"} --><div class="wp-block-group gunnr-department"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading"><a href="%s">%s</a></h3><!-- /wp:heading --></div><!-- /wp:group -->';
		$alone = '<!-- wp:heading --><h2 class="wp-block-heading">Shipping</h2><!-- /wp:heading -->';

		$this->assertSame( '', $this->shown( $this->section( sprintf( $head, 'Hats &amp; Caps' ) ) ) );
		$this->assertStringContainsString( 'Shipping', $this->shown( $this->section( sprintf( $head, 'Shipping' ) ) ) );
		foreach ( array( '/product-category/hats/', '/shop/more/hats', '/?product_cat=hats' ) as $address ) {
			$this->assertSame( '', $this->shown( $this->section( sprintf( $table, $address, 'Hats &amp; Caps' ) ) ), $address );
			$this->assertStringContainsString( 'Shipping', $this->shown( $this->section( sprintf( $table, $address, 'Shipping' ) ) ), $address );
		}
		$this->assertStringContainsString( 'Shipping', $this->shown( $this->section( $alone ) ) );

		$html = $this->shown( $this->section( sprintf( $head, 'Hats &amp; Caps' ) . $alone ) );
		$this->assertStringContainsString( '>Hats &amp; Caps<', $html );
		$this->assertStringNotContainsString( 'All in', $html );
	}

	/**
	 * WordPress shows posts in the place of a type it does not know, and nothing for terms.
	 */
	public function test_loops_of_products_and_their_categories_are_lists_of_the_shop() {
		self::factory()->post->create( array( 'post_title' => 'A cold kiln' ) );
		$loops = array(
			'<!-- wp:query {"query":{"perPage":3,"postType":"product","inherit":false}} --><div class="wp-block-query">%1$s<!-- wp:post-template --><!-- wp:post-title {"level":1} /-->%2$s<!-- /wp:post-template --><!-- wp:query-pagination --><!-- wp:query-pagination-numbers /--><!-- /wp:query-pagination --></div><!-- /wp:query -->',
			'<!-- wp:terms-query {"termQuery":{"perPage":3,"taxonomy":"product_cat","include":[]}} --><div class="wp-block-terms-query">%1$s<!-- wp:term-template --><!-- wp:term-name /--><!-- wp:term-count /-->%2$s<!-- /wp:term-template --></div><!-- /wp:terms-query -->',
		);
		$typed = '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->';
		foreach ( $loops as $loop ) {
			$this->assertSame( '', $this->shown( sprintf( $loop, '', '' ) ) );
			$this->assertSame( 'Owner', $this->text( sprintf( $loop, $typed, '' ) ) );
			$this->assertSame( 'Owner', $this->text( sprintf( $loop, '', $typed ) ) );
		}
		$this->assertSame( 'Our page', $this->text( sprintf( $loops[0], '', '' ), 'page-no-title' ) );
	}

	/**
	 * A product in each story of a loop shows the title of the story twice.
	 */
	public function test_a_product_in_a_loop_of_posts_goes_alone() {
		self::factory()->post->create( array( 'post_title' => 'A cold kiln' ) );
		$loop = '<!-- wp:query {"query":{"perPage":3,"postType":"post","inherit":false}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title /-->' . $this->shop_block( 'single-product', '<!-- wp:post-title /-->' ) . '<!-- /wp:post-template --></div><!-- /wp:query -->';
		$this->assertSame( 'A cold kiln', $this->text( $loop ) );
		$this->assertSame( 'A cold kiln', $this->text( $this->shop_block( 'single-product', $loop ) ) );
	}

	/**
	 * A colored box without anything in it is a strip on the page.
	 */
	public function test_no_empty_box_is_left_around_the_shop() {
		$group = '<!-- wp:group {"className":"is-style-section-ink"} --><div class="wp-block-group is-style-section-ink">%s</div><!-- /wp:group -->';
		foreach ( array( $this->saved_pattern( 'shop-sale' ), $this->shop_block( 'single-product', '<!-- wp:post-title /-->' ) ) as $shop ) {
			$this->assertSame( '', $this->shown( sprintf( $group, sprintf( $group, $shop ) ) ) );
		}
		$this->assertStringContainsString( 'section-ink', $this->shown( sprintf( $group, '' ) ) );
	}

	/**
	 * A picture on one column belongs to the site owner, also when the product was in it.
	 */
	public function test_a_picture_behind_a_column_stays() {
		$picture = '{"style":{"background":{"backgroundImage":{"url":"https://example.com/oak.jpg"}}}}';
		$column  = '<!-- wp:column %s --><div class="wp-block-column">%s</div><!-- /wp:column -->';
		$typed   = '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->';
		$columns = '<!-- wp:columns %s --><div class="wp-block-columns">%s</div><!-- /wp:columns -->';
		foreach ( array(
			sprintf( $columns, '', sprintf( $column, $picture, $typed ) . sprintf( $column, '', '<!-- wp:post-title /-->' ) ),
			sprintf( $columns, '', sprintf( $column, '', $typed ) . sprintf( $column, $picture, '<!-- wp:post-title /-->' ) ),
			sprintf( $columns, $picture, sprintf( $column, '', $typed ) . sprintf( $column, '', '<!-- wp:post-title /-->' ) ),
		) as $saved ) {
			$html = $this->shown( $this->shop_block( 'single-product', $saved ) );
			$this->assertStringContainsString( 'oak.jpg', $html );
			$this->assertStringContainsString( 'Owner', $html );
			$this->assertStringNotContainsString( 'Our page', $html );
		}
	}

	/**
	 * Only a binding of what a block shows makes it a part of the product.
	 */
	public function test_a_binding_of_a_minor_attribute_drops_nothing() {
		$bound = '"metadata":{"bindings":{"%s":{"source":"%s","args":{"key":"x","field":"link"}}}}';
		foreach ( array( 'core/post-data', 'core/post-meta', 'woocommerce/product' ) as $source ) {
			$button  = '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {' . $bound . '} --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/visit/">Owner</a></div><!-- /wp:button --></div><!-- /wp:buttons -->';
			$picture = '<!-- wp:image {' . $bound . '} --><figure class="wp-block-image"><img src="oak.jpg" alt="Oak"/></figure><!-- /wp:image -->';
			$this->assertSame( 'Owner', $this->text( $this->shop_block( 'single-product', sprintf( $button, 'url', $source ) ) ) );
			$this->assertStringContainsString( 'oak.jpg', $this->shown( $this->shop_block( 'single-product', sprintf( $picture, 'alt', $source ) ) ) );
			$this->assertSame( '', $this->shown( $this->shop_block( 'single-product', sprintf( $button, 'text', $source ) ) ) );
			$this->assertSame( '', $this->shown( $this->shop_block( 'single-product', sprintf( $picture, 'url', $source ) ) ) );
		}
	}

	/**
	 * Custom HTML can show something without a text or a picture.
	 *
	 * @testWith ["<div style=\"background:url(oak.jpg);height:9rem\"></div>"]
	 *           ["<div class=\"booking\" data-place=\"7\"></div>"]
	 *           ["<hr>"]
	 *
	 * @param string $markup What somebody wrote.
	 */
	public function test_custom_html_stays( $markup ) {
		$block = "<!-- wp:html -->$markup<!-- /wp:html -->";
		foreach ( array( $this->shop_block( 'single-product', $block . '<!-- wp:post-title /-->' ), $this->section( $block ) ) as $saved ) {
			$this->assertStringContainsString( $markup, $this->shown( $saved ) );
		}
	}

	/**
	 * Data for test_a_pattern_does_not_show_the_page_beside_typed_text().
	 *
	 * @return array[]
	 */
	public function data_blocks_of_the_page() {
		return array(
			'its title'   => array( '<!-- wp:post-title /-->' ),
			'its excerpt' => array( '<!-- wp:post-excerpt /-->' ),
			'its picture' => array( '<!-- wp:post-featured-image /-->' ),
		);
	}

	/**
	 * They can be at the top level of a synced pattern, beside what somebody typed.
	 *
	 * @dataProvider data_blocks_of_the_page
	 *
	 * @param string $block Block that shows something of the page.
	 */
	public function test_a_pattern_does_not_show_the_page_beside_typed_text( $block ) {
		add_filter( 'post_thumbnail_html', static fn() => '<img src="page.jpg" alt=""/>' );
		$typed = '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->';
		foreach ( array( $block . $typed, $typed . $block ) as $content ) {
			$html = $this->shown( $this->shop_block( 'single-product', $this->synced( $content ) ) );
			$this->assertSame( 'Owner', trim( wp_strip_all_tags( $html ) ) );
			$this->assertStringNotContainsString( 'wp-block-post-', $html );
		}
	}

	/**
	 * WooCommerce saves the message in the language of the site, and nobody sees it while there are products.
	 */
	public function test_the_message_of_an_empty_list_goes_in_every_language() {
		$list = '<!-- wp:woocommerce/product-collection --><div class="wp-block-woocommerce-product-collection"><!-- wp:woocommerce/product-collection-no-results --><!-- wp:paragraph --><p>Keine Ergebnisse gefunden</p><!-- /wp:paragraph --><!-- /wp:woocommerce/product-collection-no-results --></div><!-- /wp:woocommerce/product-collection -->';
		$this->assertSame( '', $this->shown( $list ) );
	}

	/**
	 * Without its product, a band has no space at the edges, and the lead leaves its color behind.
	 */
	public function test_what_is_left_of_a_band_has_space_and_color() {
		$typed = '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->';
		$html  = $this->shown( str_replace( '<!-- /wp:woocommerce/single-product -->', '<!-- /wp:woocommerce/single-product -->' . $typed, $this->saved_pattern( 'shop-product-band' ) ) );
		$this->assertStringContainsString( 'has-global-padding', $html );
		$this->assertStringContainsString( 'style="margin-top:0;margin-bottom:0;padding-block:var(--wp--preset--spacing--60)"', $html );

		$html = $this->shown( str_replace( 'Best sellers', 'What we like', $this->saved_pattern( 'shop-front' ) ) );
		$this->assertStringContainsString( 'What we like', $html );
		$this->assertStringNotContainsString( 'gunnr-lead-band', $html );
	}

	/**
	 * A page shows its title, and the front page the name of the site, as main heading.
	 */
	public function test_a_kept_heading_is_never_the_second_main_one() {
		$opening = str_replace( '>The table<', '>What people wear<', $this->saved_pattern( 'shop-table' ) );
		$this->assertSame( 1, substr_count( $this->shown( $opening ), '<h1' ) );
		$this->assertSame( 1, substr_count( $this->shown( $opening, 'page-no-title' ), '<h1' ) );
		$html = $this->shown( '<!-- wp:paragraph --><p>First.</p><!-- /wp:paragraph -->' . $opening );
		$this->assertStringNotContainsString( '<h1', $html );
		$this->assertMatchesRegularExpression( '#<h2[^>]*>What people wear</h2>#', $html );
		$this->assertStringNotContainsString( '<h1', $this->shown( $opening, '', true ) );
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
	public function test_a_shop_home_page_has_one_title( $heading, $is_title ) {
		$page = self::factory()->post->create_and_get(
			array(
				'post_type'    => 'page',
				'post_content' => '<!-- wp:group {"className":"gunnr-shop-part gunnr-opening"} --><div class="wp-block-group gunnr-shop-part gunnr-opening">' . $heading . '</div><!-- /wp:group -->',
			)
		);
		$this->assertSame( $is_title, gunnr_page_brings_its_title( $page ) );
	}

	/**
	 * A page can have many blocks in each other.
	 */
	public function test_nested_blocks_are_looked_through_once() {
		$block  = array(
			'blockName'    => 'core/group',
			'attrs'        => array(),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		);
		$around = new WP_Block( $block );
		$list   = parse_blocks( $this->shop_block( 'single-product', '<!-- wp:post-title /-->' ) )[0];
		$this->assertSame( $list, gunnr_hide_shop_content( $list, $list, $around ), 'The outer block has done it.' );
		$this->assertNull( gunnr_hide_shop_content( $list, $list )['blockName'] );

		$typed = '<!-- wp:paragraph --><p>Owner</p><!-- /wp:paragraph -->';
		$time  = function ( $levels ) use ( $typed ) {
			$block = parse_blocks( str_repeat( '<!-- wp:group --><div class="wp-block-group">', $levels ) . $this->shop_block( 'single-product', '<!-- wp:post-title /-->' . $typed ) . str_repeat( '</div><!-- /wp:group -->', $levels ) )[0];
			$times = array();
			for ( $run = 0; $run < 5; $run++ ) {
				$start   = hrtime( true );
				$rest    = gunnr_hide_shop_content( $block );
				$times[] = hrtime( true ) - $start;
			}
			$this->assertStringContainsString( 'Owner', serialize_block( $rest ) );
			return min( $times );
		};
		$this->assertLessThan( 20 * $time( 100 ), $time( 800 ), 'Eight times the blocks take about eight times as long, and not 64 times.' );
	}
}
