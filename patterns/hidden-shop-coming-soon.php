<?php
/**
 * Title: Coming Soon
 * Slug: gunnr/hidden-shop-coming-soon
 * Template Types: coming-soon
 * Inserter: no
 * Description: What visitors see before a shop opens: its name at poster size on the main color of the style and a way to log in. When only the shop is closed, the header and the footer stay.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

$gunnr_shop_only = 'yes' === get_option( 'woocommerce_store_pages_only', 'no' );

?>
<!-- wp:woocommerce/coming-soon {"className":"gunnr-coming-soon"} -->
<div class="wp-block-woocommerce-coming-soon gunnr-coming-soon"><?php if ( $gunnr_shop_only ) : ?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->
<?php endif; ?>
<!-- wp:group {"tagName":"main","align":"full","className":"is-style-section-color gunnr-textured gunnr-soon","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group alignfull is-style-section-color gunnr-textured gunnr-soon" style="margin-top:0;margin-bottom:0"><!-- wp:group {"align":"wide","className":"gunnr-soon-text","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide gunnr-soon-text"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label"><?php esc_html_e( 'Coming soon', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"is-style-poster"} -->
<h1 class="wp-block-heading is-style-poster"><?php echo $gunnr_shop_only ? esc_html__( 'The shop opens soon', 'gunnr' ) : esc_html( get_bloginfo( 'name' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'We are still stacking the shelves. Come back in a while.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( wp_login_url() ); ?>"><?php esc_html_e( 'Log in', 'gunnr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></main>
<!-- /wp:group -->
<?php if ( $gunnr_shop_only ) : ?>
<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
<?php endif; ?></div>
<!-- /wp:woocommerce/coming-soon -->
