<?php
/**
 * Title: Author Card
 * Slug: gunnr/author-card
 * Categories: gunnr, team, about
 * Keywords: author, writer, biography, profile, staff
 * Viewport width: 720
 * Description: A writer: initials, name, a short biography and a link to their stories. The texts are samples: replace them with yours.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"className":"gunnr-author","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group gunnr-author"><!-- wp:paragraph {"className":"gunnr-initials"} -->
<p class="gunnr-initials"><span aria-hidden="true"><?php echo esc_html_x( 'NW', 'initials of: Name of the writer', 'gunnr' ); ?></span></p>
<!-- /wp:paragraph -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":3,"fontSize":"xl"} -->
<h3 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'Name of the writer', 'gunnr' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Covers the city, the money behind it and the people who sweep up after. Has lived on the same street since 2009.', 'gunnr' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-small"} -->
<p class="is-style-small"><a href="#"><?php esc_html_e( 'All stories by this writer', 'gunnr' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
