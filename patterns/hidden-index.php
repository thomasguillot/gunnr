<?php
/**
 * Title: Blog Home
 * Slug: gunnr/hidden-index
 * Template Types: index, home
 * Inserter: no
 * Description: All stories as a dated list.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:heading {"level":1,"align":"wide","className":"is-style-poster"} -->
<h1 class="wp-block-heading alignwide is-style-poster"><?php esc_html_e( 'All stories', 'gunnr' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"gunnr/hidden-story-lines"} /--></div>
<!-- /wp:group -->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
