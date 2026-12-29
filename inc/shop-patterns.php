<?php
/**
 * What the shop patterns need: their group in the inserter, their stylesheet, and
 * the products and categories that fill them. Loaded only while WooCommerce is active.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

if ( ! function_exists( 'gunnr_register_shop_pattern_category' ) ) :
	/**
	 * Registers the pattern category of the shop.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_register_shop_pattern_category() {
		register_block_pattern_category(
			'gunnr-shop',
			array(
				'label'       => _x( 'Gunnr Shop', 'Block pattern category', 'gunnr' ),
				'description' => __( 'Home pages for a shop, and products for your stories and pages.', 'gunnr' ),
			)
		);
	}
endif;
add_action( 'init', 'gunnr_register_shop_pattern_category' );

if ( ! function_exists( 'gunnr_add_shop_pattern_styles_to_editor' ) ) :
	/**
	 * Loads the stylesheet of the shop patterns in the editors.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_add_shop_pattern_styles_to_editor() {
		add_editor_style( 'assets/css/woocommerce-patterns.css' );
	}
endif;
add_action( 'after_setup_theme', 'gunnr_add_shop_pattern_styles_to_editor', 11 );

if ( ! function_exists( 'gunnr_enqueue_shop_pattern_styles' ) ) :
	/**
	 * Enqueues the stylesheet of the shop patterns.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_enqueue_shop_pattern_styles() {
		wp_enqueue_style(
			'gunnr-woocommerce-patterns',
			get_parent_theme_file_uri( 'assets/css/woocommerce-patterns.css' ),
			array( 'gunnr-woocommerce' ),
			gunnr_asset_version( 'assets/css/woocommerce-patterns.css' )
		);
	}
endif;

if ( ! function_exists( 'gunnr_shop_total' ) ) :
	/**
	 * Counts the products that the shop lists. It leaves out those without stock when
	 * the shop does.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return int
	 */
	function gunnr_shop_total() {
		static $total = array();

		$hides = 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' );
		$key   = WC_Cache_Helper::get_transient_version( 'product_query' ) . ( $hides ? '-in-stock' : '' );
		if ( ! isset( $total[ $key ] ) ) {
			$total[ $key ] = (int) wc_get_products(
				array(
					'status'     => 'publish',
					'visibility' => 'catalog',
					'limit'      => 1,
					'paginate'   => true,
					'return'     => 'ids',
				) + ( $hides ? array( 'stock_status' => array( 'instock', 'onbackorder' ) ) : array() )
			)->total;
		}

		return $total[ $key ];
	}
endif;

if ( ! function_exists( 'gunnr_can_show_product' ) ) :
	/**
	 * Says whether a pattern may show a product to everybody. One that is not published
	 * or has a password is not.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param int $product Product ID.
	 * @return bool
	 */
	function gunnr_can_show_product( $product ) {
		$post = $product ? get_post( $product ) : null;

		return $post && 'product' === $post->post_type && 'publish' === $post->post_status && '' === $post->post_password;
	}
endif;

if ( ! function_exists( 'gunnr_shop_picks' ) ) :
	/**
	 * Picks products to lead with: the featured ones first, then the newest. Those out
	 * of stock or with a password are left out.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param int $number How many.
	 * @return int[] Product IDs.
	 */
	function gunnr_shop_picks( $number ) {
		$args  = array(
			'status'       => 'publish',
			'visibility'   => 'catalog',
			'has_password' => false,
			'stock_status' => array( 'instock', 'onbackorder' ),
			'limit'        => $number,
			'orderby'      => 'date',
			'order'        => 'DESC',
			'return'       => 'ids',
		);
		$picks = wc_get_products( $args + array( 'featured' => true ) );
		if ( count( $picks ) < $number ) {
			$picks = array_merge(
				$picks,
				wc_get_products(
					array(
						'limit'   => $number - count( $picks ),
						'exclude' => $picks,
					) + $args
				)
			);
		}

		return array_map( 'intval', $picks );
	}
