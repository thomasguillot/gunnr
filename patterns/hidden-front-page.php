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

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0">
<!-- wp:site-title {"level":1,"isLink":false,"className":"screen-reader-text"} /-->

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
