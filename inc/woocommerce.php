<?php
/**
 * The shop. Loaded only while WooCommerce is active.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

if ( ! function_exists( 'gunnr_woocommerce_setup' ) ) :
	/**
	 * Declares WooCommerce support and loads the shop stylesheets in the editors.
	 *
	 * The picture sizes fill a card and the opening of a product page on dense
	 * screens. Five rows of four fill both catalogs: the first shows two large
	 * products and six rows of three.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_woocommerce_setup() {
		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 760,
				'single_image_width'    => 1500,
				'product_grid'          => array(
					'default_rows'    => 5,
					'default_columns' => 4,
				),
			)
		);
		add_editor_style( array( 'assets/css/woocommerce.css', 'assets/css/woocommerce-checkout.css', 'assets/css/woocommerce-account.css' ) );
	}
endif;
add_action( 'after_setup_theme', 'gunnr_woocommerce_setup' );

if ( ! function_exists( 'gunnr_enqueue_woocommerce_styles' ) ) :
	/**
	 * Enqueues the shop stylesheets.
	 *
	 * The first loads on every page, because the header holds the cart and any page
	 * can show a product. Pages with an order need the second, and those with the
	 * forms and tables of the account the third.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_enqueue_woocommerce_styles() {
		$has_block   = is_singular() && ( has_block( 'woocommerce/cart' ) || has_block( 'woocommerce/checkout' ) );
		$is_checkout = is_cart() || is_checkout() || $has_block;

		$files = array( 'woocommerce' );
		if ( $is_checkout ) {
			$files[] = 'woocommerce-checkout';
		}
		if ( $is_checkout || is_account_page() || wc_post_content_has_shortcode( 'woocommerce_order_tracking' ) ) {
			$files[] = 'woocommerce-account';
		}

		$after = 'gunnr-style';
		foreach ( $files as $file ) {
			wp_enqueue_style(
				"gunnr-$file",
				get_parent_theme_file_uri( "assets/css/$file.css" ),
				array( $after ),
				gunnr_asset_version( "assets/css/$file.css" )
			);
			$after = "gunnr-$file";
		}
	}
endif;
add_action( 'wp_enqueue_scripts', 'gunnr_enqueue_woocommerce_styles', 20 );

if ( ! function_exists( 'gunnr_headers_with_shop_links' ) ) :
	/**
	 * Keeps WooCommerce from adding a second account link and cart to the headers.
	 *
	 * It places both after the menu of any header. The headers of the theme have
	 * them in their own place, and the one of the checkout has none on purpose.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string[] $patterns Slugs of the patterns that WooCommerce leaves alone.
	 * @return string[]
	 */
	function gunnr_headers_with_shop_links( $patterns ) {
		return array_merge( $patterns, array( 'gunnr/header', 'gunnr/header-masthead', 'gunnr/checkout-header' ) );
	}
endif;
add_filter( 'woocommerce_hooked_blocks_pattern_exclude_list', 'gunnr_headers_with_shop_links' );

if ( ! function_exists( 'gunnr_account_template' ) ) :
	/**
	 * Uses the My Account template for the account page, whatever its address is.
	 *
	 * The Site Editor looks a page up by its address, in a request of its own.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string[] $templates Template candidates, the best match first.
	 * @return string[]
	 */
	function gunnr_account_template( $templates ) {
		if ( in_array( 'page-' . get_post_field( 'post_name', wc_get_page_id( 'myaccount' ) ), $templates, true ) ) {
			array_unshift( $templates, 'page-my-account' );
		} elseif ( is_account_page() && ! get_page_template_slug() ) {
			array_unshift( $templates, 'page-my-account.php' );
		}

		return $templates;
	}
endif;
add_filter( 'page_template_hierarchy', 'gunnr_account_template' );

if ( ! function_exists( 'gunnr_is_shop_front_page' ) ) :
	/**
	 * Says whether the shop page of WooCommerce is the homepage.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return bool
	 */
	function gunnr_is_shop_front_page() {
		return 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) === wc_get_page_id( 'shop' );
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

if ( ! function_exists( 'gunnr_template_markup' ) ) :
	/**
	 * Returns the markup of the template in use, followed by that of the patterns and
	 * template parts in it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return string Block markup. Without a template, that of the header.
	 */
	function gunnr_template_markup() {
		global $_wp_current_template_content;
		static $known = array();

		$template = $_wp_current_template_content ? (string) $_wp_current_template_content : '<!-- wp:template-part {"slug":"header"} /-->';
		$key      = md5( $template );
		if ( isset( $known[ $key ] ) ) {
			return $known[ $key ];
		}

		$found  = array( $template );
		$opened = array();
		$blocks = parse_blocks( $template );
		while ( $blocks ) {
			$block  = array_shift( $blocks );
			$blocks = array_merge( $blocks, $block['innerBlocks'] );
			$slug   = isset( $block['attrs']['slug'] ) ? $block['attrs']['slug'] : '';
			$name   = $block['blockName'] . ' ' . $slug;
			if ( ! $slug || isset( $opened[ $name ] ) ) {
				continue;
			}

			$content = '';
			if ( 'core/pattern' === $block['blockName'] ) {
				$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( $slug );
				$content = $pattern ? $pattern['content'] : '';
			} elseif ( 'core/template-part' === $block['blockName'] ) {
				$theme   = isset( $block['attrs']['theme'] ) ? $block['attrs']['theme'] : get_stylesheet();
				$part    = get_block_template( $theme . '//' . $slug, 'wp_template_part' );
				$content = $part ? $part->content : '';
			}
			$opened[ $name ] = true;
			$found[]         = $content;
			$blocks          = array_merge( $blocks, parse_blocks( $content ) );
		}
		$known[ $key ] = implode( "\n", $found );

		return $known[ $key ];
	}
endif;

if ( ! function_exists( 'gunnr_shop_utility_page_ids' ) ) :
	/**
	 * Lists the pages that menus and lists of pages leave out, because the header leads
	 * to them: the cart and the checkout when it has a cart, and the account when it
	 * has a link to it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return int[]
	 */
	function gunnr_shop_utility_page_ids() {
		$markup = gunnr_template_markup();
		$names  = array_merge(
			preg_match( '#<!-- wp:woocommerce/(?:mini-cart|cart-link)\b#', $markup ) ? array( 'cart', 'checkout' ) : array(),
			str_contains( $markup, '<!-- wp:woocommerce/customer-account' ) ? array( 'myaccount' ) : array()
		);

		return array_values(
			array_filter(
				array_map( 'wc_get_page_id', $names ),
				static function ( $id ) {
					return $id > 0;
				}
			)
		);
	}