endif;

if ( ! function_exists( 'gunnr_newest_issue' ) ) :
	/**
	 * Finds the newest product in stock that has a number in its attribute Issue. A shop
	 * without issues leads with its first pick.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return int Product ID, or 0.
	 */
	function gunnr_newest_issue() {
		$products = wc_get_products(
			array(
				'status'       => 'publish',
				'visibility'   => 'catalog',
				'has_password' => false,
				'stock_status' => array( 'instock', 'onbackorder' ),
				'limit'        => 50,
				'orderby'      => 'date',
				'order'        => 'DESC',
			)
		);
		foreach ( $products as $product ) {
			if ( '' !== $product->get_attribute( 'issue' ) ) {
				return $product->get_id();
			}
		}

		return (int) current( gunnr_shop_picks( 1 ) );
	}
endif;

if ( ! function_exists( 'gunnr_best_sellers' ) ) :
	/**
	 * Lists the products that have sold most since the shop opened. Those that nobody
	 * has bought are left out, and so are those out of stock.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param int $number How many.
	 * @return int[] Product IDs, the best seller first.
	 */
	function gunnr_best_sellers( $number ) {
		$products = wc_get_products(
			array(
				'status'       => 'publish',
				'visibility'   => 'catalog',
				'has_password' => false,
				'stock_status' => array( 'instock', 'onbackorder' ),
				'limit'        => $number,
				'orderby'      => 'meta_value_num',
				'meta_key'     => 'total_sales', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- WooCommerce sorts by popularity the same way.
				'order'        => 'DESC',
			)
		);

		$sold = array_filter(
			$products,
			static function ( $product ) {
				return $product->get_total_sales() > 0;
			}
		);

		return array_map(
			static function ( $product ) {
				return $product->get_id();
			},
			array_values( $sold )
		);
	}
endif;

if ( ! function_exists( 'gunnr_shop_categories' ) ) :
	/**
	 * Lists the categories at the top of the shop that have products, the largest first
	 * and in alphabetical order when two are as large.
	 *
	 * A category counts the products of the ones below it. The one that WooCommerce
	 * made is left out until somebody has named it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return WP_Term[]
	 */
	function gunnr_shop_categories() {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => true,
				'exclude'    => gunnr_unnamed_product_category(),
				'orderby'    => 'name',
			)
		);
		if ( is_wp_error( $terms ) ) {
			return array();
		}

		usort(
			$terms,
			static function ( $one, $other ) {
				return gunnr_category_total( $other ) <=> gunnr_category_total( $one );
			}
		);

		return $terms;
	}
endif;

if ( ! function_exists( 'gunnr_category_total' ) ) :
	/**
	 * Counts the products of a category and of the ones below it, as WooCommerce does.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param WP_Term $term Product category.
	 * @return int
	 */
	function gunnr_category_total( $term ) {
		$total = get_term_meta( $term->term_id, 'product_count_product_cat', true );

		return '' === $total ? (int) $term->count : (int) $total;
	}
endif;

if ( ! function_exists( 'gunnr_shop_rows' ) ) :
	/**
	 * Finds the categories for the rows of a shop pattern, the largest first.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param int  $number  How many.
	 * @param int  $product A product whose own categories are left out.
	 * @param bool $always Whether a shop without categories gets a row with all products.
	 * @return array[] For each row its name, its address, the text of the link and the
	 *                 taxQuery of its list, as JSON for the block.
	 */
	function gunnr_shop_rows( $number, $product = 0, $always = false ) {
		$without = $product ? wc_get_product_cat_ids( $product ) : array();
		$rows    = array();
		foreach ( gunnr_shop_categories() as $term ) {
			if ( ! in_array( $term->term_id, $without, true ) ) {
				$rows[] = gunnr_shop_row( $term );
			}
		}

		if ( ! $rows && $always ) {
			$rows[] = gunnr_shop_row( null );
		}

		return array_slice( $rows, 0, $number );
	}
