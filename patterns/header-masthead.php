<?php
/**
 * Title: Header, Masthead
 * Slug: gunnr/header-masthead
 * Categories: header
 * Block Types: core/template-part/header
 * Viewport width: 1280
 * Description: The site title across the page like a front cover, with the tagline above and the sections on a line below.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"gunnr-header-masthead","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-header-masthead"><!-- wp:group {"align":"wide","className":"gunnr-masthead-top","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-masthead-top"><!-- wp:site-tagline /-->

<!-- wp:search {"label":"<?php echo esc_attr__( 'Site search', 'gunnr' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr__( 'Search', 'gunnr' ); ?>","buttonText":"<?php echo esc_attr__( 'Search', 'gunnr' ); ?>","buttonPosition":"button-only","buttonUseIcon":true,"className":"gunnr-header-search"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"is-style-section-color gunnr-textured gunnr-masthead","style":{"spacing":{"padding":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull is-style-section-color gunnr-textured gunnr-masthead" style="padding-top:0;padding-bottom:0"><!-- wp:site-title {"level":0,"className":"gunnr-masthead-title"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"gunnr-masthead-nav","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide gunnr-masthead-nav"><!-- wp:navigation {"overlay":"navigation-overlay","icon":"menu","ariaLabel":"<?php echo esc_attr__( 'Sections', 'gunnr' ); ?>","layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"blockGap":"2rem"}}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
