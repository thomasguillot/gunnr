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

require_once get_parent_theme_file_path( 'inc/pages.php' );

if ( ! function_exists( 'gunnr_asset_version' ) ) :
	/**
	 * Returns a version for a stylesheet that changes when the file does.
	 *
	 * With the theme version alone, browsers keep an edited file from their
	 * cache until the next release.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $file Path of the file, from the theme folder.
	 * @return string The theme version, followed by when the file last changed.
	 */
	function gunnr_asset_version( $file ) {
		$version = wp_get_theme( get_template() )->get( 'Version' );
		$path    = get_parent_theme_file_path( $file );

		return is_readable( $path ) ? $version . '-' . filemtime( $path ) : $version;
	}
endif;

if ( ! function_exists( 'gunnr_text_width' ) ) :
	/**
	 * Counts the letters in a text.
	 *
	 * M and W are much wider than the rest, so two of them count as three letters.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $text Text.
	 * @return int Number of letters.
	 */
	function gunnr_text_width( $text ) {
		$letters = function_exists( 'mb_strwidth' ) ? mb_strwidth( $text ) : mb_strlen( $text );

		return $letters + (int) floor( preg_match_all( '/[mw]/i', $text ) / 2 );
	}
endif;

if ( ! function_exists( 'gunnr_name_lines' ) ) :
	/**
	 * Divides the site title into the lines it is set in.
	 *
	 * Up to twelve letters stay on one line; a longer title takes two, as even as
	 * its words allow.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $name Site title, without markup or entities.
	 * @return string[] One or two lines.
	 */
	function gunnr_name_lines( $name ) {
		$words = preg_split( '/\s+/u', trim( $name ) );
		$words = false === $words ? array( $name ) : $words;
		$lines = array( implode( ' ', $words ) );
		$count = gunnr_text_width( $lines[0] );

		if ( $count > 12 ) {
			for ( $i = 1, $total = count( $words ); $i < $total; $i++ ) {
				$split = array( implode( ' ', array_slice( $words, 0, $i ) ), implode( ' ', array_slice( $words, $i ) ) );
				$width = max( array_map( 'gunnr_text_width', $split ) );
				if ( $width < $count ) {
					$lines = $split;
					$count = $width;
				}
			}
		}

		return $lines;
	}
endif;

if ( ! function_exists( 'gunnr_name_styles' ) ) :
	/**
	 * Tells the stylesheet how long the site title is.
	 *
	 * Where the title is set large, its size follows from the number of letters
	 * in its longest line. Where there is little room, from those in its longest word.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return string A CSS rule.
	 */
	function gunnr_name_styles() {
		$lines = gunnr_name_lines( html_entity_decode( wp_strip_all_tags( get_bloginfo( 'name' ) ), ENT_QUOTES, 'UTF-8' ) );
		$words = explode( ' ', implode( ' ', $lines ) );

		return ':root{--gunnr-letters:' . max( 1, ...array_map( 'gunnr_text_width', $lines ) ) . ';--gunnr-word:' . max( 1, ...array_map( 'gunnr_text_width', $words ) ) . '}';
	}
endif;

if ( ! function_exists( 'gunnr_mark_name_lines' ) ) :
	/**
	 * Marks the lines of the site title.
	 *
	 * A box around text that wraps by itself keeps the width of the text on one
	 * line. With lines of their own, the block of color in the header fits the
	 * longest one.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Site Title block.
	 * @return string Markup with a span around each line.
	 */
	function gunnr_mark_name_lines( $block_content ) {
		return (string) preg_replace_callback(
			'#>([^<>]*[^<>\s][^<>]*)<#',
			static function ( $text ) {
				$lines = gunnr_name_lines( html_entity_decode( $text[1], ENT_QUOTES, 'UTF-8' ) );

				return '><span class="gunnr-name-line">' . implode( '</span> <span class="gunnr-name-line">', array_map( 'esc_html', $lines ) ) . '</span><';
			},
			$block_content,
			1
		);
	}
