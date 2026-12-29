<?php
/**
 * Tests which stories the front page shows, and how it sizes the site title.
 *
 * @package Gunnr
 */

/**
 * Front page tests.
 */
class Gunnr_Front_Page_Test extends WP_UnitTestCase {

	/**
	 * Create stories, each a day newer than the one before.
	 *
	 * @param string[] $titles   Titles, the oldest first.
	 * @param int      $category Category ID. The default category when 0.
	 * @return int[] Post IDs by title.
	 */
	private function create_stories( $titles, $category = 0 ) {
		static $day = 0;

		$stories = array();
		foreach ( $titles as $title ) {
			++$day;
			$stories[ $title ] = self::factory()->post->create(
				array(
					'post_title'    => $title,
					'post_date'     => gmdate( 'Y-m-d H:i:s', strtotime( "2026-01-01 +$day days" ) ),
					'post_category' => $category ? array( $category ) : array(),
				)
			);
		}
		return $stories;
	}

	/**
	 * Print the markup of a pattern as it is now. The registry keeps the first
	 * version it reads, so the patterns are registered again.
	 *
	 * @param string $slug Pattern slug.
	 * @return string Block markup.
	 */
	private function pattern( $slug ) {
		foreach ( wp_get_theme()->get_block_patterns() as $pattern ) {
			if ( WP_Block_Patterns_Registry::get_instance()->is_registered( $pattern['slug'] ) ) {
				unregister_block_pattern( $pattern['slug'] );
			}
		}
		_register_theme_block_patterns();
		if ( function_exists( 'gunnr_unregister_shop_patterns' ) ) {
			gunnr_unregister_shop_patterns();
		}

		return WP_Block_Patterns_Registry::get_instance()->get_registered( "gunnr/$slug" )['content'];
	}

	/**
	 * Hide a story the way membership plugins do, in the SQL of every query.
	 *
	 * @param int $story Post ID.
	 */
	private function hide_story( $story ) {
		add_filter(
			'posts_where',
			static function ( $where ) use ( $story ) {
				global $wpdb;
				return $where . $wpdb->prepare( " AND {$wpdb->posts}.ID <> %d", $story );
			}
		);
	}

	/**
	 * A sticky story that the visitor may not see leaves the lead to the next one.
	 */
	public function test_a_hidden_sticky_story_does_not_empty_the_lead() {
		$stories = $this->create_stories( array( 'Open to all', 'Members only' ) );
		stick_post( $stories['Members only'] );
		$this->hide_story( $stories['Members only'] );

		$lead = $this->homepage( 'lead-split' );

		$this->assertStringContainsString( 'Open to all', $lead );
		$this->assertStringNotContainsString( 'Members only', $lead );
	}

	/**
	 * Visit the homepage and print a pattern on it.
	 *
	 * @param string $slug Pattern slug.
	 * @return string HTML.
	 */
	private function homepage( $slug = 'hidden-front-page' ) {
		$this->go_to( home_url( '/' ) );
		return do_blocks( $this->pattern( $slug ) );
	}

	/**
	 * List the headlines in a piece of HTML, in order.
	 *
	 * @param string $html HTML.
	 * @return string[]
	 */
	private function headlines( $html ) {
		preg_match_all( '#wp-block-post-title[^>]*>(?:<a[^>]*>)?([^<]+)#', $html, $found );
		return $found[1];
	}