endif;

if ( ! function_exists( 'gunnr_shop_row' ) ) :
	/**
	 * Describes the row of a category.
	 *
	 * The list names the categories below too, because WooCommerce does not look for them.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param WP_Term|null $term Product category, or nothing for the whole shop.
	 * @return array Its name, its address, the text of the link and the taxQuery.
	 */
	function gunnr_shop_row( $term ) {
		return array(
			'name' => $term ? $term->name : __( 'More in the shop', 'gunnr' ),
			'url'  => $term ? get_term_link( $term ) : wc_get_page_permalink( 'shop' ),
			/* translators: %s: Name of a product category. */
			'more' => $term ? sprintf( __( 'All in %s', 'gunnr' ), $term->name ) : __( 'Everything in the shop', 'gunnr' ),
			'tax'  => $term ? wp_json_encode( array( 'product_cat' => array_merge( array( $term->term_id ), get_term_children( $term->term_id, 'product_cat' ) ) ) ) : '{}',
		);
	}
endif;

if ( ! function_exists( 'gunnr_shop_row_of' ) ) :
	/**
	 * Describes the row with more products like one: those of its first category, or
	 * the whole shop when it has none.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param int $product Product ID.
	 * @return array See gunnr_shop_row().
	 */
	function gunnr_shop_row_of( $product ) {
		$terms = $product ? wc_get_product_terms( $product, 'product_cat', array( 'exclude' => gunnr_unnamed_product_category() ) ) : array();

		return gunnr_shop_row( $terms ? $terms[0] : null );
	}
endif;

if ( ! function_exists( 'gunnr_shown_products' ) ) :
	/**
	 * Remembers the products that the page has shown.
	 *
	 * The content of a page has a memory of its own, which starts with what the
	 * template has shown and ends with the content. So a second rendering, for a
	 * summary or a plugin, gets the same products.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param int[]  $add    Products to add.
	 * @param string $change "open" or "close" for the memory of a content, or "reset" for a new page.
	 * @return int[] All of them.
	 */
	function gunnr_shown_products( $add = array(), $change = '' ) {
		static $shown = array( array() );

		if ( 'reset' === $change ) {
			$shown = array( array() );
		} elseif ( 'open' === $change ) {
			$shown[] = end( $shown );
		} elseif ( 'close' === $change && count( $shown ) > 1 ) {
			array_pop( $shown );
		}

		$last           = array_key_last( $shown );
		$shown[ $last ] = array_values( array_unique( array_merge( $shown[ $last ], $add ) ) );

		return $shown[ $last ];
	}
endif;

if ( ! function_exists( 'gunnr_forget_shown_products' ) ) :
	/**
	 * Starts again with a new page.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_forget_shown_products() {
		gunnr_shown_products( array(), 'reset' );
	}
endif;
add_action( 'wp', 'gunnr_forget_shown_products' );

if ( ! function_exists( 'gunnr_open_shown_products' ) ) :
	/**
	 * Opens the memory of a content.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $content Content.
	 * @return string The content, unchanged.
	 */
	function gunnr_open_shown_products( $content ) {
		gunnr_shown_products( array(), 'open' );

		return $content;
	}
endif;
add_filter( 'the_content', 'gunnr_open_shown_products', 0 );

if ( ! function_exists( 'gunnr_close_shown_products' ) ) :
	/**
	 * Closes the memory of a content.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $content Content.
	 * @return string The content, unchanged.
	 */
	function gunnr_close_shown_products( $content ) {
		gunnr_shown_products( array(), 'close' );

		return $content;
	}
endif;
add_filter( 'the_content', 'gunnr_close_shown_products', PHP_INT_MAX );

if ( ! function_exists( 'gunnr_note_shown_products' ) ) :
	/**
	 * Notes the products in a list, or the one that a block shows.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the block.
	 * @return string The markup, unchanged.
	 */
	function gunnr_note_shown_products( $block_content ) {
		if ( preg_match_all( '/(?:class="wc-block-product post-|data-block-name="woocommerce\/single-product" data-product-id=")(\d+)/', $block_content, $found ) ) {
			gunnr_shown_products( array_map( 'intval', $found[1] ) );
		}

		return $block_content;
	}
