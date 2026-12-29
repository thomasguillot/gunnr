<?php
/**
 * Title: About Page
 * Slug: gunnr/page-about
 * Categories: gunnr-pages, about, team
 * Keywords: about, team, staff, writers, masthead, history, full page
 * Viewport width: 1280
 * Description: A page about your magazine: the team as a list with the year each one came, what you stand for, and how you got here. The texts are samples: replace them with yours.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"gunnr-page-part gunnr-opening is-style-section-color gunnr-textured","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part gunnr-opening is-style-section-color gunnr-textured" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"58%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:heading {"level":1,"className":"is-style-poster"} -->
<h1 class="wp-block-heading is-style-poster"><?php esc_html_e( 'Four people, one city', 'gunnr' ); ?></h1>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"42%","className":"gunnr-end","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column gunnr-end" style="flex-basis:42%"><!-- wp:paragraph {"className":"is-style-lead"} -->
<p class="is-style-lead"><?php esc_html_e( 'We are an independent magazine about one city and the people who keep it going. We started at a kitchen table, and we still argue at one.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-page-part","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Who writes, and since when', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"gunnr-members","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide gunnr-members"><!-- wp:group {"className":"gunnr-member","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-member"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure">’09</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-initials"} -->
<p class="gunnr-initials"><span aria-hidden="true"><?php echo esc_html_x( 'NE', 'initials of: Name of the editor', 'gunnr' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"xxl"} -->
<h3 class="wp-block-heading has-xxl-font-size"><?php esc_html_e( 'Name of the editor', 'gunnr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Reads every story twice, the second time out loud. Started this magazine with a borrowed laptop and no plan for the second issue.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"gunnr-more"} -->
<p class="gunnr-more"><a href="#"><?php esc_html_e( 'Stories by the editor', 'gunnr' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-member","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-member"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure">’14</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-initials"} -->
<p class="gunnr-initials"><span aria-hidden="true"><?php echo esc_html_x( 'NR', 'initials of: Name of the reporter', 'gunnr' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"xxl"} -->
<h3 class="wp-block-heading has-xxl-font-size"><?php esc_html_e( 'Name of the reporter', 'gunnr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Covers the city, the money behind it and the people who sweep up after. Goes to the meetings so that you do not have to.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"gunnr-more"} -->
<p class="gunnr-more"><a href="#"><?php esc_html_e( 'Stories by the reporter', 'gunnr' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-member","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-member"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure">’19</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-initials"} -->
<p class="gunnr-initials"><span aria-hidden="true"><?php echo esc_html_x( 'NC', 'initials of: Name of the critic', 'gunnr' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"xxl"} -->
<h3 class="wp-block-heading has-xxl-font-size"><?php esc_html_e( 'Name of the critic', 'gunnr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Writes about food, films and anything else with an opening night. Pays for the ticket, and for the meal.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"gunnr-more"} -->
<p class="gunnr-more"><a href="#"><?php esc_html_e( 'Stories by the critic', 'gunnr' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-member","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-member"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure">’22</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-initials"} -->
<p class="gunnr-initials"><span aria-hidden="true"><?php echo esc_html_x( 'NP', 'initials of: Name of the photographer', 'gunnr' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"0.375rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"xxl"} -->
<h3 class="wp-block-heading has-xxl-font-size"><?php esc_html_e( 'Name of the photographer', 'gunnr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Takes the pictures and most of the wrong turns. Knows where the light is good at four in the afternoon.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"gunnr-more"} -->
<p class="gunnr-more"><a href="#"><?php esc_html_e( 'Pictures by the photographer', 'gunnr' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-page-part is-style-section-ink","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part is-style-section-ink" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"42%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:42%"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'Nobody sees a story before you do', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58%","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-column" style="flex-basis:58%"><!-- wp:paragraph -->
<p><?php esc_html_e( 'No sponsor, no owner and no friend of the house. We go and look, we talk to people, and we say who told us. When we get something wrong, we say so at the top of the story and not at the bottom.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Most of our money comes from subscribers. The rest comes from advertisements, and each one says that it is one.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"gunnr-page-part","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-page-part" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"align":"wide","className":"gunnr-head","style":{"spacing":{"blockGap":"0.5rem 1.5rem"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide gunnr-head"><!-- wp:heading {"className":"is-style-section"} -->
<h2 class="wp-block-heading is-style-section"><?php esc_html_e( 'How we got here', 'gunnr' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"gunnr-years","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"8rem"}} -->
<div class="wp-block-group alignwide gunnr-years"><!-- wp:group {"className":"gunnr-key","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-key"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure">2009</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'The first issue. 300 copies, one of them upside down.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-key","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-key"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure">2014</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'An office with a door, above a shop that repairs umbrellas.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-key","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-key"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure">2019</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'The first story that changed a law. It was a short law.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"gunnr-key","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group gunnr-key"><!-- wp:paragraph {"className":"gunnr-figure"} -->
<p class="gunnr-figure">2026</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"gunnr-figure-text"} -->
<p class="gunnr-figure-text"><?php esc_html_e( 'Four people, 8,000 subscribers and the same kitchen table.', 'gunnr' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