	/**
	 * A site without categories has no rows for them, and no list repeats another.
	 */
	public function test_a_site_without_categories_shows_each_story_once() {
		$this->create_stories( array( 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight' ) );

		$html = $this->homepage();
		$this->assertSame( array( 'Eight', 'Seven', 'Six', 'Five', 'Four', 'Three', 'Two', 'One' ), $this->headlines( $html ) );
		preg_match_all( '#<h2[^>]*>([^<]+)</h2>#', $html, $headings );
		$this->assertSame( array( 'Latest stories', 'More stories', 'Sections', 'Latest' ), $headings[1] );
	}

	/**
	 * The list beside the lead starts with the newest story, which must not be the lead again.
	 */
	public function test_the_newest_sticky_story_leads_and_is_not_repeated_beside_it() {
		$stories = $this->create_stories( array( 'One', 'Two', 'Three', 'Four', 'Five' ) );
		stick_post( $stories['Two'] );
		stick_post( $stories['Three'] );
		$headlines = $this->headlines( $this->homepage( 'lead-story' ) );
		$this->assertSame( 'Three', $headlines[0] );
		$this->assertSame( 'Five', $headlines[1] );
		$this->assertCount( 1, array_keys( $headlines, 'Three', true ) );
	}

	/**
	 * A section row runs its own query, so it would start with the lead story again.
	 */
	public function test_a_section_row_leaves_out_the_lead_story() {
		$city = self::factory()->category->create( array( 'name' => 'City' ) );
		$this->create_stories( array( 'One', 'Two', 'Three', 'Four', 'Five', 'Six' ), $city );

		$html = $this->homepage();
		$row  = substr( $html, strpos( $html, '>City</h2>' ) );
		$this->assertSame( 'Six', $this->headlines( $html )[0] );
		$this->assertSame( 'Five', $this->headlines( $row )[0] );
	}

	/**
	 * A picture in a list of headlines does not count as shown, whatever style it has.
	 */
	public function test_a_styled_picture_in_the_latest_five_leaves_the_rows_below_alone() {
		$this->create_stories( array( 'One', 'Two', 'Three', 'Four', 'Five', 'Six' ) );
		$latest_five = str_replace( '"className":"gunnr-numbered-picture"', '"className":"gunnr-numbered-picture is-style-offset"', $this->pattern( 'latest-five' ), $styled );
		$this->assertSame( 1, $styled );

		$this->go_to( home_url( '/' ) );
		do_blocks( $latest_five );
		$this->assertSame( array( 'Six', 'Five' ), $this->headlines( $this->render_query( array( 'gunnr' => 'fresh' ) ) ) );
	}

	/**
	 * Rows follow how often a category is used. The default one is not a section,
	 * and neither is one that only has stories in the categories below it.
	 */
	public function test_section_rows_take_the_most_used_categories_in_turn() {
		$sections = array(
			'Food'    => 2,
			'City'    => 3,
			'Culture' => 2,
		);
		$parent   = self::factory()->category->create( array( 'name' => 'Empty' ) );
		foreach ( $sections as $name => $count ) {
			$category = self::factory()->category->create(
				array(
					'name'   => $name,
					'parent' => $parent,
				)
			);
			$this->create_stories( array_fill( 0, $count, $name ), $category );
		}
		$this->create_stories( array_fill( 0, 5, 'Loose' ) );

		$rows = array();
		for ( $position = 0; $position < 4; $position++ ) {
			$rows[] = gunnr_front_section( $position )['name'];
		}
		$this->assertSame( array( 'City', 'Culture', 'Food', 'Keep reading' ), $rows );
	}

	/**
	 * The opinion and long read rows show one category each. A second one with a
	 * usual name has no other place on the page than a section row.
	 */
	public function test_every_category_is_in_a_row_of_its_own() {
		$sections = array(
			'City'       => 6,
			'Interviews' => 5,
			'Opinion'    => 4,
			'Columns'    => 3,
			'Features'   => 2,
		);
		foreach ( $sections as $name => $count ) {
			$this->create_stories( array_fill( 0, $count, $name ), self::factory()->category->create( array( 'name' => $name ) ) );
		}

		$rows = array();
		foreach ( array( 'opinion', 'feature', 0, 1, 2 ) as $row ) {
			$rows[] = gunnr_front_section( $row )['name'];
		}
		$this->assertSame( array( 'Opinion', 'Features', 'City', 'Interviews', 'Columns' ), $rows );
	}

	/**
	 * Data for test_a_few_stories_are_shown_once().
	 *
	 * @return array[]
	 */
	public function data_small_sites() {
		return array(
			'one story'                 => array( 1, 0, array( 'One' ) ),
			'one story, sticky'         => array( 1, 1, array( 'One' ) ),
			'two stories, one sticky'   => array( 2, 1, array( 'One', 'Two' ) ),
			'two stories, both sticky'  => array( 2, 2, array( 'Two', 'One' ) ),
			'three stories'             => array( 3, 0, array( 'Three', 'Two', 'One' ) ),
			'three stories, one sticky' => array( 3, 1, array( 'One', 'Three', 'Two' ) ),
			'three stories, two sticky' => array( 3, 2, array( 'Two', 'Three', 'One' ) ),
			'three stories, all sticky' => array( 3, 3, array( 'Three', 'Two', 'One' ) ),
			'six stories'               => array( 6, 0, array( 'Six', 'Five', 'Four', 'Three', 'Two', 'One' ) ),
			'six stories, one sticky'   => array( 6, 1, array( 'One', 'Six', 'Five', 'Four', 'Three', 'Two' ) ),
			'six stories, two sticky'   => array( 6, 2, array( 'Two', 'Six', 'Five', 'Four', 'Three', 'One' ) ),
			'six stories, all sticky'   => array( 6, 6, array( 'Six', 'Five', 'Four', 'Three', 'Two', 'One' ) ),
		);
	}

	/**
	 * With so few stories, the rows below the lead could only repeat them.
	 * WordPress adds sticky stories even to a query that is meant to find none.
	 *
	 * @dataProvider data_small_sites
	 *
	 * @param int      $count    Number of stories.
	 * @param int      $sticky   How many of them are sticky, the oldest first.
	 * @param string[] $expected Headlines of the lead and the list beside it.
	 */
	public function test_a_few_stories_are_shown_once( $count, $sticky, $expected ) {
		$stories = $this->create_stories( array_slice( array( 'One', 'Two', 'Three', 'Four', 'Five', 'Six' ), 0, $count ) );
		array_map( 'stick_post', array_slice( $stories, 0, $sticky ) );

		$html = $this->homepage();
		$this->assertSame( $expected, array_slice( $this->headlines( $html ), 0, $count ) );
		$this->assertStringNotContainsString( '>More stories</h2>', $html );
		$this->assertStringNotContainsString( '>Editor’s picks</h2>', $html );
		if ( $count < 5 ) {
			$this->assertCount( $count, $this->headlines( $html ) );
		}
	}

	/**
	 * A template saved while the site was empty keeps the notice in it.
	 */
	public function test_an_empty_front_page_says_so_until_there_is_a_story() {
		$saved = $this->pattern( 'hidden-front-page' );
		$html  = $this->homepage();
		$this->assertStringContainsString( 'No stories yet.', $html );
		$this->assertStringNotContainsString( 'gunnr-filled', $html );

		$this->create_stories( array( 'One' ) );
		$this->assertStringNotContainsString( 'gunnr-no-stories', do_blocks( $saved ) );
	}

	/**
	 * The box links to the sign-up page, so it needs one that readers can open.
	 */
	public function test_the_newsletter_box_needs_a_published_page() {
		$this->create_stories( array_fill( 0, 8, 'Story' ) );
		$this->assertStringNotContainsString( 'Get the newsletter', $this->homepage( 'more-and-picks' ) );

		$page = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_name'   => 'newsletter',
				'post_status' => 'draft',
			)
		);
		$this->assertStringNotContainsString( 'Get the newsletter', $this->homepage( 'more-and-picks' ) );

		wp_update_post(
			array(
				'ID'          => $page,
				'post_status' => 'publish',
			)
		);
		$html = $this->homepage( 'more-and-picks' );
		$this->assertStringContainsString( 'Get the newsletter', $html );
		$this->assertStringContainsString( 'href="' . esc_url( get_permalink( $page ) ) . '"', $html );
	}

