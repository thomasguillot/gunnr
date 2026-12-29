<?php
/**
 * What the full page patterns need: their group in the inserter, their
 * stylesheet, and a template without the title of the page.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

if ( ! function_exists( 'gunnr_register_page_pattern_category' ) ) :
	/**
	 * Registers the pattern category of the full pages.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_register_page_pattern_category() {
		register_block_pattern_category(
			'gunnr-pages',
			array(
				'label'       => _x( 'Gunnr Pages', 'Block pattern category', 'gunnr' ),
				'description' => __( 'Full pages: about, subscribe, events, contact, advertise and newsletter.', 'gunnr' ),
			)
		);
	}
endif;
add_action( 'init', 'gunnr_register_page_pattern_category' );

if ( ! function_exists( 'gunnr_add_page_styles_to_editor' ) ) :
	/**
	 * Loads the stylesheet of the full pages in the editors.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_add_page_styles_to_editor() {
		add_editor_style( 'assets/css/pages.css' );
	}
endif;
add_action( 'after_setup_theme', 'gunnr_add_page_styles_to_editor', 11 );

if ( ! function_exists( 'gunnr_enqueue_page_styles' ) ) :
	/**
	 * Enqueues the stylesheet of the full pages.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_enqueue_page_styles() {
		wp_enqueue_style(
			'gunnr-pages',
			get_parent_theme_file_uri( 'assets/css/pages.css' ),
			array( 'gunnr-style' ),
			gunnr_asset_version( 'assets/css/pages.css' )
		);
	}
endif;

if ( ! function_exists( 'gunnr_watch_page_parts' ) ) :
	/**
	 * Asks for the stylesheet of the full pages once a section of one is printed.
	 *
	 * WordPress renders the template before it collects the stylesheets. This one
	 * waits for its turn, because it would take the theme stylesheet along, ahead
	 * of those of the blocks.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Group block.
	 * @param array  $block         The parsed block.
	 * @return string The markup, unchanged.
	 */
	function gunnr_watch_page_parts( $block_content, $block ) {
		if ( in_array( 'gunnr-page-part', gunnr_block_classes( $block ), true ) ) {
			if ( did_action( 'wp_enqueue_scripts' ) ) {
				gunnr_enqueue_page_styles();
			} else {
				add_action( 'wp_enqueue_scripts', 'gunnr_enqueue_page_styles', 11 );
			}
		}

		return $block_content;
	}
endif;
add_filter( 'render_block_core/group', 'gunnr_watch_page_parts', 10, 2 );

if ( ! function_exists( 'gunnr_page_brings_its_title' ) ) :
	/**
	 * Says whether a page starts with the opening of a full page pattern, and
	 * that still has its level 1 heading.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param WP_Post $page The page.
	 * @return bool
	 */
	function gunnr_page_brings_its_title( $page ) {
		if ( ! str_contains( $page->post_content, 'gunnr-opening' ) ) {
			return false;
		}

		foreach ( parse_blocks( $page->post_content ) as $block ) {
			if ( null === $block['blockName'] && '' === trim( $block['innerHTML'] ) ) {
				continue;
			}

			if ( ! in_array( 'gunnr-opening', gunnr_block_classes( $block ), true ) ) {
				return false;
			}

			$opening = serialize_block( $block );

			/**
			 * Filters whether the opening of a page holds its level 1 heading.
			 *
			 * @since Gunnr 1.0.0
			 *
			 * @param bool   $has_title Whether the text of the page has one.
			 * @param string $opening   Markup of the first block of the page.
			 */
			return (bool) apply_filters( 'gunnr_opening_has_title', str_contains( $opening, '<h1' ), $opening );
		}

		return false;
	}
endif;

if ( ! function_exists( 'gunnr_leave_out_page_title' ) ) :
	/**
	 * Shows a page that brings its own title with the template Page, No Title.
	 *
	 * It takes the place of the template Pages only. A template that somebody has
	 * picked for the page, or made for its address, comes first.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string[] $templates Template candidates, the best match first.
	 * @return string[]
	 */
	function gunnr_leave_out_page_title( $templates ) {
		// In a preview, the queried object still holds the published text.
		$page  = is_page() ? $GLOBALS['wp_query']->post : null;
		$place = array_search( 'page.php', $templates, true );
		if ( false !== $place && $page instanceof WP_Post && ! post_password_required( $page ) && gunnr_page_brings_its_title( $page ) ) {
			array_splice( $templates, $place, 0, 'page-no-title.php' );
		}

		return $templates;
	}
endif;
add_filter( 'page_template_hierarchy', 'gunnr_leave_out_page_title' );
