<?php
/**
 * Tests that the demo seed knows what it has made, and stays out of the way of everything else.
 *
 * @package Gunnr
 */

/**
 * Demo seed tests.
 */
class Gunnr_Demo_Test extends WP_UnitTestCase {

	/**
	 * Load what the seeds share.
	 */
	public static function set_up_before_class() {
		parent::set_up_before_class();
		require_once dirname( __DIR__, 2 ) . '/demo/helpers.php';
		require_once __DIR__ . '/class-wp-cli.php';
	}

	/**
	 * Data for test_a_run_that_stops_leaves_nothing_without_a_mark().
	 *
	 * @return array[] What the seed creates, the first hook after that, and the kind of meta.
	 */
	public function data_creations() {
		$page = array(
			'post_type'  => 'page',
			'post_title' => 'About',
			'post_name'  => 'about',
		);
		return array(
			'page'    => array( static fn() => gunnr_demo_post( 'page-about', $page ), 'save_post', 'post' ),
			'picture' => array( static fn() => gunnr_demo_image( 'cabbage', 'Drawing of a cabbage' ), 'add_attachment', 'post' ),
			'writer'  => array( static fn() => gunnr_demo_author( 'walt', array( 'Walt', 'Pembry', 'Walks.' ) ), 'user_register', 'user' ),
			'section' => array( static fn() => gunnr_demo_section( 'Eat', 'eat', 'Where to sit down.' ), 'create_term', 'term' ),
			'tag'     => array( static fn() => gunnr_demo_tags( self::factory()->post->create(), array( 'lunch' ) ), 'create_term', 'term' ),
			'comment' => array( static fn() => gunnr_demo_comment( 'c1', array( 'comment_content' => 'Two herons.' ) ), 'wp_insert_comment', 'comment' ),
		);
	}

	/**
	 * What has no mark counts as the owner's, so the next run would never clean it up.
	 *
	 * @dataProvider data_creations
	 *
	 * @param callable $create Creates one thing.
	 * @param string   $hook   Where the run stops.
	 * @param string   $kind   Kind of meta.
	 */
	public function test_a_run_that_stops_leaves_nothing_without_a_mark( $create, $hook, $kind ) {
		gunnr_demo_folder( 'away' );
		$left_behind = 0;
		$stop        = static function ( $id ) use ( &$left_behind ) {
			$left_behind = $id;
			throw new RuntimeException( 'Stopped.' );
		};

		add_action( $hook, $stop );
		try {
			$create();
		} catch ( RuntimeException $stopped ) {
			remove_action( $hook, $stop );
		}
		$this->remove_added_uploads();

		$this->assertGreaterThan( 0, $left_behind );
		$this->assertNotEmpty( get_metadata( $kind, $left_behind, GUNNR_DEMO_META, true ) );
	}

