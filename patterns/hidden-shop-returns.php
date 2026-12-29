<?php
/**
 * Title: Shipping and Returns Line
 * Slug: gunnr/hidden-shop-returns
 * Inserter: no
 * Description: One line under a rule, with the start of the page about returns and a link to it. A shop without such a page has none.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

$gunnr_returns = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'refund_returns' ) : 0;
$gunnr_returns = $gunnr_returns > 0 && 'publish' === get_post_status( $gunnr_returns ) ? get_post( $gunnr_returns ) : null;

?>
<?php if ( $gunnr_returns ) : ?>
<!-- wp:group {"align":"full","className":"gunnr-ship","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-ship" style="margin-top:0;margin-bottom:0"><!-- wp:group {"align":"wide","className":"gunnr-ship-row","style":{"spacing":{"blockGap":"0.5rem 2rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-ship-row"><!-- wp:paragraph {"className":"gunnr-ship-title"} -->
<p class="gunnr-ship-title"><?php echo esc_html( get_the_title( $gunnr_returns ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo esc_html( wp_trim_words( preg_match( '#<p[^>]*>(.+?)</p>#s', $gunnr_returns->post_content, $gunnr_first ) ? $gunnr_first[1] : $gunnr_returns->post_content, 28 ) ); ?> <a href="<?php echo esc_url( get_permalink( $gunnr_returns ) ); ?>"><?php esc_html_e( 'More about it', 'gunnr' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<?php endif; ?>
