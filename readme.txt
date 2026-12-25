=== Gunnr ===
Contributors: thomasguillot
Requires at least: 7.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A magazine and blog theme with a soccer soul: headlines in hoops, shirt numbers, and six kits to play in.

== Description ==

Gunnr is a block theme for magazines and blogs. The lead headline runs across its picture in hoops, the top five stories wear shirt numbers, and every section heading hangs from a line with a corner arc. The metaphor is soccer; the layouts suit any subject.

The front page fills itself from your stories and categories. Make a story sticky to lead with it.

Under Appearance, Editor, Styles:

* Six kits, each by day and by night: Home, Away, Third, Banana, Grass and Terrace. A kit sets colors, texture, type, corners and the shape of labels.
* Palettes: the colors of each kit on their own, to mix with another kit.
* Type: Program, Shirt Numbers, Broadsheet and Plain Speaking.

Pick the kit first, then a palette or a type option.

Every kit but Home prints the pictures in story lists in its own tones, with the duotone filter of WordPress. Articles show pictures in full color.

Templates: front page, blog home, section fronts, author, search, not found, article, Long Read with a full-width opener, page, and Page, No Title.

Patterns: two lead stories, three section rows, a long read band, opinion columns, the latest stories with editor's picks, a top five, a grid and a compact list, related stories, a section heading, a newsletter band, a pull quote, a photo essay and an author card. For match day, or any contest: a scoreline, a league table, fixtures and results, a line-up, a timeline, a stats comparison, a form guide and people with numbers. There are two headers and two footers.

Section styles for the Group block: Kit Color, Pitch, Ink and Paper.

The newsletter patterns hold buttons, not a form. Put the block of your newsletter plugin in their place.

== Frequently Asked Questions ==

= How do I choose the lead story? =

Make it sticky. The newest sticky story leads the front page, and the other sticky stories become the editor's picks.

= Which sections show on the front page? =

Your most used categories, in turn. The opinion row shows a category with the slug opinion, columns, comment, op-ed or editorials, and the long read band one called long-reads, features, essays, stories or interviews. To choose for yourself, edit the front page template and set the category of each Query Loop block.

= My pictures are not in full color. Why? =

The kit prints them in its own tones. To turn that off for a list, open the template in the Site Editor, select its Featured Image block and clear Filters, Duotone. The Home kit does not do this.

= I set a static front page. Where does its content go? =

After the first section row.

= I picked a kit and nothing changed. Why? =

The kits use modern CSS color functions. WordPress removes those when the person saving is not allowed to post unfiltered HTML, which is the case for site administrators on a multisite network. A network administrator can apply the kit.

= Does it have a live blog? =

The theme does not. It dresses the blocks of the Gaffr plugin in your kit when that plugin is active.

= Which browsers does it need? =

Colors use the CSS light-dark() function, which Chrome and Edge 123, Firefox 120 and Safari 17.5 and later support.

== Changelog ==

= 1.0.0 =
* First version.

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

Sofia Sans Extra Condensed and Sofia Sans Semi Condensed fonts
Copyright 2019 The Sofia Sans Project Authors (https://github.com/lettersoup/Sofia-Sans)
License: SIL Open Font License, Version 1.1 (see assets/fonts/sofia-sans-extra-condensed/OFL.txt and assets/fonts/sofia-sans-semi-condensed/OFL.txt)
Source: https://www.npmjs.com/package/@fontsource-variable/sofia-sans-extra-condensed and https://www.npmjs.com/package/@fontsource-variable/sofia-sans-semi-condensed (version 6.0.0)

Faustina font
Copyright 2016 The Faustina Project Authors (https://github.com/Omnibus-Type/Faustina)
License: SIL Open Font License, Version 1.1 (see assets/fonts/faustina/OFL.txt)
Source: https://www.npmjs.com/package/@fontsource-variable/faustina (version 6.0.0)

Big Shoulders font
Copyright 2019 The Big Shoulders Project Authors (https://github.com/xotypeco/big_shoulders)
License: SIL Open Font License, Version 1.1 (see assets/fonts/big-shoulders/OFL.txt)
Source: https://www.npmjs.com/package/@fontsource-variable/big-shoulders (version 6.0.0)

The file structure follows Ipsum, the WordPress 7.2 default theme
Copyright 2026 WordPress.org and contributors
License: GNU General Public License v2 or later
Source: https://wordpress.org/themes/ipsum/

The pictures in assets/images/ and in screenshot.png were drawn for this theme and are distributed under the same license. The clubs, players and writers named in the patterns and in the screenshot are made up. The writer's photo in screenshot.png is from Pexels, by Daniel & Hannah Snipes, used under the Pexels License:
https://www.pexels.com/photo/professional-headshot-of-smiling-woman-in-black-top-30004320/
