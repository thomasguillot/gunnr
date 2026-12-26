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
			unregister_block_pattern( $pattern['slug'] );
		}
		_register_theme_block_patterns();

		return WP_Block_Patterns_Registry::get_instance()->get_registered( "gunnr/$slug" )['content'];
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
		$this->assertSame( array( 'City', 'Culture', 'Food', 'More stories' ), $rows );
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
	 * With three stories, every row after the lead could only repeat them.
	 */
	public function test_a_few_stories_are_shown_once() {
		$this->create_stories( array( 'One', 'Two', 'Three' ) );

		$html = $this->homepage();
		$this->assertSame( array( 'Three', 'Two', 'One' ), $this->headlines( $html ) );
		$this->assertStringNotContainsString( 'is-style-section">Latest</h2>', $html );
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
		$this->assertStringNotContainsString( 'Get the newsletter', $this->homepage( 'latest-and-picks' ) );

		$page = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_name'   => 'newsletter',
				'post_status' => 'draft',
			)
		);
		$this->assertStringNotContainsString( 'Get the newsletter', $this->homepage( 'latest-and-picks' ) );

		wp_update_post(
			array(
				'ID'          => $page,
				'post_status' => 'publish',
			)
		);
		$html = $this->homepage( 'latest-and-picks' );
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
	 * Data for test_the_site_title_is_measured_by_its_longest_line().
	 *
	 * @return array[]
	 */
	public function data_site_titles() {
		return array(
			'one line'                           => array( 'Gunnr', 5 ),
			'twelve letters stay on one line'    => array( 'Harbor Notes', 12 ),
			'a longer name breaks in the middle' => array( 'The Harbor Side Review', 11 ),
			'one long word cannot break'         => array( 'Neighborhoodly', 14 ),
			'two wide letters count as three'    => array( 'Mow', 4 ),
			'an entity is one letter'            => array( 'Salt &amp; Ink', 10 ),
			'a less-than sign starts no tag'     => array( 'I &lt;3 Music', 10 ),
		);
	}

	/**
	 * The stylesheet divides the width of the page by this number.
	 *
	 * @dataProvider data_site_titles
	 *
	 * @param string $name    Site title.
	 * @param int    $letters Letters in the longest line.
	 */
	public function test_the_site_title_is_measured_by_its_longest_line( $name, $letters ) {
		update_option( 'blogname', $name );

		$this->assertSame( ":root{--gunnr-letters:$letters}", gunnr_name_styles() );
	}
}