endif;

if ( ! function_exists( 'gunnr_checkout_page_ids' ) ) :
	/**
	 * Lists the pages that a buyer may need during the checkout: returns, terms and
	 * privacy, as chosen in the settings, and a page with the slug contact.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return int[]
	 */
	function gunnr_checkout_page_ids() {
		$contact = get_page_by_path( 'contact' );

		return array_values(
			array_filter(
				array(
					(int) wc_get_page_id( 'refund_returns' ),
					(int) wc_get_page_id( 'terms' ),
					(int) get_option( 'wp_page_for_privacy_policy' ),
					$contact ? $contact->ID : 0,
				),
				static function ( $id ) {
					return $id > 0;
				}
			)
		);
	}
endif;

if ( ! function_exists( 'gunnr_without_shop_utility_pages' ) ) :
	/**
	 * Takes these pages out of a list of pages.
	 *
	 * The pages below them move up a level, because a list leaves out a page whose
	 * parent is not in it. On the checkout, only the pages stay that a buyer needs.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param WP_Post[] $pages Pages.
	 * @return WP_Post[]
	 */
	function gunnr_without_shop_utility_pages( $pages ) {
		if ( is_checkout() && ! is_order_received_page() ) {
			$needed = gunnr_checkout_page_ids();

			return array_values(
				array_filter(
					$pages,
					static function ( $page ) use ( $needed ) {
						return in_array( (int) $page->ID, $needed, true );
					}
				)
			);
		}

		$hidden = gunnr_shop_utility_page_ids();
		$listed = array();
		foreach ( $pages as $page ) {
			if ( in_array( (int) $page->ID, $hidden, true ) ) {
				continue;
			}
			while ( in_array( (int) $page->post_parent, $hidden, true ) ) {
				$page              = clone $page;
				$page->post_parent = (int) get_post_field( 'post_parent', $page->post_parent );
			}
			$listed[] = $page;
		}

		return $listed;
	}
endif;

if ( ! function_exists( 'gunnr_filter_page_list' ) ) :
	/**
	 * Keeps these pages out of the Page List block, which a Navigation block without
	 * a menu shows too.
	 *
	 * The render callback is wrapped because the Navigation block prints its inner
	 * blocks without the filters that run before a block. A list of the pages below
	 * one of them stays as it is.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array  $args Arguments of the block type.
	 * @param string $name Name of the block type.
	 * @return array
	 */
	function gunnr_filter_page_list( $args, $name ) {
		if ( 'core/page-list' !== $name || empty( $args['render_callback'] ) ) {
			return $args;
		}

		$render                  = $args['render_callback'];
		$args['render_callback'] = static function ( ...$params ) use ( $render ) {
			$parent = isset( $params[0]['parentPageID'] ) ? (int) $params[0]['parentPageID'] : 0;
			if ( in_array( $parent, gunnr_shop_utility_page_ids(), true ) ) {
				return call_user_func_array( $render, $params );
			}

			add_filter( 'get_pages', 'gunnr_without_shop_utility_pages' );
			$output = call_user_func_array( $render, $params );
			remove_filter( 'get_pages', 'gunnr_without_shop_utility_pages' );

			return $output;
		};

		return $args;
	}
endif;
add_filter( 'register_block_type_args', 'gunnr_filter_page_list', 10, 2 );

if ( ! function_exists( 'gunnr_has_short_values' ) ) :
	/**
	 * Says whether the values of an attribute are short enough for a row of buttons,
	 * such as sizes.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param object $attribute Attribute from wc_get_attribute_taxonomies().
	 * @return bool
	 */
	function gunnr_has_short_values( $attribute ) {
		$names = get_terms(
			array(
				'taxonomy'   => wc_attribute_taxonomy_name( $attribute->attribute_name ),
				'fields'     => 'names',
				'hide_empty' => false,
				'number'     => 30,
			)
		);

		return ! is_wp_error( $names ) && $names && max( array_map( 'mb_strlen', $names ) ) <= 5;
	}
endif;

if ( ! function_exists( 'gunnr_register_filter_style' ) ) :
	/**
	 * Registers the style Key, which puts a product filter behind a button.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_register_filter_style() {
		foreach ( array( 'price', 'attribute', 'taxonomy', 'rating', 'status' ) as $filter ) {
			register_block_style(
				'woocommerce/product-filter-' . $filter,
				array(
					'name'  => 'key',
					'label' => __( 'Key', 'gunnr' ),
				)
			);
			add_filter( 'render_block_woocommerce/product-filter-' . $filter, 'gunnr_render_filter_key', 10, 2 );
		}
	}
endif;
add_action( 'init', 'gunnr_register_filter_style' );

if ( ! function_exists( 'gunnr_render_filter_key' ) ) :
	/**
	 * Puts a filter in the style Key in a popover, opened by a button with its heading.
	 *
	 * The browser does the rest: the button says whether it is open, Escape or a
	 * click elsewhere closes it, and the focus goes back to the button. One line of
	 * script closes it when the focus moves on. On small screens, where WooCommerce
	 * lists the filters in a panel, the stylesheet hides the button and shows the
	 * filter in place.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the filter.
	 * @param array  $block         The parsed block.
	 * @return string
	 */
	function gunnr_render_filter_key( $block_content, $block ) {
		if ( ! in_array( 'is-style-key', gunnr_block_classes( $block ), true ) || ! preg_match( '#^(\s*<div[^>]*>)(\s*<h[1-6][^>]*>(.*?)</h[1-6]>.*)(</div>\s*)$#s', $block_content, $parts ) ) {
			return $block_content;
		}

		$id = wp_unique_prefixed_id( 'gunnr-filter-' );
		add_action( 'wp_footer', 'gunnr_close_filters_behind_focus' );

		return $parts[1]
			. '<button type="button" class="gunnr-filter-key" popovertarget="' . esc_attr( $id ) . '">' . esc_html( wp_strip_all_tags( $parts[3] ) ) . '</button>'
			. '<div class="gunnr-filter-panel" id="' . esc_attr( $id ) . '" popover>' . $parts[2] . '</div>'
			. $parts[4];
	}
