<?php
/**
 * Tests what the theme adds to the markup of core blocks, and its patterns in translation.
 *
 * @package Gunnr
 */

/**
 * Block tests.
 */
class Gunnr_Blocks_Test extends WP_UnitTestCase {

	/**
	 * Read an attribute of the first tag of a kind.
	 *
	 * @param string $html Markup.
	 * @param string $tag  Tag name.
	 * @param string $name Attribute name.
	 * @return string|true|null
	 */
	private function attribute( $html, $tag, $name ) {
		$tags = new WP_HTML_Tag_Processor( $html );
		$this->assertTrue( $tags->next_tag( $tag ), "No $tag in the markup" );
		return $tags->get_attribute( $name );
	}

	/**
	 * Patterns escape a label before it goes into the block, so it arrives with entities in it.
	 */
	public function test_search_landmark_is_named_after_its_label_without_entities() {
		$html = render_block(
			array(
				'blockName' => 'core/search',
				'attrs'     => array( 'label' => 'Search &amp; browse' ),
			)
		);

		$this->assertSame( 'Search & browse', $this->attribute( $html, 'form', 'aria-label' ) );
	}

	/**
	 * A landmark needs a name even when nobody wrote a label.
	 */
	public function test_search_landmark_without_a_label_is_still_named() {
		$html = do_blocks( '<!-- wp:search {"label":""} /-->' );

		$this->assertSame( 'Search', $this->attribute( $html, 'form', 'aria-label' ) );
	}

	/**
	 * With a search element around the form, that element is the landmark.
	 */
	public function test_search_element_gets_the_name_instead_of_the_form_inside() {
		$html = do_blocks( '<!-- wp:search {"label":"Stories","tagName":"search"} /-->' );

		$this->assertSame( 'Stories', $this->attribute( $html, 'search', 'aria-label' ) );
		$this->assertNull( $this->attribute( $html, 'form', 'aria-label' ) );
	}

	/**
	 * A tab stop without a name says nothing to a screen reader, and Chrome does not
	 * name a figure after its caption.
	 */
	public function test_tables_are_tab_stops_named_after_their_caption() {
		$table  = '<table><tbody><tr><td>1</td></tr></tbody></table>';
		$plain  = do_blocks( '<!-- wp:table --><figure class="wp-block-table">' . $table . '</figure><!-- /wp:table -->' );
		$titled = do_blocks( '<!-- wp:table --><figure class="wp-block-table">' . $table . '<figcaption>Food &amp; <em>drink</em></figcaption></figure><!-- /wp:table -->' );

		$this->assertSame( '0', $this->attribute( $plain, 'figure', 'tabindex' ) );
		$this->assertSame( 'Table', $this->attribute( $plain, 'figure', 'aria-label' ) );
		$this->assertSame( 'Food & drink', $this->attribute( $titled, 'figure', 'aria-label' ) );
	}

	/**
	 * Data for test_pictures_taller_than_wide_ask_for_a_larger_file().
	 *
	 * @return array[]
	 */
	public function data_picture_shapes() {
		return array(
			'the shape in the patterns' => array( '4/5', true ),
			'another tall one'          => array( '9/16', true ),
			'square'                    => array( '1', false ),
			'wide'                      => array( '16/9', false ),
		);
	}

