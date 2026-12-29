# Set up the shop

Sell issues, shirts or tickets on the same site as your stories.

This page is for site owners. After it, your site has a shop in the style of your magazine, with a cart in the header.

The shop needs [WooCommerce](https://wordpress.org/plugins/woocommerce/), a free plugin. Use version 11.4 or later. Gunnr has nothing for older versions, and is tested with 11.4.1. Without it, none of this loads, and your magazine is the same as before.

Buying needs JavaScript in the browser, because the cart and the checkout of WooCommerce do. The lists and the pages of products can be read without it.

## Steps

1. Go to **Plugins**, **Add Plugin**, search for WooCommerce, choose **Install Now**, then **Activate**.
2. Follow or skip WooCommerce’s own setup, and add your products.
3. Open your site. The header now has an account link and the cart.
4. Add the shop to your menu, as in [Edit the menu](../headers-and-footers.md#edit-the-menu). Without a menu, the header lists your pages, and the shop is one of them.

The theme has no settings for the shop. The cart, the checkout and the account stay out of a list of your pages, because the header leads to them. With a header that has no cart or no account link, they are in the list. In the editor you still see them there.

WooCommerce hides a new shop from visitors until you say so. See [Open the shop](open-the-shop.md).

## Pictures

Cards are upright, 4 wide by 5 high, and the first two on a page lie flat, 3 by 2. Keep what matters in the middle. A picture 1500 pixels wide or more stays sharp on a product page.

A picture much taller than wide, such as a cover, shows whole where its frame is flat or square, with a plain color beside it.

A product without a picture shows its name on a block of color. The name stops at its first comma, colon or dash, so “Forty cones, stacked” becomes “Forty cones” there.

### If your shop already had products

Gunnr uses larger thumbnails than most themes: 760 pixels wide in lists, and 1500 on the page of a product. When you activate Gunnr, WooCommerce makes yours again by itself, in the background. In a large shop that takes a while and slows the site down, so activate the theme at a quiet hour. Pictures can look soft until it is done.

In two cases WooCommerce does not start by itself:

- **In a multisite network.** On the site of the shop, go to **WooCommerce**, **Status**, and open **Tools**. At **Regenerate shop thumbnails**, click **Regenerate**. You can leave the page.
- **When Jetpack serves your pictures.** Jetpack makes each size when it is needed, so there is nothing to do, and the tool is not in the list.

## Prices

Round prices show without decimals: $48, not $48.00. The cart and the checkout always show both.

## Next

- [Shop home pages](shop-home-pages.md)
- [Lists of products](lists-of-products.md)
- [Product pages](product-pages.md)
