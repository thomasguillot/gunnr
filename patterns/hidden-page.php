<?php
/**
 * Title: Page
 * Slug: gunnr/hidden-page
 * Template Types: page
 * Inserter: no
 * Description: A page: its title at poster size, then its content.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60)"><!-- wp:post-title {"level":1,"align":"wide","className":"is-style-poster"} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"align":"wide","style":{"color":{"duotone":"unset"}}} /-->

<!-- wp:post-content {"align":"full","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|80"}}},"className":"gunnr-story"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
