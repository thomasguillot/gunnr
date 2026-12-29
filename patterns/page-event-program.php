<?php
/**
 * Title: Event Page, Program
 * Slug: gunnr/page-event-program
 * Categories: gunnr-pages, banner
 * Keywords: event, program, schedule, tickets, conference, festival, talks, workshop, full page
 * Viewport width: 1280
 * Description: A page for an event with several parts: the name on a block of color across a picture, then the program with large times beside a box with prices. The button is a link: point it at a page or a product. The texts are samples: replace them with yours, above all what is in brackets.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"gunnr-page-part gunnr-opening gunnr-lead-band gunnr-event-opening","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","bottom":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part gunnr-opening gunnr-lead-band gunnr-event-opening" style="margin-top:0;margin-bottom:0;padding-top:0;padding-bottom:0"><!-- wp:group {"align":"wide","className":"gunnr-lead-row gunnr-lead","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide gunnr-lead-row gunnr-lead"><!-- wp:image {"aspectRatio":"21/9","scale":"cover","sizeSlug":"full","linkDestination":"none","className":"gunnr-lead-picture"} -->
<figure class="wp-block-image gunnr-lead-picture size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/street.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Drawing of a red bus on a winding road between colored map pins', 'gunnr' ); ?>" style="aspect-ratio:21/9;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"gunnr-highlight","layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-highlight"><!-- wp:heading {"level":1,"className":"is-style-highlight"} -->
<h1 class="wp-block-heading is-style-highlight"><?php esc_html_e( 'Three talks and a pot of soup', 'gunnr' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'Three talks about the city, by the people who take the bus across it. Friday, January 8, at the Old Customs House.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-page-part","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","className":"gunnr-program","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide gunnr-program"><!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:group {"className":"gunnr-panel","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-panel"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Tickets', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:table {"hasFixedLayout":false,"className":"is-style-facts"} -->
<figure class="wp-block-table is-style-facts"><table><tbody><tr><td><?php esc_html_e( 'One seat', 'gunnr' ); ?></td><td><?php esc_html_e( '$12', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'With a subscription', 'gunnr' ); ?></td><td><?php esc_html_e( '$8', 'gunnr' ); ?></td></tr><tr><td><?php esc_html_e( 'Four seats', 'gunnr' ); ?></td><td><?php esc_html_e( '$40', 'gunnr' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:buttons {"className":"gunnr-wide-button"} -->
<div class="wp-block-buttons gunnr-wide-button"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Get a ticket', 'gunnr' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"gunnr-seats"} -->
<p class="gunnr-seats"><?php esc_html_e( '46 of 140 seats left', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'Old Customs House, [3 Pier Street]. There is a ramp on the river side.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-small"} -->
<p class="is-style-small"><?php esc_html_e( 'Put the block of your ticket plugin in place of the button, if you have one.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"gunnr-talk","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-talk"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure"><?php esc_html_e( '7:00', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Doors, and soup', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The kitchen opens first, and closes when the pot is empty.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-talk","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-talk"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure"><?php esc_html_e( '7:30', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'The night boat, by its captain', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Seventeen years without a crossing, and what the harbor sounds like now.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.625rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"gunnr-initials gunnr-initials-small"} -->
<p class="gunnr-initials gunnr-initials-small"><span aria-hidden="true"><?php echo esc_html_x( 'NC', 'initials of: Name of the captain', 'gunnr' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'Name of the captain', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-talk","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-talk"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure"><?php esc_html_e( '8:15', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'How to read a city budget, with volunteers', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We need three people who can add, and one who can argue.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.625rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"gunnr-initials gunnr-initials-small"} -->
<p class="gunnr-initials gunnr-initials-small"><span aria-hidden="true"><?php echo esc_html_x( 'NR', 'initials of: Name of the reporter', 'gunnr' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'Name of the reporter', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-talk","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-talk"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure"><?php esc_html_e( '9:00', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Nineteen buses, one flask', 'gunnr' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Slides, a map and the longest line in town.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.625rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"gunnr-initials gunnr-initials-small"} -->
<p class="gunnr-initials gunnr-initials-small"><span aria-hidden="true"><?php echo esc_html_x( 'NP', 'initials of: Name of the photographer', 'gunnr' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'Name of the photographer', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-talk","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-talk"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure"><?php esc_html_e( '9:45', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Questions, then everybody helps with the chairs', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
