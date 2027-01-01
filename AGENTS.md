# Instructions for contributors and their tools

Read this before you change Gunnr, also when a coding agent does the work. [Contribute](docs/CONTRIBUTING.md) says how to report a problem and correct the docs. The [README](README.md) has the structure of the theme, the releases and the exceptions to the coding standards.

## What it is

Gunnr is a WordPress block theme for magazines and blogs, with an optional shop. It has no build step: this folder is the theme.

| Word on the screen | In code | What it is |
| --- | --- | --- |
| Style: Home, Away, Third, Goalkeeper | `theme.json`, `styles/*.json` | A whole look, named like the kits of a team. Home is the default, and WordPress lists it as Default |
| Palette, typeset | `styles/colors/`, `styles/typography/` | The colors or the lettering alone. The typesets are Matchday (the Default, with no file), Stadium, Fanzine, Numbers, Tabloid and Encore |
| Color, Deep, Ink, Paper | `section-*` | Section styles of the Group block |
| Print | `print` | The duotone preset of each style. No style applies it: pictures are in full color |
| Gunnr, Gunnr Pages, Gunnr Story Parts, Gunnr Shop | `gunnr`, `gunnr-pages`, `gunnr-story-parts`, `gunnr-shop` | The groups of patterns. The last one is there with WooCommerce only |

