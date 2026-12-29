<?php
/**
 * Title: Shipping and Returns
 * Slug: gunnr/shop-shipping
 * Categories: gunnr-shop, text
 * Keywords: shipping, returns, delivery, terms, facts, shop, product
 * Viewport width: 1280
 * Description: Replace the zeros and the text in brackets before you publish. Three large numerals for what people ask before they buy: what shipping costs, when it leaves and how long they can change their mind.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

$gunnr_returns = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'refund_returns' ) : 0;
$gunnr_returns = $gunnr_returns > 0 && 'publish' === get_post_status( $gunnr_returns ) ? get_post( $gunnr_returns ) : null;

?>
<!-- wp:group {"align":"full","className":"gunnr-shop-part","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-shop-part" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Shipping and returns', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<?php if ( $gunnr_returns ) : ?>
<!-- wp:paragraph {"className":"gunnr-more"} -->
<p class="gunnr-more"><a href="<?php echo esc_url( get_permalink( $gunnr_returns ) ); ?>"><?php esc_html_e( 'More about it', 'gunnr' ); ?></a></p>
<!-- /wp:paragraph -->
<?php endif; ?></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"gunnr-keys","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group alignwide gunnr-keys"><!-- wp:group {"className":"gunnr-key","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-key"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure"><?php esc_html_e( '$00', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'to ship, and nothing from [amount]', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-key","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-key"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure">00</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'working days before it leaves us', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-key","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-key"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure">00</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'days to change your mind', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
