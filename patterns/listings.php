<?php
/**
 * Title: Listings
 * Slug: gunnr/listings
 * Categories: gunnr-story-parts, text
 * Keywords: listings, events, calendar, schedule, what is on, agenda, program
 * Viewport width: 1280
 * Description: What is on and when, as a table with dates, events and places. Replace the text in brackets.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'What’s on', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-listings"} -->
<figure class="wp-block-table is-style-listings"><table><thead><tr><th><?php esc_html_e( 'Date', 'gunnr' ); ?></th><th><?php esc_html_e( 'Event', 'gunnr' ); ?></th><th><?php esc_html_e( 'Where', 'gunnr' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( '[Date]', 'gunnr' ); ?></td><td><?php esc_html_e( '[Late opening at a museum]', 'gunnr' ); ?></td><td><?php esc_html_e( '[Street]', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( '[Date]', 'gunnr' ); ?></td><td><?php esc_html_e( '[Winter market, with soup]', 'gunnr' ); ?></td><td><?php esc_html_e( '[Square]', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( '[Date]', 'gunnr' ); ?></td><td><?php esc_html_e( '[A concert for two pianos]', 'gunnr' ); ?></td><td><?php esc_html_e( '[Hall]', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( '[Date]', 'gunnr' ); ?></td><td><?php esc_html_e( '[A walk, how long, and whether dogs may come]', 'gunnr' ); ?></td><td><?php esc_html_e( '[Where it starts]', 'gunnr' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->
