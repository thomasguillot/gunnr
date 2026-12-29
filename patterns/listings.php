<?php
/**
 * Title: Listings
 * Slug: gunnr/listings
 * Categories: gunnr-story-parts, text
 * Keywords: listings, events, calendar, schedule, what is on, agenda, program
 * Viewport width: 1280
 * Description: What is on and when, as a table with dates, events and places. The texts are samples: replace them with yours.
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
<figure class="wp-block-table is-style-listings"><table><thead><tr><th><?php esc_html_e( 'Date', 'gunnr' ); ?></th><th><?php esc_html_e( 'Event', 'gunnr' ); ?></th><th><?php esc_html_e( 'Where', 'gunnr' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Fri, Jan 8', 'gunnr' ); ?></td><td><?php esc_html_e( 'Late opening at the print museum', 'gunnr' ); ?></td><td><?php esc_html_e( 'Tallow Street', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'Sat, Jan 9', 'gunnr' ); ?></td><td><?php esc_html_e( 'Winter market, with soup', 'gunnr' ); ?></td><td><?php esc_html_e( 'Lantern Yard', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'Sat, Jan 9', 'gunnr' ); ?></td><td><?php esc_html_e( 'A concert for two pianos and a kettle', 'gunnr' ); ?></td><td><?php esc_html_e( 'Old Customs House', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'Sun, Jan 10', 'gunnr' ); ?></td><td><?php esc_html_e( 'Harbor walk, three miles, dogs welcome', 'gunnr' ); ?></td><td><?php esc_html_e( 'Pier 4', 'gunnr' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->
