<?php
/**
 * Title: Opinion Row
 * Slug: gunnr/opinion
 * Categories: gunnr, query, posts
 * Keywords: opinion, columns, columnists, authors, portraits
 * Viewport width: 1280
 * Description: Four columns with the portraits of their writers.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

$gunnr_opinion       = gunnr_front_section( array( 'opinion', 'columns', 'comment', 'op-ed', 'editorials' ), 0 );
$gunnr_opinion_place = $gunnr_opinion['place'];
$gunnr_opinion_tax   = $gunnr_opinion['tax'];

?>
<!-- wp:group {"align":"full","className":"is-style-section-paper gunnr-filled","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-paper gunnr-filled" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php echo esc_html( $gunnr_opinion['name'] ); ?></h2>
<!-- /wp:heading -->

<?php if ( $gunnr_opinion['url'] ) : ?>
<!-- wp:paragraph {"className":"gunnr-more"} -->
<p class="gunnr-more"><a href="<?php echo esc_url( $gunnr_opinion['url'] ); ?>"><?php echo esc_html( $gunnr_opinion['more'] ); ?></a></p>
<!-- /wp:paragraph -->
<?php endif; ?></div>
<!-- /wp:group -->

<!-- wp:query {"query":{"perPage":4,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false,"gunnr":<?php echo $gunnr_opinion_place; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"taxQuery":<?php echo $gunnr_opinion_tax; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide"><!-- wp:post-template {"className":"gunnr-divided","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"15rem"}} -->
<!-- wp:group {"className":"gunnr-opinion","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-opinion"><!-- wp:avatar {"size":96} /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-author-name {"isLink":true} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"xl"} /--></div>
<!-- /wp:group -->

<!-- wp:post-excerpt {"excerptLength":40,"showMoreOnNewLine":false} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
