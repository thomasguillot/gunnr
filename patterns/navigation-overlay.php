<?php
/**
 * Title: Navigation Overlay
 * Slug: gunnr/navigation-overlay
 * Categories: navigation
 * Block Types: core/template-part/navigation-overlay
 * Viewport width: 1280
 * Description: The small-screen menu in the main color of the style: the site title and a close button, the sections in poster type and a search field.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"className":"is-style-section-color gunnr-textured gunnr-sheet","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group is-style-section-color gunnr-textured gunnr-sheet"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0} /-->

<!-- wp:navigation-overlay-close /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"never","showSubmenuIcon":false,"submenuVisibility":"always","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"0"}},"ariaLabel":<?php echo serialize_block_attributes( __( 'Menu', 'gunnr' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>} /-->

<!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Site search', 'gunnr' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"showLabel":false,"placeholder":<?php echo serialize_block_attributes( __( 'Search', 'gunnr' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'gunnr' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>} /--></div>
<!-- /wp:group -->
