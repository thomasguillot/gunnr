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
		gunnr_demo_folder( 'two-blocks-over' );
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
