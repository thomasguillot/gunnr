<?php
/**
 * Keeps the shop out of sight. Loaded only when WooCommerce is not active.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

if ( ! function_exists( 'gunnr_unregister_shop_patterns' ) ) :
	/**
	 * Drops the shop patterns when WooCommerce is not active.
	 *
	 * WordPress registers every file in patterns/, and these are made of
	 * blocks that only WooCommerce provides.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_unregister_shop_patterns() {
		// The registry is not read here: listing it runs the PHP of every pattern, and these call WooCommerce.
		foreach ( wp_get_theme( get_template() )->get_block_patterns() as $pattern ) {
			if ( preg_match( '#^gunnr/(?:shop-|hidden-shop-|mini-cart$|checkout-header$)#', $pattern['slug'] ) ) {
				unregister_block_pattern( $pattern['slug'] );
			}
		}
	}
endif;
add_action( 'init', 'gunnr_unregister_shop_patterns', 11 );

if ( ! function_exists( 'gunnr_hide_shop_templates' ) ) :
	/**
	 * Hides the theme's shop templates and parts when WooCommerce is not active.
	 *
	 * Without this, an ordinary page with the slug "cart" would pick the
	 * page-cart template and show nothing. Templates edited by the site owner
	 * are kept.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param WP_Block_Template[] $templates Templates or template parts found.
	 * @return WP_Block_Template[] The list without the shop ones.
	 */
	function gunnr_hide_shop_templates( $templates ) {
		$shop = array(
			'archive-product',
			'product-search-results',
			'single-product',
			'page-cart',
			'page-checkout',
			'order-confirmation',
			'coming-soon',
			'mini-cart',
			'checkout-header',
			'page-my-account',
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

if ( ! function_exists( 'gunnr_shop_words' ) ) :
	/**
	 * Returns the texts that a part of the theme has when it is inserted.
	 *
	 * The patterns cannot be read here, because their PHP calls WooCommerce.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return string[] Texts in English and in the language of the site, or none for a block that is not such a part.
	 */
	function gunnr_shop_words( $block ) {
		if ( ! in_array( 'gunnr-shop-part', gunnr_block_classes( $block ), true ) ) {
			return array();
		}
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
			'More in the shop'                          => __( 'More in the shop', 'gunnr' ),
			'More about it'                             => __( 'More about it', 'gunnr' ),
			'$00'                                       => __( '$00', 'gunnr' ),
			'to ship, and nothing from [amount]'        => __( 'to ship, and nothing from [amount]', 'gunnr' ),
			'working days before it leaves us'          => __( 'working days before it leaves us', 'gunnr' ),
			'days to change your mind'                  => __( 'days to change your mind', 'gunnr' ),
		);
		// The contents of the issue are one block.
		$contents = array( '12', 'The first story, and why it comes first', '34', 'The one that people will talk about', '58', 'What something costs, and who pays for it', '72', 'Letters, one of them angry' );

		return array_merge( array_keys( $words ), array_values( $words ), array( '00', implode( '', $contents ), strtr( implode( '', $contents ), $words ) ) );
	}
endif;

if ( ! function_exists( 'gunnr_mark_category_names' ) ) :
	/**
	 * Marks the names of product categories that a pattern has written.
	 *
	 * Such a name counts as a text of the theme only beside its link "All in ...", or as a link to
	 * the category in the shop home page Table. Anywhere else, somebody may have typed it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return array
	 */
	function gunnr_mark_category_names( $block ) {
		$inner_blocks = $block['innerBlocks'];
		$name         = 'core/heading' === ( $inner_blocks[0]['blockName'] ?? '' ) ? gunnr_text_of_block( $inner_blocks[0] ) : null;
		if ( $name && in_array( 'gunnr-head', gunnr_block_classes( $block ), true ) && isset( $inner_blocks[1] )
			/* translators: %s: Name of a product category. */
			&& in_array( gunnr_text_of_block( $inner_blocks[1] ), array( "All in $name", sprintf( __( 'All in %s', 'gunnr' ), $name ) ), true ) ) {
			$block['innerBlocks'][0]['attrs']['gunnrShopName'] = true;
			$block['innerBlocks'][1]['attrs']['gunnrShopName'] = true;
			$block['innerBlocks'][1]['attrs']['gunnrShopLink'] = true;
			return $block;
		}
		if ( $name && in_array( 'gunnr-department', gunnr_block_classes( $block ), true ) && preg_match( '#^\s*<h\d[^>]*><a href="([^"]+)">[^<]+</a></h\d>\s*$#', $inner_blocks[0]['innerHTML'], $link ) ) {
			wp_parse_str( (string) wp_parse_url( html_entity_decode( $link[1] ), PHP_URL_QUERY ), $query );
			$slug  = is_string( $query['product_cat'] ?? null ) ? $query['product_cat'] : basename( (string) wp_parse_url( $link[1], PHP_URL_PATH ) );
			$names = new WP_Term_Query(
				array(
					'taxonomy'   => 'product_cat',
					'slug'       => $slug,
					'fields'     => 'names',
					'hide_empty' => false,
				)
			);
			if ( $slug && in_array( $name, array_map( static fn( $found ) => html_entity_decode( $found, ENT_QUOTES | ENT_HTML5, 'UTF-8' ), $names->get_terms() ), true ) ) {
				$block['innerBlocks'][0]['attrs']['gunnrShopName'] = true;
			}
			return $block;
		}
		$block['innerBlocks'] = array_map( 'gunnr_mark_category_names', $inner_blocks );

		return $block;
	}
endif;

if ( ! function_exists( 'gunnr_is_shop_list' ) ) :
	/**
	 * Says whether a block shows products, categories or reviews of the shop.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function gunnr_is_shop_list( $block ) {
		if ( 'core/terms-query' === $block['blockName'] ) {
			return ! taxonomy_exists( $block['attrs']['termQuery']['taxonomy'] ?? 'category' );
		}
		if ( 'core/query' === $block['blockName'] ) {
			return 'product' === ( $block['attrs']['query']['postType'] ?? '' ) && ! post_type_exists( 'product' );
		}

		return in_array( $block['blockName'], array( 'woocommerce/product-collection', 'woocommerce/single-product', 'woocommerce/product-categories', 'woocommerce/all-reviews' ), true );
	}
endif;

if ( ! function_exists( 'gunnr_chooses_content' ) ) :
	/**
	 * Says whether a block shows posts or terms that it finds itself, so that nothing in it is about a product.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function gunnr_chooses_content( $block ) {
		return in_array( $block['blockName'], array( 'core/query', 'core/terms-query' ), true ) && ! gunnr_is_shop_list( $block );
	}
endif;

if ( ! function_exists( 'gunnr_has_content_in_attributes' ) ) :
	/**
	 * Says whether a block has content that is not in its saved markup.
	 *
	 * A color or a gradient is none.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function gunnr_has_content_in_attributes( $block ) {
		$attributes = $block['attrs'];
		$picture    = $attributes['style']['background']['backgroundImage'] ?? '';
		if ( is_array( $picture ) ) {
			$picture = $picture['url'] ?? '';
		}

		return ! empty( $attributes['metadata']['bindings'] )
			|| ! empty( $attributes['label'] )
			|| ! empty( $attributes['title'] )
			|| ! empty( $attributes['caption'] )
			|| ( is_string( $picture ) && ! preg_match( '#^\s*(?:none\s*)?$|^(?!.*url\().*gradient\(#is', $picture ) );
	}
endif;

if ( ! function_exists( 'gunnr_text_of_block' ) ) :
	/**
	 * Reads the text that a block has saved outside of the blocks in it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return string|null The text, or null when a picture or other media is there, or a text from elsewhere.
	 */
	function gunnr_text_of_block( $block ) {
		if ( gunnr_has_content_in_attributes( $block ) || preg_match( '#<(?:img|svg|picture|video|audio|iframe|embed|object|canvas|math)\b|background-image:#i', $block['innerHTML'] ) ) {
			return null;
		}

		return trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $block['innerHTML'] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
	}
endif;

if ( ! function_exists( 'gunnr_is_blank' ) ) :
	/**
	 * Says whether a block is only space, a line, or a text or box without content.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function gunnr_is_blank( $block ) {
		if ( ! empty( $block['gunnrIsLeft'] ) ) {
			return false;
		}

		return in_array( $block['blockName'], array( 'core/separator', 'core/spacer' ), true )
			|| ( in_array( $block['blockName'], array( 'core/heading', 'core/paragraph', 'core/button', 'core/buttons', 'core/group', 'core/columns', 'core/column' ), true ) && '' === gunnr_text_of_block( $block ) && ! array_filter( $block['innerBlocks'], static fn( $inner_block ) => ! gunnr_is_blank( $inner_block ) ) );
	}
endif;

if ( ! function_exists( 'gunnr_prints_product' ) ) :
	/**
	 * Says whether a block in a list shows something of the product.
	 *
	 * Without WooCommerce it shows the same of the page.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function gunnr_prints_product( $block ) {
		if ( preg_match( '#^core/(?:(?:post|term)-(?!template$)|query-|comments?(?:-|$)|read-more$)#', (string) $block['blockName'] ) || ( 'core/avatar' === $block['blockName'] && empty( $block['attrs']['userId'] ) ) ) {
			return true;
		}

		$bindings = $block['attrs']['metadata']['bindings'] ?? array();
		$shown    = 'core/image' === $block['blockName'] ? array( 'id', 'url' ) : array( 'content', 'text' );
		foreach ( is_array( $bindings ) ? array_intersect_key( $bindings, array_flip( $shown ) ) : array() as $binding ) {
			if ( is_string( $binding['source'] ?? null ) && preg_match( '#^(?:core/(?:post|term)-|woocommerce/|gunnr/)#', $binding['source'] ) ) {
				return true;
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'gunnr_is_shop_number' ) ) :
	/**
	 * Says whether a block shows a number that the theme reads from the shop, such as the largest discount.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function gunnr_is_shop_number( $block ) {
		$source = $block['attrs']['metadata']['bindings']['content']['source'] ?? '';

		return is_string( $source ) && str_starts_with( $source, 'gunnr/' );
	}
endif;

if ( ! function_exists( 'gunnr_leads_to_shop' ) ) :
	/**
	 * Says whether a text of the theme is a link to the shop or to a category.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return bool
	 */
	function gunnr_leads_to_shop( $block ) {
		$links = array( 'Everything in the shop', __( 'Everything in the shop', 'gunnr' ), 'Go to the shop', __( 'Go to the shop', 'gunnr' ), 'See everything', __( 'See everything', 'gunnr' ) );

		return ! empty( $block['attrs']['gunnrShopLink'] ) || in_array( gunnr_text_of_block( $block ), $links, true );
	}
endif;

if ( ! function_exists( 'gunnr_with_own_look' ) ) :
	/**
	 * Gives what is left of a section a look without its product.
	 *
	 * The color of the lead belongs to its large picture, and a band for one product has
	 * no space at its edges.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return array
	 */
	function gunnr_with_own_look( $block ) {
		$classes = gunnr_block_classes( $block );
		if ( ! array_intersect( array( 'gunnr-lead-band', 'gunnr-one-product' ), $classes ) || ! is_string( $block['innerContent'][0] ?? null ) ) {
			return $block;
		}
		$box = new WP_HTML_Tag_Processor( $block['innerContent'][0] );
		if ( ! $box->next_tag() ) {
			return $block;
		}
		$box->remove_class( 'gunnr-lead-band' );
		$padding = (array) ( $block['attrs']['style']['spacing']['padding'] ?? array() );
		if ( ! array_filter( $padding ) && ! in_array( 'gunnr-panel', $classes, true ) ) {
			$style = trim( preg_replace( '#padding-[a-z]+:0;?#', '', (string) $box->get_attribute( 'style' ) ), ' ;' );
			$box->set_attribute( 'style', ( $style ? "$style;" : '' ) . 'padding-block:var(--wp--preset--spacing--60)' );
			$block['attrs']['layout'] = array( 'type' => 'constrained' );
		}
		$block['innerContent'][0] = $box->get_updated_html();

		return $block;
	}
endif;

if ( ! function_exists( 'gunnr_page_hides_title' ) ) :
	/**
	 * Says whether the content being printed is that of a page that shows its title nowhere else.
	 *
	 * The front page has the name of the site.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return bool
	 */
	function gunnr_page_hides_title() {
		return is_page() && ! is_front_page() && get_the_ID() === get_queried_object_id() && 'page-no-title' === get_page_template_slug( get_queried_object_id() );
	}
endif;

if ( ! function_exists( 'gunnr_has_main_heading' ) ) :
	/**
	 * Says whether one of the blocks, or a block in them, is a level 1 heading.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array[] $blocks Parsed blocks.
	 * @return bool
	 */
	function gunnr_has_main_heading( $blocks ) {
		foreach ( $blocks as $block ) {
			$is_title = in_array( $block['blockName'], array( 'core/post-title', 'core/site-title', 'core/query-title' ), true );
			if ( ( $is_title && 1 === ( $block['attrs']['level'] ?? 2 ) ) || preg_match( '#<h1\b#i', $block['innerHTML'] ) || gunnr_has_main_heading( $block['innerBlocks'] ) ) {
				return true;
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'gunnr_takes_main_heading' ) ) :
	/**
	 * Says whether the title of the page goes here as its main heading: at the first place
	 * for it, and only when no level 1 heading is left in the content.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param bool $is_new Whether the content is printed from its start.
	 * @return bool
	 */
	function gunnr_takes_main_heading( $is_new = false ) {
		static $is_taken = false;

		if ( $is_new ) {
			$is_taken = false;
		}
		if ( $is_new || $is_taken || ! gunnr_page_hides_title() ) {
			return false;
		}

		// Nothing takes it while the content is looked through.
		$is_taken = true;
		foreach ( parse_blocks( get_post()->post_content ) as $block ) {
			$rest = gunnr_without_shop( gunnr_open_pattern( $block ) );
			if ( $rest && gunnr_has_main_heading( array( $rest ) ) ) {
				return false;
			}
		}

		return true;
	}
endif;

if ( ! function_exists( 'gunnr_restart_main_heading' ) ) :
	/**
	 * Lets every rendering of a page have its main heading. Plugins for search engines render the content first.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param mixed $content Content, or what the action passes.
	 * @return mixed
	 */
	function gunnr_restart_main_heading( $content ) {
		if ( get_the_ID() === get_queried_object_id() ) {
			gunnr_takes_main_heading( true );
		}

		return $content;
	}
endif;
add_action( 'wp', 'gunnr_restart_main_heading' );
add_filter( 'the_content', 'gunnr_restart_main_heading', 0 );

if ( ! function_exists( 'gunnr_main_heading_of_list' ) ) :
	/**
	 * Finds the name of a product that is the main heading of its page.
	 *
	 * Without a product, WordPress prints the title of the page there. That is
	 * the right heading when the page shows its title nowhere else.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return array|null The parsed Title block, or null when there is none.
	 */
	function gunnr_main_heading_of_list( $block ) {
		if ( gunnr_chooses_content( $block ) ) {
			return null;
		}
		foreach ( $block['innerBlocks'] as $inner_block ) {
			if ( 'core/post-title' === $inner_block['blockName'] && 1 === ( $inner_block['attrs']['level'] ?? 2 ) ) {
				unset( $inner_block['attrs']['isLink'] );
				return $inner_block;
			}
			$heading = gunnr_main_heading_of_list( $inner_block );
			if ( $heading ) {
				return $heading;
			}
		}

		return null;
	}
endif;

if ( ! function_exists( 'gunnr_open_pattern' ) ) :
	/**
	 * Puts the blocks of a pattern in the place of the block that refers to it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array    $block The parsed block.
	 * @param string[] $seen  Patterns around it. One that holds itself is empty.
	 * @return array The block, or a block without a name around those of the pattern.
	 */
	function gunnr_open_pattern( $block, $seen = array() ) {
		global $wp_embed;

		$is_synced = 'core/block' === $block['blockName'];
		if ( $is_synced || 'core/pattern' === $block['blockName'] ) {
			$reference = $block['attrs'][ $is_synced ? 'ref' : 'slug' ] ?? '';
			$reference = is_scalar( $reference ) ? (string) $reference : '';
			$content   = '';
			if ( ! in_array( $reference, $seen, true ) ) {
				$pattern = $is_synced ? get_post( (int) $reference ) : WP_Block_Patterns_Registry::get_instance()->get_registered( $reference );
				if ( ! $is_synced ) {
					$content = $pattern['content'] ?? '';
				} elseif ( (int) $reference && $pattern && 'wp_block' === $pattern->post_type && 'publish' === $pattern->post_status && ! $pattern->post_password ) {
					$content = $wp_embed->run_shortcode( $pattern->post_content );
				}
			}
			$seen[]                = $reference;
			$block['blockName']    = null;
			$block['innerBlocks']  = parse_blocks( $wp_embed->autoembed( $content ) );
			$block['innerContent'] = array_fill( 0, count( $block['innerBlocks'] ), null );
		}

		if ( gunnr_chooses_content( $block ) ) {
			return $block;
		}
		foreach ( $block['innerBlocks'] as $index => $inner_block ) {
			$block['innerBlocks'][ $index ] = gunnr_open_pattern( $inner_block, $seen );
		}

		return $block;
	}
endif;

if ( ! function_exists( 'gunnr_with_blocks' ) ) :
	/**
	 * Gives a block other blocks, or none in the place of some.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block        The parsed block.
	 * @param array $inner_blocks What is now in the place of each inner block: a parsed block, or null.
	 * @param bool  $is_changed   Whether something was taken off the block itself.
	 * @return array|null The block, or null when it is an empty box now. What is in a box of a plugin is not known, so that stays.
	 */
	function gunnr_with_blocks( $block, $inner_blocks, $is_changed = false ) {
		if ( ! $is_changed && $inner_blocks && $inner_blocks === $block['innerBlocks'] ) {
			return $block;
		}

		$left      = array_filter( $inner_blocks );
		$is_plugin = $block['blockName'] && ! preg_match( '#^(?:core|woocommerce)/#', $block['blockName'] );
		if ( ! $is_plugin && '' === gunnr_text_of_block( $block ) && ! array_filter( $left, static fn( $inner_block ) => ! gunnr_is_blank( $inner_block ) ) ) {
			return null;
		}

		$content = array();
		$index   = 0;
		foreach ( $block['innerContent'] as $chunk ) {
			if ( is_string( $chunk ) || $inner_blocks[ $index++ ] ) {
				$content[] = $chunk;
			}
		}
		$block['innerBlocks']  = array_values( $left );
		$block['innerContent'] = $content;
		// Spares the boxes around it another look at all that is in it.
		$block['gunnrIsLeft'] = true;

		return 'core/columns' === $block['blockName'] && 1 === count( $left ) && count( $inner_blocks ) > 1 ? gunnr_with_one_column( $block ) : $block;
	}
endif;

if ( ! function_exists( 'gunnr_with_one_column' ) ) :
	/**
	 * Gives the last column of some the whole width.
	 *
	 * Its blocks take the place of the columns, unless somebody gave one of the two
	 * boxes a look of its own.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $columns The parsed Columns block, with one column in it.
	 * @return array The block, or a block without a name around those of the column.
	 */
	function gunnr_with_one_column( $columns ) {
		$column = $columns['innerBlocks'][0];
		$set    = array_diff_key( $columns['attrs'] + $column['attrs'], array_flip( array( 'isStackedOnMobile', 'verticalAlignment', 'width' ) ) );
		if ( ! $set && $column['innerBlocks'] && ! preg_match( '#\sid=#', $columns['innerHTML'] . $column['innerHTML'] ) && '' === gunnr_text_of_block( $columns ) . gunnr_text_of_block( $column ) ) {
			return array(
				'blockName'    => null,
				'attrs'        => array(),
				'innerBlocks'  => $column['innerBlocks'],
				'innerHTML'    => '',
				'innerContent' => array_fill( 0, count( $column['innerBlocks'] ), null ),
			);
		}

		unset( $column['attrs']['width'] );
		$box = new WP_HTML_Tag_Processor( (string) ( $column['innerContent'][0] ?? '' ) );
		if ( $box->next_tag() ) {
			$style = trim( preg_replace( '#flex-basis:[^;]*;?#', '', (string) $box->get_attribute( 'style' ) ) );
			if ( $style ) {
				$box->set_attribute( 'style', $style );
			} else {
				$box->remove_attribute( 'style' );
			}
			$column['innerContent'][0] = $box->get_updated_html();
		}
		$columns['innerBlocks'][0] = $column;

		return $columns;
	}
endif;

if ( ! function_exists( 'gunnr_has_typed' ) ) :
	/**
	 * Says whether somebody put something into a part of the theme.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array[]  $blocks Parsed blocks, without those that show a product.
	 * @param string[] $words  Texts of the theme.
	 * @return bool
	 */
	function gunnr_has_typed( $blocks, $words ) {
		foreach ( $blocks as $block ) {
			if ( $block['innerBlocks'] ) {
				if ( '' !== gunnr_text_of_block( $block ) || gunnr_has_typed( $block['innerBlocks'], $words ) ) {
					return true;
				}
			} elseif ( ! gunnr_is_blank( $block ) && empty( $block['attrs']['gunnrMainHeading'] ) && ! gunnr_is_shop_word( $block, $words ) ) {
				return true;
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'gunnr_is_shop_word' ) ) :
	/**
	 * Says whether a block is a text of the theme that nobody changed.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array    $block The parsed block.
	 * @param string[] $words Texts of the theme.
	 * @return bool
	 */
	function gunnr_is_shop_word( $block, $words ) {
		if ( ! empty( $block['attrs']['gunnrShopName'] ) ) {
			return true;
		}
		if ( 'core/search' === $block['blockName'] && 'product' === ( $block['attrs']['query']['post_type'] ?? '' ) ) {
			return ! array_diff( array_intersect_key( $block['attrs'], array_flip( array( 'label', 'placeholder', 'buttonText' ) ) ), $words );
		}

		return in_array( $block['blockName'], array( 'core/heading', 'core/paragraph', 'core/button', 'core/table' ), true ) && in_array( gunnr_text_of_block( $block ), $words, true );
	}
endif;

if ( ! function_exists( 'gunnr_without_shop_words' ) ) :
	/**
	 * Takes the texts of the theme out of a block.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array    $block      The parsed block.
	 * @param string[] $words      Texts of the theme.
	 * @param bool     $only_links Whether everything stays but what leads to the shop.
	 * @return array|null The block, or null when nothing is left in it.
	 */
	function gunnr_without_shop_words( $block, $words, $only_links ) {
		if ( ! $block['innerBlocks'] ) {
			if ( ! gunnr_is_shop_word( $block, $words ) || ( $only_links && ! gunnr_leads_to_shop( $block ) ) ) {
				return $block;
			}
			if ( 'core/heading' === $block['blockName'] && 1 === ( $block['attrs']['level'] ?? 2 ) && gunnr_takes_main_heading() ) {
				$class_name = $block['attrs']['className'] ?? '';
				return parse_blocks( '<!-- wp:post-title ' . wp_json_encode( array( 'level' => 1 ) + ( $class_name ? array( 'className' => $class_name ) : array() ) ) . ' /-->' )[0];
			}
			return null;
		}

		return gunnr_with_blocks( $block, array_map( static fn( $inner_block ) => gunnr_without_shop_words( $inner_block, $words, $only_links ), $block['innerBlocks'] ) );
	}
endif;

if ( ! function_exists( 'gunnr_without_shop' ) ) :
	/**
	 * Takes out of a block what shows a product, and what the theme says about it.
	 *
	 * When in doubt, a block stays: a text of the theme that is left is a small
	 * mistake, and words of a person that are gone are a large one.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block   The parsed block.
	 * @param bool  $in_list Whether the block is in a list.
	 * @return array|null The block, or null when nothing is left in it.
	 */
	function gunnr_without_shop( $block, $in_list = false ) {
		$is_list = gunnr_is_shop_list( $block );
		if ( 'woocommerce/product-collection-no-results' === $block['blockName'] || ( $in_list && gunnr_prints_product( $block ) ) || gunnr_is_shop_number( $block ) ) {
			return null;
		}
		if ( gunnr_chooses_content( $block ) ) {
			$in_list = false;
		}

		// A list in this one adds no main heading of its own.
		$heading = null;
		if ( $is_list && ! $in_list ) {
			$block   = gunnr_open_pattern( $block );
			$heading = gunnr_main_heading_of_list( $block );
			$heading = $heading && gunnr_takes_main_heading() ? $heading : null;
		}
		$had_picture = $in_list && ! empty( $block['attrs']['useFeaturedImage'] );
		if ( $had_picture ) {
			// A Cover would show the picture of the page.
			unset( $block['attrs']['useFeaturedImage'] );
		}
		if ( $in_list && in_array( $block['blockName'], array( 'core/post-template', 'core/term-template' ), true ) ) {
			// These would look for posts or terms.
			$block['blockName'] = null;
		}
		$is_box = $had_picture || $block['innerBlocks'] || null === $block['blockName'] || str_starts_with( $block['blockName'], 'woocommerce/' );
		if ( ! $is_box ) {
			return $block;
		}

		$inner_blocks = array_map( static fn( $inner_block ) => gunnr_without_shop( $inner_block, $in_list || $is_list ), $block['innerBlocks'] );
		$words        = gunnr_shop_words( $block );
		if ( $words ) {
			$inner_blocks = array_map( static fn( $inner_block ) => $inner_block ? gunnr_mark_category_names( $inner_block ) : null, $inner_blocks );
			$has_typed    = '' !== gunnr_text_of_block( $block ) || gunnr_has_typed( array_filter( $inner_blocks ), $words );
			$inner_blocks = array_map( static fn( $inner_block ) => $inner_block ? gunnr_without_shop_words( $inner_block, $words, $has_typed ) : null, $inner_blocks );
		}
		$rest = gunnr_with_blocks( $block, $inner_blocks, $had_picture );
		if ( ! $heading ) {
			return $rest ? gunnr_with_own_look( $rest ) : null;
		}

		$heading['attrs']['gunnrMainHeading'] = true;
		if ( ! $rest ) {
			$block['innerBlocks']  = array( $heading );
			$block['innerContent'] = array( null );
			return $block;
		}
		array_unshift( $rest['innerBlocks'], $heading );
		array_splice( $rest['innerContent'], 1, 0, array( null ) );

		return $rest;
	}
endif;

if ( ! function_exists( 'gunnr_has_shop' ) ) :
	/**
	 * Says whether one of the blocks, or a block in them, is a list of products or a part of the theme.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array[] $blocks Parsed blocks.
	 * @return bool
	 */
	function gunnr_has_shop( $blocks ) {
		foreach ( $blocks as $block ) {
			if ( gunnr_is_shop_list( $block ) || in_array( 'gunnr-shop-part', gunnr_block_classes( $block ), true ) || gunnr_has_shop( $block['innerBlocks'] ?? array() ) ) {
				return true;
			}
		}

		return false;
	}
endif;

if ( ! function_exists( 'gunnr_with_lower_headings' ) ) :
	/**
	 * Makes main headings level 2.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return array
	 */
	function gunnr_with_lower_headings( $block ) {
		if ( 'core/heading' === $block['blockName'] && 1 === ( $block['attrs']['level'] ?? 2 ) ) {
			$block['attrs']['level'] = 2;
			$block['innerContent']   = preg_replace( '#<(/?)h1\b#', '<$1h2', $block['innerContent'] );
		}
		$block['innerBlocks'] = array_map( 'gunnr_with_lower_headings', $block['innerBlocks'] );

		return $block;
	}
endif;

if ( ! function_exists( 'gunnr_hide_shop_content' ) ) :
	/**
	 * Leaves products, and what the theme says about them, out of saved pages.
	 *
	 * Without WooCommerce, WordPress prints what is inside a list once, with the
	 * page in the place of the product: its title under "New arrivals".
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array         $block  The parsed block.
	 * @param array         $source The block before any change.
	 * @param WP_Block|null $around The block around it.
	 * @return array The block without the shop.
	 */
	function gunnr_hide_shop_content( $block, $source = array(), $around = null ) {
		// An outer block is done with all that is in it. Only a synced pattern brings its blocks later.
		if ( ( $around && 'core/block' !== $around->name ) || ! gunnr_has_shop( array( $block ) ) ) {
			return $block;
		}

		$rest = gunnr_without_shop( $block );
		if ( $rest ) {
			$is_lower = str_contains( serialize_block( $rest ), '<h1' ) && ! gunnr_page_hides_title()
				&& ( ! is_page() || is_front_page() || get_page_template_slug( get_queried_object_id() ) || ! gunnr_page_brings_its_title( get_queried_object() ) );
			return $is_lower ? gunnr_with_lower_headings( $rest ) : $rest;
		}

		return array(
			'blockName'    => null,
			'attrs'        => array(),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			// WordPress keeps the old content when this is empty.
			'innerContent' => array( '' ),
		);
	}
endif;
add_filter( 'render_block_data', 'gunnr_hide_shop_content', 10, 3 );

if ( ! function_exists( 'gunnr_keep_pattern_overrides' ) ) :
	/**
	 * Hands the texts typed for one place of a synced pattern on to its blocks.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $context Context of the block.
	 * @param array $block   The parsed block.
	 * @return array
	 */
	function gunnr_keep_pattern_overrides( $context, $block ) {
		if ( null === $block['blockName'] && isset( $block['attrs']['ref'] ) ) {
			$context['pattern/overrides'] = $block['attrs']['content'] ?? $block['attrs']['overrides'] ?? array();
		}

		return $context;
	}
endif;
add_filter( 'render_block_context', 'gunnr_keep_pattern_overrides', 10, 2 );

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