	/**
	 * The seed deletes what another magazine has left, on a site that may have its own content.
	 */
	public function test_cleaning_up_takes_only_what_the_seed_made() {
		$mark   = static fn( $key ) => array( GUNNR_DEMO_META => $key );
		$owner  = self::factory()->user->create( array( 'role' => 'author' ) );
		$admin  = self::factory()->user->create(
			array(
				'role'       => 'administrator',
				'meta_input' => $mark( 'author-ada' ),
			)
		);
		$writer = gunnr_demo_author( 'walt', array( 'Walt', 'Pembry', 'Walks.' ) );
		$story  = self::factory()->post->create( array( 'post_author' => $owner ) );
		$page   = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$stale  = self::factory()->post->create( array( 'meta_input' => $mark( 'post-stale' ) ) );

		$comment  = self::factory()->comment->create( array( 'comment_post_ID' => $story ) );
		$category = self::factory()->category->create();
		$tag      = self::factory()->tag->create();
		$shared   = gunnr_demo_term( 'Lunch', 'post_tag', 'tag' )['term_id'];
		$section  = gunnr_demo_term( 'Eat', 'category', 'section-eat' )['term_id'];
		$unused   = gunnr_demo_term( 'Walks', 'category', 'section-walks' )['term_id'];
		wp_set_post_terms( $story, array( $shared ), 'post_tag' );
		wp_set_post_terms( $story, array( $section ), 'category' );

		gunnr_demo_clean(
			array(
				'categories' => array(),
				'comments'   => array(),
			),
			array(),
			array()
		);

		$this->assertNotFalse( get_userdata( $owner ), 'An account of the owner is gone.' );
		$this->assertNotFalse( get_userdata( $admin ), 'An administrator is gone.' );
		$this->assertSame( 'publish', get_post_status( $story ), 'A story of the owner is gone.' );
		$this->assertSame( 'publish', get_post_status( $page ), 'A page of the owner is gone.' );
		$this->assertNotNull( get_comment( $comment ), 'A comment of the owner is gone.' );
		$this->assertNotNull( term_exists( $category, 'category' ), 'A category of the owner is gone.' );
		$this->assertNotNull( term_exists( $tag, 'post_tag' ), 'A tag of the owner is gone.' );
		$this->assertNotNull( term_exists( $shared, 'post_tag' ), 'A tag that the owner uses is gone.' );
		$this->assertNotNull( term_exists( $section, 'category' ), 'A section that the owner uses is gone.' );

		$this->assertFalse( get_userdata( $writer ) );
		$this->assertSame( 'trash', get_post_status( $stale ) );
		$this->assertNull( term_exists( $unused, 'category' ) );
	}

	/**
	 * What the seed marks as its own, a later run may delete, so it must take nothing over.
	 */
	public function test_nothing_that_the_owner_made_becomes_the_demos() {
		$account  = self::factory()->user->create(
			array(
				'user_login'   => 'gunnr-demo-walt',
				'display_name' => 'Walter',
				'role'         => 'author',
			)
		);
		$category = self::factory()->category->create(
			array(
				'name' => 'Food',
				'slug' => 'eat',
			)
		);
		$tag      = self::factory()->tag->create( array( 'name' => 'lunch' ) );
		$picture  = self::factory()->post->create(
			array(
				'post_type'   => 'attachment',
				'post_status' => 'inherit',
			)
		);
		$keeper   = gunnr_demo_author( 'minh', array( 'Minh', 'Averill', 'Cooks.' ) );
		$writer   = gunnr_demo_author( 'walt', array( 'Walt', 'Pembry', 'Walks.' ) );
		$this->assertNotSame( $account, $writer );
		$this->assertSame( $category, gunnr_demo_section( 'Eat', 'eat', 'Where to sit down.' ) );
		$story = self::factory()->post->create( array( 'post_author' => $writer ) );
		gunnr_demo_tags( $story, array( 'lunch' ) );
		wp_set_post_terms( $story, array(), 'post_tag' );

		$parent = gunnr_demo_term( 'Walks', 'category', 'section-walks' )['term_id'];
		$child  = self::factory()->category->create( array( 'parent' => $parent ) );
		$binned = gunnr_demo_term( 'ferry', 'post_tag', 'tag' )['term_id'];
		$thrown = self::factory()->post->create();
		wp_set_post_terms( $thrown, array( $binned ), 'post_tag' );
		wp_trash_post( $thrown );

		gunnr_demo_clean(
			array(
				'categories' => array(),
				'comments'   => array(),
			),
			array(),
			array( $keeper )
		);

		$this->assertSame( 'Walter', get_userdata( $account )->display_name, 'An account of the owner was taken over.' );
		$this->assertNotNull( term_exists( $category, 'category' ), 'A category of the owner was taken over.' );
		$this->assertNotNull( term_exists( $tag, 'post_tag' ), 'A tag of the owner was taken over.' );
		$this->assertNotNull( get_post( $picture ), 'A picture of the owner is gone.' );
		$this->assertNotNull( term_exists( $parent, 'category' ), 'A section with a category of the owner below it is gone.' );
		$this->assertSame( $parent, get_category( $child )->parent );
		$this->assertSame( 'publish', get_post_status( $story ), 'A story under a demo writer is gone.' );
		$this->assertSame( $keeper, (int) get_post( $story )->post_author );
		$this->assertNotNull( term_exists( $binned, 'post_tag' ), 'A tag of a story in the trash is gone.' );
	}