endif;
add_filter( 'render_block_core/site-title', 'gunnr_mark_name_lines' );

if ( ! function_exists( 'gunnr_add_name_styles_to_editor' ) ) :
	/**
	 * Gives the editors the length of the site title too.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $settings Editor settings.
	 * @return array Editor settings.
	 */
	function gunnr_add_name_styles_to_editor( $settings ) {
		$settings['styles'][] = array( 'css' => gunnr_name_styles() );

		return $settings;
	}
endif;
add_filter( 'block_editor_settings_all', 'gunnr_add_name_styles_to_editor' );

if ( ! function_exists( 'gunnr_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_enqueue_styles() {
		wp_enqueue_style(
			'gunnr-style',
			get_parent_theme_file_uri( 'style.css' ),
			array(),
			gunnr_asset_version( 'style.css' )
		);
		wp_add_inline_style( 'gunnr-style', gunnr_name_styles() );
	}
endif;
add_action( 'wp_enqueue_scripts', 'gunnr_enqueue_styles' );

if ( ! function_exists( 'gunnr_preload_font' ) ) :
	/**
	 * Preloads the font of the site title, the menu and most headlines.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $resources Resources to preload.
	 * @return array Resources to preload.
	 */
	function gunnr_preload_font( $resources ) {
		$resources[] = array(
			'href'        => get_theme_file_uri( 'assets/fonts/mona-sans/mona-sans-latin-wdth-normal.woff2' ),
			'as'          => 'font',
			'type'        => 'font/woff2',
			'crossorigin' => 'anonymous',
		);

		return $resources;
	}
endif;
add_filter( 'wp_preload_resources', 'gunnr_preload_font' );

if ( ! function_exists( 'gunnr_enqueue_gaffr_styles' ) ) :
	/**
	 * Dresses the Gaffr plugin's blocks in the theme's style, on the site and in the editor.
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
			gunnr_asset_version( 'assets/css/gaffr.css' )
		);
	}
endif;
add_action( 'enqueue_block_assets', 'gunnr_enqueue_gaffr_styles' );

if ( ! function_exists( 'gunnr_register_store_styles' ) ) :
	/**
	 * Keeps the labels of WooCommerce's cart and checkout fields readable in dark styles.
	 *
	 * The fields are always white, and a label inside one takes the color of the
	 * text on the page.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_register_store_styles() {
		foreach ( array( 'woocommerce/cart', 'woocommerce/checkout' ) as $block ) {
			if ( WP_Block_Type_Registry::get_instance()->is_registered( $block ) ) {
				wp_enqueue_block_style(
					$block,
					array(
						'handle' => 'gunnr-woocommerce',
						'src'    => get_parent_theme_file_uri( 'assets/css/woocommerce.css' ),
						'path'   => get_parent_theme_file_path( 'assets/css/woocommerce.css' ),
						'ver'    => gunnr_asset_version( 'assets/css/woocommerce.css' ),
					)
				);
			}
		}
	}
endif;
add_action( 'init', 'gunnr_register_store_styles', 20 );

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
			'gunnr-story-parts',
			array(
				'label'       => _x( 'Gunnr Story Parts', 'Block pattern category', 'gunnr' ),
				'description' => __( 'Reviews, fact boxes, timelines and other panels for use in a story.', 'gunnr' ),
			)
		);
	}
endif;
add_action( 'init', 'gunnr_register_pattern_categories' );

if ( ! function_exists( 'gunnr_unnamed_category' ) ) :
	/**
	 * Finds the category that holds stories without one, while it is as WordPress made it.
	 *
	 * It is called Uncategorized, in the language the site was installed in. Once
	 * it has another name, or the site has another default category, that is a
	 * section like any other. The slug does not count: WordPress translates it too,
	 * and only knows that translation in the dashboard.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return int Term ID, or 0 when somebody has named the default category.
	 */
	function gunnr_unnamed_category() {
		$term = get_term( (int) get_option( 'default_category' ), 'category' );
		if ( ! $term instanceof WP_Term ) {
			return 0;
		}

		$names = array( 'Uncategorized', get_translations_for_domain( 'default' )->translate( 'Uncategorized' ) );

		return in_array( $term->name, $names, true ) ? $term->term_id : 0;
	}
endif;

if ( ! function_exists( 'gunnr_front_section' ) ) :
	/**
	 * Finds the category that a row of the front page shows.
	 *
	 * The opinion and long read rows each take the first category with one of
	 * their usual names. The other rows take what those two leave, the most used
	 * category first, and in alphabetical order when two are used as often.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string|int $row Either 'opinion', 'feature', or which of the remaining categories to take, from 0.
	 * @return array {
	 *     What the row needs.
	 *
	 *     @type string $name  Heading.
	 *     @type string $url   Address of all the section's stories. Empty when they have no page of their own.
	 *     @type string $more  Text of the link to them.
	 *     @type string $tax   Query block taxonomy query, as JSON.
	 *     @type string $place Place on the page for gunnr_query_vars(), as JSON.
	 * }
	 */
	function gunnr_front_section( $row ) {
		$usual = array(
			'opinion' => array( 'opinion', 'columns', 'comment', 'op-ed', 'editorials' ),
			'feature' => array( 'long-reads', 'features', 'essays', 'stories', 'interviews' ),
		);
		$terms = get_terms(
			array(
				'taxonomy'     => 'category',
				'hide_empty'   => true,
				'hierarchical' => false,
				'exclude'      => array( gunnr_unnamed_category() ),
			)
		);
		$terms = is_wp_error( $terms ) ? array() : $terms;

		usort(
			$terms,
			static function ( $a, $b ) {
				return $a->count === $b->count ? strcasecmp( $a->name, $b->name ) : $b->count - $a->count;
			}
		);

		$left     = array_column( $terms, null, 'slug' );
		$sections = array();
		foreach ( $usual as $name => $slugs ) {
			foreach ( $slugs as $slug ) {
				if ( isset( $left[ $slug ] ) ) {
					$sections[ $name ] = $left[ $slug ];
					unset( $left[ $slug ] );
					break;
				}
			}
		}
		$sections += array_values( $left );
		$found     = isset( $sections[ $row ] ) ? $sections[ $row ] : null;

		if ( ! $found ) {
			$archive = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_for_posts' ) : 0;
			return array(
				'name'  => __( 'Keep reading', 'gunnr' ),
				'url'   => $archive ? (string) get_permalink( $archive ) : '',
				'more'  => __( 'All stories', 'gunnr' ),
				'tax'   => 'null',
				'place' => '"spare"',
			);
		}

		return array(
			'name'  => $found->name,
			'url'   => get_term_link( $found ),
			/* translators: %s: Name of a category. */
			'more'  => sprintf( __( 'All in %s', 'gunnr' ), $found->name ),
			'tax'   => wp_json_encode( array( 'include' => array( 'category' => array( $found->term_id ) ) ) ),
			'place' => '"fresh"',
		);
	}
endif;

if ( ! function_exists( 'gunnr_block_classes' ) ) :
	/**
	 * Lists the classes that a block was given in the editor.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return string[] Class names.
	 */
	function gunnr_block_classes( $block ) {
		return isset( $block['attrs']['className'] ) && is_string( $block['attrs']['className'] ) ? explode( ' ', $block['attrs']['className'] ) : array();
	}
endif;

if ( ! function_exists( 'gunnr_current_place' ) ) :
	/**
	 * Remembers which place on the page the list being printed has.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string|null $place Place from the block's query, or nothing for a list without one. Omit to read it.
	 * @return string The place.
	 */
	function gunnr_current_place( $place = null ) {
		static $current = '';

		if ( null !== $place ) {
			$current = $place;
		}

		return $current;
	}
endif;

if ( ! function_exists( 'gunnr_shown_stories' ) ) :
	/**
	 * Keeps the IDs of the stories a page has shown so far, by their place on it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param int $post_id Story to add to the current place. Omit to read the lists.
	 * @return array[] Post IDs by place.
	 */
	function gunnr_shown_stories( $post_id = 0 ) {
		static $shown = array(
			'lead'   => array(),
			'latest' => array(),
		);

		if ( $post_id ) {
			$shown[ gunnr_current_place() ][ $post_id ] = $post_id;
		}

		return $shown;
	}
endif;

if ( ! function_exists( 'gunnr_watch_stories' ) ) :
	/**
	 * Notes each story shown with its picture or its writer's portrait, so later rows can leave it out.
	 *
	 * A headline alone counts in the lead and the list beside it, for the list
	 * that goes on after them.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string   $block_content Markup of the block.
	 * @param array    $block         The parsed block.
	 * @param WP_Block $instance      The block instance.
	 * @return string The markup, unchanged.
	 */
	function gunnr_watch_stories( $block_content, $block, $instance ) {
		$counts = 'core/post-title' !== $block['blockName'] || in_array( gunnr_current_place(), array( 'lead', 'latest' ), true );
		if ( $counts && ! empty( $instance->context['postId'] ) ) {
			gunnr_shown_stories( (int) $instance->context['postId'] );
		}

		return $block_content;
	}
endif;
add_filter( 'render_block_core/post-featured-image', 'gunnr_watch_stories', 10, 3 );
add_filter( 'render_block_core/avatar', 'gunnr_watch_stories', 10, 3 );
add_filter( 'render_block_core/post-title', 'gunnr_watch_stories', 10, 3 );

if ( ! function_exists( 'gunnr_hide_default_category' ) ) :
	/**
	 * Takes the default category off the stories in a list, while nobody has named it.
	 *
	 * It is where WordPress puts a story without one, so it says nothing about
	 * the story. The page of the story itself keeps it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string   $block_content Markup of the Post Terms block.
	 * @param array    $block         The parsed block.
	 * @param WP_Block $instance      The block instance.
	 * @return string The markup without that category, or nothing when it was the only one.
	 */
	function gunnr_hide_default_category( $block_content, $block, $instance ) {
		$term    = isset( $block['attrs']['term'] ) ? $block['attrs']['term'] : '';
		$post_id = isset( $instance->context['postId'] ) ? (int) $instance->context['postId'] : 0;
		$url     = get_term_link( gunnr_unnamed_category(), 'category' );
		if ( 'category' !== $term || is_wp_error( $url ) || ( is_singular() && get_queried_object_id() === $post_id ) ) {
			return $block_content;
		}

		$link      = '<a href="' . preg_quote( esc_url( $url ), '#' ) . '"[^>]*>[^<]*</a>';
		$separator = '<span class="wp-block-post-terms__separator">[^<]*</span>';
		$left      = preg_replace( "#$link$separator|(?:$separator)?$link#", '', $block_content );

		return str_contains( $left, '<a ' ) ? $left : '';
	}
endif;
add_filter( 'render_block_core/post-terms', 'gunnr_hide_default_category', 10, 3 );

if ( ! function_exists( 'gunnr_leave_out_default_category' ) ) :
	/**
	 * Leaves the default category out of a list of terms, while nobody has named it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $args Arguments of get_terms().
	 * @return array Arguments of get_terms().
	 */
	function gunnr_leave_out_default_category( $args ) {
		$args['exclude'] = array( gunnr_unnamed_category() );

		return $args;
	}
endif;

if ( ! function_exists( 'gunnr_open_section_list' ) ) :
	/**
	 * Leaves the default category out of the sections in the footer.
	 *
	 * The Terms Query block has no setting for it, so the query is changed while
	 * the block runs it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return array The block, unchanged.
	 */
	function gunnr_open_section_list( $block ) {
		if ( 'core/term-template' === $block['blockName'] && in_array( 'gunnr-sections', gunnr_block_classes( $block ), true ) ) {
			add_filter( 'get_terms_args', 'gunnr_leave_out_default_category' );
		}

		return $block;
	}
endif;
add_filter( 'render_block_data', 'gunnr_open_section_list' );

if ( ! function_exists( 'gunnr_close_section_list' ) ) :
	/**
	 * Stops leaving out the default category once a list of terms is printed.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Term Template block.
	 * @return string The markup, unchanged.
	 */
	function gunnr_close_section_list( $block_content ) {
		remove_filter( 'get_terms_args', 'gunnr_leave_out_default_category' );

		return $block_content;
	}
endif;
add_filter( 'render_block_core/term-template', 'gunnr_close_section_list' );

if ( ! function_exists( 'gunnr_size_tall_pictures' ) ) :
	/**
	 * Asks for a larger file when a picture is cropped taller than wide.
	 *
	 * The browser picks a file by the width of the picture alone. A wide photo
	 * in a tall frame is scaled by its height, so it would come out blurred.
	 * That is any picture with a tall shape, and the one that opens a long read:
	 * its height follows the screen, in style.css, so the frame is tall on phones.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Featured Image block.
	 * @param array  $block         The parsed block.
	 * @return string Markup with a larger size hint for tall frames.
	 */
	function gunnr_size_tall_pictures( $block_content, $block ) {
		$ratio  = isset( $block['attrs']['aspectRatio'] ) && is_string( $block['attrs']['aspectRatio'] ) ? explode( '/', $block['attrs']['aspectRatio'] ) : array();
		$opener = in_array( 'gunnr-opener-picture', gunnr_block_classes( $block ), true );
		if ( ! $opener && ( 2 !== count( $ratio ) || (float) $ratio[0] >= (float) $ratio[1] ) ) {
			return $block_content;
		}

		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag( 'img' ) && $tags->get_attribute( 'srcset' ) ) {
			$sizes = '(max-width: 960px) 100vw, 45rem';
			if ( $opener ) {
				$shape = round( (int) $tags->get_attribute( 'width' ) / max( 1, (int) $tags->get_attribute( 'height' ) ), 3 );
				$sizes = "max(100vw, $shape * clamp(22rem, 78vh, 52rem))";
			}
			$tags->set_attribute( 'sizes', $sizes );
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/post-featured-image', 'gunnr_size_tall_pictures', 10, 2 );

if ( ! function_exists( 'gunnr_arrange_stories' ) ) :
	/**
	 * Leaves stories out of a query, and puts sticky stories first where it asks for them.
	 *
	 * Everything else in the query stays as it is. WordPress adds sticky stories on
	 * top of the number asked for, so this picks the stories of the page itself.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $query        Query arguments.
	 * @param int[] $hidden       Stories to leave out.
	 * @param bool  $sticky_first Whether sticky stories lead, unless the query ignores them.
	 * @return array Query arguments.
	 */
	function gunnr_arrange_stories( $query, $hidden, $sticky_first ) {
		$query += array(
			'post__in'       => array(),
			'post__not_in'   => array(),
			'offset'         => 0,
			'posts_per_page' => (int) get_option( 'posts_per_page' ),
		);

		$query['post__not_in'] = array_merge( $query['post__not_in'], $hidden );
		if ( $query['post__in'] ) {
			// WP_Query reads only one of the two lists.
			$left              = array_diff( $query['post__in'], $query['post__not_in'] );
			$query['post__in'] = $left ? $left : array( 0 );
			return $query;
		}

		$sticky = array_diff( array_map( 'intval', (array) get_option( 'sticky_posts' ) ), $query['post__not_in'] );
		if ( ! $sticky_first || ! $sticky || ! empty( $query['ignore_sticky_posts'] ) ) {
			return $query;
		}

		// get_posts() skips the filters that hide stories from some visitors, unless told not to.
		$ids   = array(
			'fields'           => 'ids',
			'offset'           => 0,
			'suppress_filters' => false,
		) + $query;
		$first = get_posts(
			array(
				'post__in'       => $sticky,
				'posts_per_page' => -1,
			) + $ids
		);
		$rest  = get_posts(
			array(
				'post__not_in'   => array_merge( $query['post__not_in'], $sticky ),
				'posts_per_page' => $query['offset'] + $query['posts_per_page'],
			) + $ids
		);
		$page  = array_slice( array_merge( $first, $rest ), $query['offset'], $query['posts_per_page'] );

		return array(
			'post__in'            => $page ? $page : array( 0 ),
			'orderby'             => 'post__in',
			'offset'              => 0,
			'ignore_sticky_posts' => 1,
		) + $query;
	}
endif;

if ( ! function_exists( 'gunnr_query_vars' ) ) :
	/**
	 * Gives the theme's Query blocks the stories their place on the page asks for.
	 *
	 * - lead: sticky stories first, then the newest.
	 * - latest, fresh: the newest.
	 * - picks: the sticky stories.
	 * - spare: a row that found no category. Empty on the front page, until it is given one.
	 * - more: the newest that are in neither the lead nor the latest stories.
	 * - related: stories from the same category.
	 *
	 * All but the last two leave out what a row above has shown. What an editor
	 * sets in the block, such as an offset or an order, still counts.
	 *
	 * On a front page with few stories, rows that would only repeat them stay
	 * empty: up to four stories fit the lead and the list beside it, and up to
	 * six are all in sight of a pick.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array    $query Query arguments.
	 * @param WP_Block $block The block that runs the query.
	 * @return array Query arguments.
	 */
	function gunnr_query_vars( $query, $block ) {
		static $hidden = array();

		$is_list = 'core/post-template' === $block->name;
		$place   = isset( $block->context['query']['gunnr'] ) && is_string( $block->context['query']['gunnr'] ) ? $block->context['query']['gunnr'] : '';
		if ( $is_list ) {
			gunnr_current_place( $place );
		}
		if ( '' === $place ) {
			return $query;
		}

		if ( 'related' === $place ) {
			$categories = is_singular( 'post' ) ? wp_get_post_categories( get_queried_object_id() ) : array();
			if ( $categories ) {
				$query['category__in'] = $categories;
			}
			return $query;
		}

		if ( 'spare' === $place && $query['tax_query'] ) {
			$place = 'fresh';
		}
		if ( is_front_page() && 'post' === $query['post_type'] ) {
			$least = array(
				'fresh' => 5,
				'picks' => 7,
			);
			$total = (int) wp_count_posts()->publish;
			if ( 'spare' === $place || ( isset( $least[ $place ] ) && $total < $least[ $place ] ) ) {
				$query['post__in']            = array( 0 );
				$query['ignore_sticky_posts'] = 1;
				return $query;
			}
		}
		if ( 'spare' === $place ) {
			return $query;
		}

		// The blocks that count the pages of a list run its query again, after its stories were shown.
		$id = isset( $block->context['queryId'] ) ? (int) $block->context['queryId'] : '';
		if ( $is_list || ! isset( $hidden[ $id ] ) ) {
			$shown         = gunnr_shown_stories();
			$above         = 'more' === $place ? array( $shown['lead'], $shown['latest'] ) : array_diff_key( $shown, array( 'latest' => true ) );
			$hidden[ $id ] = array_merge( ...array_values( $above ) );
		}

		return gunnr_arrange_stories( $query, $hidden[ $id ], $is_list && 'lead' === $place );
	}
endif;
add_filter( 'query_loop_block_query_vars', 'gunnr_query_vars', 10, 2 );

if ( ! function_exists( 'gunnr_preview_stories' ) ) :
	/**
	 * Shows the same stories in the editor as on the site, in the lists that are not a category's.
	 *
	 * The editor asks the REST API for the stories of a Query block, and sends the
	 * settings it does not know along. It asks for one block at a time, so the
	 * lists cannot tell what is above them. They leave out the lead, and the list
	 * that goes on after the five latest leaves those out too.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array           $query   Query arguments.
	 * @param WP_REST_Request $request The request.
	 * @return array Query arguments.
	 */
	function gunnr_preview_stories( $query, $request ) {
		$place = $request['gunnr'];
		if ( ! in_array( $place, array( 'lead', 'latest', 'picks', 'more' ), true ) ) {
			return $query;
		}

		$newest = array(
			'fields'           => 'ids',
			'posts_per_page'   => 1,
			'suppress_filters' => false,
		);
		$above  = 'lead' === $place ? array() : get_posts( gunnr_arrange_stories( $newest, array(), true ) );
		if ( 'more' === $place ) {
			$above = array_merge( $above, get_posts( gunnr_arrange_stories( array( 'posts_per_page' => 5 ) + $newest, $above, false ) ) );
		}

		return gunnr_arrange_stories( $query, $above, 'lead' === $place );
	}
endif;
add_filter( 'rest_post_query', 'gunnr_preview_stories', 10, 2 );

if ( ! function_exists( 'gunnr_drop_empty_rows' ) ) :
	/**
	 * Leaves out a row of stories that found none, its heading included, and the
	 * notice that there are no stories once there are some.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Group block.
	 * @param array  $block         The parsed block.
	 * @return string The markup, or nothing.
	 */
	function gunnr_drop_empty_rows( $block_content, $block ) {
		$classes = gunnr_block_classes( $block );
		if ( in_array( 'gunnr-no-stories', $classes, true ) ) {
			return str_contains( $block_content, 'wp-block-query-no-results' ) ? $block_content : '';
		}
		if ( ! in_array( 'gunnr-filled', $classes, true ) ) {
			return $block_content;
		}

		$tags = new WP_HTML_Tag_Processor( $block_content );

		return $tags->next_tag( array( 'class_name' => 'wp-block-post' ) ) ? $block_content : '';
	}
endif;
add_filter( 'render_block_core/group', 'gunnr_drop_empty_rows', 10, 2 );

if ( ! function_exists( 'gunnr_name_search_landmark' ) ) :
	/**
	 * Names each search landmark after its own label.
	 *
	 * A page often has more than one search landmark, and landmarks of one kind
	 * need names to be told apart. It is the search element where the block has
	 * one, and the form otherwise.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Search block.
	 * @param array  $block         The parsed block.
	 * @return string Markup with the landmark named.
	 */
	function gunnr_name_search_landmark( $block_content, $block ) {
		$label = isset( $block['attrs']['label'] ) && is_string( $block['attrs']['label'] ) ? html_entity_decode( wp_strip_all_tags( $block['attrs']['label'] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) : '';
		$tags  = new WP_HTML_Tag_Processor( $block_content );
		while ( $tags->next_tag() ) {
			if ( ! in_array( $tags->get_tag(), array( 'SEARCH', 'FORM' ), true ) ) {
				continue;
			}
			if ( null === $tags->get_attribute( 'aria-label' ) ) {
				$tags->set_attribute( 'aria-label', '' === $label ? __( 'Search', 'gunnr' ) : $label );
			}
			break;
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/search', 'gunnr_name_search_landmark', 10, 2 );

if ( ! function_exists( 'gunnr_keep_search_open' ) ) :
	/**
	 * Keeps a search field that opens from its button open while the button is pressed.
	 *
	 * Safari does not focus a button that is clicked or tapped. The focus leaves
	 * the field, which closes, and the search is never sent. When the block itself
	 * can take the focus, Safari moves it there and the field stays open.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Search block.
	 * @param array  $block         The parsed block.
	 * @return string Markup of a block that can take the focus.
	 */
	function gunnr_keep_search_open( $block_content, $block ) {
		if ( ! isset( $block['attrs']['buttonPosition'] ) || 'button-only' !== $block['attrs']['buttonPosition'] ) {
			return $block_content;
		}

		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag( array( 'class_name' => 'wp-block-search' ) ) ) {
			$tags->set_attribute( 'tabindex', '-1' );
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/search', 'gunnr_keep_search_open', 10, 2 );

if ( ! function_exists( 'gunnr_make_table_scrollable_by_keyboard' ) ) :
	/**
	 * Lets the keyboard reach a table that scrolls sideways.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Table block.
	 * @return string Markup with the figure focusable, and named after its caption.
	 */
	function gunnr_make_table_scrollable_by_keyboard( $block_content ) {
		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag( 'figure' ) && null === $tags->get_attribute( 'tabindex' ) ) {
			$tags->set_attribute( 'tabindex', '0' );

			if ( null === $tags->get_attribute( 'aria-label' ) ) {
				// Chrome does not name a figure after its caption, so the label repeats it.
				$name = preg_match( '#<figcaption[^>]*>(.*?)</figcaption>#s', $block_content, $caption ) ? trim( wp_strip_all_tags( $caption[1] ) ) : '';
				$tags->set_attribute( 'aria-label', '' === $name ? __( 'Table', 'gunnr' ) : html_entity_decode( $name, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
			}
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/table', 'gunnr_make_table_scrollable_by_keyboard' );

if ( ! function_exists( 'gunnr_fix_current_page' ) ) :
	/**
	 * Marks no page as the current one while something other than a page is shown.
	 *
	 * The Page List block compares IDs alone, so a category or an author with the
	 * ID of a page gets that page marked.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Page List block.
	 * @return string Markup without a wrong current page.
	 */
	function gunnr_fix_current_page( $block_content ) {
		if ( is_page() || is_home() ) {
			return $block_content;
		}

		$tags = new WP_HTML_Tag_Processor( $block_content );
		while ( $tags->next_tag( 'a' ) ) {
			$tags->remove_attribute( 'aria-current' );
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/page-list', 'gunnr_fix_current_page' );

if ( ! function_exists( 'gunnr_is_shop_front_page' ) ) :
	/**
	 * Says whether the shop page of WooCommerce is the homepage.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return bool
	 */
	function gunnr_is_shop_front_page() {
		return function_exists( 'wc_get_page_id' ) && 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === wc_get_page_id( 'shop' );
	}
endif;

if ( ! function_exists( 'gunnr_hide_front_page_template' ) ) :
	/**
	 * Leaves the theme's Front Page template out while the shop page is the homepage.
	 *
	 * It shows stories, not the products, and both WordPress and the Site Editor
	 * use a front page template whenever one is listed. One the site owner has
	 * edited is kept.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param WP_Block_Template[] $templates Templates or template parts.
	 * @return WP_Block_Template[]
	 */
	function gunnr_hide_front_page_template( $templates ) {
		if ( ! gunnr_is_shop_front_page() ) {
			return $templates;
		}

		return array_values(
			array_filter(
				$templates,
				static function ( $template ) {
					return 'theme' !== $template->source || 'front-page' !== $template->slug;
				}
			)
		);
	}
endif;
add_filter( 'get_block_templates', 'gunnr_hide_front_page_template' );

if ( ! function_exists( 'gunnr_shop_front_page_editor_template' ) ) :
	/**
	 * Opens the Product Catalog template in the Site Editor when the shop page is
	 * the homepage.
	 *
	 * The editor looks the homepage up as a page once no front page template is listed.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string[] $templates Template candidates, the best match first.
	 * @return string[]
	 */
	function gunnr_shop_front_page_editor_template( $templates ) {
		if ( gunnr_is_shop_front_page() && in_array( 'page-' . get_post_field( 'post_name', wc_get_page_id( 'shop' ) ), $templates, true ) ) {
			array_unshift( $templates, 'archive-product' );
		}

		return $templates;
	}
endif;
add_filter( 'page_template_hierarchy', 'gunnr_shop_front_page_editor_template' );
