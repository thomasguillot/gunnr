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
