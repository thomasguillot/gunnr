<?php
/**
 * Title: Search
 * Slug: gunnr/hidden-search
 * Template Types: search
 * Inserter: no
 * Description: A large search field, the words searched for and the stories found.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<main class="wp-block-group" style="margin-top:0;margin-bottom:0">
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|80"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:query-title {"type":"search","level":1} /-->

<!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Search stories', 'gunnr' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"showLabel":false,"placeholder":<?php echo serialize_block_attributes( __( 'Search stories', 'gunnr' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'gunnr' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>} /--></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"gunnr/hidden-story-lines"} /--></div>
<!-- /wp:group -->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
