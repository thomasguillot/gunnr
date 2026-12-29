<?php
/**
 * Keeps the shop out of sight while WooCommerce is not active.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

if ( ! function_exists( 'gunnr_unregister_shop_patterns' ) ) :
	/**
	 * Unregisters the patterns made of blocks that WooCommerce provides.
	 *
	 * WordPress keeps the list of a theme's pattern files in a cache that does not
	 * know about plugins, so they are taken out after it registers them.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_unregister_shop_patterns() {
		$registry = WP_Block_Patterns_Registry::get_instance();
		foreach ( glob( get_parent_theme_file_path( 'patterns/*.php' ) ) as $file ) {
			$slug = 'gunnr/' . basename( $file, '.php' );
			if ( preg_match( '#/(?:(?:hidden-)?shop-.*|checkout-header|mini-cart)$#', $slug ) && $registry->is_registered( $slug ) ) {
				$registry->unregister( $slug );
			}
		}
	}
endif;
add_action( 'init', 'gunnr_unregister_shop_patterns', 11 );

if ( ! function_exists( 'gunnr_shop_words' ) ) :
	/**
	 * Returns the texts of the shop patterns, in English and in the language of the site,
	 * with the names of the product categories.
	 *
	 * The patterns cannot be read here, because their PHP calls WooCommerce. A text that
	 * changes in a pattern stays in this list, because pages hold the old one.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return string[]
	 */
	function gunnr_shop_words() {
		$words = array(
			'Also in the shop'                          => __( 'Also in the shop', 'gunnr' ),
			'Best sellers'                              => __( 'Best sellers', 'gunnr' ),
			'Departments'                               => __( 'Departments', 'gunnr' ),
			'Everything in the shop'                    => __( 'Everything in the shop', 'gunnr' ),
			'From the shop'                             => __( 'From the shop', 'gunnr' ),
			'Go to the shop'                            => __( 'Go to the shop', 'gunnr' ),
			'Just in'                                   => __( 'Just in', 'gunnr' ),
			'New in the shop'                           => __( 'New in the shop', 'gunnr' ),
			'On sale now'                               => __( 'On sale now', 'gunnr' ),
			'Price'                                     => __( 'Price', 'gunnr' ),
			'Product'                                   => __( 'Product', 'gunnr' ),
			'Rank'                                      => __( 'Rank', 'gunnr' ),
			'See everything'                            => __( 'See everything', 'gunnr' ),
			'Stock'                                     => __( 'Stock', 'gunnr' ),
			'The more a thing sells, the higher it stands. A new shop starts level.' => __( 'The more a thing sells, the higher it stands. A new shop starts level.', 'gunnr' ),
			'The table'                                 => __( 'The table', 'gunnr' ),
			'Search products'                           => __( 'Search products', 'gunnr' ),
			'What are you looking for?'                 => __( 'What are you looking for?', 'gunnr' ),
			'Search'                                    => __( 'Search', 'gunnr' ),
			'Things in the shop'                        => __( 'Things in the shop', 'gunnr' ),
			'Top of each department'                    => __( 'Top of each department', 'gunnr' ),
			'Up to'                                     => __( 'Up to', 'gunnr' ),
			'What came in last. Everything else is one click away.' => __( 'What came in last. Everything else is one click away.', 'gunnr' ),
			'The first story, and why it comes first'   => __( 'The first story, and why it comes first', 'gunnr' ),
			'The one that people will talk about'       => __( 'The one that people will talk about', 'gunnr' ),
			'What something costs, and who pays for it' => __( 'What something costs, and who pays for it', 'gunnr' ),
			'Letters, one of them angry'                => __( 'Letters, one of them angry', 'gunnr' ),
			'Subscribe'                                 => __( 'Subscribe', 'gunnr' ),
			'Sign up'                                   => __( 'Sign up', 'gunnr' ),
			'Digital'                                   => __( 'Digital', 'gunnr' ),
			'[Every story] on the site, and [every issue] as a file.' => __( '[Every story] on the site, and [every issue] as a file.', 'gunnr' ),
			'$5'                                        => __( '$5', 'gunnr' ),
			'a month'                                   => __( 'a month', 'gunnr' ),
			'Print and digital'                         => __( 'Print and digital', 'gunnr' ),
			'[Four] issues a year through your door, and all of the above.' => __( '[Four] issues a year through your door, and all of the above.', 'gunnr' ),
			'$60'                                       => __( '$60', 'gunnr' ),
			'a year'                                    => __( 'a year', 'gunnr' ),
			'Everything we print'                       => __( 'Everything we print', 'gunnr' ),
			'All of the above, and [our book of the year before the shop has it].' => __( 'All of the above, and [our book of the year before the shop has it].', 'gunnr' ),
			'$90'                                       => __( '$90', 'gunnr' ),
			'Shipping and returns'                      => __( 'Shipping and returns', 'gunnr' ),
			'More about it'                             => __( 'More about it', 'gunnr' ),
			'$00'                                       => __( '$00', 'gunnr' ),
			'to ship, and nothing from [amount]'        => __( 'to ship, and nothing from [amount]', 'gunnr' ),
			'working days before it leaves us'          => __( 'working days before it leaves us', 'gunnr' ),
			'days to change your mind'                  => __( 'days to change your mind', 'gunnr' ),
		);
		$names = ( new WP_Term_Query(
			array(
				'taxonomy'   => 'product_cat',
				'fields'     => 'names',
				'hide_empty' => false,
			)
		) )->get_terms();
		$names = array_map( 'html_entity_decode', $names );
		foreach ( $names as $name ) {
			$words[ "All in $name" ] = sprintf( /* translators: %s: name of a product category. */ __( 'All in %s', 'gunnr' ), $name );
		}

		// A number is a key of its own type in an array, so these come at the end.
		return array_merge( array_keys( $words ), array_values( $words ), $names, array( '00', '12', '34', '58', '72' ) );
	}