	/**
	 * Related stories come from the category of the story, not from the whole site.
	 */
	public function test_related_stories_share_a_category() {
		$food  = self::factory()->category->create( array( 'name' => 'Food' ) );
		$story = $this->create_stories( array( 'Bread', 'Soup' ), $food )['Bread'];
		$this->create_stories( array( 'Bridge' ) );

		$this->go_to( get_permalink( $story ) );
		$headlines = $this->headlines( do_blocks( $this->pattern( 'related' ) ) );
		$this->assertContains( 'Soup', $headlines );
		$this->assertNotContains( 'Bridge', $headlines );
	}

	/**
	 * Print a list of headlines from a Query block with a place on the page.
	 *
	 * @param array  $settings Query settings that differ from a new block.
	 * @param string $after    Blocks that follow the list, inside the Query block.
	 * @return string HTML.
	 */
	private function render_query( $settings, $after = '' ) {
		$query = array_merge(
			array(
				'perPage'  => 2,
				'offset'   => 0,
				'postType' => 'post',
				'order'    => 'desc',
				'orderBy'  => 'date',
				'exclude'  => array(),
				'sticky'   => 'ignore',
				'inherit'  => false,
			),
			$settings
		);
		$block = wp_json_encode(
			array(
				'queryId' => 1,
				'query'   => $query,
			)
		);
		return do_blocks( '<!-- wp:query ' . $block . ' --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-title /--><!-- wp:post-featured-image /--><!-- /wp:post-template -->' . $after . '</div><!-- /wp:query -->' );
	}

