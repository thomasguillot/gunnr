# Gunnr

A WordPress block theme for magazines and blogs, with strong headlines and confident color. The lead headline sits on a block of color across its picture, numbered lists carry large numerals, and each section opens under a rule. It suits any subject: city news, culture, food, travel, music or sport. With WooCommerce, it has a shop in the same look. No build step: the folder is the theme.

## Install

Copy or symlink this folder into `wp-content/themes/gunnr` and activate **Gunnr**. Needs WordPress 7.2 and PHP 8.3, or later.

The front page fills itself:

- The lead is the newest sticky story, or the newest story when none is sticky.
- **Editor's picks** are the other sticky stories. Without any, the list is left out.
- **More stories** goes on after the lead and the latest five. Without picks and newsletter box, it takes the whole width.
- Section rows take your most used categories in turn, in alphabetical order when two are used as often. They count every story ever published. The default category is left out while it still has the name that WordPress gave it, Uncategorized in the language of the site. Rename it, or choose another default, and it is a section like the others. A site without sections has no such rows.
- The opinion row looks for a category with the slug `opinion`, `columns`, `comment`, `op-ed` or `editorials`; the long read band for `long-reads`, `features`, `essays`, `stories` or `interviews`. Each takes the first it finds, and any other joins the section rows.
- A story shown with its picture, or in the opinion row, does not come again in a row further down, nor as a pick.
- Rows without stories are left out. One story takes the whole width; two or three more sit beside it with their pictures. Without any stories, the page says so.
- The settings of each Query Loop block still count: an offset, an order, stories to leave out, or a choice for sticky posts. In the lead, **Include** puts sticky stories first.
- The editor's preview shows the same lead, latest five and More stories. It loads each list on its own, so a section row there can repeat a story, and a pick can too.
- When a static page is set as the front page, that page's content appears after the first section row.
- The sign-up box shows when the site has a published page with the slug `newsletter`.
- With WooCommerce's Shop page as the home page, the product catalog shows in place of the magazine front page.

The footer lists the eight most used top-level categories. A default category that nobody has renamed is left out there, and off the stories in lists; the page of a story still names it.

Give a story the **Long Read** template for a full-width opener. Give a page the **Page, No Title** template when its content brings its own heading. A page that starts with one of the full page patterns gets it by itself.

## Styles

Everything is under Appearance, Editor, Styles.

| Style | Colors | Type | Texture | Corners and rules | Story pictures |
| --- | --- | --- | --- | --- | --- |
| Home (the default) | White, red, near-black | Bold capitals over sentence-case headlines | None | Square | In full color |
| Away | Yellow and navy | Heavy capitals, set tight | Broad diagonal stripes | Square, thick rules | Navy and blue to yellow |
| Third | Black and pink | Lighter capitals | Halftone dots | Round, pill labels | Black and plum to pale pink |
| Fourth | Navy and pale gold | Serif headlines | Column lines | Square, thin rules | Navy to ice blue |
| Goalkeeper | Green and off-white | Medium weight, sentence case | Ruled paper | Slightly round | Darker green to pale lime |

WordPress lists Home as Default.

Every style but Home prints story pictures in its own tones, so any photo sits well on a colored page. This is WordPress's own duotone, set on the Featured Image block by the style. The picture at the top of an article, and pictures in its text, keep their colors. To change one block, select it and use Filters, Duotone: the preset is called **Print**, and it follows the style in use. Choose **Unset**, the crossed-out circle, to get the picture's own colors back; **Clear** returns to the tones of the style. An Image block starts in full color and can be opted in the same way. A Featured Image block in a list covers every story in it; one story cannot be left out.

