<?php
/**
 * Title: Fixtures and Results
 * Slug: gunnr/fixtures
 * Categories: gunnr-match-day, text
 * Keywords: fixtures, results, schedule, calendar, events
 * Viewport width: 1280
 * Description: What was played and what is next, as two lists with dates.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Results', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-fixtures"} -->
<figure class="wp-block-table is-style-fixtures"><table><thead><tr><th><?php esc_html_e( 'Date', 'gunnr' ); ?></th><th><?php esc_html_e( 'Match', 'gunnr' ); ?></th><th><?php esc_html_e( 'Score', 'gunnr' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Dec 20', 'gunnr' ); ?></td><td><?php esc_html_e( 'Port Ellery v Fort Adeline', 'gunnr' ); ?></td><td>3–2</td></tr><tr><td><?php esc_html_e( 'Dec 19', 'gunnr' ); ?></td><td><?php esc_html_e( 'Bell River v Saltmarsh', 'gunnr' ); ?></td><td>2–0</td></tr><tr><td><?php esc_html_e( 'Dec 19', 'gunnr' ); ?></td><td><?php esc_html_e( 'Quarry Town v Three Pines', 'gunnr' ); ?></td><td>1–1</td></tr><tr><td><?php esc_html_e( 'Dec 18', 'gunnr' ); ?></td><td><?php esc_html_e( 'Ashgrove v Lakemont Athletic', 'gunnr' ); ?></td><td>0–4</td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column -->

<!-- wp:column {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-column"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Coming up', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-fixtures"} -->
<figure class="wp-block-table is-style-fixtures"><table><thead><tr><th><?php esc_html_e( 'Date', 'gunnr' ); ?></th><th><?php esc_html_e( 'Match', 'gunnr' ); ?></th><th><?php esc_html_e( 'Time', 'gunnr' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( 'Dec 27', 'gunnr' ); ?></td><td><?php esc_html_e( 'Lakemont Athletic v Port Ellery', 'gunnr' ); ?></td><td><?php esc_html_e( '3:00 PM', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'Dec 27', 'gunnr' ); ?></td><td><?php esc_html_e( 'Fort Adeline v Bell River', 'gunnr' ); ?></td><td><?php esc_html_e( '5:30 PM', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'Dec 28', 'gunnr' ); ?></td><td><?php esc_html_e( 'Saltmarsh v Quarry Town', 'gunnr' ); ?></td><td><?php esc_html_e( '2:00 PM', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'Dec 28', 'gunnr' ); ?></td><td><?php esc_html_e( 'Three Pines v Ashgrove', 'gunnr' ); ?></td><td><?php esc_html_e( '4:00 PM', 'gunnr' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->