endif;

if ( ! function_exists( 'gunnr_close_filters_behind_focus' ) ) :
	/**
	 * Closes an open filter when the focus moves on, because the browser leaves it open
	 * over the products. Without the script, Escape still closes it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_close_filters_behind_focus() {
		wp_print_inline_script_tag( 'document.addEventListener("focusin",(event)=>{const open=document.querySelector(".gunnr-filter-panel:popover-open");if(open&&!open.parentElement.contains(event.target)){open.hidePopover();}});' );
	}
endif;

if ( ! function_exists( 'gunnr_block_product' ) ) :
	/**
	 * Finds the product that a block shows.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param WP_Block $instance The block instance.
	 * @return WC_Product|null
	 */
	function gunnr_block_product( $instance ) {
		$product = wc_get_product( isset( $instance->context['postId'] ) ? $instance->context['postId'] : get_the_ID() );

		return $product ? $product : null;
	}
endif;

if ( ! function_exists( 'gunnr_short_name' ) ) :
	/**
	 * Shortens the name of a product to what comes before the first comma, colon or
	 * dash, for the place of a missing picture.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $name Name.
	 * @return string
	 */
	function gunnr_short_name( $name ) {
		$name  = html_entity_decode( $name, ENT_QUOTES, 'UTF-8' );
		$parts = preg_split( '/\s*(?:[:;,(]|\s[–—-]\s)\s*/u', $name, 2 );

		return is_array( $parts ) && mb_strlen( $parts[0] ) > 3 ? $parts[0] : $name;
	}
endif;

if ( ! function_exists( 'gunnr_longest_word' ) ) :
	/**
	 * Says how many letters the longest word of a name has, so that the stylesheet can fit it into its box.
	 *
	 * A word of more than 16 letters does not count. It would make the whole name too small, so it breaks.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $name Name.
	 * @return int
	 */
	function gunnr_longest_word( $name ) {
		$name = html_entity_decode( $name, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
		// In capitals, where ß is SS, as some typesets write names.
		$name  = function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $name, 'UTF-8' ) : $name;
		$words = array_map( 'gunnr_text_width', preg_split( '/[\s\p{Pd}]+/u', $name ) );

		return max( array( 1, ...array_filter( $words, static fn( $letters ) => $letters <= 16 ) ) );
	}
endif;

if ( ! function_exists( 'gunnr_fit_longest_word' ) ) :
	/**
	 * Tells the stylesheet how long the longest word in a block is.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of a block with a name.
	 * @return string
	 */
	function gunnr_fit_longest_word( $block_content ) {
		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag() ) {
			$style = $tags->get_attribute( 'style' );
			$tags->set_attribute( 'style', ( is_string( $style ) ? rtrim( $style, ';' ) . ';' : '' ) . '--gunnr-longest:' . gunnr_longest_word( wp_strip_all_tags( $block_content ) ) );
		}

		return $tags->get_updated_html();
	}
endif;

if ( ! function_exists( 'gunnr_fit_search_title' ) ) :
	/**
	 * Fits the longest word of a search for products into the window.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Query Title block.
	 * @return string
	 */
	function gunnr_fit_search_title( $block_content ) {
		return is_search() ? gunnr_fit_longest_word( $block_content ) : $block_content;
	}
endif;
add_filter( 'render_block_core/query-title', 'gunnr_fit_search_title' );

if ( ! function_exists( 'gunnr_name_instead_of_picture' ) ) :
	/**
	 * Writes the name of a product on a block of color, for one without a picture.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param WC_Product $product Product.
	 * @param string     $style   Style attribute with a leading space, or nothing.
	 * @return string Markup.
	 */
	function gunnr_name_instead_of_picture( $product, $style = '' ) {
		$name = gunnr_short_name( $product->get_name() );

		return '<span class="gunnr-no-picture"' . $style . '><span style="--gunnr-longest:' . gunnr_longest_word( $name ) . '">' . esc_html( $name ) . '</span></span>';
	}
endif;

if ( ! function_exists( 'gunnr_is_tall_picture' ) ) :
	/**
	 * Says whether a picture is much taller than wide, such as a cover.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param int $image Attachment ID.
	 * @return bool
	 */
	function gunnr_is_tall_picture( $image ) {
		$file = wp_get_attachment_metadata( $image );

		return ! empty( $file['width'] ) && ! empty( $file['height'] ) && $file['height'] > $file['width'] * 1.2;
	}
endif;

