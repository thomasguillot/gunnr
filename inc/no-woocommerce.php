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

if ( ! function_exists( 'gunnr_hide_shop_parts' ) ) :
	/**
	 * Leaves the shop patterns out of pages and stories that hold them. WordPress
	 * would print what is left of their blocks.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param string $block_content Markup of the Group block.
	 * @param array  $block         The parsed block.
	 * @return string
	 */
	function gunnr_hide_shop_parts( $block_content, $block ) {
		return in_array( 'gunnr-shop-part', gunnr_block_classes( $block ), true ) ? '' : $block_content;
	}
endif;
add_filter( 'render_block_core/group', 'gunnr_hide_shop_parts', 10, 2 );

if ( ! function_exists( 'gunnr_shop_part_has_no_title' ) ) :
	/**
	 * Keeps the title of a page whose opening is a shop pattern, because the heading of
	 * the opening is hidden with it.
	 *
	 * @since Gunnr 1.0.0
	 *
	 * @param bool   $has_title Whether a level 1 heading was found.
	 * @param string $opening   Markup of the first block of the page.
	 * @return bool
	 */
	function gunnr_shop_part_has_no_title( $has_title, $opening ) {
		return $has_title && ! str_contains( $opening, 'gunnr-shop-part' );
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
