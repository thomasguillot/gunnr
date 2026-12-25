<?php
/**
 * Gunnr functions and definitions.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

if ( ! function_exists( 'gunnr_setup' ) ) :
	/**
	 * Loads the theme stylesheet in the editors too.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_setup() {
		add_editor_style( 'style.css' );
	}
endif;
add_action( 'after_setup_theme', 'gunnr_setup' );

if ( ! function_exists( 'gunnr_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_enqueue_styles() {
		wp_register_style(
			'gunnr-style',
			get_parent_theme_file_uri( 'style.css' ),
			array(),
			wp_get_theme( get_template() )->get( 'Version' )
		);

		// Let WordPress inline the stylesheet, so it is not a render-blocking request.
		wp_style_add_data( 'gunnr-style', 'path', get_parent_theme_file_path( 'style.css' ) );

		wp_enqueue_style( 'gunnr-style' );
	}
endif;
add_action( 'wp_enqueue_scripts', 'gunnr_enqueue_styles' );

if ( ! function_exists( 'gunnr_enqueue_gaffr_styles' ) ) :
	/**
	 * Dresses the Gaffr plugin's blocks in the kit, on the site and in the editor.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_enqueue_gaffr_styles() {
		if ( ! WP_Block_Type_Registry::get_instance()->is_registered( 'gaffr/liveblog' ) ) {
			return;
		}

		wp_enqueue_style(
			'gunnr-gaffr',
			get_parent_theme_file_uri( 'assets/css/gaffr.css' ),
			array(),
			wp_get_theme( get_template() )->get( 'Version' )
		);
	}
endif;
add_action( 'enqueue_block_assets', 'gunnr_enqueue_gaffr_styles' );

if ( ! function_exists( 'gunnr_register_pattern_categories' ) ) :
	/**
	 * Registers the pattern categories of the theme.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_register_pattern_categories() {
		register_block_pattern_category(
			'gunnr',
			array(
				'label'       => _x( 'Gunnr', 'Block pattern category', 'gunnr' ),
				'description' => __( 'Lead stories, section rows and lists for a magazine.', 'gunnr' ),
			)
		);
		register_block_pattern_category(
			'gunnr-match-day',
			array(
				'label'       => _x( 'Gunnr Match Day', 'Block pattern category', 'gunnr' ),
				'description' => __( 'Scores, tables, line-ups and timelines.', 'gunnr' ),
			)
		);
	}
endif;
add_action( 'init', 'gunnr_register_pattern_categories' );

if ( ! function_exists( 'gunnr_front_section' ) ) :
	/**
	 * Finds the category that a row of the front page shows.
	 *
	 * Rows for opinion and long reads look for a category with a usual name.
	 * The other rows take what is left, the most used category first.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string[] $slugs    Category slugs to look for, the best first. Empty for a row that takes what is left.
	 * @param int      $position Which of the remaining categories to take, from 0.
	 * @return array {
	 *     What the row needs.
	 *
	 *     @type string $name Heading.
	 *     @type string $url  Address of all the section's stories.
	 *     @type string $more Text of the link to them.
	 *     @type string $tax  Query block taxonomy query, as JSON.
	 * }
	 */
	function gunnr_front_section( $slugs, $position ) {
		$named = array( 'opinion', 'columns', 'comment', 'op-ed', 'editorials', 'long-reads', 'features', 'essays', 'stories', 'interviews' );
		$args  = array(
			'taxonomy'   => 'category',
			'hide_empty' => true,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'exclude'    => array( (int) get_option( 'default_category' ) ),
		);
		$terms = get_terms( $args );
		$terms = is_wp_error( $terms ) ? array() : $terms;
		$found = null;

		if ( $slugs ) {
			$by_slug = array_column( $terms, null, 'slug' );
			foreach ( $slugs as $slug ) {
				if ( isset( $by_slug[ $slug ] ) ) {
					$found = $by_slug[ $slug ];
					break;
				}
			}
		} else {
			$rest = array_values(
				array_filter(
					$terms,
					static function ( $term ) use ( $named ) {
						return ! in_array( $term->slug, $named, true );
					}
				)
			);
			if ( isset( $rest[ $position ] ) ) {
				$found = $rest[ $position ];
			}
		}

		if ( ! $found ) {
			$archive = get_post_type_archive_link( 'post' );
			return array(
				'name' => __( 'More stories', 'gunnr' ),
				'url'  => $archive ? $archive : home_url( '/' ),
				'more' => __( 'All stories', 'gunnr' ),
				'tax'  => 'null',
			);
		}

		return array(
			'name' => $found->name,
			'url'  => get_term_link( $found ),
			/* translators: %s: Name of a category. */
			'more' => sprintf( __( 'All in %s', 'gunnr' ), $found->name ),
			'tax'  => wp_json_encode( array( 'include' => array( 'category' => array( $found->term_id ) ) ) ),
		);
	}
endif;

if ( ! function_exists( 'gunnr_note_shown_story' ) ) :
	/**
	 * Keeps the IDs of the stories a front page has shown so far.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param int $post_id Story to add. Omit to read the list.
	 * @return int[] Stories shown so far.
	 */
	function gunnr_note_shown_story( $post_id = 0 ) {
		static $shown = array();

		if ( $post_id ) {
			$shown[ $post_id ] = $post_id;
		}

		return array_values( $shown );
	}