	/**
	 * A revision holds what a demo page said before, and the history of the owner's pages is theirs.
	 */
	public function test_the_demo_drops_the_revisions_of_its_own_pages_only() {
		$demo  = gunnr_demo_post(
			'page-about',
			array(
				'post_type'  => 'page',
				'post_title' => 'About',
				'post_name'  => 'about',
			)
		);
		$owned = self::factory()->post->create( array( 'post_type' => 'page' ) );
		foreach ( array( $demo, $owned ) as $id ) {
			wp_update_post(
				array(
					'ID'           => $id,
					'post_content' => 'Before.',
				)
			);
		}

		gunnr_demo_forget_revisions( array( $demo, $owned ) );

		$this->assertSame( array(), wp_get_post_revisions( $demo, array( 'check_enabled' => false ) ) );
		$this->assertNotEmpty( wp_get_post_revisions( $owned, array( 'check_enabled' => false ) ) );
	}

	/**
	 * Make a page and give the site a footer that lists it.
	 *
	 * @param string[] $slugs Pages in the footer.
	 * @param string   $label What the menu calls the page.
	 */
	private function seed_footer( $slugs, $label = 'About' ) {
		$page = gunnr_demo_post(
			'page-about',
			array(
				'post_type'  => 'page',
				'post_title' => 'About',
				'post_name'  => 'about',
			)
		);
		gunnr_demo_footer(
			array(
				'pages'  => array( 'about' => $label ),
				'footer' => $slugs,
			),
			array( 'about' => $page )
		);
	}