endif;
add_filter( 'render_block_woocommerce/product-collection', 'gunnr_note_shown_products' );
add_filter( 'render_block_woocommerce/single-product', 'gunnr_note_shown_products' );

if ( ! function_exists( 'gunnr_shop_query_vars' ) ) :
	/**
	 * Picks the products of a list by its place on the page, which is in the key
	 * gunnrShop of its query.
	 *
	 * "lead" is the first pick. "sellers" are the best sellers, once three different
	 * products have been sold, and "others" takes their place until then. "rest" is what
	 * the block asks for. These three leave out what the page has shown. "all" is what the
	 * block asks for, shown before or not. No place has a product with a password.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array    $query Query arguments.
	 * @param WP_Block $block A block inside the list.
	 * @return array
	 */
	function gunnr_shop_query_vars( $query, $block ) {
		$place = isset( $block->context['query']['gunnrShop'] ) ? $block->context['query']['gunnrShop'] : '';
		if ( ! in_array( $place, array( 'lead', 'sellers', 'others', 'rest', 'all' ), true ) ) {
			return $query;
		}

		$query['has_password'] = false;
		if ( 'all' === $place ) {
			return $query;
		}

		$shown = gunnr_shown_products();
		$ids   = null;
		if ( 'lead' === $place ) {
			$ids = gunnr_shop_picks( 1 );
		} elseif ( 'rest' !== $place ) {
			$number  = (int) $query['posts_per_page'];
			$sellers = gunnr_best_sellers( $number + count( $shown ) );
			$enough  = count( $sellers ) >= 3;
			if ( 'sellers' === $place ) {
				$ids = $enough ? array_slice( array_values( array_diff( $sellers, $shown ) ), 0, $number ) : array();
			} elseif ( $enough ) {
				$ids = array();
			}
		}

		if ( null !== $ids ) {
			$query['post__in'] = $ids ? $ids : array( 0 );
			$query['orderby']  = 'post__in';
			unset( $query['meta_key'] );
		} else {
			$query['post__not_in'] = array_merge( isset( $query['post__not_in'] ) ? (array) $query['post__not_in'] : array(), $shown );
		}

		return $query;
	}
endif;
add_filter( 'query_loop_block_query_vars', 'gunnr_shop_query_vars', 20, 2 );

if ( ! function_exists( 'gunnr_shape_shop_parts' ) ) :
	/**
	 * Asks for the stylesheet of the shop patterns once one is printed, and leaves out
	 * what the shop is too small for or has nothing for.
	 *
	 * The stylesheet waits for its turn, as that of the full pages does.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Group block.
	 * @param array  $block         The parsed block.
	 * @return string
	 */
	function gunnr_shape_shop_parts( $block_content, $block ) {
		$classes = gunnr_block_classes( $block );
		foreach ( $classes as $class ) {
			if ( preg_match( '/^gunnr-over-(\d+)$/', $class, $least ) && gunnr_shop_total() <= (int) $least[1] ) {
				return '';
			}
		}

		if ( in_array( 'gunnr-one-product', $classes, true ) && ( ! preg_match( '#data-block-name="woocommerce/single-product" data-product-id="(\d+)"#', $block_content, $shown ) || ! gunnr_can_show_product( (int) $shown[1] ) ) ) {
			return '';
		}
		if ( in_array( 'gunnr-has-stands', $classes, true ) && ! str_contains( $block_content, 'wp-block-term ' ) ) {
			return '';
		}

		if ( in_array( 'gunnr-shop-part', $classes, true ) ) {
			if ( did_action( 'wp_enqueue_scripts' ) ) {
				gunnr_enqueue_shop_pattern_styles();
			} else {
				add_action( 'wp_enqueue_scripts', 'gunnr_enqueue_shop_pattern_styles', 21 );
			}
		}

		return $block_content;
	}
