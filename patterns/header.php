<?php
/**
 * Title: Header
 * Slug: gunnr/header
 * Categories: header
 * Block Types: core/template-part/header
 * Viewport width: 1280
 * Description: The site title on a block of color, the sections and a search button that opens a field.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"gunnr-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-header"><!-- wp:group {"align":"wide","className":"gunnr-bar-row","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-bar-row"><!-- wp:group {"className":"gunnr-wordmark","style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group gunnr-wordmark"><!-- wp:site-logo {"width":56,"shouldSyncIcon":false} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlay":"navigation-overlay","icon":"menu","ariaLabel":<?php echo serialize_block_attributes( __( 'Sections', 'gunnr' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"layout":{"type":"flex","justifyContent":"left"},"style":{"spacing":{"blockGap":"1.5rem"}}} /-->

<!-- wp:search {"label":<?php echo serialize_block_attributes( __( 'Site search', 'gunnr' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"showLabel":false,"placeholder":<?php echo serialize_block_attributes( __( 'Search', 'gunnr' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"buttonText":<?php echo serialize_block_attributes( __( 'Search', 'gunnr' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>,"buttonPosition":"button-only","buttonUseIcon":true,"className":"gunnr-header-search"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
