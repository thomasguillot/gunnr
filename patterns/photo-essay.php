<?php
/**
 * Title: Photo Essay
 * Slug: gunnr/photo-essay
 * Categories: gunnr, gallery
 * Keywords: photos, gallery, essay, pictures, captions
 * Viewport width: 1280
 * Description: A wide picture and two smaller ones, with a caption column that reads as a story. The texts and pictures are samples: replace them with yours.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"is-style-section-ink","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-ink" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:paragraph {"className":"is-style-label"} -->
<p class="is-style-label"><?php esc_html_e( 'Photo essay', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"is-style-poster"} -->
<h2 class="wp-block-heading is-style-poster"><?php esc_html_e( 'A morning at the harbor', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:image {"aspectRatio":"21/9","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"wide"} -->
<figure class="wp-block-image alignwide size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/harbor.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Drawing of a ferry crossing a harbor at night', 'gunnr' ); ?>" style="aspect-ratio:21/9;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"33.33%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'The first boat leaves at six. By then the fish has been sold and the coffee has been made twice.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-small"} -->
<p class="is-style-small"><?php esc_html_e( 'Replace the pictures with your own and keep the captions short: where, when, who.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/market.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Drawing of the roof trusses of a market hall over striped stalls', 'gunnr' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/street.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Drawing of a red bus on a winding road between colored map pins', 'gunnr' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
