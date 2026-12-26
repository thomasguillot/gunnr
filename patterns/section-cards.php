<?php
/**
 * Title: Section Cards
 * Slug: gunnr/section-cards
 * Categories: gunnr, query, posts
 * Keywords: section, category, stories, grid, cards
 * Viewport width: 1280
 * Description: A section of the magazine as four cards in a row, on the paper color.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

$gunnr_cards       = gunnr_front_section( array(), 1 );
$gunnr_cards_place = $gunnr_cards['place'];
$gunnr_cards_tax   = $gunnr_cards['tax'];

?>
<!-- wp:group {"align":"full","className":"is-style-section-paper gunnr-filled","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-paper gunnr-filled" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php echo esc_html( $gunnr_cards['name'] ); ?></h2>
<!-- /wp:heading -->

<?php if ( $gunnr_cards['url'] ) : ?>
<!-- wp:paragraph {"className":"gunnr-more"} -->
<p class="gunnr-more"><a href="<?php echo esc_url( $gunnr_cards['url'] ); ?>"><?php echo esc_html( $gunnr_cards['more'] ); ?></a></p>
<!-- /wp:paragraph -->
<?php endif; ?></div>
<!-- /wp:group -->

<!-- wp:query {"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false,"gunnr":<?php echo $gunnr_cards_place; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"taxQuery":<?php echo $gunnr_cards_tax; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"gunnr-fit","style":{"spacing":{"blockGap":"1.25rem"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"8rem"}} -->
<!-- wp:group {"className":"gunnr-card","style":{"spacing":{"blockGap":"0.875rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-card"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/5"} /-->

<!-- wp:group {"className":"gunnr-card-text","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-card-text"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"lg"} /-->

<!-- wp:group {"className":"gunnr-byline","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group gunnr-byline"><!-- wp:group {"className":"gunnr-meta","style":{"spacing":{"blockGap":"0 0.75rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group gunnr-meta"><!-- wp:group {"style":{"spacing":{"blockGap":"0 0.3rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"gunnr-by"} -->
<p class="gunnr-by"><?php echo esc_html_x( 'By', 'before the name of an author', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-author-name {"isLink":true} /--></div>
<!-- /wp:group -->

<!-- wp:post-date /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