- Say story for a post and section for a category, in docs and in the demo.
- Say style. Kit is where the names come from, and not a word on the screen.
- Say soccer in stories, and both soccer and football in descriptions. Say field, kickoff and halftime.
- Say product, shop and cart for WooCommerce. The magazine never needs the shop.
- Gunnr works alone. [Gaffr](https://github.com/thomasguillot/gaffr) is a separate plugin. Never write that one needs the other.

## Where things live

| Path | What it holds |
| --- | --- |
| `bin/build-theme-json.py` | Writes `theme.json` and everything in `styles/` |
| `bin/build-patterns.py` | Writes `patterns/`, `templates/` and `parts/`. The full pages are in `bin/page_patterns.py`, the shop patterns in `bin/shop_patterns.py` |
| `style.css`, `assets/` | What `theme.json` cannot say, and the typefaces. By hand |
| `functions.php` | Loads files, and picks the stories of each list. By hand |
| `inc/` | What the full pages and the shop need, and what hides the shop without WooCommerce. By hand |
| `docs/` | The documentation, which the website shows |
| `demo/` | Three demo sites, each with a style, and a shop and live matches for one of them. [Its README](demo/README.md) has the facts of their stories |
| `tests/` | The tests |
| `readme.txt`, `accessibility.txt` | For WordPress.org. They ship with the theme |

**Never edit `theme.json`, `styles/`, `patterns/`, `templates/` or `parts/` by hand.** The next build overwrites them, and deletes files that it did not write. Change the script, run `npm run build`, and commit both.

[How the theme is built](docs/develop/structure.md) says which script holds what.

`.distignore` lists what stays out of the zip. A new file for development belongs in it.

## Install, build and check

Needs Node 22.23 or later (CI uses the version in `.nvmrc`), PHP 8.3 or later with Composer, Python 3.10 or later, ShellCheck, WP-CLI, rsync and zip.

Keep the checkout in a folder called `gunnr`. WordPress and the PHP tests use the name of the folder.

```sh
npm ci && composer install
python3 -m venv .venv && . .venv/bin/activate   # a place for Ruff, which Git ignores
pip install -r requirements-dev.txt
npx playwright install chromium webkit
```

In a new shell, run `. .venv/bin/activate` again before `npm run lint`. Without it, the linter does not find Ruff.

| Command | What it does |
| --- | --- |
| `npm run build` | Writes the generated files again. Needs Python only |
| `npm run lint` | CSS, JavaScript, PHP, Python and shell scripts. `lint:css`, `lint:js`, `lint:php`, `lint:py` and `lint:sh` run one |
| `composer lint:fix` | Corrects what it can in PHP. It ends with an error when it has corrected something |
| `npm run test:js` | The scripts in `bin/` for releases and checks |
| `npm run test:generated` | Fails when a generated file is not what the scripts write |
| `npm run test:schemas` | `theme.json`, styles and blueprints are valid |
| `npm run test:contrast` | Contrast of text and focus in every style |
| `npm run release:archive` | `release/gunnr.zip`, with a list of its files |

Those need no WordPress. The others need an empty database and a site, which `bin/install-wordpress.sh` makes:

```sh
docker run --rm -d --name gunnr-db --tmpfs /var/lib/mysql -p 3306:3306 -e MARIADB_ROOT_PASSWORD=root -e MARIADB_DATABASE=wordpress_tests mariadb:11.8
npm run release:archive && bin/install-wordpress.sh
```

| Command | What it checks |
| --- | --- |
| `npm run test:php` | PHPUnit, without and with WooCommerce |
| `npm run test:theme-check` | The rules of the WordPress.org theme directory |
| `npm run test:blocks` | Every pattern and template opens in the editor without an invalid block |
| `npm run test:pages` | Pages with a long name, no picture, joined letters or a checkout, the full pages in every style, all of the magazine with larger text in the browser and a scrollbar that takes room, as on Windows, and every typeset |
| `npm run test:shop` | The shop: long names and prices from 320 to 1440 pixels, every filter in both designs, also by keyboard, a purchase, the shop patterns with 0 to 240 products, larger text in the browser, and the outline of everything that takes the focus, in all four styles and sections. The scrollbar takes room, as on Windows |
| `npm run test:axe` | axe-core and sideways scrolling on every pattern that the inserter offers, and on the menu, the search, the filters and the cart when they are open, in all four styles, at 1280, 390 and 320 pixels. Takes four to five minutes. `npm run test:axe -- section-row /sample-page/` takes patterns and addresses |
| `npm test` | All tests, also those above |

- The tests empty the tables of that database. Never point them at one that matters.
- For another database, set `DB_HOST` (`127.0.0.1:3307` works), `DB_NAME`, `DB_USER` and `DB_PASSWORD`.
- Set `GUNNR_TESTS_DIR` to use another folder than `/tmp/gunnr-tests`, for the script and for the tests. The site is always on port 8889, so it has to be free.
- The site runs the theme from `release/`. After a change, run `npm run release:archive` again before a test that uses the site.
- `test:pages` and `test:shop` read the output of WP-CLI, so notices of PHP in it make the test fail. WP-CLI 2.12 prints some with PHP 8.6.
- For `test:axe`, a pattern that the inserter does not offer, such as `hidden-404`, needs the address of a page that shows it. Without a name, the test also opens the menu, the search, the filters and the cart. `npm run test:axe -- open-menu open-search open-filters open-filter open-cart` does only that. Check anything else that opens by hand. It has to see an address signed out, so use the test site, with an address that starts with `/`.
- When `test:axe` was killed, such as with `kill -9`, stop the PHP server that it left on the port and run it once more. It puts the site back in order for the other tests.

When you are done: `docker rm -f -v gunnr-db`. The database is kept in memory, so it leaves nothing behind.

A site to look at, with the demo content and your checkout. It needs Node only:

```sh
npx @wp-playground/cli@latest server --port=9481 --blueprint=demo/blueprint-local.json --mount=.:/wordpress/wp-content/themes/gunnr
```

The start says "WordPress latest", but the blueprint picks 7.2. It takes about half a minute, and a minute and a half with the shop. For the shop and the live matches, use `--blueprint=demo/blueprint-shop-local.json`. It signs you in. After you sign out, the way back is `/wp-login.php`, as `admin` with the password `password`. Changes to files show after a reload. For patterns, start it again. Look at the change at 320, 390, 782 and 1280 pixels, in Home and in Away, which is dark.

To look at it from right to left, open the console of the browser on the page and run `document.documentElement.dir = "rtl"`. The text stays in English, and the layout turns around: nothing may stay on the wrong side or leave the window. The stylesheets of WordPress and WooCommerce for right to left load only with such a language, so choose one under **Settings**, **General**, **Site Language** to check a block of theirs.

## Rules for a change

- **Versions.** WordPress 7.2, PHP 8.3 and WooCommerce 11.4 are the lowest. Newer functions need a check that they exist. Write nothing for older versions.
- **Blocks.** Patterns and templates use blocks of WordPress only, and of WooCommerce in the shop. The theme never needs a plugin.
- **Where a value goes.** What `theme.json` can say goes into `bin/build-theme-json.py`. Only the rest goes into the stylesheets.
- **CSS.** No comments in stylesheets: the linter refuses them. Write a reason that is not obvious into [How the theme is built](docs/develop/structure.md). Use logical properties, such as `margin-inline-start`, because sites are also read from right to left.
- **Colors.** Name a preset, such as `var(--wp--preset--color--accent)`, never a value. Then every style follows.
- **The shop.** `inc/woocommerce.php` runs only with WooCommerce. Try every change with it and without it.
- **Accessibility.** WCAG 2.2 AA. Text has a contrast of 4.5:1 in every style. Everything works with the keyboard, shows its focus, fits at 320 pixels, and keeps still for people who ask for less motion.
- **PHP.** Every function starts with `gunnr_` and is only defined if it does not exist yet, because a child theme may replace it. Escape everything that is printed, and clean everything that comes from a request.
- **Text.** Every text that a visitor or an editor reads can be translated, with the text domain `gunnr`. That includes the texts in patterns.
- **Privacy.** No request to another server, no tracking and no cookies. Typefaces are in `assets/fonts/`.
- **Comments.** Only where a line needs a reason that the code does not show.

These names are saved in the posts and settings of sites. Add new ones, and never rename or remove an old one:

- the slugs of patterns, `gunnr/lead-story`, and of templates and parts
- the slugs of colors, sizes, typefaces, spaces and duotones
- the slugs of block styles, which are classes in posts: `is-style-section-ink`
- the names of block bindings: `gunnr/issue-number`
- the `gunnr` key in the query of a Query Loop, `gunnrShop` in that of a Product Collection, and the classes that `functions.php` and the files in `inc/` read. The [README](README.md#structure) lists them

File names in `styles/` may change. The slug inside may not.

## Decisions

These are on purpose. Open an issue before you change one.

- **Four styles, named after kits.** Each is a set of colors, with one lettering, one shape and no textures. Other lettering is a typeset, never part of a style. There are no pairs for day and night: Away and Goalkeeper are dark, and the section style Ink turns the colors of any style around.
- **Matchday has no file in `styles/typography/`.** WordPress already lists `theme.json` as Default, and a file would show the same lettering twice.
- **The shop patterns are in Gunnr Shop only**, and in no other group of Gunnr. A magazine without a shop does not see them.
- **Full pages and shop home pages bring their main heading.** The title of the page then hides by itself, and nobody has to pick a template.
- **One design for the lists of all shops.** The second design, with the filters beside the list, is for hundreds of products. People pick it under **Design** in the editor, and it never shows by itself.
- **Products to read have a template of their own**, Product, to Read. It is for issues, books and subscriptions, and no product gets it by itself.
- **What the shop knows comes from the shop**, such as how many products there are, a discount or a best seller. No pattern writes it as text. Best sellers are those of all time, so never write of this week or this month. The demo writes its own words in their place.
- **Patterns show good sample text** that suits any magazine, with headlines, names, numbers and prices, because people choose a pattern by its look. The description says to replace it. Brackets are only for words that would bind a site when somebody publishes them by accident: shipping, returns, refunds, how to cancel and what happens then, what a subscription includes for its price, and ways to reach somebody, such as an address, a phone number, an email address or opening hours. Put them around those few words, never in a headline or a button. Addresses at `example.com` and phone numbers from 555-0100 to 555-0199 belong to nobody and need none. Only Shipping and Returns has zeros as numbers, because these are the terms of a shop.
- **The shop is for modern versions of WooCommerce**, 11.4 or later. There is no fallback for older ones.

## What changes together

In one pull request:

| When you change | Also change |
| --- | --- |
| What people see or do | Its page in `docs/`, and the pictures it makes untrue |
| Something that `llms.txt` says: the lowest versions of WordPress and PHP, the version of WordPress it is tested up to, or the title or first sentence of a page in `docs/` | Say in the pull request that `llms.txt` changes. The website makes the file when it is built after the release, from `style.css` and the pages, so never edit it. Its other facts are in [the repository of the website](https://github.com/thomasguillot/gunnr-site), and change there in a pull request of their own: the tagline in `family.json`, and what else is needed, the license and the group and order of the pages in `site.config.mjs` |
| Which stories a list shows | [The front page](docs/front-page.md), and the lists in the README |
| A style, palette or typeface | [Styles](docs/styles.md). For a new style, follow [Add a style](docs/develop/add-a-style.md) |
| A pattern | [Patterns](docs/patterns.md), [Full pages](docs/full-pages.md) or the pages in `docs/shop/`, and the lists in `README.md` and `readme.txt`. For a new one, follow [Add a pattern](docs/develop/add-a-pattern.md) |
| A template, a pattern, a color or anything with the keyboard | `accessibility.txt`, when you have tested the change: `npm run test:axe`, and the keyboard by hand. A template needs the address of a page that uses it, such as `npm run test:axe -- /sample-page/`. Say what you tested, with which tool, and what fails. Without a test leave the file alone, and say so in the pull request. [Add a pattern](docs/develop/add-a-pattern.md#6-document-it) says where a new entry goes |
| What the theme is or offers | The description in `style.css`, and `readme.txt` above its changelog |
| The steps in a blueprint, the seeds, or the address of the live match | The same steps in the others: `blueprint*.json` and `demo/`, and `blueprint.json` of [Gaffr](https://github.com/thomasguillot/gaffr), which runs the seeds of `demo/` and opens the live match by its address |
| The markup of a pattern | Its copies in `demo/`. Search there for a class or a word of the pattern. Change their markup, and keep their own text |
| A typeface, picture or library | Its credit and license in `readme.txt` |
| The look of the front page | `screenshot.png`, see [below](#the-screenshot-of-the-theme) |
| A tool or a command | This file |

- Every fact has one home. Link to it instead of writing it again.
- Docs say how things are now, not what changed.
- Docs are in US English, in short and plain sentences, with labels exactly as they are on the screen. No em dashes and no praise.
- The website is https://gunnr.space.fast. It shows `docs/` of the latest release, with pictures of its own. It has [a repository of its own](https://github.com/thomasguillot/gunnr-site), with the scripts that take its pictures. It follows after a release, so the docs of your change go live with your change.
- The website also writes every page as Markdown, and [llms.txt](https://gunnr.space.fast/llms.txt) to find them, for programs that read the docs. Its build makes them from the pages and the settings of the website, so there is nothing to write by hand.

## Pictures

### Rules for every picture

These are the same for Gunnr, Gaffr and its extensions, Base Layr, Plastc and Simple Logo Gallery.

- Show the product as it is on your branch, in WordPress 7.2, in US English.
- Use light mode and the default style, unless the page is about another one.
- One size for all: a window of 1280 x 900, and 390 x 844 for a phone, both at density 2. When something is higher than the window, make the window higher, never wider. When something is small, crop closer.
- PNG for the editor and WP Admin. JPEG, quality 86, for public pages with photos or drawings, and PNG for the others.
- Many pictures are older than these two rules. When you retake one, use the size and format above, whatever it had.
- Take public pages signed out. Take the editor and WP Admin signed in, without the admin bar.
- When the admin bar has to show, the user is James Smith, with a plain blue dot (`#003da5`) as avatar. Only the listing on WordPress.org shows it, because those pictures are of a whole window.
- When an author shows, it is one of the demo. Never your own name or face.
- Show no address of a local site. Use `https://example.com` for a link that somebody types, and a name under `yourgroovydomain.com` for the address of the site.
- Use only names from the demo. A new one is made up, and you have searched the web for it first.
- Crop to what the step is about. Leave 24 pixels around a block with its toolbar and menus. Take a window, a panel or a part of a public page to its own edges. Pixels are those of the page, before the density.
- Cut no word, button or field at an edge. A page may run on at the bottom.
- Point something out with WordPress itself: select the block, open the menu or hover over the choice. Draw no arrow, circle, number or highlight, and blur nothing.
- Leave out the browser window, the cursor, notices, welcome guides, plugin offers and the messages at the bottom of the editor. A message shows only when the page is about it.
- Add no border, shadow, background or rounded corner. The website adds its own frame.
- Do not scale a picture after you took it.
- Wait for typefaces and images, and ask for reduced motion.
- Retake only the pictures that your change makes untrue.
- The page has to make sense without the picture. A picture shows no fact that the text leaves out.

Alternative text:

- Say in one sentence what the picture shows, with labels as they are on the screen.
- Do not start with "Screenshot of" or "Image of". The name of a pattern or block alone is not enough: say what is in it.
- When you retake a picture, read its alternative text again.
- US English, no double quotes inside it.

### Pictures of Gunnr

- **Site:** the demo `home`, soccer in Port Ellery, with the title Gunnr. `demo/seed.php home` makes it, and the blueprint above runs it.
- **Style:** Home. Another one shows only where the page is about it: `shot-<style>`, `type-<typeset>`, and the two demos `away` and `third`.
- **Facts:** scores, names and dates come from [the demo](demo/README.md#home-soccer). The live match of Gaffr is not in the pictures.
- **Format:** all public pages are JPEG, because they hold large pictures.
- **File names:** a letter for the kind, then the slug.

| Name | Shows | Window | Crop |
| --- | --- | --- | --- |
| `t-<template>.jpg` | A page with that template | 1280 x 900 | The window |
| `p-<pattern>.jpg` | A pattern on an empty page | 1280 x 900 | The pattern, all of its width |
| `h-<part>.jpg` | A header or a footer | 1280 x 900 | The part |
| `h-menu.jpg` | The menu on a phone | 390 x 844 | The window |
| `shot-<style>.jpg` | The front page in a style | 1280 x 900 | The window |
| `type-<typeset>.jpg` | The front page in a typeset | 1280 x 900 | The window |
| `demo-<demo>.jpg` | The top of a demo | 1280 x 900 | The window |
| `e-<subject>.png` | The editor | 1280 x 900 | The window, or its right half |

The docs name a picture in a comment that GitHub hides. Leave these in:

```html
<!-- site: Picture name="front" -->
```

- A new pattern, template or style gets its picture on the website without a comment.
- For any other new picture, write the comment with a new name, and add the picture to the website under that name.

### Take a picture

The scripts are in [the repository of the website](https://github.com/thomasguillot/gunnr-site). They start a throwaway WordPress with your change, take the picture and stop it. They need no account.

Commit your change first, because the scripts read a commit and not your files. Then, in the folder of this repository:

```sh
git clone https://github.com/thomasguillot/gunnr-site.git ../gunnr-site
cd ../gunnr-site
npm ci
npx playwright-core install chromium
GUNNR_FROM=../gunnr GUNNR_REF=my-branch npm run sources
npm run pictures -- p-section-row
git restore generated
npm run build
```

- Put the name of your branch in place of `my-branch`. After another commit, run it again from `npm run sources`.
- `npm run pictures` takes the start of one name or several. Without a name it takes all of them.
- The picture is in `images/`, such as `images/p-section-row.jpg`.
- The script says which pictures it could not take, for example because a button has another name now. Correct that in `scripts/pictures.mjs`.
- A new pattern needs `npm run generate` before `npm run pictures`, so that the script finds it. Any other new picture gets an entry in `scripts/pictures.mjs`, and its name and alternative text in `src/slots/Picture.astro`.
- When the script still has another size or format than the rules above, change it for your picture.
- `git restore generated` takes back the note of your branch. Without it the build fails.
- The last line of the build has to say 0 problems.
- npm 12 refuses packages from GitHub. Use `npm ci --allow-git=root` there.
- The sites use port 9474. Set `PORT` for another one.

### Check a picture

1. Look at it at full size, and at 700 pixels wide, which is how wide a page shows it. The labels that the step names can be read.
2. Compare every label with the text of the page and with the alternative text.
3. Go through the rules above, from the first to the last.
4. Compare the size: `file images/p-section-row.jpg` says how many pixels it has. The width of the window times the density is the most it can be.
5. Put it beside its neighbors on the same page of the website. Same style, same site, same people.

### Two pull requests

1. **Here:** the code and the docs. Say which pictures change.
2. **On [the website](https://github.com/thomasguillot/gunnr-site):** the picture. Link to the first pull request in its text. Commit `images/`, and `scripts/` and `src/slots/` when you changed them, and nothing in `generated/`.

They go in this order:

1. The first one is merged.
2. A maintainer releases a version with it.
3. The second one is merged, and a maintainer raises the version in `site.config.mjs` there and writes `generated/` again.
4. A maintainer publishes the website. Nobody else does, and merging does not publish it.

Keep the second one a draft until the release. Merged earlier, the website would show something that nobody can install.

### The screenshot of the theme

`screenshot.png` is what WordPress shows under Appearance, Themes, and on WordPress.org.

- It shows the front page of the demo `home`, signed out, 1200 x 900, density 1. That is the size WordPress.org asks for, and the only exception to the size above.
- The title of the site is the name of the theme, Gunnr, in the default style, Home, as it is right after activation.
- Take it with a script, never by hand. It needs port 9471:

  ```sh
  node bin/screenshot.mjs
  ```

- Compress it without loss, with `oxipng -o 4 --strip safe screenshot.png` for example.

No picture of Gunnr is taken by hand. WordPress.org shows no other picture of a theme.

## Commits

[Conventional Commits](https://www.conventionalcommits.org/): `fix: keep the menu button round in the editor`. The version and the changelog come from them.

| Type | Releases |
| --- | --- |
| `fix:`, `perf:` | A patch |
| `feat:` | A minor version |
| `feat!:` | A major version |
| `docs:`, `test:`, `refactor:`, `style:`, `build:`, `ci:`, `chore:` | Nothing |
| Any type with the scope `demo` or `site` | Nothing |

- A commit has a subject line only, without a body or trailers.
- The subject has at most 72 characters, starts with a small letter and has no period at the end.
- The subject of a `fix` or `feat` is a line in the public changelog. Write it for the people who use the theme: what they notice, not what you did.
- One change in one commit, with its tests and docs.
- Before you open the pull request, run `npm run lint`, `npm run release:archive` and `npm test`, in this order. CI runs all of them. `npm test` runs no linter, and it tests the copy of the theme in `release/`.
- Open the pull request against `main` and fill in [its template](.github/PULL_REQUEST_TEMPLATE.md), also when you open it from the command line. The branch can have any name.
- When people can see the change, attach a picture from before and one from after to the pull request. For something new, attach only the one from after. The one from before is in `images/` on the website, or comes from the same script with `main` as the branch.

[Releasing](README.md#releasing) is for the maintainers.

## Do not

- Raise a version, or write one into a file. The release does it.
- Edit `CHANGELOG.md`, or the changelog in `readme.txt`. The release writes both.
- Push to `release` or `alpha`, or create a tag. Each publishes a version.
- Edit a generated file by hand.
- Name or hint at a real club, league, player, brand, company, band or person, in code, tests, demo, docs or pictures.
- Raise the lowest version of WordPress or PHP. Open an issue instead.
- Commit secrets, addresses of your own sites or folders of your tools.
