<?php
/**
 * Title: Event Page, Poster
 * Slug: gunnr/page-event-poster
 * Categories: gunnr-pages, banner
 * Keywords: event, date, tickets, concert, talk, festival, poster, program, full page
 * Viewport width: 1280
 * Description: A page for one event: the date as large as a poster, the facts, a ticket button, a picture and the program. The button is a link: point it at a page or a product. The texts are samples: replace them with yours, above all what is in brackets.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"gunnr-page-part gunnr-opening is-style-section-color gunnr-textured","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part gunnr-opening is-style-section-color gunnr-textured" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"gunnr-date","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group gunnr-date"><!-- wp:paragraph {"className":"is-style-number gunnr-day"} -->
<p class="is-style-number gunnr-day">8</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"gunnr-month-text","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-month-text"><!-- wp:paragraph {"className":"gunnr-month"} -->
<p class="gunnr-month"><?php esc_html_e( 'January', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'Friday, from 7 until the chairs are stacked. Old Customs House, Pier Street.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:heading {"level":1,"className":"is-style-poster gunnr-size-title"} -->
<h1 class="wp-block-heading is-style-poster gunnr-size-title"><?php esc_html_e( 'Five stories, one night', 'gunnr' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-page-part","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"8rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"gunnr-key","style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-key"><!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'When', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'Friday, January 8. Doors at 7:00 PM.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-key","style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-key"><!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'Where', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'Old Customs House, [3 Pier Street]. There is a ramp on the river side.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-key","style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-key"><!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'How much', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( '$12, or $8 with a subscription. Soup is included.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-key","style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-key"><!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'Getting home', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'The last bus leaves at 11:10 PM, and the driver will be in the audience.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Get a ticket for $12', 'gunnr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"gunnr-seats"} -->
<p class="gunnr-seats"><?php esc_html_e( '46 of 140 seats left', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-page-part gunnr-panorama","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part gunnr-panorama" style="margin-top:0;margin-bottom:0;padding-top:0;padding-bottom:0"><!-- wp:image {"aspectRatio":"21/9","scale":"cover","sizeSlug":"full","linkDestination":"none","align":"full"} -->
<figure class="wp-block-image alignfull size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/harbor.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Drawing of a ferry crossing a harbor at night', 'gunnr' ); ?>" style="aspect-ratio:21/9;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-page-part","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'What happens', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:table {"hasFixedLayout":false,"align":"wide","className":"gunnr-schedule"} -->
<figure class="wp-block-table alignwide gunnr-schedule"><table><thead><tr><th><?php esc_html_e( 'Time', 'gunnr' ); ?></th><th><?php echo esc_html_x( 'What', 'heading in the program of an event', 'gunnr' ); ?></th></tr></thead><tbody><tr><td><?php esc_html_e( '7:00', 'gunnr' ); ?></td><td><strong><?php esc_html_e( 'Doors, and soup', 'gunnr' ); ?></strong><br><?php esc_html_e( 'The kitchen opens first, and closes when the pot is empty.', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( '7:30', 'gunnr' ); ?></td><td><strong><?php esc_html_e( 'The night boat, by its captain', 'gunnr' ); ?></strong><br><?php esc_html_e( 'Seventeen years without a crossing, and what the harbor sounds like now.', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( '8:15', 'gunnr' ); ?></td><td><strong><?php esc_html_e( 'How to read a city budget, with volunteers', 'gunnr' ); ?></strong><br><?php esc_html_e( 'We need three people who can add, and one who can argue.', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( '9:00', 'gunnr' ); ?></td><td><strong><?php esc_html_e( 'Nineteen buses, one flask', 'gunnr' ); ?></strong><br><?php esc_html_e( 'Slides, a map and the longest line in town.', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( '9:45', 'gunnr' ); ?></td><td><strong><?php esc_html_e( 'Questions, then everybody helps with the chairs', 'gunnr' ); ?></strong></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->
