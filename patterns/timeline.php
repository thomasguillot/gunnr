<?php
/**
 * Title: Timeline
 * Slug: gunnr/timeline
 * Categories: gunnr-story-parts, text
 * Keywords: timeline, events, history, dates, chronology
 * Viewport width: 720
 * Description: Moments in order, each with its time. Any unit works: years, hours, chapters. Replace the zeros and the text in brackets.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'How it happened', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-timeline"} -->
<figure class="wp-block-table is-style-timeline"><table><tbody><tr><td>0000</td><td><?php esc_html_e( '[What happened first, and who was there.]', 'gunnr' ); ?></td></tr><tr><td>0000</td><td><?php esc_html_e( '[What changed it, and for whom.]', 'gunnr' ); ?></td></tr><tr><td>0000</td><td><?php esc_html_e( '[What came to an end.]', 'gunnr' ); ?></td></tr><tr><td>0000</td><td><?php esc_html_e( '[Where things stand now.]', 'gunnr' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->
