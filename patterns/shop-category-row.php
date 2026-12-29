<?php
/**
 * Title: Category Blocks
 * Slug: gunnr/shop-category-row
 * Categories: gunnr-shop
 * Keywords: categories, departments, colors, shop, product
 * Viewport width: 1280
 * Description: Your four largest categories as blocks of color, each with its name and how many products it has.
 *
 * @package Gunnr
 * @since Gunnr 1.0.0
 */

?>
<!-- wp:group {"align":"full","className":"gunnr-shop-part gunnr-has-stands","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull gunnr-shop-part gunnr-has-stands" style="margin-top:0;margin-bottom:0"><!-- wp:terms-query {"termQuery":{"perPage":4,"taxonomy":"product_cat","order":"desc","orderBy":"count","include":[],"hideEmpty":true,"showNested":false,"inherit":false},"align":"full","className":"gunnr-stands gunnr-wall"} -->
<div class="wp-block-terms-query alignfull gunnr-stands gunnr-wall"><!-- wp:term-template -->
<!-- wp:term-name {"level":2,"isLink":true} /-->

<!-- wp:term-count {"bracketType":"none"} /-->
<!-- /wp:term-template --></div>
<!-- /wp:terms-query --></div>
<!-- /wp:group -->