if ( ! function_exists( 'gunnr_dress_product_image' ) ) :
	/**
	 * Shows the name of a product on a block of color where it has no picture, and
	 * marks a picture that is much taller than wide, such as a cover.
	 *
	 * The name stays in the link, which needs a text.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string   $block_content Markup of the Product Image block.
	 * @param array    $block         The parsed block.
	 * @param WP_Block $instance      The block instance.
	 * @return string
	 */
	function gunnr_dress_product_image( $block_content, $block, $instance ) {
		$product = gunnr_block_product( $instance );
		if ( ! $product ) {
			return $block_content;
		}

		if ( ! $product->get_image_id() ) {
			return (string) preg_replace_callback(
				'#<img\b[^>]*>#',
				static function ( $image ) use ( $product ) {
					$style = preg_match( '#aspect-ratio:[^;"]+#', $image[0], $ratio ) ? ' style="' . esc_attr( $ratio[0] ) . '"' : '';

					return gunnr_name_instead_of_picture( $product, $style );
				},
				$block_content,
				1
			);
		}

		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( gunnr_is_tall_picture( $product->get_image_id() ) && $tags->next_tag() ) {
			$tags->add_class( 'gunnr-tall-picture' );
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_woocommerce/product-image', 'gunnr_dress_product_image', 10, 3 );

if ( ! function_exists( 'gunnr_open_gallery' ) ) :
	/**
	 * Leaves the pictures inside a gallery as they are, because WooCommerce puts a
	 * video in the place of the placeholder.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return array
	 */
	function gunnr_open_gallery( $block ) {
		if ( 'woocommerce/product-gallery' === $block['blockName'] ) {
			remove_filter( 'render_block_woocommerce/product-image', 'gunnr_dress_product_image' );
		}

		return $block;
	}
endif;
add_filter( 'render_block_data', 'gunnr_open_gallery' );

if ( ! function_exists( 'gunnr_start_with_a_variation' ) ) :
	/**
	 * Starts the gallery of a product without a picture with that of a variation, in
	 * place of the placeholder.
	 *
	 * The placeholder stays in the markup, hidden, because the script of WooCommerce
	 * shows it once somebody picks a variation without a picture.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $gallery Markup of the Product Gallery block.
	 * @param int    $product Product ID.
	 * @return string
	 */
	function gunnr_start_with_a_variation( $gallery, $product ) {
		$tags    = new WP_HTML_Tag_Processor( $gallery );
		$context = $tags->next_tag( array( 'class_name' => 'wc-block-product-gallery' ) ) ? json_decode( (string) $tags->get_attribute( 'data-wp-context' ), true ) : null;
		if ( ! isset( $context['imageData'] ) || array( 0 ) !== $context['imageData'] || ! preg_match( '#<img\b[^>]*data-image-id="([1-9]\d*)"#', $gallery, $first ) ) {
			return $gallery;
		}

		$image                      = (int) $first[1];
		$context['imageData']       = array( $image );
		$context['selectedImageId'] = $image;
		$tags->set_attribute( 'data-wp-context', wp_json_encode( $context, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP ) );
		wp_interactivity_config(
			'woocommerce',
			array(
				'products' => array(
					$product => array(
						'image_id'  => $image,
						'image_ids' => array( $image ),
					),
				),
			)
		);

		while ( $tags->next_tag() ) {
			if ( $tags->has_class( 'wc-block-product-gallery-large-image__wrapper' ) || $tags->has_class( 'wc-block-product-gallery-thumbnails__thumbnail' ) ) {
				$tags->set_bookmark( 'frame' );
			} elseif ( 'IMG' === $tags->get_tag() && '0' === $tags->get_attribute( 'data-image-id' ) ) {
				$tags->set_attribute( 'loading', 'lazy' );
				$tags->remove_attribute( 'fetchpriority' );
				if ( $tags->has_bookmark( 'frame' ) ) {
					$tags->set_bookmark( 'placeholder' );
					$tags->seek( 'frame' );
					$tags->set_attribute( 'hidden', true );
					$tags->seek( 'placeholder' );
				}
			} elseif ( 'IMG' === $tags->get_tag() && (string) $image === $tags->get_attribute( 'data-image-id' ) && $tags->has_class( 'wc-block-woocommerce-product-gallery-large-image__image' ) ) {
				$tags->set_attribute( 'loading', 'eager' );
				$tags->set_attribute( 'fetchpriority', 'high' );
			}
		}

		return $tags->get_updated_html();
	}
endif;

if ( ! function_exists( 'gunnr_drop_empty_gallery' ) ) :
	/**
	 * Ends what gunnr_open_gallery() started, and leaves out a gallery that holds
	 * nothing but the placeholder. The stylesheet then puts the name on a block of
	 * color of its own.
	 *
	 * The gallery also shows the pictures of variations, and videos, so its markup is
	 * what counts, and not the pictures of the product.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string   $block_content Markup of the Product Gallery block.
	 * @param array    $block         The parsed block.
	 * @param WP_Block $instance      The block instance.
	 * @return string
	 */
	function gunnr_drop_empty_gallery( $block_content, $block, $instance ) {
		add_filter( 'render_block_woocommerce/product-image', 'gunnr_dress_product_image', 10, 3 );
		if ( ! preg_match( '#<video\b|data-image-id="[1-9]#', $block_content ) ) {
			return '';
		}

		$product = gunnr_block_product( $instance );

		return $product instanceof WC_Product_Variable ? gunnr_start_with_a_variation( $block_content, $product->get_id() ) : $block_content;
	}
endif;
add_filter( 'render_block_woocommerce/product-gallery', 'gunnr_drop_empty_gallery', 10, 3 );

if ( ! function_exists( 'gunnr_size_product_name' ) ) :
	/**
	 * Marks a long name of a product on its own page, which is then set smaller, and fits the
	 * longest word of a name in a list into its card.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Title block.
	 * @param array  $block         The parsed block.
	 * @return string
	 */
	function gunnr_size_product_name( $block_content, $block ) {
		if ( ! isset( $block['attrs']['__woocommerceNamespace'] ) ) {
			return $block_content;
		}
		if ( 1 !== ( $block['attrs']['level'] ?? 2 ) ) {
			return gunnr_fit_longest_word( $block_content );
		}

		$letters = mb_strlen( trim( html_entity_decode( wp_strip_all_tags( $block_content ), ENT_QUOTES, 'UTF-8' ) ) );
		$tags    = new WP_HTML_Tag_Processor( $block_content );
		if ( $letters > 40 && $tags->next_tag() ) {
			$tags->add_class( $letters > 90 ? 'gunnr-longest-name' : 'gunnr-long-name' );
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/post-title', 'gunnr_size_product_name', 10, 2 );

if ( ! function_exists( 'gunnr_trim_price_zeros' ) ) :
	/**
	 * Shows $48 instead of $48.00, because prices are set as large numerals.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return bool
	 */
	function gunnr_trim_price_zeros() {
		return true;
	}
endif;
add_filter( 'woocommerce_price_trim_zeros', 'gunnr_trim_price_zeros' );

if ( ! function_exists( 'gunnr_sale_end' ) ) :
	/**
	 * Finds the day a sale ends, when all that is on sale ends together.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param WC_Product $product Product.
	 * @return WC_DateTime|null
	 */
	function gunnr_sale_end( $product ) {
		if ( ! $product->is_on_sale() ) {
			return null;
		}

		$ends = array();
		foreach ( $product->is_type( 'variable' ) ? array_filter( array_map( 'wc_get_product', $product->get_visible_children() ) ) : array( $product ) as $item ) {
			if ( $item->is_on_sale() ) {
				$end = $item->get_date_on_sale_to();
				$ends[ $end ? $end->date( 'Y-m-d' ) : 'never' ] = $end;
			}
		}

		return 1 === count( $ends ) ? reset( $ends ) : null;
	}
endif;

if ( ! function_exists( 'gunnr_related_products_without_upsells' ) ) :
	/**
	 * Leaves a product's upsells out of its related products.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param int[] $related    Related product IDs.
	 * @param int   $product_id The product they are related to.
	 * @return int[]
	 */
	function gunnr_related_products_without_upsells( $related, $product_id ) {
		$product = wc_get_product( $product_id );

		return $product ? array_values( array_diff( (array) $related, $product->get_upsell_ids() ) ) : $related;
	}
endif;
add_filter( 'woocommerce_related_products', 'gunnr_related_products_without_upsells', 10, 2 );

if ( ! function_exists( 'gunnr_leave_out_plain_upsells' ) ) :
	/**
	 * Leaves out the plain list of upsells of WooCommerce when the template shows them
	 * as cards. A template without that row keeps it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_leave_out_plain_upsells() {
		if ( str_contains( gunnr_template_markup(), 'gunnr-upsells' ) ) {
			remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
		}
	}
endif;
add_action( 'woocommerce_after_single_product_summary', 'gunnr_leave_out_plain_upsells', 1 );

if ( ! function_exists( 'gunnr_price_length' ) ) :
	/**
	 * Counts the characters of a price as people see it: without the price before the
	 * sale, the words for screen readers and a text about taxes.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $html Markup with a Product Price block.
	 * @return int At least 1.
	 */
	function gunnr_price_length( $html ) {
		if ( ! preg_match( '#<div class="wc-block-components-product-price[^>]*>(.*?)</div>#s', $html, $price ) ) {
			return 1;
		}

		$shown = preg_replace( '#<del\b.*?</del>|<small\b.*?</small>|<span class="screen-reader-text">.*?</span>#s', '', $price[1] );
		$text  = html_entity_decode( wp_strip_all_tags( (string) $shown ), ENT_QUOTES, 'UTF-8' );

		return max( 1, mb_strlen( trim( (string) preg_replace( '/\s+/u', ' ', $text ) ) ) );
	}
endif;

if ( ! function_exists( 'gunnr_shape_shop_groups' ) ) :
	/**
	 * Leaves out groups of a shop page that have nothing to show, says until when a
	 * sale runs, and tells the stylesheet how long a price is, which makes it fit.
	 *
	 * A row without products goes with its heading. Related products go when the shop
	 * owner has chosen upsells and the template shows them in the same place. Reviews go
	 * when they are switched off, and their average as long as there are none.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string   $block_content Markup of the Group block.
	 * @param array    $block         The parsed block.
	 * @param WP_Block $instance      The block instance.
	 * @return string
	 */
	function gunnr_shape_shop_groups( $block_content, $block, $instance ) {
		$classes = gunnr_block_classes( $block );
		if ( in_array( 'gunnr-product-price', $classes, true ) && preg_match_all( '/\d(?:[\d.,\x{a0}\x{202f} ]*\d)?/u', html_entity_decode( wp_strip_all_tags( $block_content ), ENT_QUOTES, 'UTF-8' ), $prices ) ) {
			$tags = new WP_HTML_Tag_Processor( $block_content );
			if ( $tags->next_tag() ) {
				$tags->set_attribute( 'style', rtrim( (string) $tags->get_attribute( 'style' ), '; ' ) . ';--gunnr-price-length:' . gunnr_price_length( $block_content ) );
				if ( max( array_map( 'mb_strlen', $prices[0] ) ) > 6 ) {
					$tags->add_class( 'gunnr-long-price' );
				}
			}

			return $tags->get_updated_html();
		}

		if ( in_array( 'gunnr-stocked', $classes, true ) && ! str_contains( $block_content, 'wc-block-product ' ) ) {
			return '';
		}

		$product = array_intersect( array( 'gunnr-related', 'gunnr-reviews', 'gunnr-average', 'gunnr-product-price-note' ), $classes ) ? gunnr_block_product( $instance ) : null;
		if ( ! $product ) {
			return $block_content;
		}

		if ( in_array( 'gunnr-related', $classes, true ) ) {
			return str_contains( gunnr_template_markup(), 'gunnr-upsells' ) && array_filter( array_map( 'wc_get_product', $product->get_upsell_ids() ), 'wc_products_array_filter_visible' ) ? '' : $block_content;
		}
		if ( in_array( 'gunnr-reviews', $classes, true ) ) {
			return $product->get_reviews_allowed() && wc_reviews_enabled() ? $block_content : '';
		}
		if ( in_array( 'gunnr-average', $classes, true ) ) {
			return $product->get_review_count() ? $block_content : '';
		}

		$end = gunnr_sale_end( $product );
		if ( $end ) {
			/* translators: %s: Date, without the year. */
			$until         = sprintf( __( 'Until %s', 'gunnr' ), $end->date_i18n( _x( 'F j', 'Date of the end of a sale', 'gunnr' ) ) );
			$block_content = (string) preg_replace( '#</div>\s*$#', '<span class="gunnr-sale-end">' . esc_html( $until ) . '</span></div>', $block_content );
		}

		return $block_content;
	}
endif;
add_filter( 'render_block_core/group', 'gunnr_shape_shop_groups', 10, 3 );

if ( ! function_exists( 'gunnr_family_parent' ) ) :
	/**
	 * Finds the category above the ones that belong on the page of the catalog: the
	 * one on the page, or the one above it when it has none below.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return int Term ID, or 0 for the categories at the top.
	 */
	function gunnr_family_parent() {
		$term = is_product_category() ? get_queried_object() : null;
		if ( ! $term instanceof WP_Term ) {
			return 0;
		}

		$below = get_terms(
			array(
				'taxonomy' => 'product_cat',
				'parent'   => $term->term_id,
				'fields'   => 'ids',
				'number'   => 1,
			)
		);

		return $below && ! is_wp_error( $below ) ? $term->term_id : $term->parent;
	}
endif;

if ( ! function_exists( 'gunnr_query_family' ) ) :
	/**
	 * Asks for these categories, in the order of the shop.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param WP_Term_Query $query The query.
	 * @return void
	 */
	function gunnr_query_family( $query ) {
		// gunnr_family_parent() asks for categories as well.
		remove_action( 'pre_get_terms', 'gunnr_query_family', 5 );
		$query->query_vars['parent']  = gunnr_family_parent();
		$query->query_vars['exclude'] = gunnr_unnamed_product_category();
		$query->query_vars['orderby'] = 'menu_order';
		add_action( 'pre_get_terms', 'gunnr_query_family', 5 );
	}
endif;

if ( ! function_exists( 'gunnr_unnamed_product_category' ) ) :
	/**
	 * Finds the category of products without one, while it is as WooCommerce made it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return int[]
	 */
	function gunnr_unnamed_product_category() {
		$term = get_term( (int) get_option( 'default_product_cat' ), 'product_cat' );
		if ( ! $term instanceof WP_Term ) {
			return array();
		}

		// The translation of WooCommerce, without a second text domain in the texts of the theme.
		$names = array( 'Uncategorized', translate_with_gettext_context( 'Uncategorized', 'Default category slug', 'woocommerce' ) ); // phpcs:ignore WordPress.WP.I18n

		return in_array( $term->name, $names, true ) ? array( $term->term_id ) : array();
	}
endif;

if ( ! function_exists( 'gunnr_open_family' ) ) :
	/**
	 * Changes the query of the list of categories in the catalog while the block runs it,
	 * because the block has no setting for the category on the page.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return array
	 */
	function gunnr_open_family( $block ) {
		if ( 'core/terms-query' === $block['blockName'] && in_array( 'gunnr-family', gunnr_block_classes( $block ), true ) ) {
			add_action( 'pre_get_terms', 'gunnr_query_family', 5 );
		}

		return $block;
	}
endif;
add_filter( 'render_block_data', 'gunnr_open_family' );

if ( ! function_exists( 'gunnr_close_family' ) ) :
	/**
	 * Ends what gunnr_open_family() started, adds a link to all products of the
	 * category above, and marks the category on the page.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Terms Query block.
	 * @param array  $block         The parsed block.
	 * @return string
	 */
	function gunnr_close_family( $block_content, $block ) {
		if ( ! in_array( 'gunnr-family', gunnr_block_classes( $block ), true ) ) {
			return $block_content;
		}

		remove_action( 'pre_get_terms', 'gunnr_query_family', 5 );
		if ( ! str_contains( $block_content, '<li' ) || ! ( is_shop() || is_product_category() ) ) {
			return '';
		}

		$term   = is_product_category() ? get_queried_object() : null;
		$parent = gunnr_family_parent();
		$above  = $parent ? get_term( $parent, 'product_cat' ) : null;
		if ( $above instanceof WP_Term ) {
			/* translators: %s: Number of products in a category. */
			$all           = sprintf( __( 'All %s', 'gunnr' ), number_format_i18n( (int) get_term_meta( $above->term_id, 'product_count_product_cat', true ) ) );
			$block_content = (string) preg_replace( '#(<ul[^>]*>)#', '$1<li class="wp-block-term"><div class="wp-block-term-name"><a href="' . esc_url( get_term_link( $above ) ) . '">' . esc_html( $all ) . '</a></div></li>', $block_content, 1 );
		}

		$here = $term ? get_term_link( $term ) : '';
		$tags = new WP_HTML_Tag_Processor( $block_content );
		while ( $here && $tags->next_tag( 'a' ) ) {
			if ( $here === $tags->get_attribute( 'href' ) ) {
				$tags->set_attribute( 'aria-current', 'page' );
			}
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/terms-query', 'gunnr_close_family', 10, 2 );

if ( ! function_exists( 'gunnr_issue_number' ) ) :
	/**
	 * Returns the attribute Issue of a product, which the template Product, to Read
	 * shows as a large numeral.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array    $args     Arguments of the binding. Not used.
	 * @param WP_Block $instance The block instance.
	 * @return string
	 */
	function gunnr_issue_number( $args, $instance ) {
		$product = gunnr_block_product( $instance );
		$number  = $product ? $product->get_attribute( 'issue' ) : '';

		return '' === $number && $product ? $product->get_attribute( _x( 'Issue', 'Name of the product attribute with the number of a magazine', 'gunnr' ) ) : $number;
	}
endif;

if ( ! function_exists( 'gunnr_average_rating' ) ) :
	/**
	 * Returns the average rating of a product with one decimal.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array    $args     Arguments of the binding. Not used.
	 * @param WP_Block $instance The block instance.
	 * @return string
	 */
	function gunnr_average_rating( $args, $instance ) {
		$product = gunnr_block_product( $instance );

		return $product ? number_format_i18n( (float) $product->get_average_rating(), 1 ) : '';
	}
endif;

if ( ! function_exists( 'gunnr_register_product_bindings' ) ) :
	/**
	 * Lets a paragraph show the number of an issue, or the average rating of a product.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return void
	 */
	function gunnr_register_product_bindings() {
		register_block_bindings_source(
			'gunnr/issue-number',
			array(
				'label'              => __( 'Issue number', 'gunnr' ),
				'get_value_callback' => 'gunnr_issue_number',
				'uses_context'       => array( 'postId' ),
			)
		);
		register_block_bindings_source(
			'gunnr/average-rating',
			array(
				'label'              => __( 'Average rating', 'gunnr' ),
				'get_value_callback' => 'gunnr_average_rating',
				'uses_context'       => array( 'postId' ),
			)
		);
	}
endif;
add_action( 'init', 'gunnr_register_product_bindings' );

if ( ! function_exists( 'gunnr_drop_empty_number' ) ) :
	/**
	 * Leaves the numeral out for a product without a number, and hides it from screen
	 * readers, because the name of the product says it too.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Paragraph block.
	 * @param array  $block         The parsed block.
	 * @return string
	 */
	function gunnr_drop_empty_number( $block_content, $block ) {
		if ( ! in_array( 'gunnr-issue-number', gunnr_block_classes( $block ), true ) ) {
			return $block_content;
		}
		if ( '' === trim( wp_strip_all_tags( $block_content ) ) ) {
			return '';
		}

		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag( 'p' ) ) {
			$tags->set_attribute( 'aria-hidden', 'true' );
		}

		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/paragraph', 'gunnr_drop_empty_number', 10, 2 );

if ( ! function_exists( 'gunnr_ways_to_buy' ) ) :
	/**
	 * Lists what each choice of a product costs, for a product with one thing to choose
	 * and one variation for each choice.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param WC_Product $product Product.
	 * @return array[]
	 */
	function gunnr_ways_to_buy( $product ) {
		if ( ! $product instanceof WC_Product_Variable || 1 !== count( $product->get_variation_attributes() ) ) {
			return array();
		}

		$ways = array();
		foreach ( $product->get_available_variations( 'objects' ) as $variation ) {
			$value = current( $variation->get_attributes() );
			if ( ! $value || isset( $ways[ $value ] ) ) {
				return array();
			}
			$ways[ $value ] = array(
				'price' => $variation->get_price_html(),
				'note'  => $variation->is_in_stock() ? trim( wp_strip_all_tags( $variation->get_description() ) ) : __( 'Out of stock', 'gunnr' ),
			);
		}

		return $ways;
	}
endif;

if ( ! function_exists( 'gunnr_mark_sold_out_choices' ) ) :
	/**
	 * Strikes out the choices of a product that are out of stock.
	 *
	 * WooCommerce says so once a shopper has picked one, and draws the buttons again
	 * in the browser without a sign of it. The ID of a button stays.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the block with the choices.
	 * @return string Markup with a rule for these buttons, and a line for screen readers.
	 */
	function gunnr_mark_sold_out_choices( $block_content ) {
		global $product;
		if ( ! $product instanceof WC_Product_Variable ) {
			return $block_content;
		}

		$in_stock = array();
		$gone     = array();
		foreach ( $product->get_available_variations( 'objects' ) as $variation ) {
			foreach ( $variation->get_variation_attributes() as $name => $value ) {
				if ( $variation->is_in_stock() ) {
					$in_stock[ $name ][ $value ] = true;
				} else {
					$gone[ $name ][ $value ] = true;
				}
			}
		}

		$ids   = array();
		$names = array();
		foreach ( $gone as $name => $values ) {
			foreach ( array_keys( $values ) as $value ) {
				if ( '' !== $value && ! isset( $in_stock[ $name ][ $value ] ) && ! isset( $in_stock[ $name ][''] ) ) {
					$term    = get_term_by( 'slug', $value, substr( $name, strlen( 'attribute_' ) ) );
					$ids[]   = '[id="' . sanitize_title( $name ) . '-' . sanitize_title( $value ) . '"]';
					$names[] = $term ? $term->name : $value;
				}
			}
		}
		if ( ! $ids ) {
			return $block_content;
		}

		/* translators: %s: List of sizes or other choices. */
		return '<style>.wc-block-product-filter-chips ' . implode( ',.wc-block-product-filter-chips ', $ids ) . '{--gunnr-sold-out:line-through}</style>' . $block_content . '<p class="screen-reader-text">' . esc_html( sprintf( __( 'Out of stock: %s', 'gunnr' ), wp_sprintf( '%l', $names ) ) ) . '</p>';
	}
endif;
add_filter( 'render_block_woocommerce/add-to-cart-with-options-variation-selector', 'gunnr_mark_sold_out_choices' );

if ( ! function_exists( 'gunnr_drop_hidden_facts' ) ) :
	/**
	 * Takes the attributes out of the table of facts that are not to be seen on the
	 * product page, and those that a shopper picks from the buttons above it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string   $block_content Markup of the Product Specifications block.
	 * @param array    $block         The parsed block.
	 * @param WP_Block $instance      The block instance.
	 * @return string The markup, or nothing when no fact is left.
	 */
	function gunnr_drop_hidden_facts( $block_content, $block, $instance ) {
		$product = gunnr_block_product( $instance );
		$hidden  = array();
		foreach ( $product ? $product->get_attributes() : array() as $attribute ) {
			if ( $attribute instanceof WC_Product_Attribute && ( ! $attribute->get_visible() || ( $attribute->get_variation() && $product instanceof WC_Product_Variable ) ) ) {
				$hidden[] = wc_attribute_label( $attribute->get_name(), $product );
			}
		}
		if ( ! $hidden ) {
			return $block_content;
		}

		$left = (string) preg_replace_callback(
			'#<tr\b[^>]*>\s*<th\b[^>]*>(.*?)</th>.*?</tr>#s',
			static function ( $row ) use ( $hidden ) {
				return in_array( trim( html_entity_decode( wp_strip_all_tags( $row[1] ), ENT_QUOTES, 'UTF-8' ) ), $hidden, true ) ? '' : $row[0];
			},
			$block_content
		);

		// The heading row for screen readers is no fact.
		return preg_match( '#<tbody>\s*<tr\b#', $left ) ? $left : '';
	}
endif;
add_filter( 'render_block_woocommerce/product-specifications', 'gunnr_drop_hidden_facts', 10, 3 );

if ( ! function_exists( 'gunnr_is_product_to_read' ) ) :
	/**
	 * Says whether the product on the page has the template Product, to Read.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @return bool
	 */
	function gunnr_is_product_to_read() {
		return is_product() && 'single-product-to-read' === get_page_template_slug( get_queried_object_id() );
	}
endif;

if ( ! function_exists( 'gunnr_list_ways_to_buy' ) ) :
	/**
	 * Shows the choices of a product as a list with the description and price of each,
	 * in the template Product, to Read only.
	 *
	 * The buttons belong to WooCommerce, which draws them again in the browser and
	 * keeps nothing but their name. So the list stands beside them, and the stylesheet
	 * puts each button over its line.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the block with the choices.
	 * @return string
	 */
	function gunnr_list_ways_to_buy( $block_content ) {
		global $product;
		$ways = gunnr_is_product_to_read() && $product instanceof WC_Product ? gunnr_ways_to_buy( $product ) : array();
		if ( ! $ways ) {
			return $block_content;
		}

		$list = '';
		$tags = new WP_HTML_Tag_Processor( $block_content );
		while ( $tags->next_tag( array( 'class_name' => 'wc-block-product-filter-chips__item' ) ) ) {
			$value = $tags->get_attribute( 'value' );
			$name  = $tags->get_attribute( 'aria-label' );
			if ( is_string( $value ) && is_string( $name ) && isset( $ways[ $value ] ) ) {
				$list .= '<li><span class="gunnr-way-name">' . esc_html( $name ) . '</span><span class="gunnr-way-note">' . esc_html( $ways[ $value ]['note'] ) . '</span><span class="gunnr-way-price">' . wp_kses_post( $ways[ $value ]['price'] ) . '</span></li>';
			}
		}

		$parts = preg_split( '#(<fieldset\b)#', $block_content, 2, PREG_SPLIT_DELIM_CAPTURE );
		if ( ! $list || ! is_array( $parts ) || 3 !== count( $parts ) ) {
			return $block_content;
		}

		return preg_replace( '#class="([^"]*wc-block-product-filter-chips)#', 'class="gunnr-ways $1', $parts[0], 1 ) . '<ul class="gunnr-ways-list">' . $list . '</ul>' . $parts[1] . $parts[2];
	}
endif;
add_filter( 'render_block_woocommerce/add-to-cart-with-options-variation-selector-attribute', 'gunnr_list_ways_to_buy' );

if ( ! function_exists( 'gunnr_whole_cart_pictures' ) ) :
	/**
	 * Gives the cart, the mini cart and the checkout the whole picture of something
	 * tall. The thumbnail of WooCommerce is cut to a square.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param object[] $images Pictures of a product in the cart.
	 * @return object[]
	 */
	function gunnr_whole_cart_pictures( $images ) {
		foreach ( $images as $image ) {
			$whole = ! empty( $image->id ) && gunnr_is_tall_picture( $image->id ) ? wp_get_attachment_image_src( $image->id, 'medium' ) : false;
			if ( $whole ) {
				$image->thumbnail        = $whole[0];
				$image->thumbnail_srcset = (string) wp_get_attachment_image_srcset( $image->id, 'medium' );
				$image->thumbnail_sizes  = '6rem';
			}
		}

		return $images;
	}
endif;
add_filter( 'woocommerce_store_api_cart_item_images', 'gunnr_whole_cart_pictures' );

if ( ! function_exists( 'gunnr_dress_grid_item' ) ) :
	/**
	 * Shows tall pictures whole in the lists that WooCommerce puts into an empty cart,
	 * where its own thumbnail is cut to a square, and the name of a product without a
	 * picture on a block of color.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string     $html    Markup of the product.
	 * @param object     $data    Its parts.
	 * @param WC_Product $product The product.
	 * @return string
	 */
	function gunnr_dress_grid_item( $html, $data, $product ) {
		$image = (int) $product->get_image_id();
		if ( $image && ! gunnr_is_tall_picture( $image ) ) {
			return $html;
		}

		$picture = $image ? wp_get_attachment_image( $image, 'large' ) : gunnr_name_instead_of_picture( $product, ' style="aspect-ratio:1"' );

		return str_replace( $data->image, '<div class="wc-block-grid__product-image">' . $picture . '</div>', $html );
	}
endif;
add_filter( 'woocommerce_blocks_product_grid_item_html', 'gunnr_dress_grid_item', 10, 3 );

if ( ! function_exists( 'gunnr_order_item_picture' ) ) :
	/**
	 * Puts the picture of a product before its name.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string        $name Name, often a link.
	 * @param WC_Order_Item $item Item of an order.
	 * @return string
	 */
	function gunnr_order_item_picture( $name, $item ) {
		$product = is_callable( array( $item, 'get_product' ) ) ? $item->get_product() : null;
		$image   = $product ? (int) $product->get_image_id() : 0;
		$picture = $image ? wp_get_attachment_image( $image, gunnr_is_tall_picture( $image ) ? 'medium' : 'woocommerce_gallery_thumbnail', false, array( 'alt' => '' ) ) : '';

		return '<span class="gunnr-order-picture">' . $picture . '</span>' . $name;
	}
endif;

if ( ! function_exists( 'gunnr_picture_order_items' ) ) :
	/**
	 * Shows these pictures in the Order Totals block, and not in emails.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param array $block The parsed block.
	 * @return array
	 */
	function gunnr_picture_order_items( $block ) {
		if ( 'woocommerce/order-confirmation-totals' === $block['blockName'] ) {
			add_filter( 'woocommerce_order_item_name', 'gunnr_order_item_picture', 10, 2 );
		}

		return $block;
	}
endif;
add_filter( 'render_block_data', 'gunnr_picture_order_items' );

if ( ! function_exists( 'gunnr_end_order_pictures' ) ) :
	/**
	 * Ends what gunnr_picture_order_items() started.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the block.
	 * @return string
	 */
	function gunnr_end_order_pictures( $block_content ) {
		remove_filter( 'woocommerce_order_item_name', 'gunnr_order_item_picture', 10 );

		return $block_content;
	}
endif;
add_filter( 'render_block_woocommerce/order-confirmation-totals', 'gunnr_end_order_pictures' );

if ( ! function_exists( 'gunnr_drop_cart_cross_sells' ) ) :
	/**
	 * Leaves out the cross-sells that WooCommerce puts inside the Cart block while the
	 * Cart template of the theme shows them below it.
	 *
	 * A list with another heading is the work of the shop owner, and stays.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the block.
	 * @param array  $block         The parsed block.
	 * @return string
	 */
	function gunnr_drop_cart_cross_sells( $block_content, $block ) {
		global $_wp_current_template_content;
		$template = (string) $_wp_current_template_content;
		if ( ! is_cart() || ( ! str_contains( $template, 'gunnr/hidden-shop-cart' ) && ! str_contains( $template, 'gunnr-cart-more' ) ) ) {
			return $block_content;
		}

		$message = isset( $block['innerBlocks'][0]['attrs']['slug'] ) ? $block['innerBlocks'][0]['attrs']['slug'] : '';

		return 'woocommerce/cart-cross-sells-block' === $block['blockName'] || 'woocommerce/cart-cross-sells-message' === $message ? '' : $block_content;
	}
endif;
add_filter( 'render_block_woocommerce/cart-cross-sells-block', 'gunnr_drop_cart_cross_sells', 10, 2 );
add_filter( 'render_block_woocommerce/product-collection', 'gunnr_drop_cart_cross_sells', 10, 2 );

require_once get_parent_theme_file_path( 'inc/shop-patterns.php' );
