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

if ( ! function_exists( 'gunnr_name_styles' ) ) :
	/**
	 * Tells the stylesheet how long the site title is.
	 *
	 * Where the title is set large, its size follows from the number of letters
	 * in a line. Up to twelve stay on one line; a longer title takes two. M and
	 * W are much wider than the rest, so two of them count as three letters.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return string A CSS rule.
	 */
	function gunnr_name_styles() {
		$name  = trim( wp_strip_all_tags( html_entity_decode( get_bloginfo( 'name' ), ENT_QUOTES, 'UTF-8' ) ) );
		$width = static function ( $text ) {
			$letters = function_exists( 'mb_strwidth' ) ? mb_strwidth( $text ) : mb_strlen( $text );
			return $letters + (int) floor( preg_match_all( '/[mw]/i', $text ) / 2 );
		};
		$count = max( 1, $width( $name ) );
		$words = preg_split( '/\s+/u', $name );
		$words = false === $words ? array( $name ) : $words;

		if ( $count > 12 && count( $words ) > 1 ) {
			for ( $i = 1, $total = count( $words ); $i < $total; $i++ ) {
				$count = min(
					$count,
					max(
						$width( implode( ' ', array_slice( $words, 0, $i ) ) ),
						$width( implode( ' ', array_slice( $words, $i ) ) )
					)
				);
			}
		}

		return ':root{--gunnr-letters:' . $count . '}';
	}
endif;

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

if ( ! function_exists( 'gunnr_front_section' ) ) :
	/**
	 * Finds the category that a row of the front page shows.
	 *
	 * Rows for opinion and long reads look for a category with a usual name.
	 * The other rows take what is left, the most used category first, and in
	 * alphabetical order when two are used as often.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string[] $slugs    Category slugs to look for, the best first. Empty for a row that takes what is left.
	 * @param int      $position Which of the remaining categories to take, from 0.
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
	function gunnr_front_section( $slugs, $position ) {
		$named = array( 'opinion', 'columns', 'comment', 'op-ed', 'editorials', 'long-reads', 'features', 'essays', 'stories', 'interviews' );
		$args  = array(
			'taxonomy'   => 'category',
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_category' ) ),
		);
		$terms = get_terms( $args );
		$terms = is_wp_error( $terms ) ? array() : $terms;
		$found = null;

		usort(
			$terms,
			static function ( $a, $b ) {
				return $a->count === $b->count ? strcasecmp( $a->name, $b->name ) : $b->count - $a->count;
			}
		);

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
			$archive = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_for_posts' ) : 0;
			return array(
				'name'  => __( 'More stories', 'gunnr' ),
				'url'   => $archive ? (string) get_permalink( $archive ) : '',
				'more'  => __( 'All stories', 'gunnr' ),
				'tax'   => 'null',
				'place' => ! $slugs && 0 === $position ? '"fresh"' : '"spare"',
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

if ( ! function_exists( 'gunnr_front_lead' ) ) :
	/**
	 * Finds the lead story, the newest sticky story or else the newest.
	 *
	 * The patterns write it into their Query blocks, so that the editor, which
	 * does not run gunnr_query_vars(), opens on the same stories.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return array {
	 *     Query block attributes, as JSON.
	 *
	 *     @type string $sticky  Whether the lead query asks for sticky stories.
	 *     @type string $exclude The lead story, for the lists beside it.
	 * }
	 */
	function gunnr_front_lead() {
		$args   = array(
			'numberposts' => 1,
			'fields'      => 'ids',
		);
		$sticky = get_option( 'sticky_posts' );
		$lead   = $sticky ? get_posts( $args + array( 'post__in' => $sticky ) ) : array();
		$found  = (bool) $lead;

		return array(
			'sticky'  => $found ? '"only"' : '"ignore"',
			'exclude' => wp_json_encode( $found ? $lead : get_posts( $args ) ),
		);
	}
endif;

if ( ! function_exists( 'gunnr_note_shown_story' ) ) :
	/**
	 * Keeps the IDs of the stories a page has shown so far.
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
		$in_list = isset( $block['attrs']['className'] ) && 'gunnr-ranked-picture' === $block['attrs']['className'];
		if ( ! $in_list && ! empty( $instance->context['postId'] ) ) {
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
	 * - top: the newest, without the lead.
	 * - fresh: nothing the page has shown with a picture above.
	 * - spare: a row without a category of its own. Empty on the front page.
	 * - picks: the other sticky stories, then the newest.
	 * - latest: the newest.
	 * - related: stories from the same category.
	 *
	 * On a front page with few stories, rows that would only repeat them stay
	 * empty: up to four stories fit the lead and the list beside it, and up to
	 * six are all on the page before the latest ones.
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

		if ( is_front_page() ) {
			$least = array(
				'fresh'  => 5,
				'picks'  => 7,
				'latest' => 7,
			);
			$total = (int) wp_count_posts()->publish;
			if ( 'spare' === $place || ( isset( $least[ $place ] ) && $total < $least[ $place ] ) ) {
				$query['post__in'] = array( 0 );
				return $query;
			}
		}
		if ( 'latest' === $place || 'spare' === $place ) {
			return $query;
		}

		// What the patterns wrote for the editor may have gone out of date since.
		unset( $query['post__in'] );
		$query['offset']              = 0;
		$query['ignore_sticky_posts'] = 1;
		// phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- At most the stories of one page.
		$query['post__not_in'] = gunnr_note_shown_story();

		$sticky = array_diff( array_map( 'intval', get_option( 'sticky_posts', array() ) ), $query['post__not_in'] );
		if ( ! $sticky || ! in_array( $place, array( 'lead', 'picks' ), true ) ) {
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
		$classes = isset( $block['attrs']['className'] ) ? explode( ' ', $block['attrs']['className'] ) : array();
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
		$label = isset( $block['attrs']['label'] ) ? html_entity_decode( wp_strip_all_tags( $block['attrs']['label'] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) : '';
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