endif;

if ( ! function_exists( 'gunnr_watch_pictures' ) ) :
	/**
	 * Notes each story shown with its picture, so later rows can leave it out.
	 *
	 * Lists of headlines do not count: a story may be in one and in its section.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string   $block_content Markup of the Featured Image block.
	 * @param array    $block         The parsed block.
	 * @param WP_Block $instance      The block instance.
	 * @return string The markup, unchanged.
	 */
	function gunnr_watch_pictures( $block_content, $block, $instance ) {
		if ( ! empty( $instance->context['postId'] ) && is_front_page() ) {
			gunnr_note_shown_story( (int) $instance->context['postId'] );
		}

		return $block_content;
	}
endif;
add_filter( 'render_block_core/post-featured-image', 'gunnr_watch_pictures', 10, 3 );

if ( ! function_exists( 'gunnr_size_tall_pictures' ) ) :
	/**
	 * Asks for a larger file when a picture is cropped taller than wide.
	 *
	 * The browser picks a file by the width of the picture alone. A wide photo
	 * in a tall frame is scaled by its height, so it would come out blurred.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Featured Image block.
	 * @param array  $block         The parsed block.
	 * @return string Markup with a larger size hint for tall frames.
	 */
	function gunnr_size_tall_pictures( $block_content, $block ) {
		if ( ! isset( $block['attrs']['aspectRatio'] ) || '4/5' !== $block['attrs']['aspectRatio'] ) {
			return $block_content;
		}

		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag( 'img' ) && $tags->get_attribute( 'srcset' ) ) {
			$tags->set_attribute( 'sizes', '(max-width: 960px) 100vw, 45rem' );
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/post-featured-image', 'gunnr_size_tall_pictures', 10, 2 );

if ( ! function_exists( 'gunnr_query_vars' ) ) :
	/**
	 * Gives the theme's Query blocks the stories their place on the page asks for.
	 *
	 * - lead: the newest sticky story, or the newest story.
	 * - picks: the other sticky stories, then the newest.
	 * - fresh: nothing the front page has shown with a picture above.
	 * - related: stories from the same category.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array    $query Query arguments.
	 * @param WP_Block $block The block that runs the query.
	 * @return array Query arguments.
	 */
	function gunnr_query_vars( $query, $block ) {
		$place = isset( $block->context['query']['gunnr'] ) ? $block->context['query']['gunnr'] : '';
		if ( ! $place || 'core/post-template' !== $block->name ) {
			return $query;
		}

		if ( 'related' === $place ) {
			$categories = is_singular( 'post' ) ? wp_get_post_categories( get_queried_object_id() ) : array();
			if ( $categories ) {
				$query['category__in'] = $categories;
			}
			return $query;
		}

		// phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- At most the stories of one page.
		$query['post__not_in'] = array_merge( $query['post__not_in'], gunnr_note_shown_story() );

		$sticky = array_diff( array_map( 'intval', get_option( 'sticky_posts', array() ) ), $query['post__not_in'] );
		if ( 'fresh' === $place || ! $sticky ) {
			return $query;
		}

		$count = 'lead' === $place ? 1 : $query['posts_per_page'];
		$ids   = get_posts(
			array(
				'post__in'    => $sticky,
				'numberposts' => $count,
				'fields'      => 'ids',
			)
		);
		if ( 'picks' === $place && count( $ids ) < $count ) {
			$ids = array_merge(
				$ids,
				get_posts(
					array(
						// phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- At most the stories of one page.
						'exclude'     => array_merge( $query['post__not_in'], $ids ),
						'numberposts' => $count - count( $ids ),
						'fields'      => 'ids',
					)
				)
			);
		}
		if ( $ids ) {
			unset( $query['post__not_in'] );
			$query['post__in'] = $ids;
			$query['orderby']  = 'post__in';
		}

		return $query;
	}
endif;
add_filter( 'query_loop_block_query_vars', 'gunnr_query_vars', 10, 2 );

if ( ! function_exists( 'gunnr_name_search_landmark' ) ) :
	/**
	 * Names each search form after its own label.
	 *
	 * A page often has more than one search form. Each is a landmark, and
	 * landmarks of one kind need names to be told apart.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Search block.
	 * @param array  $block         The parsed block.
	 * @return string Markup with the form named.
	 */
	function gunnr_name_search_landmark( $block_content, $block ) {
		$label = isset( $block['attrs']['label'] ) ? wp_strip_all_tags( $block['attrs']['label'] ) : '';
		$tags  = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag( 'form' ) && null === $tags->get_attribute( 'aria-label' ) ) {
			$tags->set_attribute( 'aria-label', '' === $label ? __( 'Search', 'gunnr' ) : $label );
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/search', 'gunnr_name_search_landmark', 10, 2 );

if ( ! function_exists( 'gunnr_make_table_scrollable_by_keyboard' ) ) :
	/**
	 * Lets the keyboard reach a table that scrolls sideways.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Table block.
	 * @return string Markup with the figure focusable.
	 */
	function gunnr_make_table_scrollable_by_keyboard( $block_content ) {
		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag( 'figure' ) && null === $tags->get_attribute( 'tabindex' ) ) {
			$tags->set_attribute( 'tabindex', '0' );
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/table', 'gunnr_make_table_scrollable_by_keyboard' );