A style sets everything. To mix, pick the style first, then a palette (a style's colors alone) or a typeset (its lettering alone). Both have the name of the style they come from. A palette and a typeset leave the rest of the style alone.

Section styles for the Group block: **Color** (the main color), **Deep** (a second, darker color), **Ink** (the page's colors turned around) and **Paper**. Everything inside follows. The class `gunnr-textured` adds the style's texture to a section.

### Add a style

In `bin/build-theme-json.py`:

1. Add the colors to `STYLES`, in the order of `NAMES`: those of the page, and those of a section in the Ink style. Say whether the page is light or dark.
2. Add the strip behind the lead story to `BANDS`. It must differ from `accent`, or the site title's block in the header gets lost.
3. Add the tones of its pictures to `TONES`. Two are enough when they blend cleanly; add a middle one when they meet in gray.
4. Add its texture, corners and rules to `SHAPE`, and its headlines and reading text to `TYPE`. A new texture goes in `TEXTURES`, drawn in `currentColor` and faint enough for text.
5. Run the script, then `npm run test:contrast`. Text needs 4.5:1 on every surface, and field edges 3:1.
6. Add its title to the list in `tests/php/templates-test.php`, and its name to `STYLES` in `demo/export-static.py`.

### Change a typeface

Headlines, labels, numerals and the interface use Mona Sans at two widths, from one pair of files. Reading text and the headlines of Fourth use Faustina.

Everything that depends on a typeface is in `bin/build-theme-json.py`. The only other place that names a font is `gunnr_preload_font()` in `functions.php`.

1. Put the files in `assets/fonts/` and change the entry in `FACES`. Keep its slug: `display`, `sans` or `text`.
2. Set the weight, case, spacing and line height of headlines in `TYPE`. `displayScale` sizes every large headline at once: a wide face needs less than 1. `highlightLeading` is the height of a line in the block of color behind a headline. `headRise` is how far capitals reach above the middle of their line, as a share of their size: it puts a headline at the height of the numeral beside it.
3. Set labels, numerals, the article headline, the drop cap and the site title in `FACE_SETTINGS`. `wordmarkAdvance` is the width of an average letter of the site title, as a share of its size. `numeralRise` is `headRise` for the figures.
4. Run the script, and update the credits here and in `readme.txt`.

## Structure

| Path | What it holds |
| --- | --- |
| `bin/build-theme-json.py` | Writes `theme.json` and everything in `styles/` |
| `bin/build-patterns.py` | Writes `patterns/`, `templates/` and `parts/` |
| `bin/page_patterns.py` | The full pages, for `bin/build-patterns.py` |
| `bin/shop_patterns.py` | The shop patterns, for `bin/build-patterns.py` |
| `style.css` | What `theme.json` cannot express |
| `assets/css/gaffr.css` | Dresses the Gaffr plugin's blocks. Loaded only with the plugin |
| `assets/css/woocommerce*.css` | The shop: its lists, products and mini cart, the cart and checkout, the account, and the shop patterns. Loaded only with WooCommerce |
| `assets/css/pages.css` | What the full pages need. Loaded only with one of their sections |
| `functions.php` | See below |
| `inc/pages.php` | The group of the full pages in the inserter, their stylesheet, and the template without a title for a page that brings its own |
| `inc/woocommerce.php` | What the shop needs. Loaded only with WooCommerce |
| `inc/shop-patterns.php` | The group of the shop patterns in the inserter, their stylesheet, and the products and categories in them. Loaded only with WooCommerce |
| `inc/no-woocommerce.php` | Hides the templates, parts and patterns of the shop. Loaded only without WooCommerce |
| `templates/`, `parts/` | One line each, pointing at a pattern |
| `patterns/hidden-*.php` | The content of the templates |
| `tests/` | See Development |
| `demo/` | Three demo magazines |

`functions.php`, from top to bottom:

- Loads the stylesheets and the font, and tells the stylesheet how long the site title is.
- Registers the pattern categories.
- Picks the category of each front page row, and the stories in each list. The slugs that make a category an opinion or a long read section are in `gunnr_front_section()` and nowhere else.
- Takes a default category that nobody has renamed off the stories in lists, and out of the footer. `gunnr_unnamed_category()` tells which one that is.
- Notes the stories that a list has shown, and drops rows without stories.
- Asks for a larger file when a picture is cropped taller than wide, the opening of a long read on a phone included. Its height is in `style.css` too: change both.
- Names search landmarks, and keeps the header's search field open in Safari.
- Lets the keyboard reach tables that scroll sideways.
- Marks no page as the current one in menus while something else is shown.
- Loads the shop, or hides it.

`inc/woocommerce.php`, from top to bottom:

- Loads the stylesheets, and keeps WooCommerce from adding a second cart to the headers.
- Shows the product catalog in place of the front page when WooCommerce's shop is the home page.
- Leaves the cart, the checkout and the account out of lists of pages when the header leads to them. Below the checkout, `gunnr_checkout_page_ids()` says which pages stay.
- Puts a filter behind a button, for the block style `is-style-key`, and closes it when the focus moves on.
- Shows the name of a product without a picture on a block of color, and sets long names and long prices smaller.
- Shows the pictures of variations when the product has none of its own.
- Leaves out rows without products, and related products when there are upsells.
- Shows the categories below the one on the page, or its neighbors.
- Registers two sources for block bindings: `gunnr/issue-number` is the attribute Issue of a product, and `gunnr/average-rating` its average rating.
- Lists the prices of the choices of a product to read, strikes out choices without stock, and keeps hidden attributes out of the table of facts.
- Puts pictures in the list of an order, and shows tall ones whole there and in the cart.

Most classes that start with `gunnr-` are for the stylesheet. These are read by `functions.php` and `inc/woocommerce.php`, so renaming one loses what it does:

| Class | On | What it does |
| --- | --- | --- |
| `gunnr-filled` | A Group block | Leaves the group out, heading included, when no list in it found a story |
| `gunnr-no-stories` | A Group block with a No Results block | Leaves the group out once there is a story |
| `gunnr-sections` | A Term Template block | Leaves out a default category that nobody has renamed |
| `gunnr-page-part` | A Group block | Loads the stylesheet of the full pages. Read by `inc/pages.php` |
| `gunnr-opening` | The first block of a page, a Group block | Gives the page the template Page, No Title while the group holds a level 1 heading. Read by `inc/pages.php` |
| `gunnr-opener-picture` | A Featured Image block | Asks for a file that fits the height of the opening picture of a long read |
| `gunnr-stocked` | A Group block with a list of products | Leaves the group out, heading included, when there is no product |
| `gunnr-related` | A Group block | Leaves the group out when the product has upsells and the template has a row for them |
| `gunnr-reviews`, `gunnr-average` | A Group block | Leaves the group out when reviews are switched off, or while there are none |
| `gunnr-product-price`, `gunnr-product-price-note` | A Group block with a price | Tells the stylesheet how many characters the price has, in `--gunnr-price-length`, so that it fits, and says when a sale ends |
| `gunnr-family` | A Terms Query block | Shows the categories that belong to the one on the page |
| `gunnr-issue-number` | A Paragraph block bound to `gunnr/issue-number` | Leaves the number out when the product has no attribute Issue |
| `gunnr-upsells` | A Group block in a product template | Takes the place of the plain list of upsells of WooCommerce. A template without it keeps that list |
| `gunnr-cart-more` | A Group block with cross-sells in a cart template | Leaves out the list of cross-sells inside the Cart block |
| `gunnr-shop-part` | A Group block | Loads the stylesheet of the shop patterns. Without WooCommerce, leaves the group out |
| `gunnr-one-product` | A Group block with a Product block | Leaves the group out when the product is gone |
| `gunnr-has-stands` | A Group block with a list of categories | Leaves the group out when there is no category |
| `gunnr-over-10`, `gunnr-over-100` | A Group block | Leaves the group out until the shop has more products than that. Any number works |
| `gunnr-stands` | A Terms Query block | Shows the largest product categories, and counts the products of the ones below |
| `gunnr-says-in-stock` | A Product Stock Indicator block | Says In stock where WooCommerce says nothing |

The classes about products are read by `inc/woocommerce.php` and `inc/shop-patterns.php`.

The `gunnr` key in the `query` of a Query Loop block says which place on the page the list has. Without it, the block works as any other.

| Value | Stories |
| --- | --- |
| `lead` | Sticky stories first, then the newest, with sticky posts set to **Include**. No more than the number asked for, where WordPress adds sticky stories on top |
| `latest`, `fresh` | The newest |
| `picks` | The ones the block asks for, which are the sticky stories |
| `spare` | A row that found no category. Empty on the front page until you choose one for it |
| `more` | The newest that are in neither `lead` nor `latest` |
| `related` | Stories from the categories of the story being read |

All but `more` and `related` leave out what the page has shown with a picture or a portrait, outside the `latest` list. On the front page, `fresh` needs at least five stories on the site, and `picks` seven.

The `gunnrShop` key does the same in the `query` of a Product Collection block:

| Value | Products |
| --- | --- |
| `lead` | The newest featured product in stock, or the newest one |
| `sellers` | The best sellers of all time, once three different products have been sold. Until then none |
| `others` | What the block asks for, until there are best sellers. After that none |
| `rest` | What the block asks for |
| `all` | What the block asks for, also what the page has shown |

`sellers`, `others` and `rest` leave out what the page has shown. None of them shows a product with a password.

Two more sources for block bindings are `gunnr/product-count`, the number of products in the shop, and `gunnr/top-discount`, its largest discount.

Both scripts need Python 3.10 or later and nothing else. Run them from the theme folder, and do not edit their output by hand: the next run overwrites it and deletes files it did not write.

```sh
python3 bin/build-theme-json.py
python3 bin/build-patterns.py
```

While working on patterns, set `WP_DEVELOPMENT_MODE` to `theme` in `wp-config.php`, or WordPress keeps the old ones in its cache.

`bin/`, `demo/`, `tests/`, `blueprint.json`, the settings of the tools and this file are for development; `.distignore` lists what to leave out of a release zip.

`screenshot.png` (1200×900) is a capture of the front page with the soccer demo, signed out. The screenshot must show the name of the theme as the site title, and the theme's default style as it is right after activation. Here that is Gunnr, in Home. Retake it when the design changes, with `node bin/screenshot.mjs`, and compress it losslessly.

## Development

The tools below check the theme, and none of them ship. They need Node 26, PHP 8.3 with Composer, Python 3.10 or later, ShellCheck, WP-CLI and rsync.

```sh
npm install
composer install
pip install -r requirements-dev.txt   # Ruff
npx playwright install chromium

npm run build                         # write the generated files again
npm run lint                          # CSS, JavaScript, PHP, Python and shell scripts
npm run test:js                       # the scripts for releases and for these checks
npm run test:generated                # generated files match the scripts in bin/
npm run test:schemas                  # theme.json, styles and blueprints are valid
npm run test:contrast                 # text and focus colors of every style, in both color schemes
npm run release:archive               # release/gunnr.zip, with a list of its files
```

The other tests need WordPress and an empty database. `bin/install-wordpress.sh` puts WordPress, WooCommerce, Theme Check and the WordPress test library in `/tmp/gunnr-tests`; set `GUNNR_TESTS_DIR` to use another folder, for the script and for the tests. Run it again after changing a version at its top. The site there runs the theme from `release/`, so build the archive again after a change.

```sh
docker run --rm -d --name gunnr-db --tmpfs /var/lib/mysql -p 3306:3306 -e MARIADB_ROOT_PASSWORD=root -e MARIADB_DATABASE=wordpress_tests mariadb:11.8
npm run release:archive && bin/install-wordpress.sh

npm run test:php                      # PHPUnit, without and with WooCommerce
npm run test:theme-check              # the checks of the WordPress.org theme directory
npm run test:blocks                   # every pattern and template opens in the editor without an invalid block
npm run test:pages                    # pages with a long name, no picture, joined letters or a checkout, and the full pages in every style
npm run test:shop                     # the shop: long names at every width, the filters by keyboard, a purchase, and the shop patterns with 0 to 240 products
```

`DB_HOST`, `DB_NAME`, `DB_USER` and `DB_PASSWORD` point the script at another database. The tests empty their tables, so never use one that matters. `npm test` runs all of them.

CI runs the same commands on every pull request and on `main`, those that need WordPress on PHP 8.3 and 8.6. The versions of WordPress, WooCommerce and Theme Check are at the top of `bin/install-wordpress.sh`.

Rules that differ from the standards, and why:

- Stylelint: `no-descending-specificity` is off, because the stylesheets are ordered by component and the rule compares selectors that never meet. `selector-id-pattern` is off and `selector-class-pattern` looks at classes of the theme only, because the others belong to WordPress and WooCommerce. Line heights may be in `rem`, like the text sizes they belong to. `comment-pattern` allows no comment but the theme header.
- PHPCS: the checks for global variables, slow queries and file functions skip `demo/`, whose scripts run once on a throwaway site.

## Releasing

Work lands on `main`. Merging `main` into `release` runs the CI checks and, when they pass, publishes a version:

```sh
git switch release && git pull
git merge origin/main
git push
```

1. [semantic-release](https://semantic-release.gitbook.io/) picks the version from the commit messages since the last tag: `fix:` is a patch, `feat:` a minor, and `feat!:` or a `BREAKING CHANGE:` footer a major. Commits scoped `demo` or `site` do not ship with the theme, so they release nothing and stay out of the changelog in `readme.txt`. Commits follow [Conventional Commits](https://www.conventionalcommits.org/).
2. It writes the version into `style.css`, `readme.txt` and `package.json`, updates `CHANGELOG.md` and the changelog in `readme.txt`, tags the commit and attaches the theme zip to a GitHub release.
3. The release is merged back into `main`. Once it is switched on, the deploy to WordPress.org runs as well.

Pushing to `alpha` publishes a pre-release on GitHub only. It works once the `release` branch exists.

For the first release, create the branch: `git push origin origin/main:refs/heads/release`. Without an earlier tag it is always 1.0.0, whatever the commits say. Its notes are the `= 1.0.0 =` entry in `readme.txt`, so edit that entry first.

If a release fails, re-run the workflow: the deploy and the merge into `main` run after every successful run on `release`. If the tag was pushed but the GitHub release is missing, the re-run does not create it, so create it by hand and attach the zip.

### WordPress.org

Upload the first version by hand: run `npm run release:archive` and send `release/gunnr.zip` at <https://wordpress.org/themes/upload/>. After it is approved, new versions can go [through SVN](https://developer.wordpress.org/themes/releasing-your-theme/updating-your-theme/), which is what the "Deploy to WordPress.org" workflow does. It is off until, in the repository settings, you:

- add the secrets `WP_ORG_USERNAME` and `WP_ORG_PASSWORD`;
- add the variable `WP_ORG_DEPLOY` with the value `true`.

A version on WordPress.org can never be changed, only followed by a higher one. The workflow can also be run by hand, as a dry run by default, to preview what would be committed.

## Patterns

**Gunnr**: lead story with latest five, lead story in color, section row, section cards, section columns, long read band, opinion row, more stories and editor's picks, latest five, story grid, story list, related stories, section heading, newsletter band, pull quote, photo essay, author card.

**Gunnr Pages**, each a whole page: about, subscribe with one price or with a letter, event as a poster or as a program, contact, advertise, newsletter.

**Gunnr Story Parts**, for use inside a story: fact box, review, key figures, questions and answers, timeline, listings.

Two headers and two footers are under Replace in their template parts. The site title is sized by its length in the headers and the footer: up to twelve letters stay on one line, a longer name takes two. The newsletter patterns hold buttons, not a form: put the block of your newsletter plugin in their place.

**Gunnr Shop**, with WooCommerce only. Shop home pages: front page, table, stands, five things, newsstand. For stories and pages: one product across the page, a product in a story, products at the end of a story, category blocks, sale, shipping and returns.

All of them are core blocks, and those of WooCommerce in Gunnr Shop.

The templates of the shop are made of patterns too, which the inserter does not offer. Two show under Design for a list of products: the standard one, and one with the filters beside the list. Tables have a style for the contents of an issue or a book, Contents.

## Shop

With WooCommerce active, Gunnr has templates for lists of products, product search, a product, a product to read, the cart, the checkout, the confirmation, the account and a shop that is not open yet. The account and the cart are in both headers. Tested with WooCommerce 11.4.1. [Set up the shop](docs/shop/set-up.md) says how to use it, and [How the shop works](docs/develop/structure.md#how-the-shop-works) how it is built.

## Gaffr

[Gaffr](https://github.com/thomasguillot/gaffr) is a separate plugin with live blog and match blocks: scores, lineups, standings and more. Gunnr does not need it; a sports title may want it. With it active:

- `functions.php` loads `assets/css/gaffr.css` on the site and in the editor when the `gaffr/liveblog` block is registered. It sets the plugin's `--gaffr-*` properties from the style, so its blocks follow every style and section style. Yellow and red cards keep their own colors, on a white chip, and the field in a lineup stays green.
- `theme.json` sets the type of `gaffr/liveblog`, `gaffr/scoreboard`, `gaffr/timeline`, `gaffr/match-stats`, `gaffr/lineup`, `gaffr/form-guide`, `gaffr/player-card`, `gaffr/standings` and `gaffr/live-scores`, and of `gaffr-racing/results`, a block of an extension of Gaffr, which it sets like the league table. WordPress skips these while the block is not registered.

## Try it in Playground

Open Gunnr in WordPress Playground, as one of three made-up magazines:

- [Home](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/gunnr/main/demo/home/blueprint.json), soccer
- [Away](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/gunnr/main/demo/away/blueprint.json), food and the city
- [Third](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/gunnr/main/demo/third/blueprint.json), music and film

[Home with its shop](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/gunnr/main/demo/home/blueprint-shop.json) adds WooCommerce and 50 products.

They run in your browser, and nothing is saved to a server. `blueprint.json` at the top of the repository opens Home, the first of them.

## Demo sites

`demo/` seeds one of three made-up magazines, about soccer, about food and the city, and about music and film. They show the same layouts at work on different subjects. One more seed adds a shop to the soccer magazine for sites with WooCommerce, and another a live match for sites with Gaffr. See [demo/README.md](demo/README.md).

## Credits

Mona Sans and Faustina are bundled under the SIL Open Font License. See `readme.txt`. The drawings were made for this theme.

## License

GNU General Public License, version 2 or later, the same as WordPress. See `LICENSE`.
