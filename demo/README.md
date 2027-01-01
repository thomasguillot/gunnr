# Demo sites

Three made-up magazines show Gunnr at work on three subjects. Every person, place, club, band and restaurant in them is made up. `demo/` is listed in `.distignore` and is not part of a release.

All three sites are called Gunnr. Each has its own subject and style.

| Folder | About | Style | Stories |
| --- | --- | --- | --- |
| `home` | Soccer in Port Ellery, whose team is the reigning champion | Home | 32 |
| `away` | Food, shops and walks in the city of Marrowby | Away | 22 |
| `third` | Records, films and clubs in the city of Garrowmouth | Third | 23 |

## Open one in your browser

Each magazine has a blueprint for [WordPress Playground](https://playground.wordpress.net/): `demo/<folder>/blueprint.json`. The one at the top of the repository, `blueprint.json`, opens Home. The theme's screenshot is taken from it.

- [Home](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/gunnr/main/demo/home/blueprint.json)
- [Away](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/gunnr/main/demo/away/blueprint.json)
- [Third](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/gunnr/main/demo/third/blueprint.json)

[Home with its shop and live matches](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/gunnr/main/demo/home/blueprint-shop.json) is the whole soccer magazine, with WooCommerce and the Gaffr plugin. The demo of Gaffr opens the same magazine on its live match, without the shop, so that it starts sooner.

| Blueprint | Opens | Theme | Shop | Gaffr |
| --- | --- | --- | --- | --- |
| `../blueprint.json`, `home/blueprint.json` | Home | `main` on GitHub | No | No |
| `home/blueprint-shop.json` | Home | `main` on GitHub | Yes | Its latest release |
| `away/blueprint.json`, `third/blueprint.json` | Away, Third | `main` on GitHub | No | No |
| `blueprint-local.json` | Home | Your checkout | No | No |
| `blueprint-shop-local.json` | Home | Your checkout | Yes | Its latest release |

## Seed a site

Use a WordPress site with no content of its own, with this theme available as `wp-content/themes/gunnr`. The commands are for WordPress in a container: replace `<container>` with its name. Without a container, run what is between the quotes in the folder of the site.

```sh
docker exec <container> sh -c "cd /var/www/html && wp plugin deactivate --all --allow-root && wp plugin install simple-local-avatars --allow-root && wp theme activate gunnr --allow-root"
docker exec <container> sh -c "cd /var/www/html && wp eval-file wp-content/themes/gunnr/demo/seed.php away --allow-root"
```

The last word is the folder of the magazine. Without one, the seed takes `home`.

To seed again, run only the second line. It restores the demo content and creates no duplicates.

To change to another magazine, seed that one. It replaces the one that is there: posts and pages go to the trash, and come back when it is seeded again. Writers, comments and pictures are deleted, and so are sections and tags that nothing else uses.

### What it changes, and what it leaves alone

The seed puts a mark, the meta key `_gunnr_demo_key`, on every post, page, picture, menu, match, live blog entry, comment, writer, section and tag that it creates. It overwrites, moves to the trash and deletes only what carries the mark, so make lasting changes in the files here. The footer is an exception, see below. It removes the revisions of its own pages and stories. What you made stays as it is, with these names too:

- **Accounts.** The writers get logins such as `gunnr-demo-walt`, with a number after it when that login or its address is taken. An administrator is never deleted, not even a writer whom you made one. A story of yours that belongs to a deleted writer goes to the first writer of the new magazine.
- **Sections.** When you already have a category with the slug, the stories go in yours, with your name and description. It stays when the magazine goes.
- **Tags.** One of yours with the same name is used, and stays.
- **Pages and stories.** When an address is taken, the one of the demo gets a number, such as `/about-2/`, and the links in the demo go there.
- **Menus.** Yours stay published. The header shows the one of the demo, because it is the newest.
- **The footer.** Once you have edited the footer or its menu in the Site Editor, both stay as they are, also when you seed another magazine, and the seed says so. For the one of the demo, delete the menu called Footer, choose **Reset** for the footer, and seed again.
- **Sticky stories.** Yours stay sticky, so one of them can lead the front page.
- **Matches and live blog entries.** Yours stay in the league and in the live blogs of the demo, and count in the table and the score. When one of your matches leaves no room for one of the demo, the seed says so and goes without its own. When you seed another magazine, they are out of sight with the league and its stories, and come back with them. WordPress empties its trash after 30 days, and then they are gone too.
- **The coupon.** When you already have a `TALLOW10`, it stays as it is and the demo has none. The seed says so.
- **Products.** When one of yours has the SKU of a product of the demo, that one goes without a SKU. The seed says so.

A section or tag of the demo stays as long as a story or draft of yours uses it.

These belong to the whole site, so the seed does change them:

- the title and tagline, time zone, date and time format, stories per page, comments, permalinks, home page and posts page, and the style of Gunnr. What they were before the first seed is in the option `gunnr_demo_before`: `wp option get gunnr_demo_before`;
- “Hello world!” and “Sample Page”, which become drafts if nobody has edited them;
- the plugin Simple Local Avatars, which it activates, and the file `gunnr-static-export-switch.php` in `wp-content/mu-plugins/`.

An earlier version of the seed put no mark on writers, sections and tags. On a site that had it, those count as yours: delete the old writers by hand.

Every magazine has the pages Home (front page), Latest (posts page), About, Contact and Newsletter, and one navigation menu. The soccer magazine also has these pages:

- “League Table”
- “Fixtures”
- “Subscribe”
- “Why Subscribe”
- “Advertise”
- “Eight Grounds, One Night”
- “Open Day at Lantern Yard”

The last five, and its About, Contact and Newsletter, are made from the full page patterns. The menu in the header holds the sections, and has no room for one more on a small laptop. The footer has a menu of its own, `footer` in `data.php`: About, Subscribe, Advertise, Contact and Newsletter, and with Gaffr also Fixtures and League Table. Contact links to the two events, and Subscribe to Why Subscribe. The footers of the two other magazines list all pages, as the theme does.

The writers' portraits need [Simple Local Avatars](https://wordpress.org/plugins/simple-local-avatars/). Without it, the seed warns and carries on without portraits.

## Add the league and its live matches

This is for the soccer magazine only, which is complete without it.

This needs the [Gaffr](https://github.com/thomasguillot/gaffr) plugin, active, and goes on top of the site: seed `home` first.

```sh
docker exec <container> sh -c "cd /var/www/html && wp plugin activate gaffr --allow-root"
docker exec <container> sh -c "cd /var/www/html && wp eval-file wp-content/themes/gunnr/demo/seed-gaffr.php --allow-root"
```

It adds a competition, the Seaboard League, with its eight teams, their crests and the table before matchday 18. The four matches of that round make the table and the live scores, so neither is typed:

| Match | Shows |
| --- | --- |
| *Live: Lakemont Athletic v Port Ellery* | A live blog of 21 entries that is on, with the scoreboard, timeline, lineups, table and live scores that follow it |
| *Saltmarsh 1–1 Quarry Town, as it happened* | A live blog of 13 entries that has ended, in a page with tabs |
| Fort Adeline v Bell River | A match that is on, with a typed score and no live blog |
| Three Pines v Ashgrove | A postponed match, with a note |

These pages and stories change to Gaffr's blocks, and have a text of their own in `home/gaffr/`:

| Page or story | Shows |
| --- | --- |
| Home | A short table and the live scores, in place of the typed table and fixtures |
| League Table | The table as it stands, and three form guides |
| Fixtures | The live scores, the results of matchday 17 and the next four matches of the champions |
| The report on the Fort Adeline match | A scoreboard, a timeline and stats that are typed, as in any report |
| The interview with Cal Osterman | A player card |

The two live blogs make Match Reports the largest section, so the live match leads the first row of the front page.

Every time counts back from the moment of the seed: Lakemont Athletic v Port Ellery kicked off 82 minutes ago. So a demo that somebody opens in Playground is always in the 67th minute, whatever the day. Pages with Gaffr's blocks name matchdays instead of dates for the same reason. On a site that stays, the live matches say Latest after three hours, and Gaffr leaves the round after two days. Running the seed again starts the matches of the demo over and creates no duplicates. Without the plugin it does nothing.

Once it has run, `seed.php` keeps Gaffr's versions, and the shop keeps its products, so the three seeds can be run again in any order after the first one. Seeding another magazine takes the league and its matches away, also while the plugin is not active. To go back to the soccer magazine without Gaffr, deactivate the plugin and run `seed.php`: it restores the core blocks and sets both matches to draft.

## Add the shop

This is for the soccer magazine only, which is complete without it.

This needs [WooCommerce](https://wordpress.org/plugins/woocommerce/) and goes on top of the site: seed `home` first.

```sh
docker exec <container> sh -c "cd /var/www/html && wp plugin install woocommerce --activate --allow-root"
docker exec <container> sh -c "cd /var/www/html && wp eval-file wp-content/themes/gunnr/demo/seed-shop.php --allow-root"
```

It adds 50 products in 12 categories, eight reviews, shipping rates, three ways to pay that need no account (bank transfer, check and cash), the coupon `TALLOW10`, and the pages Shipping and returns and Terms of the shop. Visitors can buy at once.

The page Shop is made from the pattern Shop Home Page, Front Page, and joins the menu and the footer. The page of WooCommerce with all products is called Everything, at `/everything/`. No menu lists the pages from the other patterns:

| Page | Pattern |
| --- | --- |
| `/the-table/` | Shop Home Page, Table |
| `/departments/` | Shop Home Page, Stands |
| `/five-things/` | Shop Home Page, Five Things |
| `/newsstand/` | Shop Home Page, Newsstand, with the contents of issue 48 and the prices of Subscribe |
| `/shop-sections/` | The six for stories and pages, below each other |

The front page also gets the annual across the page, the story about eight grounds by bus the flask, and the one about the drummers three products at its end. Without WooCommerce, or before the shop is seeded, none of them shows.

Free shipping from $80 hides the other ways to ship, a setting of WooCommerce. All of this has the mark of the demo like everything else, so running it again restores them and creates no duplicates. Orders and customers are left alone.

It changes settings of WooCommerce: the address and currency of the shop, shipping, taxes, reviews, accounts and the payment methods.

Once it has run, `seed.php` keeps the shop, so the two can be run again in either order. Seeding another magazine moves the products to the trash, also while WooCommerce is not active. Of the two commands under [Seed a site](#seed-a-site), the first one deactivates WooCommerce: run only the second to seed again.

These products show what a template does with:

| Product | Shows |
| --- | --- |
| The 1987 shirt, made again | A sale with an end, two attributes, sizes without stock, a gallery, upsells and three reviews |
| Issue 48: First against second | Product, to Read, with its number, three ways to buy it, contents and an extract |
| Eight grounds by bus | No picture and a long name |
| A seat in Section 14 for one Saturday in March | No picture, a very long name and no stock |
| Plain scarf, for a quiet afternoon | Two colors with a picture each, and none of its own |
| A year of Gunnr | A subscription as a simple product, once and without renewal, and Product, to Read, without a number |

## What every front page needs

The front page fills itself from what is there. To keep all of its rows full, a magazine has:

- one sticky story with the newest date, for the lead;
- four more sticky stories for the editor's picks, none of which shows in a row above: not among the newest of the three largest sections, nor in Opinion, nor the newest long read;
- six stories in the largest section, or five when the lead is not one of them, four in the next and three in the third, not counting the lead;
- four opinion columns by four writers, and at least one story in Long Reads with the Long Read template.

## Facts to keep straight

All three are in US English, calm and a little dry. The stories are dated from November 6 to December 23, 2026, and the two live blogs of Gaffr on the day of the seed.

### Home: soccer

Soccer and field, with match, club and league where the game uses them. Only the tagline and the About page also say football, so that a search for either word finds the site. Five writers: Marisol Quint, Theo Varley, Elliott Moriya, Wes Calloway and Nadir Sabet.

- Last season: 28 matches, Port Ellery 63 points, Fort Adeline 61, Lakemont Athletic 55. The title was won on the last day, May 17, 2026, 2–1 at home to Bell River, by Cal Osterman in the 84th minute. It was the first since 1987.
- This season, after matchday 17 of 28: Port Ellery 37 points (11 won, 4 drawn, 2 lost, goals 36:18), Lakemont Athletic 34, Fort Adeline 32.
- The two defeats: 1–0 at Lakemont in September and at Fort Adeline in early November.
- The last five: 1–1 at Three Pines, 4–0 against Ashgrove, 0–0 at Saltmarsh, 1–0 at Bell River, 3–2 against Fort Adeline.
- Next: Lakemont Athletic away on December 27, matchday 18. The live match is that one.
- Matchday 18 is all on Sunday, December 27: Saltmarsh v Quarry Town at 12:30 PM, and at 3:00 PM Lakemont Athletic v Port Ellery, Fort Adeline v Bell River and Three Pines v Ashgrove.
- The other matches of the round, as Gaffr shows them: Saltmarsh 1–1 Quarry Town (Fennarrow 24', Sorvick 51'), Fort Adeline 1–0 Bell River and still on, Three Pines v Ashgrove postponed for a flooded field. The table as it stands is then Port Ellery 40, Fort Adeline 35, Lakemont Athletic 34, Bell River 26, Quarry Town 24, Three Pines 18, Saltmarsh 14 and Ashgrove 5.
- The zones of the table: first are the champions, second and third play in the Coast Cup, seventh and eighth go down.
- Cal Osterman wears number 2. He is a right back, has played 212 league matches since 2016 and has won one title.
- The live match, at 67': Lakemont Athletic 1–2 Port Ellery. Molina-Tate 23' (own goal), Kerrowby 41', Brandvold 58'. Yellow cards for Osei-Hart 19' and Ahldane 62', a red one for Kerrowby 66', after a review on the screen at 65'. Solbrisk for Fenwold 60', Hartmoss for Morvy 64'. The captains are Kerrowby and Osterman.
- The writers came in 2014 (Marisol Quint), 2016 (Elliott Moriya), 2017 (Theo Varley), 2019 (Wes Calloway) and 2021 (Nadir Sabet). The first printed issue is from 2015, and there are 48. The Annual comes out in July.
- A subscription costs $5 a month, $60 a year with the printed magazine, and $90 with the Annual.
- Eight Grounds, One Night: Friday, January 8, 2027, at 7:00 PM, in the Old Customs House, 3 Pier Street. The open day at Lantern Yard: Saturday, January 23, 2027, at 10 AM.
- Emmerich Pollard's barber shop is at 6 Tallow Street. The magazine is at number 14, above the locksmith.

### Away: food and the city

- Four writers: Rosalind Obeng (editor, restaurants), Walt Pembry (walks, trades, buses), Minh Averill (recipes, lists) and Yusra Haddin (small shops, bakeries).
- Marrowby lies on both sides of the Sill: the High Side and the Low Side. The ferry *Patience* and a bridge connect them. The night boat stopped in October 2009 and came back on December 18, 2026.
- The market hall is on Orchard Square. Its roof fell in January 2025 and was finished in December 2026. It has 63 stalls.
- Thimble Street has 31 places to eat. The long table is on the third Sunday of June, since 1997.
- The magazine is at 40 Fennel Street, above the umbrella hospital, and started in 2017. It visits a place three times before it writes about it.
- There is one heron, or there are two.

### Third: music and film

- Four writers: Leif Baptiste (editor, records), Tamsin Vour (clubs, workshops), Ruth Nakashiro (film, choirs) and Joaquin Verdell (interviews, brass bands).
- The Lint Trap is the club under a laundromat on Halyard Street, since 1996. It holds 140 people. Odette Farrow-Lim owns both, and Gus Tremmel does the sound.
- The musicians: Hollis Underpass ("Elevator Season"), Ottoline Marsh ("Quiet Carriage"), Brass Kettle Nine ("Every Lit Window") and The Damp Cassettes, who are Jo Pellam, Priti Vance and Teddy Osk-Marlow, with a pink van called Janet.
- The picture house on Alcazar Street has 88 seats and shows "Low Water".
- Scores go from one to five. Five is rare.
- The magazine is at 22 Halyard Street, over a shop that repairs accordions, and started in 2012.

## Files

| Path | What it holds |
| --- | --- |
| `seed.php` | Creates and updates the site for one magazine |
| `seed-shop.php` | Adds the shop to the soccer magazine. Runs after `seed.php` |
| `seed-gaffr.php` | Adds the league, its matches and Gaffr's blocks to the soccer magazine. Runs after `seed.php` |
| `helpers.php` | What the seeds share |
| `blueprint-local.json`, `blueprint-shop-local.json` | Open Home from your checkout, alone, and with the shop and the live matches |
| `drawing/` | The drawing helpers and the stylesheet that the drawn stories share |
| `render-media.sh` | Renders the drawn stories of a magazine |
| `static-export-switch.php` | A must-use plugin that shows the site in another style on request |
| `export-static.py` | Saves the site as plain files |

And in the folder of each magazine:

| Path | What it holds |
| --- | --- |
| `blueprint.json` | Opens the magazine in WordPress Playground |
| `data.php` | Name, style, titles, authors, dates, sections, tags, excerpts, comments and menus |
| `pages/`, `posts/` | Block markup, one file per page or story, named by slug |
| `media/` | The pictures, and the writers' portraits in `avatars/` |
| `media-src/` | Only in `away` and `third`: one HTML source per picture, and the magazine's palette |
| `blueprint-shop.json` | Only in `home`: opens the magazine with its shop and live matches |
| `shop/` | Only in `home`: the shop. `data.php` holds the products, categories, attributes, reviews and the coupon, and the folders the longer texts |
| `gaffr/` | Only in `home`: the league, its matches and their entries, in `data.php`, the crests, and the markup that replaces a story or page when Gaffr is in use |

In the block markup, `{{url:slug}}` is replaced by the address of a page or story, and `{{image_url:name}}`, `{{image_id:name}}` and `{{image_alt:name}}` by the matching picture from `media/`. `{{author_id:name}}` and `{{author_url:name}}` are the account of a writer and the address of their stories, with the name that `data.php` uses. In `gaffr/`, `{{league}}` is the competition, `{{crest:slug}}` the address of a crest and `{{kickoff}}` the kickoff of the match. Stories and pages hold copies of the theme's pattern markup; a change to a pattern does not reach them.

A folder with a `data.php` is a magazine: to add a fourth, copy one and change what is in it.

## Pictures

### Stories

The pictures of stories are WebP at 1800 x 1200. Lists crop them from 21:9 to 4:5, a phone shows those of long reads upright, and the headline of the lead story covers the lower left. Keep the subject in the middle. They show people, places and things that belong to nobody real. The alternative texts are in `data.php`.

The 32 stories and the live match of the soccer magazine have photo-style pictures, each with one object from its story. The match at Saltmarsh has no picture of its own. It rains there, and the writer came by bus, so it shares the wet bench of “Every ground in the league, by bus”, which is in another section and not on the first page of Latest. They are finished files, without a source in this repository. The seed makes their smaller files itself, and leaves out the sizes that are almost as large as the picture, because that is most of the wait in Playground. To change one, put a file with the same name and size in `home/media/`, change its alternative text, and run the seed, which replaces a picture in the media library when its file has changed. What a picture shows has to fit the facts of its story: the tickets say $18, the clock three o'clock.

The pictures of the two other magazines are drawn in SVG by a few lines of script. `drawing/parts.js` holds what they share: people in a few poses, faces, hair and clothes, a ball, crowds, a cup, lamp towers, water and dot screens. The names of the colors are the same everywhere, and `media-src/palette.css` says what they are in each magazine. Keep to those colors. The drawings hold no lettering, so they do not depend on the theme's fonts.

Keep the subject in the middle: in a drawing of 900 by 600, between 210 and 690 across and 75 and 525 down.

```sh
demo/render-media.sh away
demo/render-media.sh third cassette deluxe
```

The first line renders every drawing of a magazine, the second only the ones named. Rendering needs Google Chrome or Chromium; set `CHROME` if the script does not find it. Then run the seed.

Three pictures are also in the theme, smaller and in the palette of the soccer magazine, as `assets/images/harbor.jpg` (from `night-ferry`), `market.jpg` (from `market-roof`) and `street.jpg`. The Photo Essay pattern uses them. The sources of the first two are in `away`, and the third is a finished file.

### Portraits and the shop

These are finished files too, without a source in this repository. To change one, put a file with the same name and size in its place and run the seed.

- **The soccer writers**, in `home/media/avatars/` at 1024 x 1024, are small painted figures. The writers of the two other magazines have line drawings with thick ink, flat color and printed dots, in the same size.
- **The shop**, in `home/media/shop/`, has photo-style pictures of its products, each alone on plain yellow, blue or light blue paper. They are 1600 x 1600, with the whole product in the middle 80 percent of the width, because lists crop them to 4:5, and in the middle 64 percent of the height, because product pages crop them to 3:2.
- **The covers**, `issue-42` to `issue-48`, are 1500 x 2000. Each has the picture of its story, and its season and number. Why Subscribe shows the last three, also without the shop.
- **The prints**, `print-*`, are photo-style pictures of drawings on paper.

Products show their pictures in full color in every style. The alternative text of a portrait is the name of the writer, and those of the products are in `home/shop/data.php`. What a text says about a color or a material has to fit the picture.

## Look at a style without saving it

The seed puts `static-export-switch.php` in `wp-content/mu-plugins/`. A request with the cookie `wp_static_export=away` gets the site in that style; `home`, `third` and `goalkeeper` work the same. Add `.nolive`, or send it alone, to leave out the live matches. It saves nothing, and visitors see the site as before. Anyone who sends the cookie gets the same view, so keep it to demo sites.

## Static copy

[`export-static.py`](export-static.py) saves the running demo, as a signed-out visitor sees it, as plain files for a static host. It needs Python 3 only.

```sh
demo/export-static.py https://example.test https://gunnr.example.com --style goalkeeper --search goal
```

The search word fits the soccer magazine: choose one that is in the magazine you export. The first address is the demo site, the second the address the copy will be served from. The files go to `demo/.export/`, which Git ignores. `--style` picks a style; without it the copy shows the one the site has saved. The live matches are left out, because their pages ask the server for news. The front page, League Table and Fixtures go back to their typed versions for the same reason, and the report and the interview keep Gaffr's blocks, which need no server. The typed front page has no products, so with the shop the copy leaves out the annual across that page. The script stops with an error if a live blog is still in the copy. Every search opens one sample results page. The comment form is shown with its button disabled, and every page asks search engines not to index it. The script only writes files; publishing them is a separate step.

## Try it locally in Playground

```sh
npx @wp-playground/cli@latest server --blueprint=demo/blueprint-local.json --mount=.:/wordpress/wp-content/themes/gunnr
```

[`blueprint-local.json`](blueprint-local.json) does what `../blueprint.json` does with your checkout in place of GitHub. [`blueprint-shop-local.json`](blueprint-shop-local.json) adds the shop and the live matches, like `home/blueprint-shop.json`. It takes Gaffr from its latest release. To try your own checkout of Gaffr, build it, add `--mount=<folder>:/wordpress/wp-content/plugins/gaffr` and replace the step that installs Gaffr with `{ "step": "activatePlugin", "pluginPath": "gaffr/gaffr.php" }` in a copy of the blueprint. For another magazine, change the last word of its `wp-cli` step. A change to the steps in one blueprint needs the same change in the others.
