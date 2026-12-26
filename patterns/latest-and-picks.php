<?php
/**
 * Title: Latest and Editor’s Picks
 * Slug: gunnr/latest-and-picks
 * Categories: gunnr, query, posts
 * Keywords: latest, list, sidebar, rail, picks, newsletter
 * Viewport width: 1280
 * Description: The latest stories as a dated list, beside a rail with the stories you have made sticky. A site with a page at the address “newsletter” gets a box that links to it.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

$gunnr_lead    = gunnr_front_lead();
$gunnr_sticky  = $gunnr_lead['sticky'];
$gunnr_exclude = $gunnr_lead['exclude'];

$gunnr_newsletter = get_page_by_path( 'newsletter' );
$gunnr_newsletter = $gunnr_newsletter && 'publish' === $gunnr_newsletter->post_status ? get_permalink( $gunnr_newsletter ) : '';

?>
<!-- wp:group {"align":"full","className":"gunnr-filled","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-filled" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"64%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:64%"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Latest', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:query {"query":{"perPage":8,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false,"gunnr":"latest"},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"gunnr-ruled","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<!-- wp:group {"className":"gunnr-latest","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-latest"><!-- wp:post-date /-->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-terms {"term":"category","className":"is-style-kicker"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"lg"} /--></div>
<!-- /wp:group -->

<!-- wp:post-author-name {"isLink":true} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"36%","style":{"spacing":{"blockGap":"var:preset|spacing|60"}}} -->
<div class="wp-block-column" style="flex-basis:36%"><!-- wp:group {"className":"gunnr-rail","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-rail"><!-- wp:heading {"className":"is-style-label"} -->
<h2 class="wp-block-heading is-style-label"><?php esc_html_e( 'Editor’s picks', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"query":{"perPage":4,"pages":0,"offset":1,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":<?php echo $gunnr_sticky; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"inherit":false,"gunnr":"picks"},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"gunnr-ruled","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<!-- wp:group {"className":"gunnr-ranked","style":{"spacing":{"blockGap":"0.25rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-ranked"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"lg"} /-->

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
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->

<?php if ( $gunnr_newsletter ) : ?>
<!-- wp:group {"className":"is-style-section-color gunnr-textured","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-section-color gunnr-textured" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:heading {"fontSize":"xxl"} -->
<h2 class="wp-block-heading has-xxl-font-size"><?php esc_html_e( 'Get the newsletter', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Our best stories, in your inbox.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $gunnr_newsletter ); ?>"><?php esc_html_e( 'Sign up', 'gunnr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
<?php endif; ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