	/**
	 * Nobody picked the newest stories, so they do not fill the places that are left.
	 */
	public function test_editors_picks_are_the_other_sticky_stories_alone() {
		$stories = $this->create_stories( array( 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight' ) );
		stick_post( $stories['Two'] );
		stick_post( $stories['Four'] );
		stick_post( $stories['Six'] );

		$html = $this->homepage( 'lead-story' ) . do_blocks( $this->pattern( 'more-and-picks' ) );
		$this->assertSame( 'Six', $this->headlines( $html )[0] );
		$rail = substr( $html, strpos( $html, 'Editor’s picks' ) );
		$this->assertSame( array( 'Four', 'Two' ), $this->headlines( $rail ) );
	}

	/**
	 * The lead is a sticky story too, and it is not a pick.
	 */
	public function test_editors_picks_without_stories_leave_no_heading() {
		stick_post( $this->create_stories( array( 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight' ) )['Two'] );
		self::factory()->post->create(
			array(
				'post_type' => 'page',
				'post_name' => 'newsletter',
			)
		);

		$html = $this->homepage();
		$this->assertStringNotContainsString( 'Editor’s picks', $html );
		$this->assertStringContainsString( '>More stories</h2>', $html );
		$this->assertStringContainsString( 'Get the newsletter', $html );
	}

	/**
	 * The opinion row shows portraits, not the pictures of its stories.
	 */
	public function test_a_story_in_the_opinion_row_is_not_a_pick_as_well() {
		$opinion = self::factory()->category->create( array( 'name' => 'Opinion' ) );
		$stories = $this->create_stories( array( 'Zero', 'One' ) ) + $this->create_stories( array( 'Column' ), $opinion ) + $this->create_stories( array( 'Two', 'Three', 'Four', 'Five', 'Six' ) );
		stick_post( $stories['Zero'] );
		stick_post( $stories['Column'] );
		stick_post( $stories['Six'] );

		$html = $this->homepage();
		$this->assertStringContainsString( '>Opinion</h2>', $html );
		$rail = substr( $html, strpos( $html, 'Editor’s picks' ) );
		$this->assertSame( array( 'Zero' ), $this->headlines( $rail ) );
	}

	/**
	 * A reader at the bottom of the page is promised more, not the top again.
	 */
	public function test_more_stories_go_on_after_the_lead_and_the_latest_five() {
		$city    = self::factory()->category->create( array( 'name' => 'City' ) );
		$stories = $this->create_stories( array( 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine' ), $city );
		stick_post( $stories['Two'] );

		$html = $this->homepage();
		$this->assertStringContainsString( '>City</h2>', $html );
		$more = substr( $html, strpos( $html, '>More stories</h2>' ) );
		$this->assertSame( array( 'Four', 'Three', 'One' ), $this->headlines( $more ) );
	}

	/**
	 * The picture in the numbered list is hidden as a rule, so an editor may take it out.
	 */
	public function test_more_stories_know_the_latest_ones_by_their_headlines() {
		$this->create_stories( array( 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven' ) );
		$latest_five = preg_replace( '#<!-- wp:post-featured-image .*?/-->#', '', $this->pattern( 'latest-five' ), -1, $removed );
		$this->assertSame( 1, $removed );

		$this->go_to( home_url( '/' ) );
		do_blocks( $latest_five );
		$this->assertSame( array( 'Two', 'One' ), $this->headlines( $this->render_query( array( 'gunnr' => 'more' ) ) ) );
	}

	/**
	 * A template saved in the Site Editor holds a copy of the pattern.
	 */
	public function test_a_saved_lead_follows_the_sticky_story() {
		$stories = $this->create_stories( array( 'One', 'Two', 'Three' ) );
		$saved   = $this->pattern( 'lead-split' );
		$this->go_to( home_url( '/' ) );
		$this->assertSame( array( 'Three' ), $this->headlines( do_blocks( $saved ) ) );

		stick_post( $stories['One'] );
		$this->assertSame( array( 'One' ), $this->headlines( do_blocks( $saved ) ) );
	}

	/**
	 * Data for test_settings_of_a_query_block_count().
	 *
	 * @return array[]
	 */
	public function data_query_settings() {
		return array(
			'an offset in a section row'              => array( 'fresh', array( 'offset' => 2 ), array( 'Four', 'Three' ) ),
			'an offset in the lead'                   => array(
				'lead',
				array(
					'offset' => 1,
					'sticky' => '',
				),
				array( 'Six', 'Five' ),
			),
			'an order'                                => array( 'latest', array( 'order' => 'asc' ), array( 'Zero', 'One' ) ),
			'an excluded story'                       => array( 'fresh', array( 'exclude' => array( 'Six' ) ), array( 'Five', 'Four' ) ),
			'sticky stories left out'                 => array(
				'fresh',
				array(
					'sticky' => 'exclude',
					'offset' => 3,
				),
				array( 'Two', 'One' ),
			),
			'sticky stories left out of the picks'    => array( 'picks', array( 'sticky' => 'exclude' ), array( 'Six', 'Five' ) ),
			'sticky stories only'                     => array( 'fresh', array( 'sticky' => 'only' ), array( 'Three' ) ),
			'sticky stories in no special place'      => array( 'lead', array( 'sticky' => 'ignore' ), array( 'Six', 'Five' ) ),
			'a lead from a category with none sticky' => array(
				'lead',
				array(
					'sticky'   => '',
					'taxQuery' => array( 'include' => array( 'category' => 'Food' ) ),
				),
				array( 'Six', 'Five' ),
			),
			'a category for a row that had none'      => array( 'spare', array( 'taxQuery' => array( 'include' => array( 'category' => 'Food' ) ) ), array( 'Six', 'Five' ) ),
		);
	}

	/**
	 * What an editor sets in a block of the theme works as in any Query block.
	 *
	 * @dataProvider data_query_settings
	 *
	 * @param string   $place    Place on the page.
	 * @param array    $settings Query settings, with names for IDs.
	 * @param string[] $expected Headlines.
	 */
	public function test_settings_of_a_query_block_count( $place, $settings, $expected ) {
		$food    = self::factory()->category->create( array( 'name' => 'Food' ) );
		$stories = $this->create_stories( array( 'Zero', 'One', 'Two', 'Three', 'Four' ) ) + $this->create_stories( array( 'Five', 'Six' ), $food );
		stick_post( $stories['Three'] );
		if ( isset( $settings['exclude'] ) ) {
			$settings['exclude'] = array( $stories['Six'] );
		}
		if ( isset( $settings['taxQuery'] ) ) {
			$settings['taxQuery'] = array( 'include' => array( 'category' => array( $food ) ) );
		}

		$this->go_to( home_url( '/' ) );
		$this->assertSame( $expected, $this->headlines( $this->render_query( array( 'gunnr' => $place ) + $settings ) ) );
	}

	/**
	 * WordPress ignores the stories to leave out in a query for sticky stories only.
	 */
	public function test_a_row_of_sticky_stories_leaves_out_the_lead() {
		$stories = $this->create_stories( array( 'One', 'Two', 'Three', 'Four', 'Five' ) );
		stick_post( $stories['One'] );
		stick_post( $stories['Three'] );
		$sticky_only = array(
			'gunnr'  => 'fresh',
			'sticky' => 'only',
		);

		$this->homepage( 'lead-split' );
		$this->assertSame( array( 'One' ), $this->headlines( $this->render_query( $sticky_only ) ) );
	}

	/**
	 * Data for test_a_list_with_pages_goes_on_where_the_page_before_ended().
	 *
	 * @return array[]
	 */
	public function data_lists_with_pages() {
		return array(
			'a section row' => array( 'fresh', 'ignore', array( 'Three', 'Two', 'One' ) ),
			'a second lead' => array( 'lead', '', array( 'Four', 'Three', 'One' ) ),
		);
	}

	/**
	 * The page numbers come from a query of their own, which runs once the stories
	 * of the list count as shown.
	 *
	 * @dataProvider data_lists_with_pages
	 *
	 * @param string   $place    Place on the page.
	 * @param string   $sticky   Setting for sticky stories.
	 * @param string[] $expected Headlines on the second page.
	 */
	public function test_a_list_with_pages_goes_on_where_the_page_before_ended( $place, $sticky, $expected ) {
		$stories = $this->create_stories( array( 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven' ) );
		stick_post( $stories['Two'] );
		stick_post( $stories['Seven'] );

		$this->homepage( 'lead-split' );
		$_GET['query-1-page'] = 2;
		$html                 = $this->render_query(
			array(
				'gunnr'   => $place,
				'sticky'  => $sticky,
				'perPage' => 3,
			),
			'<!-- wp:query-pagination --><div><!-- wp:query-pagination-numbers /--></div><!-- /wp:query-pagination -->'
		);
		unset( $_GET['query-1-page'] );

		$this->assertSame( $expected, $this->headlines( $html ) );
		preg_match_all( '#page-numbers[^>]*>(\d+)<#', $html, $numbers );
		$this->assertSame( array( '1', '2' ), $numbers[1] );
	}

	/**
	 * Data for test_the_editor_previews_the_stories_of_the_site().
	 *
	 * @return array[]
	 */
	public function data_previews() {
		return array(
			'lead'   => array( 'lead', array( 'ignore_sticky' => false ), array( 'Three', 'Two' ) ),
			'latest' => array( 'latest', array(), array( 'Nine', 'Eight' ) ),
			'picks'  => array( 'picks', array( 'sticky' => true ), array( 'Two' ) ),
			'more'   => array( 'more', array(), array( 'Four', 'Two' ) ),
		);
	}

	/**
	 * The editor gets the stories of a Query block from the REST API, and sends its
	 * place on the page along.
	 *
	 * @dataProvider data_previews
	 *
	 * @param string   $place    Place on the page.
	 * @param array    $sticky   What the editor sends for the sticky setting of the block.
	 * @param string[] $expected Headlines.
	 */
	public function test_the_editor_previews_the_stories_of_the_site( $place, $sticky, $expected ) {
		$stories = $this->create_stories( array( 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine' ) );
		stick_post( $stories['Two'] );
		stick_post( $stories['Three'] );

		$request = new WP_REST_Request( 'GET', '/wp/v2/posts' );
		$request->set_query_params(
			$sticky + array(
				'offset'   => 0,
				'per_page' => 2,
				'gunnr'    => $place,
			)
		);
		$titles = array_column( rest_do_request( $request )->get_data(), 'title' );
		$this->assertSame( $expected, wp_list_pluck( $titles, 'rendered' ) );
	}

	/**
	 * The preview leaves out the lead that this visitor gets, not a story that is hidden from them.
	 */
	public function test_the_preview_counts_past_a_hidden_story() {
		$stories = $this->create_stories( array( 'One', 'Two', 'Members only' ) );
		$this->hide_story( $stories['Members only'] );

		$request = new WP_REST_Request( 'GET', '/wp/v2/posts' );
		$request->set_query_params( array( 'gunnr' => 'latest' ) );
		$titles = array_column( rest_do_request( $request )->get_data(), 'title' );

		$this->assertSame( array( 'One' ), wp_list_pluck( $titles, 'rendered' ) );
	}

	/**
	 * Data for test_the_site_title_is_measured_by_its_longest_line_and_word().
	 *
	 * @return array[]
	 */
	public function data_site_titles() {
		return array(
			'one line'                           => array( 'Gunnr', 5, 5 ),
			'twelve letters stay on one line'    => array( 'Harbor Notes', 12, 6 ),
			'a longer name breaks in the middle' => array( 'The Harbor Side Review', 11, 6 ),
			'one long word cannot break'         => array( 'Neighborhoodly', 14, 14 ),
			'two wide letters count as three'    => array( 'Mow', 4, 4 ),
			'an entity is one letter'            => array( 'Salt &amp; Ink', 10, 4 ),
			'a less-than sign starts no tag'     => array( 'I &lt;3 Music', 10, 5 ),
		);
	}

	/**
	 * The stylesheet divides the width of the page by these numbers.
	 *
	 * @dataProvider data_site_titles
	 *
	 * @param string $name    Site title.
	 * @param int    $letters Letters in the longest line.
	 * @param int    $word    Letters in the longest word.
	 */
	public function test_the_site_title_is_measured_by_its_longest_line_and_word( $name, $letters, $word ) {
		update_option( 'blogname', $name );

		$this->assertSame( ":root{--gunnr-letters:$letters;--gunnr-word:$word}", gunnr_name_styles() );
	}

	/**
	 * The block of color in the header fits the lines, and the link holds them both.
	 */
	public function test_the_site_title_is_printed_in_its_lines() {
		update_option( 'blogname', 'Salt &amp; Ink of the Harbor' );
		$title = do_blocks( '<!-- wp:site-title /-->' );

		$this->assertStringContainsString( '><span class="gunnr-name-line">Salt &amp; Ink</span> <span class="gunnr-name-line">of the Harbor</span></a>', $title );
	}

	/**
	 * An ampersand is one letter where the title breaks too, not the five of its entity.
	 */
	public function test_the_site_title_breaks_by_its_letters() {
		update_option( 'blogname', 'Ash &amp; Oak Quarterly' );

		$this->assertStringContainsString( '<span class="gunnr-name-line">Ash &amp; Oak</span> <span class="gunnr-name-line">Quarterly</span>', do_blocks( '<!-- wp:site-title /-->' ) );
	}
}