	/**
	 * The footer lists the pages of the magazine once, however often it is seeded, and goes with the magazine.
	 */
	public function test_the_footer_menu_comes_once_and_goes_with_its_magazine() {
		gunnr_demo_folder( 'away' );
		$count = static fn( $type ) => count( get_posts( array( 'post_type' => $type ) ) );
		$menu  = self::factory()->post->create( array( 'post_type' => 'wp_navigation' ) );
		self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'Not in the footer',
			)
		);

		$this->seed_footer( array( 'about' ) );
		$this->seed_footer( array( 'about' ) );
		$this->assertSame( 2, $count( 'wp_navigation' ) );
		$this->assertSame( 1, $count( 'wp_template_part' ) );
		$this->assertSame( $menu, get_posts( array( 'post_type' => 'wp_navigation' ) )[0]->ID, 'The header would show the menu of the footer.' );
		$footer = do_blocks( '<!-- wp:template-part {"slug":"footer","theme":"gunnr"} /-->' );
		$this->assertStringContainsString( '>About<', $footer );
		$this->assertStringNotContainsString( 'Not in the footer', $footer );

		$this->seed_footer( array() );
		$this->assertSame( 1, $count( 'wp_navigation' ) );
		$this->assertSame( 0, $count( 'wp_template_part' ) );
	}

	/**
	 * What somebody has changed in the Site Editor is theirs, in this magazine and the next.
	 *
	 * @testWith ["wp_template_part"]
	 *           ["wp_navigation"]
	 *
	 * @param string $type What they have changed.
	 */
	public function test_an_edited_footer_stays_with_its_menu( $type ) {
		gunnr_demo_folder( 'away' );
		$read = static function () {
			return wp_list_pluck( get_posts( array( 'post_type' => array( 'wp_template_part', 'wp_navigation' ) ) ), 'post_content', 'ID' );
		};
		$this->seed_footer( array( 'about' ) );
		wp_update_post(
			array(
				'ID'           => get_posts( array( 'post_type' => $type ) )[0]->ID,
				'post_content' => '<!-- wp:paragraph --><p>Ours.</p><!-- /wp:paragraph -->',
			)
		);
		$edited = $read();
		$this->assertCount( 2, $edited );

		WP_CLI::$warnings = array();
		$this->seed_footer( array( 'about' ) );
		$this->assertSame( $edited, $read(), 'Seeding again has changed it.' );
		$this->seed_footer( array() );
		$this->assertSame( $edited, $read(), 'Seeding another magazine has changed it.' );
		$this->assertCount( 2, WP_CLI::$warnings, 'The seed has not said so.' );
	}

	/**
	 * The trash is the way back to the footer of the demo.
	 */
	public function test_an_edited_menu_in_the_trash_is_written_again() {
		gunnr_demo_folder( 'away' );
		$this->seed_footer( array( 'about' ) );
		$menu   = get_posts( array( 'post_type' => 'wp_navigation' ) )[0];
		$seeded = $menu->post_content;
		wp_update_post(
			array(
				'ID'           => $menu->ID,
				'post_content' => '<!-- wp:paragraph --><p>Ours.</p><!-- /wp:paragraph -->',
			)
		);
		wp_trash_post( $menu->ID );

		WP_CLI::$warnings = array();
		$this->seed_footer( array( 'about' ) );
		$this->assertSame( array(), WP_CLI::$warnings );
		$menus = get_posts( array( 'post_type' => 'wp_navigation' ) );
		$this->assertCount( 1, $menus );
		$this->assertSame( $seeded, $menus[0]->post_content );
	}

	/**
	 * The next run has to go on where one has stopped.
	 *
	 * @testWith ["wp_navigation"]
	 *           ["wp_template_part"]
	 *
	 * @param string $type What the run has just written when it stops.
	 */
	public function test_a_run_that_stops_does_not_take_its_own_footer_for_an_edited_one( $type ) {
		gunnr_demo_folder( 'away' );
		$this->seed_footer( array( 'about' ) );
		$stop = static function () {
			throw new RuntimeException( 'Stopped.' );
		};
		add_action( 'save_post_' . $type, $stop );
		$stopped = false;
		try {
			$this->seed_footer( array( 'about' ), 'About us' );
		} catch ( RuntimeException $exception ) {
			$stopped = true;
		}
		remove_action( 'save_post_' . $type, $stop );
		$this->assertTrue( $stopped );

		WP_CLI::$warnings = array();
		$this->seed_footer( array( 'about' ), 'The team' );
		$this->assertSame( array(), WP_CLI::$warnings );
		$this->assertStringContainsString( 'The team', get_posts( array( 'post_type' => 'wp_navigation' ) )[0]->post_content );
	}

	/**
	 * A section of the magazine may have the address of one that the owner has made.
	 */
	public function test_a_category_of_the_owner_is_used_as_it_is() {
		$owned = self::factory()->category->create(
			array(
				'name'        => 'Food',
				'slug'        => 'eat',
				'description' => 'Ours.',
			)
		);

		$this->assertSame( $owned, gunnr_demo_section( 'Eat', 'eat', 'Where to sit down.' ) );
		$this->assertSame( 'Food', get_term( $owned )->name );
		$this->assertSame( 'Ours.', get_term( $owned )->description );
	}

	/**
	 * WordPress lets a page and a story have one address, and shows the page.
	 *
	 * @testWith ["post", "page"]
	 *           ["page", "post"]
	 *
	 * @param string $own  Type of what the owner has.
	 * @param string $demo Type of what the demo adds.
	 */
	public function test_the_demo_hides_nothing_at_the_same_address( $own, $demo ) {
		$this->set_permalink_structure( '/%postname%/' );
		$owned = self::factory()->post->create(
			array(
				'post_type' => $own,
				'post_name' => 'about',
			)
		);
		$args  = array(
			'post_type'  => $demo,
			'post_title' => 'About',
			'post_name'  => 'about',
		);

		$first = gunnr_demo_post( 'about', $args );
		$again = gunnr_demo_post( 'about', $args );

		$this->assertSame( $first, $again );
		$this->assertSame( home_url( '/about-2/' ), get_permalink( $again ) );
		$this->go_to( home_url( '/about/' ) );
		$this->assertSame( $owned, get_queried_object_id() );
	}
}