endif;
add_filter( 'render_block_core/group', 'gunnr_shape_shop_parts', 10, 2 );

if ( ! function_exists( 'gunnr_query_stands' ) ) :
	/**
	 * Asks for the largest categories of the shop.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param WP_Term_Query $query The query.
	 * @return void
	 */
	function gunnr_query_stands( $query ) {
		remove_action( 'pre_get_terms', 'gunnr_query_stands', 5 );
		$ids = wp_list_pluck( gunnr_shop_categories(), 'term_id' );

		$query->query_vars['include'] = $ids ? $ids : array( 0 );
		$query->query_vars['orderby'] = 'include';
		$query->query_vars['order']   = 'ASC';
		add_action( 'pre_get_terms', 'gunnr_query_stands', 5 );
	}
endif;

if ( ! function_exists( 'gunnr_open_stands' ) ) :
	/**
	 * Changes the query of a list of categories while the block runs it, because the
	 * block cannot count the products of the categories below.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return array
	 */
	function gunnr_open_stands( $block ) {
		if ( 'core/terms-query' === $block['blockName'] && in_array( 'gunnr-stands', gunnr_block_classes( $block ), true ) ) {
			add_action( 'pre_get_terms', 'gunnr_query_stands', 5 );
		}

		return $block;
	}
endif;
add_filter( 'render_block_data', 'gunnr_open_stands' );

if ( ! function_exists( 'gunnr_close_stands' ) ) :
	/**
	 * Ends what gunnr_open_stands() started.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Terms Query block.
	 * @param array  $block         The parsed block.
	 * @return string The markup, unchanged.
	 */
	function gunnr_close_stands( $block_content, $block ) {
		if ( in_array( 'gunnr-stands', gunnr_block_classes( $block ), true ) ) {
			remove_action( 'pre_get_terms', 'gunnr_query_stands', 5 );
		}

		return $block_content;
	}
endif;
add_filter( 'render_block_core/terms-query', 'gunnr_close_stands', 10, 2 );

if ( ! function_exists( 'gunnr_fit_stand' ) ) :
	/**
	 * Fits the longest word of the name of a category into its block of color. Only inside a
	 * list that gunnr_open_stands() has opened.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Term Name block.
	 * @return string
	 */
	function gunnr_fit_stand( $block_content ) {
		return has_action( 'pre_get_terms', 'gunnr_query_stands' ) ? gunnr_fit_longest_word( $block_content ) : $block_content;
	}
endif;
add_filter( 'render_block_core/term-name', 'gunnr_fit_stand' );

if ( ! function_exists( 'gunnr_count_stand' ) ) :
	/**
	 * Counts the products of the categories below too, and says to screen readers what
	 * the number counts. Only inside a list that gunnr_open_stands() has opened.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string   $block_content Markup of the Term Count block.
	 * @param array    $block         The parsed block.
	 * @param WP_Block $instance      The block instance.
	 * @return string
	 */
	function gunnr_count_stand( $block_content, $block, $instance ) {
		if ( ! has_action( 'pre_get_terms', 'gunnr_query_stands' ) ) {
			return $block_content;
		}

		$term = isset( $instance->context['termId'] ) ? get_term( $instance->context['termId'] ) : null;
		if ( ! $term instanceof WP_Term || 'product_cat' !== $term->taxonomy ) {
			return $block_content;
		}

		$total = gunnr_category_total( $term );
		/* translators: %s: Number of products. */
		$text = sprintf( _n( '%s product', '%s products', $total, 'gunnr' ), number_format_i18n( $total ) );

		return (string) preg_replace(
			'#>[^<]*</div>#',
			'><span aria-hidden="true">' . esc_html( number_format_i18n( $total ) ) . '</span><span class="screen-reader-text">' . esc_html( $text ) . '</span></div>',
			$block_content,
			1
		);
	}
