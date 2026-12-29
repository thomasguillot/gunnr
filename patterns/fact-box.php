<?php
/**
 * Title: Fact Box
 * Slug: gunnr/fact-box
 * Categories: gunnr-story-parts, text
 * Keywords: facts, info, details, practical, address, recipe, sidebar
 * Viewport width: 720
 * Description: What a reader needs in a few lines: where, when, how much. Replace the text in brackets.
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
<figure class="wp-block-table is-style-facts"><table><tbody><tr><td><?php esc_html_e( 'Where', 'gunnr' ); ?></td><td><?php esc_html_e( '[Place, and which door]', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'Open', 'gunnr' ); ?></td><td><?php esc_html_e( '[Days], [from when until when]', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'Price', 'gunnr' ); ?></td><td><?php esc_html_e( '[Price], or [price] for children', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'Getting there', 'gunnr' ); ?></td><td><?php esc_html_e( '[Bus], or [minutes] on foot', 'gunnr' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->
