<?php
/**
 * Title: Timeline
 * Slug: gunnr/timeline
 * Categories: gunnr-story-parts, text
 * Keywords: timeline, events, history, dates, chronology
 * Viewport width: 720
 * Description: Moments in order, each with its time. Any unit works: years, hours, chapters. The texts are samples: replace them with yours.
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
<figure class="wp-block-table is-style-timeline"><table><tbody><tr><td>1931</td><td><?php esc_html_e( 'The first ferry crosses the harbor, with eleven passengers and a goat.', 'gunnr' ); ?></td></tr><tr><td>1968</td><td><?php esc_html_e( 'The bridge opens. The night boat keeps running for the people who live by it.', 'gunnr' ); ?></td></tr><tr><td>2009</td><td><?php esc_html_e( 'The last night boat ties up in October.', 'gunnr' ); ?></td></tr><tr><td>2026</td><td><?php esc_html_e( 'The city finds the money, and the captain finds her old keys.', 'gunnr' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->