endif;
add_filter( 'render_block_core/term-count', 'gunnr_count_stand', 10, 3 );

if ( ! function_exists( 'gunnr_say_in_stock' ) ) :
	/**
	 * Says that a product is in stock, where WooCommerce says nothing because nobody
	 * counts it. For the table, which has a column for it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string   $block_content Markup of the Product Stock Indicator block.
	 * @param array    $block         The parsed block.
	 * @param WP_Block $instance      The block instance.
	 * @return string
	 */
	function gunnr_say_in_stock( $block_content, $block, $instance ) {
		if ( '' !== trim( $block_content ) || ! in_array( 'gunnr-says-in-stock', gunnr_block_classes( $block ), true ) ) {
			return $block_content;
		}

		$product = gunnr_block_product( $instance );
		if ( ! $product || ! $product->is_in_stock() ) {
			return $block_content;
		}

		return '<div class="wp-block-woocommerce-product-stock-indicator"><div class="wc-block-components-product-stock-indicator wc-block-components-product-stock-indicator--in-stock">' . esc_html__( 'In stock', 'gunnr' ) . '</div></div>';
	}
endif;
add_filter( 'render_block_woocommerce/product-stock-indicator', 'gunnr_say_in_stock', 10, 3 );

if ( ! function_exists( 'gunnr_top_discount' ) ) :
	/**
	 * Finds the largest discount among the products that a list of the theme can show:
	 * published, in the catalog, in stock and without a password. For a variation, its
	 * product decides.
	 *
	 * It asks the database once, however many products are on sale, and keeps the answer
	 * until a price, a product or the stock status of one changes.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return int Percent, or 0.
	 */
	function gunnr_top_discount() {
		$known = get_transient( 'gunnr_top_discount' );
		if ( false !== $known ) {
			return (int) $known;
		}

		global $wpdb;
		$hidden = wc_get_product_visibility_term_ids()['exclude-from-catalog'];
		$sql    = $wpdb->prepare(
			"SELECT MAX( 100 - 100 * item.min_price / ( regular.meta_value + 0 ) )
			FROM {$wpdb->wc_product_meta_lookup} AS item
			INNER JOIN {$wpdb->posts} AS post ON post.ID = item.product_id AND post.post_status = 'publish'
			INNER JOIN {$wpdb->posts} AS product ON product.ID = IF( post.post_type = 'product_variation', post.post_parent, post.ID )
			INNER JOIN {$wpdb->wc_product_meta_lookup} AS stock ON stock.product_id = product.ID
			INNER JOIN {$wpdb->postmeta} AS regular ON regular.post_id = item.product_id AND regular.meta_key = '_regular_price'
			WHERE item.onsale = 1
			AND item.stock_status <> 'outofstock'
			AND stock.stock_status <> 'outofstock'
			AND product.post_type = 'product'
			AND product.post_status = 'publish'
			AND product.post_password = ''
			AND regular.meta_value + 0 > 0
			AND NOT EXISTS ( SELECT 1 FROM {$wpdb->term_relationships} AS hidden WHERE hidden.object_id = product.ID AND hidden.term_taxonomy_id = %d )",
			$hidden
		);
		// phpcs:ignore WordPress.DB -- WooCommerce has no function for this that does not load every product. The line below keeps the answer.
		$most = (int) floor( (float) $wpdb->get_var( $sql ) );
		set_transient( 'gunnr_top_discount', $most, DAY_IN_SECONDS );

		return $most;
	}
endif;

