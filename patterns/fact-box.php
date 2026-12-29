<?php
/**
 * Title: Fact Box
 * Slug: gunnr/fact-box
 * Categories: gunnr-story-parts, text
 * Keywords: facts, info, details, practical, address, recipe, sidebar
 * Viewport width: 720
 * Description: What a reader needs in a few lines: where, when, how much. The texts are samples: replace them with yours.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"className":"gunnr-panel","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-panel"><!-- wp:heading {"className":"is-style-label"} -->
<h2 class="wp-block-heading is-style-label"><?php esc_html_e( 'Good to know', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-facts"} -->
<figure class="wp-block-table is-style-facts"><table><tbody><tr><td><?php esc_html_e( 'Where', 'gunnr' ); ?></td><td><?php esc_html_e( 'Lantern Yard, east gate', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'Open', 'gunnr' ); ?></td><td><?php esc_html_e( 'Thursday to Sunday, 8 AM to 2 PM', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'Price', 'gunnr' ); ?></td><td><?php esc_html_e( 'Free, and $4 for a bag of pears', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'Getting there', 'gunnr' ); ?></td><td><?php esc_html_e( 'Bus 9, or ten minutes on foot from the harbor', 'gunnr' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->
