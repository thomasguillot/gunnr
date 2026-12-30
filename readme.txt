=== Gunnr ===
Contributors: thomasguillot
Requires at least: 7.2
Tested up to: 7.2
Requires PHP: 8.3
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A magazine and blog theme with strong headlines, confident color and four styles.

== Description ==

Gunnr is a block theme for magazines and blogs. The lead headline sits on a block of color across its picture, the five newest stories carry large numerals, and every section opens under a rule. It suits any subject: city news, food, music, travel or sport.

The front page fills itself from your stories and categories. Make a story sticky to lead with it.

Under Appearance, Editor, Styles:

* Four styles: Home, Away, Third and Goalkeeper. A style sets the colors.
* Palettes: the colors of each style on their own, to mix with another style.
* Typesets: the lettering on its own. Matchday (Mona Sans), which is the Default, for sport and news. Stadium (Archivo) for short, loud headlines. Fanzine (Bricolage Grotesque) for music and culture. Numbers (Saira) for results and long headlines. Tabloid (Roboto Serif and Figtree) for a newspaper look. Encore (Instrument Serif and Figtree) for arts, food and long reads. All read in Faustina.

Pick the style first, then a palette or a typeset.

Pictures are in full color in every style. Each style also has a duotone filter, Print, for an editor to use.

Templates: front page, blog home, section fronts, author, search, not found, article, Long Read with a full-width opener, page, and Page, No Title.

Patterns: two lead stories, three section rows, a long read band, opinion columns, more stories with editor's picks, a latest five, a grid and a compact list, related stories, a section heading, a newsletter band, a pull quote, a photo essay and an author card. Full pages: about, two to subscribe, two for an event, contact, advertise and newsletter. For use inside a story: a fact box, a review, key figures, questions and answers, a timeline and listings. With WooCommerce: five home pages for a shop, one product across the page, a product in a story, three products at its end, category blocks, a sale, and shipping and returns. There are two headers and two footers.

Section styles for the Group block: Color, Deep, Ink and Paper.

Shop: with the WooCommerce plugin, there are templates for lists of products, product search, a product, a product to read, the cart, the checkout, the confirmation, the account and a shop that opens soon. WooCommerce is optional. The shop is for WooCommerce 11.4 or later.

The newsletter patterns hold buttons, not a form. Put the block of your newsletter plugin in their place. The buttons on the pages to subscribe and for events are links: point them at a page or a product.

== Documentation ==

How to set up the theme and change it, step by step and with pictures: https://gunnr.space.fast

For AI assistants, a list of all the documentation pages: https://gunnr.space.fast/llms.txt

== Frequently Asked Questions ==

= How do I choose the lead story? =

Make it sticky. The sticky story with the newest date leads the front page, and the other sticky stories become the editor's picks. Without other sticky stories, there are no picks.

= Where are my sections in the header? =

Go to Appearance, Editor, Navigation and add your categories. Until you do, the header lists your pages.

= Which sections show on the front page? =

Your most used categories, in turn, and in alphabetical order when two are used as often. The opinion row shows a category with the slug opinion, columns, comment, op-ed or editorials, and the long read band one called long-reads, features, essays, stories or interviews. Uncategorized, where WordPress puts stories without a category, is left out, also in the footer and on the stories in lists. Rename it, or choose another default category, and it shows like the others. The rows count every story you ever published. A new section shows once it is among your three most used, and one story can change which sections show. To fix the rows, edit the front page template and set the category of each Query Loop block.

The sign-up box shows when the site has a published page with the slug newsletter. With WooCommerce's Shop page as the home page, the product catalog shows in place of the magazine front page.

= I set a static front page. Where does its content go? =

After the first section row.

= I picked a style and nothing changed. Why? =

The styles use modern CSS color functions. WordPress removes those when the person saving is not allowed to post unfiltered HTML, which is the case for site administrators on a multisite network. A network administrator can apply the style.

= Can I sell things with it? =

Yes, with the WooCommerce plugin, version 11.4 or later. Lists of products, products, cart, checkout and account then take the look of your style, and the cart is in the header. A product to read, such as an issue or a book, can take the template Product, to Read. The patterns under Gunnr Shop make a home page for the shop, and put products into stories. Without WooCommerce, none of this loads.

= Which browsers does it need? =

Colors use the CSS light-dark() function, which Chrome and Edge 123, Firefox 120 and Safari 17.5 and later support.

== Changelog ==

