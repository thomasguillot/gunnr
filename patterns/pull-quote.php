<?php
/**
 * Title: Pull Quote
 * Slug: gunnr/pull-quote
 * Categories: gunnr, testimonials, text
 * Keywords: quote, pull quote, citation, interview
 * Viewport width: 1280
 * Description: A loud quote between two rules, with its speaker. Replace the text in brackets.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:quote {"align":"wide","className":"is-style-loud"} -->
<blockquote class="wp-block-quote alignwide is-style-loud"><!-- wp:paragraph -->
<p><?php esc_html_e( '[What somebody said, in a sentence that can stand alone.]', 'gunnr' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( '[Name], [when they said it]', 'gunnr' ); ?></cite></blockquote>
<!-- /wp:quote -->