	/**
	 * The browser looks at the width of a picture alone, and a wide photo in a tall
	 * frame is scaled by its height.
	 *
	 * @dataProvider data_picture_shapes
	 *
	 * @param string $ratio  Width and height.
	 * @param bool   $larger Whether the size in the markup is larger than the picture itself.
	 */
	public function test_pictures_taller_than_wide_ask_for_a_larger_file( $ratio, $larger ) {
		$story = self::factory()->post->create();
		set_post_thumbnail( $story, self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/2004-07-22-DSC_0008.jpg' ) );
		$this->go_to( get_permalink( $story ) );
		the_post();

		$sizes = $this->attribute( do_blocks( '<!-- wp:post-featured-image {"aspectRatio":"' . $ratio . '"} /-->' ), 'img', 'sizes' );
		$this->assertSame( $larger, str_contains( $sizes, '45rem' ) );
	}

	/**
	 * The Page List block compares IDs alone, and a category can have the ID of a page.
	 */
	public function test_no_page_is_current_in_the_archive_of_a_category_with_the_same_id() {
		$category = self::factory()->category->create();
		self::factory()->post->create( array( 'post_category' => array( $category ) ) );
		self::factory()->post->create(
			array(
				'import_id' => $category,
				'post_type' => 'page',
			)
		);
		$this->assertSame( 'page', get_post_type( $category ) );

		$this->go_to( get_category_link( $category ) );
		$this->assertStringNotContainsString( 'aria-current', do_blocks( '<!-- wp:page-list /-->' ) );

		$this->go_to( get_permalink( $category ) );
		$this->assertStringContainsString( 'aria-current="page"', do_blocks( '<!-- wp:page-list /-->' ) );
	}

	/**
	 * WordPress puts a story without a category in the default one, which says
	 * nothing in a list. The other categories of a story keep their separator.
	 */
	public function test_lists_leave_out_the_default_category() {
		$city    = self::factory()->category->create( array( 'name' => 'City' ) );
		$food    = self::factory()->category->create( array( 'name' => 'Food' ) );
		$default = (int) get_option( 'default_category' );
		$plain   = self::factory()->post->create();
		$mixed   = self::factory()->post->create( array( 'post_category' => array( $city, $default, $food ) ) );
		$print   = static function ( $post_id ) {
			return ( new WP_Block( parse_blocks( '<!-- wp:post-terms {"term":"category"} /-->' )[0], array( 'postId' => $post_id ) ) )->render();
		};

		$this->go_to( home_url( '/' ) );
		$this->assertSame( '', $print( $plain ) );
		$this->assertSame( 'City, Food', wp_strip_all_tags( $print( $mixed ) ) );
		$this->assertStringNotContainsString( 'Uncategorized', do_blocks( '<!-- wp:pattern {"slug":"gunnr/footer"} /-->' ) );
		$this->assertContains(
			$default,
			get_terms(
				array(
					'taxonomy' => 'category',
					'fields'   => 'ids',
				)
			)
		);

		$this->go_to( get_permalink( $plain ) );
		$this->assertSame( 'Uncategorized', wp_strip_all_tags( $print( $plain ) ) );
	}

	/**
	 * Only the category as WordPress made it says nothing about a story.
	 */
	public function test_a_default_category_with_a_name_is_a_section() {
		$default = (int) get_option( 'default_category' );
		$this->assertSame( $default, gunnr_unnamed_category() );

		wp_update_term( $default, 'category', array( 'name' => 'City' ) );
		self::factory()->post->create();
		$this->go_to( home_url( '/' ) );
		$this->assertSame( 0, gunnr_unnamed_category() );
		$this->assertStringContainsString( 'City', do_blocks( '<!-- wp:pattern {"slug":"gunnr/footer"} /-->' ) );
		$this->assertSame( 'City', gunnr_front_section( 0 )['name'] );

		update_option( 'default_category', self::factory()->category->create( array( 'name' => 'News' ) ) );
		$this->assertSame( 0, gunnr_unnamed_category() );
	}

	/**
	 * WordPress names it in the language of the site, with a slug that does not follow from the name.
	 */
	public function test_the_untouched_default_category_is_known_in_another_language() {
		$default = (int) get_option( 'default_category' );
		wp_update_term(
			$default,
			'category',
			array(
				'name' => 'Без рубрики',
				'slug' => 'bez-rubriki',
			)
		);
		$this->assertSame( 0, gunnr_unnamed_category() );
		$file = get_temp_dir() . 'gunnr-test-ru.l10n.php';
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- A file for this test only.
		file_put_contents( $file, "<?php return array( 'messages' => array( 'Uncategorized' => 'Без рубрики' ) );" );
		load_textdomain( 'default', substr( $file, 0, -strlen( '.l10n.php' ) ) . '.mo' );
		$found = gunnr_unnamed_category();
		unload_textdomain( 'default' );
		wp_delete_file( $file );
		$this->assertSame( $default, $found );
	}

	/**
	 * A site can have a hundred categories, and the footer is on every page.
	 */
	public function test_footer_lists_the_eight_most_used_categories() {
		for ( $count = 1; $count <= 9; $count++ ) {
			$category = self::factory()->category->create( array( 'name' => "Used $count times" ) );
			self::factory()->post->create_many( $count, array( 'post_category' => array( $category ) ) );
		}

		$html = do_blocks( '<!-- wp:pattern {"slug":"gunnr/footer"} /-->' );
		preg_match_all( '#Used (\d) times#', $html, $listed );
		$this->assertSame( array( '9', '8', '7', '6', '5', '4', '3', '2' ), $listed[1] );
	}

	/**
	 * A quote or a backslash in a translation, such as the one in many date formats,
	 * ends the JSON of a block early when the pattern does not encode it.
	 */
	public function test_patterns_survive_quotes_and_backslashes_in_translations() {
		$translate = static function ( $text ) {
			return $text . ' \\d "x" & \'y\'';
		};
		add_filter( 'gettext_gunnr', $translate );
		add_filter( 'gettext_with_context_gunnr', $translate );

		$broken  = array();
		$inspect = static function ( $blocks, $file ) use ( &$inspect, &$broken ) {
			foreach ( $blocks as $block ) {
				if ( ! is_array( $block['attrs'] ) ) {
					$broken[] = $file . ': ' . $block['blockName'];
				}
				$inspect( $block['innerBlocks'], $file );
			}
		};
		foreach ( glob( get_theme_file_path( 'patterns/*.php' ) ) as $file ) {
			ob_start();
			include $file;
			$inspect( parse_blocks( ob_get_clean() ), basename( $file ) );
		}

		$this->assertSame( array(), $broken );
	}

	/**
	 * Data for test_attributes_of_the_wrong_type_do_not_break_a_block().
	 *
	 * @return array[]
	 */
	public function data_attributes_the_theme_reads() {
		return array(
			'the label of a search'           => array( '<!-- wp:search {"label":%s} /-->', 'aria-label="Search"' ),
			'the button position of a search' => array( '<!-- wp:search {"buttonPosition":%s} /-->', '</form>' ),
			'the class of a group'            => array( '<!-- wp:group {"className":%s} --><div class="wp-block-group">Text</div><!-- /wp:group -->', 'Text' ),
			'the class of a picture'          => array( '<!-- wp:post-featured-image {"className":%s} /-->', '<img' ),
			'the shape of a picture'          => array( '<!-- wp:post-featured-image {"aspectRatio":%s} /-->', '<img' ),
			'the place of a query'            => array( '<!-- wp:query {"query":{"perPage":1,"postType":"post","inherit":false,"gunnr":%s}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title /--><!-- /wp:post-template --></div><!-- /wp:query -->', 'Bread' ),
		);
	}

	/**
	 * Post content can hold any JSON, and WordPress passes it to block filters as it is.
	 *
	 * @dataProvider data_attributes_the_theme_reads
	 *
	 * @param string $markup   Block markup, with %s for the value.
	 * @param string $expected Part of the block that has to show.
	 */
	public function test_attributes_of_the_wrong_type_do_not_break_a_block( $markup, $expected ) {
		$story   = self::factory()->post->create( array( 'post_title' => 'Bread' ) );
		$picture = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg', $story );
		set_post_thumbnail( $story, $picture );
		$this->go_to( home_url( '/' ) );
		$GLOBALS['post'] = get_post( $story ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride -- Dynamic blocks read it.

		foreach ( array( '["a","b"]', '{"a":"b"}', '7', 'null' ) as $value ) {
			$this->assertStringContainsString( $expected, do_blocks( sprintf( $markup, $value ) ), "With $value" );
		}
	}

	/**
	 * The stylesheet closes up the header only where its Block Spacing is that of the pattern.
	 *
	 * @dataProvider header_parts
	 *
	 * @param string $name      Block name.
	 * @param string $class_name Class of the block.
	 * @param mixed  $gap       Block Spacing.
	 * @param bool   $is_marked Whether the part is marked.
	 */
	public function test_header_part_with_its_own_spacing_is_marked( $name, $class_name, $gap, $is_marked ) {
		$html = gunnr_keep_header_spacing(
			'<div class="first"><div class="second"></div></div>',
			array(
				'blockName' => $name,
				'attrs'     => array(
					'className' => $class_name,
					'style'     => array( 'spacing' => null === $gap ? array() : array( 'blockGap' => $gap ) ),
				),
			)
		);

		$this->assertSame( $is_marked ? '<div class="first gunnr-own-gap"><div class="second"></div></div>' : '<div class="first"><div class="second"></div></div>', $html );
	}

	/**
	 * Parts of the header, and their spacing.
	 *
	 * @return array[]
	 */
	public function header_parts() {
		return array(
			'row of the pattern'     => array( 'core/group', 'gunnr-bar-row', 'var:preset|spacing|40', false ),
			'row without a spacing'  => array( 'core/group', 'gunnr-bar-row', null, false ),
			'row'                    => array( 'core/group', 'gunnr-bar-row', '3rem', true ),
			'row with two values'    => array(
				'core/group',
				'gunnr-bar-row',
				array(
					'top'  => '0',
					'left' => '1rem',
				),
				true,
			),
			'tools, with a class'    => array( 'core/group', 'mine gunnr-tools', '0', true ),
			'another group'          => array( 'core/group', 'gunnr-card', '3rem', false ),
			'menu of the pattern'    => array( 'core/navigation', '', '1.5rem', false ),
			'menu'                   => array( 'core/navigation', '', 'var:preset|spacing|20', true ),
			'menu without a spacing' => array( 'core/navigation', '', null, false ),
		);
	}
}