= 1.0.0 =
* First version.
* A front page that fills itself: the lead story, the five newest, rows for your sections, a long read, opinion, more stories and editor's picks.
* Four styles: Home, Away, Third and Goalkeeper, with palettes to mix.
* Six typesets: Matchday, Stadium, Fanzine, Numbers, Tabloid and Encore.
* Section styles for the Group block: Color, Deep, Ink and Paper.
* Seventeen magazine patterns and six for use inside a story, two headers and two footers.
* Eight full pages in one pattern each: About, Contact, Advertise, Newsletter, two for Subscribe and two for an event.
* Templates for the front page, sections, authors, search, the not-found page, stories, Long Read, pages, and Page, No Title.
* A shop, for sites with WooCommerce: two designs for lists of products, two templates for a product, five home pages for the shop, products for stories and pages, and the cart, checkout and account in the look of the style.
* Right-to-left support, and an accessibility pass: accessibility.txt says what was tested.

== Copyright ==

Gunnr WordPress Theme, (C) 2026 Thomas Guillot.
Gunnr is distributed under the terms of the GNU GPL.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

This theme bundles the following third-party resources:

Mona Sans font
Copyright 2022 The Mona Sans Project Authors (https://github.com/github/mona-sans), with Reserved Font Name "Mona"
License: SIL Open Font License, Version 1.1 (see assets/fonts/mona-sans/OFL.txt)
Source: https://www.npmjs.com/package/@fontsource-variable/mona-sans (version 6.0.0). The files are unchanged.

Faustina font
Copyright 2016 The Faustina Project Authors (https://github.com/Omnibus-Type/Faustina)
License: SIL Open Font License, Version 1.1 (see assets/fonts/faustina/OFL.txt)
Source: https://www.npmjs.com/package/@fontsource-variable/faustina (version 6.0.0)

Archivo font
Copyright 2020 The Archivo Project Authors (https://github.com/Omnibus-Type/Archivo)
License: SIL Open Font License, Version 1.1 (see assets/fonts/archivo/OFL.txt)
Source: https://github.com/google/fonts/tree/main/ofl/archivo. The files are subsets with the width set.

Bricolage Grotesque font
Copyright 2022 The Bricolage Grotesque Project Authors (https://github.com/ateliertriay/bricolage)
License: SIL Open Font License, Version 1.1 (see assets/fonts/bricolage-grotesque/OFL.txt)
Source: https://github.com/google/fonts/tree/main/ofl/bricolagegrotesque. The files are subsets with the width and the optical size set.

Saira font
Copyright 2020 The Saira Project Authors (https://github.com/Omnibus-Type/Saira)
License: SIL Open Font License, Version 1.1 (see assets/fonts/saira/OFL.txt)
Source: https://github.com/google/fonts/tree/main/ofl/saira. The files are subsets with the width set.

Roboto Serif font
Copyright 2020 The Roboto Serif Project Authors (https://github.com/googlefonts/RobotoSerif)
License: SIL Open Font License, Version 1.1 (see assets/fonts/roboto-serif/OFL.txt)
Source: https://github.com/google/fonts/tree/main/ofl/robotoserif. The files are subsets with the width, the optical size and the grade set, and lining figures in place of the old-style ones.

Instrument Serif font
Copyright 2022 The Instrument Serif Project Authors (https://github.com/Instrument/instrument-serif)
License: SIL Open Font License, Version 1.1 (see assets/fonts/instrument-serif/OFL.txt)
Source: https://github.com/google/fonts/tree/main/ofl/instrumentserif. The files are subsets.

Figtree font
Copyright 2022 The Figtree Project Authors (https://github.com/erikdkennedy/figtree)
License: SIL Open Font License, Version 1.1 (see assets/fonts/figtree/OFL.txt)
Source: https://github.com/google/fonts/tree/main/ofl/figtree. The files are subsets with fewer weights.

Two icons: the arrow that points down, from chevron-down, and the eye beside a password, from eye
Copyright 2026 Lucide Icons and Contributors. Both are from Feather, Copyright 2013-present Cole Bemis
License: ISC License, and MIT License for the part from Feather (https://github.com/lucide-icons/lucide/blob/main/LICENSE)
Source: https://lucide.dev. The width and the shape of the lines are adapted. They are in assets/css/woocommerce.css and assets/css/woocommerce-account.css.

The file structure follows Ipsum, the WordPress 7.2 default theme
Copyright 2026 WordPress.org and contributors
License: GNU General Public License v2 or later
Source: https://wordpress.org/themes/ipsum/

The pictures in assets/images/ and in screenshot.png, and the check mark and the box in assets/css/woocommerce.css, were drawn for this theme and are distributed under the same license. The screenshot shows the Home style, with Gunnr as the site title and the stories of the soccer demo. That magazine, and the people and places named in it and in the patterns, are made up.