if ( ! function_exists( 'gunnr_forget_top_discount' ) ) :
	/**
	 * Looks for the largest discount again after somebody has saved a product, or its
	 * stock status has changed. A sale that leaves some in stock changes neither.
	 *
	 * WooCommerce updates its table after most of these changes, and a visit in between
	 * would keep the old answer. So it is dropped again at the end of the request.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_forget_top_discount() {
		delete_transient( 'gunnr_top_discount' );
		if ( ! doing_action( 'shutdown' ) ) {
			add_action( 'shutdown', 'gunnr_forget_top_discount' );
		}
	}
endif;
add_action( 'save_post_product', 'gunnr_forget_top_discount' );
add_action( 'save_post_product_variation', 'gunnr_forget_top_discount' );
add_action( 'woocommerce_product_set_stock_status', 'gunnr_forget_top_discount' );
add_action( 'woocommerce_variation_set_stock_status', 'gunnr_forget_top_discount' );

if ( ! function_exists( 'gunnr_watch_visibility' ) ) :
	/**
	 * Looks for it again after a product has left the catalog or come back.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param int    $object_id Post ID.
	 * @param array  $terms     Terms.
	 * @param int[]  $ids       Their IDs.
	 * @param string $taxonomy  Name of the taxonomy.
	 * @return void
	 */
	function gunnr_watch_visibility( $object_id, $terms, $ids, $taxonomy ) {
		if ( 'product_visibility' === $taxonomy ) {
			gunnr_forget_top_discount();
		}
	}
endif;
add_action( 'set_object_terms', 'gunnr_watch_visibility', 10, 4 );

if ( ! function_exists( 'gunnr_watch_prices' ) ) :
	/**
	 * Looks for it again after a price has changed. An order changes the stock only.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param int|int[] $meta_id   ID of the entry.
	 * @param int       $object_id Post ID.
	 * @param string    $meta_key  Name of the entry.
	 * @return void
	 */
	function gunnr_watch_prices( $meta_id, $object_id, $meta_key ) {
		if ( in_array( $meta_key, array( '_price', '_regular_price' ), true ) ) {
			gunnr_forget_top_discount();
		}
	}
endif;
add_action( 'added_post_meta', 'gunnr_watch_prices', 10, 3 );
add_action( 'updated_post_meta', 'gunnr_watch_prices', 10, 3 );
add_action( 'deleted_post_meta', 'gunnr_watch_prices', 10, 3 );

if ( ! function_exists( 'gunnr_register_shop_bindings' ) ) :
	/**
	 * Lets a paragraph show how many products the shop has, or its largest discount.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_register_shop_bindings() {
		register_block_bindings_source(
			'gunnr/product-count',
			array(
				'label'              => _x( 'Number of products', 'Source of a block binding', 'gunnr' ),
				'get_value_callback' => static function () {
					return number_format_i18n( gunnr_shop_total() );
				},
			)
		);
		register_block_bindings_source(
			'gunnr/top-discount',
			array(
				'label'              => _x( 'Largest discount', 'Source of a block binding', 'gunnr' ),
				'get_value_callback' => static function () {
					/* translators: %s: Number of percent. The first character is a minus sign. */
					return sprintf( __( '−%s%%', 'gunnr' ), number_format_i18n( gunnr_top_discount() ) );
				},
			)
		);
	}
endif;
add_action( 'init', 'gunnr_register_shop_bindings' );

if ( ! function_exists( 'gunnr_product_brings_title' ) ) :
	/**
	 * Says that a page has its main heading when it opens with a product whose name is
	 * a level 1 heading, as some shop home pages do.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param bool   $has_title Whether a level 1 heading was found.
	 * @param string $opening   Markup of the first block of the page.
	 * @return bool
	 */
	function gunnr_product_brings_title( $has_title, $opening ) {
		if ( $has_title || ! preg_match( '/<!-- wp:post-title \{[^}]*"level":1[,}]/', $opening ) ) {
			return $has_title;
		}

		if ( preg_match( '/<!-- wp:woocommerce\/single-product \{[^}]*"productId":(\d+)/', $opening, $chosen ) ) {
			return gunnr_can_show_product( (int) $chosen[1] );
		}

		return str_contains( $opening, '"gunnrShop":"lead"' ) && (bool) gunnr_shop_picks( 1 );
	}
endif;
add_filter( 'gunnr_opening_has_title', 'gunnr_product_brings_title', 10, 2 );
