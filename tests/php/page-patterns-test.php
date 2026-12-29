<?php
/**
 * Tests the patterns that are a full page: the template that such a page gets, and its stylesheet.
 *
 * @package Gunnr
 */

/**
 * Full page pattern tests.
 */
class Gunnr_Page_Patterns_Test extends WP_UnitTestCase {

	const OPENING = '<!-- wp:group {"className":"gunnr-page-part gunnr-opening"} --><div class="wp-block-group gunnr-page-part gunnr-opening"><!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Write to us</h1><!-- /wp:heading --></div><!-- /wp:group -->';

	const TEXT = '<!-- wp:paragraph --><p>Text</p><!-- /wp:paragraph -->';

	/**
	 * Create a page and name the template WordPress shows it with.
	 *
	 * @param array $args Arguments for the page.
	 * @return string Slug of the template.
	 */
	private function template_of( $args ) {
		return $this->visited_template( get_permalink( self::factory()->post->create( array( 'post_type' => 'page' ) + $args ) ) );
	}

	/**
	 * Visit a page and name the template WordPress shows it with.
	 *
	 * @param string $url Address.
	 * @return string Slug of the template.
	 */
	private function visited_template( $url ) {
		global $_wp_current_template_id;

		$this->go_to( $url );
		$_wp_current_template_id = null;
		get_page_template();

		return preg_replace( '#^.*//#', '', (string) $_wp_current_template_id );
	}

	/**
	 * A preview shows the text that is not published yet, so the template has to fit that one.
	 *
	 * @testWith [true]
	 *           [false]
	 *
	 * @param bool $added Whether the pattern was added since the page was published, or removed.
	 */
	public function test_a_preview_gets_the_template_of_the_text_it_shows( $added ) {
		$this->set_permalink_structure( '/%postname%/' );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$texts   = $added ? array( self::TEXT, self::OPENING ) : array( self::OPENING, self::TEXT );
		$slugs   = $added ? array( 'page', 'page-no-title' ) : array( 'page-no-title', 'page' );
		$page_id = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => $texts[0],
			)
		);
		require_once ABSPATH . 'wp-admin/includes/post.php';
		$autosave = wp_create_post_autosave(
			array(
				'post_ID'      => $page_id,
				'post_type'    => 'page',
				'post_title'   => 'Draft',
				'post_content' => $texts[1],
			)
		);
		$this->assertIsInt( $autosave );
		$this->assertSame( $slugs[0], $this->visited_template( get_permalink( $page_id ) ) );

		$query = array(
			'preview_id'    => $page_id,
			'preview_nonce' => wp_create_nonce( 'post_preview_' . $page_id ),
		);
		// WordPress does this on init, which has passed.
		$_GET = $query;
		_show_post_preview();
		$this->assertSame( $slugs[1], $this->visited_template( get_preview_post_link( $page_id, $query ) ) );
		$this->assertSame( $texts[1], get_post()->post_content );
	}

	/**
	 * Data for test_only_a_page_that_brings_its_title_loses_the_one_of_the_template().
	 *
	 * @return array[] Content, and the template it should get.
	 */
	public function data_contents() {
		return array(
			'opening of a full page'    => array( self::OPENING . self::TEXT, 'page-no-title' ),
			'opening after white space' => array( "\n\n" . self::OPENING, 'page-no-title' ),
			'text before the opening'   => array( self::TEXT . self::OPENING, 'page' ),
			'opening without its title' => array( str_replace( array( '{"level":1} ', 'h1' ), array( '', 'h2' ), self::OPENING ), 'page' ),
			'any other section'         => array( str_replace( ' gunnr-opening', '', self::OPENING ), 'page' ),
			'the class in a sentence'   => array( '<!-- wp:paragraph --><p>gunnr-opening</p><!-- /wp:paragraph -->', 'page' ),
			'nothing'                   => array( '', 'page' ),
		);
	}

	/**
	 * Pages from before these patterns have to stay as they are.
	 *
	 * @dataProvider data_contents
	 *
	 * @param string $content  Content of the page.
	 * @param string $expected Slug of the template.
	 */
	public function test_only_a_page_that_brings_its_title_loses_the_one_of_the_template( $content, $expected ) {
		$this->assertSame( $expected, $this->template_of( array( 'post_content' => $content ) ) );
	}

	/**
	 * Behind a password there is no heading to see, so the title stays.
	 */
	public function test_a_page_behind_a_password_keeps_its_title() {
		$this->assertSame(
			'page',
			$this->template_of(
				array(
					'post_content'  => self::OPENING,
					'post_password' => 'secret',
				)
			)
		);
	}

	/**
	 * A template for one address is somebody's own choice.
	 */
	public function test_a_template_for_the_address_of_the_page_comes_first() {
		$id = self::factory()->post->create(
			array(
				'post_type'    => 'wp_template',
				'post_name'    => 'page-contact',
				'post_content' => self::TEXT,
			)
		);
		wp_set_object_terms( $id, get_stylesheet(), 'wp_theme' );

		$this->assertSame(
			'page-contact',
			$this->template_of(
				array(
					'post_name'    => 'contact',
					'post_content' => self::OPENING,
				)
			)
		);
	}

	/**
	 * Every full page starts with its opening, and has one main heading.
	 */
	public function test_every_full_page_pattern_brings_one_title() {
		$found = 0;
		foreach ( WP_Block_Patterns_Registry::get_instance()->get_all_registered() as $pattern ) {
			if ( ! in_array( 'gunnr-pages', $pattern['categories'] ?? array(), true ) ) {
				continue;
			}
			++$found;
			$page = self::factory()->post->create_and_get( array( 'post_content' => $pattern['content'] ) );
			$this->assertTrue( gunnr_page_brings_its_title( $page ), $pattern['name'] );
			$this->assertSame( 1, substr_count( $pattern['content'], '<h1' ), $pattern['name'] );
		}
		$this->assertSame( 8, $found );
	}

	/**
	 * The other pages do without the stylesheet, and it comes after the one of the theme.
	 *
	 * @testWith [true]
	 *           [false]
	 *
	 * @param bool $rendered_first Whether the template is rendered before the stylesheets are collected, as in a block theme.
	 */
	public function test_the_stylesheet_comes_with_a_section_of_a_full_page( $rendered_first ) {
		global $wp_styles, $wp_actions;
		$wp_styles = null; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Another test may have filled it.
		unset( $wp_actions['wp_enqueue_scripts'] );

		do_blocks( '<!-- wp:group --><div class="wp-block-group"></div><!-- /wp:group -->' );
		do_action( 'wp_enqueue_scripts' );
		$this->assertFalse( wp_style_is( 'gunnr-pages' ) );

		$wp_styles = null; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- As on a new page.
		unset( $wp_actions['wp_enqueue_scripts'] );
		if ( $rendered_first ) {
			do_blocks( self::OPENING );
			do_action( 'wp_enqueue_scripts' );
		} else {
			do_action( 'wp_enqueue_scripts' );
			do_blocks( self::OPENING );
		}
		$ours = array_values( array_intersect( wp_styles()->queue, array( 'gunnr-style', 'gunnr-pages' ) ) );
		$this->assertSame( array( 'gunnr-style', 'gunnr-pages' ), $ours );
	}
}
