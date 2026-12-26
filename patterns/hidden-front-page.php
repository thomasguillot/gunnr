<?php
/**
 * Title: Front Page
 * Slug: gunnr/hidden-front-page
 * Template Types: front-page, home
 * Inserter: no
 * Description: The lead story and the top five, then rows for the sections, a long read, the opinion columns, the latest stories and the editor’s picks.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

$gunnr_page  = 'page' === get_option( 'show_on_front' ) ? get_post( get_option( 'page_on_front' ) ) : null;
$gunnr_empty = ! wp_count_posts()->publish && ( ! $gunnr_page || '' === trim( $gunnr_page->post_content ) );

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0">
<!-- wp:site-title {"level":1,"isLink":false,"className":"screen-reader-text"} /-->

<?php if ( $gunnr_empty ) : ?>
<!-- wp:group {"align":"full","className":"gunnr-no-stories","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-no-stories" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:query {"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"ignore","inherit":false},"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-query alignwide"><!-- wp:query-no-results -->
<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'No stories yet.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
<?php endif; ?>

<!-- wp:pattern {"slug":"gunnr/lead-story"} /-->

<!-- wp:pattern {"slug":"gunnr/section-row"} /-->

<?php if ( 'page' === get_option( 'show_on_front' ) ) : ?>
<!-- wp:post-content {"align":"full","layout":{"type":"constrained"},"className":"gunnr-front-content"} /-->
<?php endif; ?>

<!-- wp:pattern {"slug":"gunnr/long-read"} /-->

<!-- wp:pattern {"slug":"gunnr/section-cards"} /-->

<!-- wp:pattern {"slug":"gunnr/section-columns"} /-->

<!-- wp:pattern {"slug":"gunnr/opinion"} /-->

<!-- wp:pattern {"slug":"gunnr/latest-and-picks"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