endif;

if ( ! function_exists( 'gunnr_has_shop_blocks' ) ) :
	/**
	 * Says whether a block, or one inside it, is a section of the shop patterns or lists products
	 * or their categories.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function gunnr_has_shop_blocks( $block ) {
		$name = $block['blockName'] ?? '';
		if ( in_array( $name, array( 'woocommerce/product-collection', 'woocommerce/single-product' ), true ) || in_array( 'gunnr-shop-part', gunnr_block_classes( $block ), true ) ) {
			return true;
		}
		if ( 'core/terms-query' === $name ) {
			return ! taxonomy_exists( $block['attrs']['termQuery']['taxonomy'] ?? 'category' );
		}
		foreach ( $block['innerBlocks'] ?? array() as $inner_block ) {
			if ( gunnr_has_shop_blocks( $inner_block ) ) {
				return true;
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'gunnr_markup_shows_only' ) ) :
	/**
	 * Says whether markup shows nothing but some texts.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string   $markup Markup of a block without those inside it.
	 * @param string[] $words  The texts. Without any, whether it shows nothing at all.
	 * @return bool
	 */
	function gunnr_markup_shows_only( $markup, $words = array() ) {
		if ( preg_match( '/<(?:img|svg|picture|video|audio|iframe|object|embed|canvas|math|input|select|textarea)\b|background-image:/i', $markup ) ) {
			return false;
		}
		$texts = array_map(
			static function ( $text ) {
				return trim( html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
			},
			preg_split( '/<[^>]*>/', $markup )
		);

		return ! array_diff( array_filter( $texts, 'strlen' ), $words );
	}
endif;

if ( ! function_exists( 'gunnr_shows_product' ) ) :
	/**
	 * Says whether a block in a list prints something of the product. Without WooCommerce it
	 * prints the same of the page.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block   The parsed block.
	 * @param bool  $in_list Whether it is in a list of products or categories.
	 * @return bool
	 */
	function gunnr_shows_product( $block, $in_list ) {
		$name = (string) $block['blockName'];
		if ( str_starts_with( $name, 'woocommerce/' ) || ( $in_list && preg_match( '#^core/(?:post-|term-|query-|comments?(?:-|$)|read-more$)#', $name ) ) || ( $in_list && 'core/avatar' === $name && empty( $block['attrs']['userId'] ) ) ) {
			return true;
		}
		$bindings = $block['attrs']['metadata']['bindings'] ?? array();
		foreach ( is_array( $bindings ) ? $bindings : array() as $binding ) {
			$source = is_array( $binding ) ? (string) ( $binding['source'] ?? '' ) : '';
			if ( preg_match( '#^(?:gunnr|woocommerce)/#', $source ) || ( $in_list && preg_match( '#^core/(?:post|term)-#', $source ) ) ) {
				return true;
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'gunnr_is_from_site_owner' ) ) :
	/**
	 * Says whether a block holds something that may be from the site owner.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array    $block The parsed block, without the shop.
	 * @param string[] $words Texts of the theme.
	 * @return bool
	 */
	function gunnr_is_from_site_owner( $block, $words = array() ) {
		$texts = array( '', 'core/heading', 'core/paragraph', 'core/button', 'core/buttons', 'core/list', 'core/list-item', 'core/quote', 'core/table', 'core/image', 'core/html', 'core/group', 'core/columns', 'core/column', 'core/cover' );
		if ( in_array( $block['blockName'], array( 'core/spacer', 'core/separator' ), true ) ) {
			return false;
		}
		if ( $words && 'core/search' === $block['blockName'] && 'product' === ( $block['attrs']['query']['post_type'] ?? '' ) ) {
			return (bool) array_diff( array_filter( array_intersect_key( $block['attrs'], array_flip( array( 'label', 'placeholder', 'buttonText' ) ) ), 'is_string' ), $words );
		}
		if ( ! empty( $block['attrs']['metadata']['bindings'] ) || ! empty( $block['attrs']['style']['background']['backgroundImage'] ) || ! gunnr_markup_shows_only( $block['innerHTML'], $words ) ) {
			return true;
		}
		if ( ! $block['innerBlocks'] ) {
			return ! in_array( (string) $block['blockName'], $texts, true );
		}
		foreach ( $block['innerBlocks'] as $inner_block ) {
			if ( gunnr_is_from_site_owner( $inner_block, $words ) ) {
				return true;
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'gunnr_without_shop' ) ) :
	/**
	 * Takes out of a block what shows products, and sections in which nobody has typed anything.
	 *
	 * When in doubt, a text stays: one of the theme that is left is a small mistake, and words of
	 * the site owner that are gone are a large one. So only a section of the theme is compared with
	 * its own texts, and it goes or stays with all of them.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array    $block   The parsed block.
	 * @param bool     $in_list Whether the block is in a list of products or categories.
	 * @param string[] $seen    Patterns around it.
	 * @return array|null The block, or null when nothing is left of it.
	 */
	function gunnr_without_shop( $block, $in_list = false, $seen = array() ) {
		$block  += array(
			'blockName'    => null,
			'attrs'        => array(),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		);
		$name    = (string) $block['blockName'];
		$is_list = 'core/terms-query' === $name && gunnr_has_shop_blocks( $block );
		$pattern = gunnr_pattern_blocks( $block );

		// These choose their own stories or terms, so what is in them is not about a product.
		if ( in_array( $name, array( 'core/query', 'core/terms-query' ), true ) && ! $is_list ) {
			return $block;
		}
		if ( $pattern ) {
			list( $key, $blocks ) = $pattern;
			if ( ! $blocks || in_array( $key, $seen, true ) ) {
				return null;
			}
			if ( ! $in_list ) {
				return $block;
			}
			$left = array();
			foreach ( $blocks as $inner_block ) {
				$left[] = gunnr_without_shop( $inner_block, true, array_merge( $seen, array( $key ) ) );
			}
			$left = array_values( array_filter( $left ) );
			if ( ! array_filter( $left, 'gunnr_is_from_site_owner' ) ) {
				return null;
			}
			if ( 'core/pattern' === $name ) {
				return gunnr_loose_blocks( $left );
			}
			// Its overrides reach its blocks only from here, so they are looked at when they are printed.
			$block['attrs']['gunnrInList'] = true;
			return $block;
		}

		// A Cover would show the picture of the page.
		if ( $in_list ) {
			unset( $block['attrs']['useFeaturedImage'] );
		}
		$is_loose = $is_list || gunnr_shows_product( $block, $in_list );
		if ( ! $block['innerBlocks'] ) {
			if ( $is_loose ) {
				return str_starts_with( $name, 'woocommerce/' ) && ! gunnr_markup_shows_only( $block['innerHTML'] ) ? $block : null;
			}
			return in_array( $name, array( 'core/spacer', 'core/separator' ), true ) || gunnr_is_from_site_owner( $block ) ? $block : null;
		}

		// What WooCommerce says about an empty list, which nobody has seen while there are products.
		$nothing = array( 'No results found', 'You can try', 'clearing any filters', 'or head to our', "store's home" );
		if ( 'woocommerce/product-collection-no-results' === $name && ! gunnr_is_from_site_owner( array( 'blockName' => '' ) + $block, $nothing ) ) {
			return null;
		}

		$kept = array();
		foreach ( $block['innerBlocks'] as $index => $inner_block ) {
			$kept[ $index ] = gunnr_without_shop( $inner_block, $in_list || $is_list || str_starts_with( $name, 'woocommerce/' ), $seen );
		}
		$rest    = array_values( array_filter( $kept ) );
		$content = array();
		$index   = 0;
		foreach ( $block['innerContent'] as $chunk ) {
			if ( is_string( $chunk ) || $kept[ $index++ ] ) {
				$content[] = $chunk;
			}
		}
		$is_changed            = count( $rest ) < count( $kept );
		$block['innerBlocks']  = $rest;
		$block['innerContent'] = $content;

		$classes = gunnr_block_classes( $block );
		$words   = in_array( 'gunnr-shop-part', $classes, true ) ? gunnr_shop_words() : array();
		if ( ( $words || $is_loose || $is_changed ) && ! gunnr_is_from_site_owner( array( 'attrs' => $is_loose ? array() : $block['attrs'] ) + $block, $words ) ) {
			return null;
		}
		if ( $is_loose && gunnr_markup_shows_only( $block['innerHTML'] ) ) {
			return gunnr_loose_blocks( $rest );
		}
		if ( 'core/columns' === $name && $is_changed && 1 === count( $rest ) && $rest[0]['innerBlocks'] ) {
			return gunnr_loose_blocks( $rest[0]['innerBlocks'] );
		}

		// The color of one belongs to its large picture, and the other has no space at its edges.
		if ( array_intersect( array( 'gunnr-lead-band', 'gunnr-one-product' ), $classes ) && is_string( $content[0] ?? null ) ) {
			$wrapper = new WP_HTML_Tag_Processor( $content[0] );
			$wrapper->next_tag();
			$wrapper->remove_class( 'gunnr-lead-band' );
			if ( ! array_filter( (array) ( $block['attrs']['style']['spacing']['padding'] ?? array() ) ) && ! in_array( 'gunnr-panel', $classes, true ) ) {
				$block['attrs']['layout'] = array( 'type' => 'constrained' );
				$wrapper->set_attribute( 'style', trim( preg_replace( '/padding-[a-z]+:0;?/', '', (string) $wrapper->get_attribute( 'style' ) ) . ';', ';' ) . ';padding-block:var(--wp--preset--spacing--60)' );
			}
			$block['innerContent'][0] = $wrapper->get_updated_html();
		}

		return $block;
	}
endif;

if ( ! function_exists( 'gunnr_pattern_blocks' ) ) :
	/**
	 * Reads the blocks of a synced or a registered pattern, as far as WordPress prints it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return array|null What tells it from other patterns, and its parsed blocks. Null for any other block.
	 */
	function gunnr_pattern_blocks( $block ) {
		if ( 'core/block' === $block['blockName'] ) {
			$id     = (int) ( $block['attrs']['ref'] ?? 0 );
			$synced = $id ? get_post( $id ) : null;
			return array( "block-$id", $synced && 'wp_block' === $synced->post_type && 'publish' === $synced->post_status && ! $synced->post_password ? parse_blocks( $synced->post_content ) : array() );
		}
		if ( 'core/pattern' === $block['blockName'] ) {
			$slug       = (string) ( $block['attrs']['slug'] ?? '' );
			$registered = WP_Block_Patterns_Registry::get_instance()->get_registered( $slug );
			return array( $slug, $registered ? parse_blocks( $registered['content'] ) : array() );
		}

		return null;
	}
endif;

if ( ! function_exists( 'gunnr_loose_blocks' ) ) :
	/**
	 * Puts blocks together without markup around them.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array[] $blocks Parsed blocks.
	 * @return array A parsed block.
	 */
	function gunnr_loose_blocks( $blocks ) {
		return array(
			'blockName'    => null,
			'attrs'        => array(),
			'innerBlocks'  => $blocks,
			'innerHTML'    => '',
			// WordPress keeps the old content when this is empty.
			'innerContent' => $blocks ? array_fill( 0, count( $blocks ), null ) : array( '' ),
		);
	}
endif;

if ( ! function_exists( 'gunnr_lower_main_headings' ) ) :
	/**
	 * Makes level 1 headings level 2, for a page that shows its title or the name of the site as one.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return array
	 */
	function gunnr_lower_main_headings( $block ) {
		if ( 'core/heading' === $block['blockName'] && 1 === ( $block['attrs']['level'] ?? 2 ) ) {
			$block['attrs']['level'] = 2;
			$block['innerHTML']      = preg_replace( '#<(/?)h1\b#', '<$1h2', $block['innerHTML'] );
			$block['innerContent']   = array( $block['innerHTML'] );
		}
		$block['innerBlocks'] = array_map( 'gunnr_lower_main_headings', $block['innerBlocks'] );

		return $block;
	}
endif;

if ( ! function_exists( 'gunnr_hide_shop_content' ) ) :
	/**
	 * Leaves the shop out of pages and stories that hold it.
	 *
	 * WordPress would print what is left of the blocks, with the page in the place of the
	 * product: its title under "Best sellers".
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array         $block  The parsed block.
	 * @param array         $source The block before any change.
	 * @param WP_Block|null $around The block around it.
	 * @return array The block without the shop.
	 */
	function gunnr_hide_shop_content( $block, $source = array(), $around = null ) {
		$in_list = $around && 'core/block' === $around->name && ! empty( $around->parsed_block['attrs']['gunnrInList'] );
		if ( ! $in_list && ! gunnr_has_shop_blocks( $block ) ) {
			return $block;
		}

		$rest = gunnr_without_shop( $block, $in_list );
		if ( ! $rest ) {
			return gunnr_loose_blocks( array() );
		}
		if ( ! str_contains( serialize_block( $rest ), '<h1' ) ) {
			return $rest;
		}

		$page     = is_page() && ! is_front_page() ? get_queried_object() : null;
		$template = $page instanceof WP_Post ? get_page_template_slug( $page ) : '';
		$is_title = $page instanceof WP_Post && ( 'page-no-title' === $template || ( ! $template && gunnr_page_brings_its_title( $page ) ) );

		return $is_title ? $rest : gunnr_lower_main_headings( $rest );
	}
endif;
add_filter( 'render_block_data', 'gunnr_hide_shop_content', 10, 3 );

if ( ! function_exists( 'gunnr_shop_part_has_no_title' ) ) :
	/**
	 * Keeps the title of a page whose opening loses its heading with the shop.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param bool   $has_title Whether a level 1 heading was found.
	 * @param string $opening   Markup of the first block of the page.
	 * @return bool
	 */
	function gunnr_shop_part_has_no_title( $has_title, $opening ) {
		$rest = $has_title ? gunnr_without_shop( parse_blocks( $opening )[0] ) : null;

		return $rest && str_contains( serialize_block( $rest ), '<h1' );
	}
endif;
add_filter( 'gunnr_opening_has_title', 'gunnr_shop_part_has_no_title', 10, 2 );

if ( ! function_exists( 'gunnr_hide_shop_templates' ) ) :
	/**
	 * Leaves the shop templates and template parts out of the Site Editor and of
	 * the choice of templates, so a page called Cart is an ordinary page.
	 *
	 * Templates that the site owner has created or edited are kept.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param WP_Block_Template[] $templates Templates or template parts.
	 * @return WP_Block_Template[]
	 */
	function gunnr_hide_shop_templates( $templates ) {
		$shop = array(
			'archive-product',
			'checkout-header',
			'coming-soon',
			'mini-cart',
			'order-confirmation',
			'page-cart',
			'page-checkout',
			'page-my-account',
			'product-search-results',
			'single-product',
			'single-product-to-read',
			'taxonomy-product_attribute',
			'taxonomy-product_brand',
			'taxonomy-product_cat',
			'taxonomy-product_tag',
		);

		return array_values(
			array_filter(
				$templates,
				static function ( $template ) use ( $shop ) {
					return 'theme' !== $template->source || ! in_array( $template->slug, $shop, true );
				}
			)
		);
	}
endif;
add_filter( 'get_block_templates', 'gunnr_hide_shop_templates' );
