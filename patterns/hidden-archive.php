<?php
/**
 * Title: Section Front
 * Slug: gunnr/hidden-archive
 * Template Types: archive
 * Inserter: no
 * Description: A section: its name at poster size on the main color of the style, its description, then its stories.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"full","className":"is-style-section-color gunnr-textured gunnr-section-front","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-color gunnr-textured gunnr-section-front" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","className":"gunnr-front-title","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide gunnr-front-title"><!-- wp:query-title {"type":"archive","showPrefix":false,"level":1} /-->

<!-- wp:term-description /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"gunnr/hidden-story-front"} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
