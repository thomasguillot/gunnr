# Instructions for contributors and their tools

Read this before you change Gunnr, also when a coding agent does the work. [Contribute](docs/CONTRIBUTING.md) is the short version for people, and the [README](README.md) explains the theme in depth.

## What it is

Gunnr is a WordPress block theme for magazines and blogs. It has no build step: this folder is the theme.

| Word on the screen | In code | What it is |
| --- | --- | --- |
| Style: Home, Away, Third, Fourth, Goalkeeper | `theme.json`, `styles/*.json` | A whole look, named like the kits of a team. Home is the default, and WordPress lists it as Default |
| Palette, typeset | `styles/colors/`, `styles/typography/` | The colors or the lettering of a style alone |
| Color, Deep, Ink, Paper | `section-*` | Section styles of the Group block |
| Print | `print` | The duotone that a style puts on story pictures |
| Gunnr, Gunnr Story Parts | `gunnr`, `gunnr-story-parts` | The two groups of patterns |

- Say story for a post and section for a category, in docs and in the demo.
- Say style. Kit is where the names come from, and not a word on the screen.
- Say soccer in stories, and both soccer and football in descriptions. Say field, kickoff and halftime.
- Gunnr works alone. [Gaffr](https://github.com/thomasguillot/gaffr) is a separate plugin. Never write that one needs the other.

## Where things live

| Path | What it holds |
| --- | --- |
| `bin/build-theme-json.py` | Writes `theme.json` and everything in `styles/` |
| `bin/build-patterns.py` | Writes `patterns/`, `templates/` and `parts/` |
| `style.css`, `assets/` | What `theme.json` cannot say, and the typefaces. By hand |
| `functions.php` | Loads files, and picks the stories of each list. By hand |
| `docs/` | The documentation, which the website shows |
| `demo/` | Three demo sites, each with a style. [Its README](demo/README.md) has the facts of their stories |
| `tests/` | The tests |
| `readme.txt`, `accessibility.txt` | For WordPress.org. They ship with the theme |

**Never edit `theme.json`, `styles/`, `patterns/`, `templates/` or `parts/` by hand.** The next build overwrites them, and deletes files that it did not write. Change the script, run `npm run build`, and commit both.

[How the theme is built](docs/develop/structure.md) says which script holds what.

`.distignore` lists what stays out of the zip. A new file for development belongs in it.

## Install, build and check

Needs Node 22.22 or later (CI has the version in `.nvmrc`), PHP 8.3 or later with Composer, Python 3.10 or later, ShellCheck, WP-CLI, rsync and zip.

Keep the checkout in a folder called `gunnr`. WordPress and the PHP tests use the name of the folder.

```sh
npm ci && composer install
python3 -m venv ~/.venvs/gunnr && . ~/.venvs/gunnr/bin/activate   # a place for Ruff
pip install -r requirements-dev.txt
npx playwright install chromium
```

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
docker run -d --name gunnr-db -p 3306:3306 -e MARIADB_ROOT_PASSWORD=root -e MARIADB_DATABASE=wordpress_tests mariadb:11.8
npm run release:archive && bin/install-wordpress.sh
```

| Command | What it checks |
| --- | --- |
| `npm run test:php` | PHPUnit, without and with WooCommerce |
| `npm run test:theme-check` | The rules of the WordPress.org theme directory |
| `npm run test:blocks` | Every pattern and template opens in the editor without an invalid block |
| `npm run test:pages` | Pages with a long name, no picture, joined letters or a checkout |
| `npm test` | All tests, also those above |

- The tests empty the tables of that database. Never point them at one that matters.
- For another database, set `DB_HOST` (`127.0.0.1:3307` works), `DB_NAME`, `DB_USER` and `DB_PASSWORD`.
- Set `GUNNR_TESTS_DIR` to use another folder than `/tmp/gunnr-tests`, for the script and for the tests. The site is always on port 8889, so it has to be free.
- The site runs the theme from `release/`. After a change, run `npm run release:archive` again before a test that uses the site.
- `test:pages` reads the output of WP-CLI, so notices of PHP in it make the test fail. WP-CLI 2.12 prints some with PHP 8.6.

When you are done: `docker rm -f gunnr-db`.

A site to look at, with the demo content and your checkout. It needs Node only:

```sh
npx @wp-playground/cli@latest server --port=9481 --blueprint=demo/blueprint-local.json --mount=.:/wordpress/wp-content/themes/gunnr
```

The start says "WordPress latest", but the blueprint picks 7.2. It takes about three minutes. Changes to files show after a reload. For patterns, start it again. Look at the change at 320, 390, 782 and 1280 pixels, in Home and in Third, which is dark.

## Rules for a change

- **Versions.** WordPress 7.2 and PHP 8.3 are the lowest. Newer functions need a check that they exist.
- **Blocks.** Patterns and templates use blocks of WordPress only, and of WooCommerce in the shop. The theme never needs a plugin.
- **Where a value goes.** What `theme.json` can say goes into `bin/build-theme-json.py`. Only the rest goes into the stylesheets.
- **CSS.** No comments in stylesheets: the linter refuses them. Write a reason that is not obvious into [How the theme is built](docs/develop/structure.md). Use logical properties, such as `margin-inline-start`, because sites are also read from right to left.
- **Colors.** Name a preset, such as `var(--wp--preset--color--accent)`, never a value. Then every style follows.
- **Accessibility.** WCAG 2.2 AA. Text has a contrast of 4.5:1 in every style. Everything works with the keyboard, shows its focus, fits at 320 pixels, and keeps still for people who ask for less motion.
- **PHP.** Every function starts with `gunnr_` and is only defined if it does not exist yet, because a child theme may replace it. Escape everything that is printed, and clean everything that comes from a request.
- **Text.** Every text that a visitor or an editor reads can be translated, with the text domain `gunnr`. That includes the texts in patterns.
- **Privacy.** No request to another server, no tracking and no cookies. Typefaces are in `assets/fonts/`.
- **Comments.** Only where a line needs a reason that the code does not show.

These names are saved in the posts and settings of sites. Add new ones, and never rename or remove an old one:

- the slugs of patterns, `gunnr/lead-story`, and of templates and parts
- the slugs of colors, sizes, typefaces, spaces and duotones
- the slugs of block styles, which are classes in posts: `is-style-section-ink`
- the `gunnr` key in the query of a Query Loop, and the classes that `functions.php` reads. The [README](README.md#structure) lists both

File names in `styles/` may change. The slug inside may not.

## What changes together

In one pull request:

| When you change | Also change |
| --- | --- |
| What people see or do | Its page in `docs/`, and the pictures it makes untrue |
| Which stories a list shows | [The front page](docs/front-page.md), and the lists in the README |
| A style, palette or typeface | [Styles](docs/styles.md), and the steps under [Add a style](README.md#add-a-style) |
| A pattern | [Patterns](docs/patterns.md), and the lists in `README.md` and `readme.txt` |
| A template, a pattern, a color or anything with the keyboard | `accessibility.txt`, when you have tested the change: axe-core at 1280 and 390 pixels, the keyboard, and 320 pixels, in the default style and one other. Say what you tested, with which tool, and what fails. Without a test leave the file alone, and say so in the pull request |
| What the theme is or offers | The description in `style.css`, and `readme.txt` above its changelog |
| The steps in a blueprint | The same steps in the others: `blueprint*.json` and `demo/` |
| The markup of a pattern | Its copies in `demo/`. Search there for a class or a word of the pattern. Change their markup, and keep their own text |
| A typeface, picture or library | Its credit and license in `readme.txt` |
| The look of the front page | `screenshot.png`, see [below](#the-screenshot-of-the-theme) |
| A tool or a command | `README.md`, and this file |

- Every fact has one home. Link to it instead of writing it again.
- Docs say how things are now, not what changed.
- Docs are in US English, in short and plain sentences, with labels exactly as they are on the screen. No em dashes and no praise.
- The website is https://gunnr.space.fast. It shows `docs/` of the latest release, with pictures of its own. It is a repository of its own, which the maintainers keep, together with the scripts that take its pictures. It follows after a release, so the docs of your change go live with your change.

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
- **Style:** Home. Another one shows only where the page is about it: `shot-<style>`, and the two demos `away` and `third`.
- **Facts:** scores, names and dates come from [the demo](demo/README.md#home-soccer). The live match of Gaffr is not in the pictures.
- **Format:** all public pages are JPEG, because they hold large drawings.
- **File names:** a letter for the kind, then the slug.

| Name | Shows | Window | Crop |
| --- | --- | --- | --- |
| `t-<template>.jpg` | A page with that template | 1280 x 900 | The window |
| `p-<pattern>.jpg` | A pattern on an empty page | 1280 x 900 | The pattern, all of its width |
| `h-<part>.jpg` | A header or a footer | 1280 x 900 | The part |
| `h-menu.jpg` | The menu on a phone | 390 x 844 | The window |
| `shot-<style>.jpg` | The front page in a style | 1280 x 900 | The window |
| `demo-<demo>.jpg` | The top of a demo | 1280 x 900 | The window |
| `e-<subject>.png` | The editor | 1280 x 900 | The window, or its right half |

The docs name a picture in a comment that GitHub hides. Leave these in:

```html
<!-- site: Picture name="front" -->
```

- A new pattern, template or style gets its picture on the website without a comment.
- For any other new picture, write the comment with a new name, and put the file name and the alternative text in the pull request. The maintainers add both to the website.

### Take one picture

Start the demo, and leave it running:

```sh
npx playwright install chromium    # once
npx @wp-playground/cli@latest server --port=9481 --blueprint=demo/blueprint-local.json --mount=.:/wordpress/wp-content/themes/gunnr
```

Then run this in a second terminal, in the root of the repository. The values at the top are for `t-article.jpg`. Change them for yours. When it fails on a site that has just started, run it again:

```sh
node --input-type=module - <<'JS'
import { chromium } from 'playwright';

const site = 'http://127.0.0.1:9481';
const path = '/champions-three-points-clear/';
const file = 'release/t-article.jpg';
const [ width, height, scale ] = [ 1280, 900, 2 ];
const show = []; // What to crop to. Empty for the whole window.
const [ edge, least ] = [ 0, 0 ]; // Room around it, and the least width of the crop.
const pattern = ''; // A pattern to show on a page of its own, instead of the path.
const insert = ''; // Editor: blocks to add.
const select = ''; // Editor: the block to select: its name, and after a space a word it holds.
const click = []; // Editor: buttons to press, in order.
const sidebar = false; // Editor: whether the settings are open.
const css = ''; // What must not show.

const admin = path.startsWith( '/wp-admin/' );
const browser = await chromium.launch();
const context = await browser.newContext( { viewport: { width, height }, deviceScaleFactor: scale, reducedMotion: 'reduce' } );
if ( ! admin ) {
	await context.addCookies( [ { name: 'playground_auto_login_already_happened', value: '1', url: site } ] );
}
const page = await context.newPage();
let address = site + path;
if ( pattern ) {
	const writer = await ( await browser.newContext() ).newPage();
	await writer.goto( site + '/wp-admin/post-new.php' );
	await writer.waitForFunction( () => window.wp?.apiFetch );
	const content = '<!-- wp:group {"anchor":"shot","align":"full","layout":{"type":"constrained"}} --><div class="wp-block-group alignfull" id="shot"><!-- wp:pattern {"slug":"' + pattern + '"} /--></div><!-- /wp:group -->';
	address = await writer.evaluate( ( text ) => window.wp.apiFetch( { path: '/wp/v2/pages', method: 'POST', data: { title: 'Sample', status: 'publish', template: 'page-no-title', content: text } } ).then( ( { link } ) => link ), content );
}
await page.goto( address );
await page.waitForLoadState( 'networkidle' );
await page.addStyleTag( { content: '#wpadminbar,.notice,.components-snackbar-list{display:none!important}html,html.wp-toolbar{margin-top:0!important;padding-top:0!important}.interface-interface-skeleton,.edit-site-layout{top:0!important}' + css } );
if ( await page.evaluate( () => !! window.wp?.data?.select( 'core/block-editor' ) ) ) {
	await page.waitForTimeout( 3000 );
	await page.evaluate( ( [ text, name, isOpen ] ) => {
		const { dispatch, select: read } = window.wp.data;
		for ( const guide of [ 'welcomeGuide', 'welcomeGuideStyles', 'welcomeGuidePage', 'welcomeGuideTemplate' ] ) {
			dispatch( 'core/preferences' ).set( 'core/edit-post', guide, false );
			dispatch( 'core/preferences' ).set( 'core/edit-site', guide, false );
		}
		dispatch( 'core/interface' )[ isOpen ? 'enableComplementaryArea' : 'disableComplementaryArea' ]( 'core', 'edit-post/block' );
		if ( text ) {
			dispatch( 'core/block-editor' ).insertBlocks( window.wp.blocks.parse( text ) );
		}
		const blocks = read( 'core/block-editor' );
		const [ type, word = '' ] = name.split( ' ' );
		const id = type && blocks.getClientIdsWithDescendants().find( ( item ) => blocks.getBlockName( item ) === type && JSON.stringify( blocks.getBlockAttributes( item ) ).includes( word ) );
		dispatch( 'core/block-editor' )[ id ? 'selectBlock' : 'clearSelectedBlock' ]( id );
	}, [ insert, select, sidebar ] );
	await page.waitForTimeout( 3000 );
	await page.mouse.move( 100, 300 );
	await page.mouse.move( width / 2, height - 2 );
	for ( const name of click ) {
		await page.getByRole( 'button', { name, exact: true } ).or( page.getByRole( 'menuitem', { name, exact: true } ) ).first().click();
		await page.waitForTimeout( 1000 );
	}
}
await page.evaluate( async () => {
	for ( let y = 0; y < document.body.scrollHeight; y += 500 ) {
		window.scrollTo( 0, y );
		await new Promise( ( done ) => setTimeout( done, 100 ) );
	}
	window.scrollTo( 0, 0 );
	await document.fonts.ready;
	await Promise.all( [ ...document.images ].map( ( image ) => {
		image.loading = 'eager';
		return image.decode().catch( () => {} );
	} ) );
} );
const canvas = page.frame( 'editor-canvas' ) ?? page.mainFrame();
await canvas.addStyleTag( { content: '.editor-visual-editor__post-title-wrapper{visibility:' + ( show.length ? 'hidden' : 'visible' ) + '}' + css } );
await page.waitForTimeout( 1000 );
const boxes = [];
for ( const selector of show ) {
	const part = canvas.locator( selector ).first();
	boxes.push( await ( ( await part.count() ) ? part : page.locator( selector ).first() ).boundingBox() );
}
let clip;
if ( boxes.length ) {
	const y = Math.max( 0, Math.min( ...boxes.map( ( box ) => box.y ) ) - edge );
	let left = Math.min( ...boxes.map( ( box ) => box.x ) ) - edge;
	let right = Math.max( ...boxes.map( ( box ) => box.x + box.width ) ) + edge;
	const more = Math.max( 0, least - right + left ) / 2;
	[ left, right ] = [ Math.max( 0, left - more ), Math.min( width, right + more ) ];
	clip = { x: left, y, width: right - left, height: Math.max( ...boxes.map( ( box ) => box.y + box.height ) ) + edge - y };
}
await page.screenshot( { path: file, ...( file.endsWith( '.jpg' ) && { type: 'jpeg', quality: 86 } ), ...( clip && { clip, fullPage: ! admin } ) } );
await browser.close();
JS
```

For a pattern, change these. This is `p-section-row.jpg`:

```js
const file = 'release/p-section-row.jpg';
const show = [ '#shot' ];
const [ edge, least ] = [ 0, 0 ];
const pattern = 'gunnr/section-row';
const css = 'header,footer{display:none!important}';
```

Attach the picture to the pull request. `release/` is not in Git. A maintainer takes it again for the website after the release.

### Check a picture

1. Look at it at full size, and at 700 pixels wide, which is how wide a page shows it. The labels that the step names can be read.
2. Compare every label with the text of the page and with the alternative text.
3. Go through the rules above, from the first to the last.
4. Compare the size: `file release/t-article.jpg` says how many pixels it has. The width of the window times the density is the most it can be.
5. Put it beside its neighbors on the same page of the website. Same style, same site, same people.

### For maintainers

The scripts for the pictures are in the repository of the website. After the release, raise the version there first. For a branch that is not released, fetch it from a checkout. Then name one picture or several, by the start of their names:

```sh
GUNNR_FROM=/path/to/gunnr GUNNR_REF=my-branch npm run sources -- gunnr
npm run pictures -- p-section-row
npm run build    # fails on a picture that is missing
```

The script says which pictures it could not take. It does not see an ugly crop, so check each one as above.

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
| `feat!:`, or `BREAKING CHANGE:` in the footer | A major version |
| `docs:`, `test:`, `refactor:`, `style:`, `build:`, `ci:`, `chore:` | Nothing |
| Any type with the scope `demo` or `site` | Nothing |

- The subject has at most 72 characters, starts with a small letter and has no period at the end.
- The subject of a `fix` or `feat` is a line in the public changelog. Write it for the people who use the theme: what they notice, not what you did.
- One change in one commit, with its tests and docs.
- Open the pull request against `main`. Say what changes for people, and list what you did not test. The branch can have any name.
- When people can see the change, attach a picture from before and one from after to the pull request. Take the first on `main` with the same values. These are for the review, so do not commit them.

[Releasing](README.md#releasing) is for the maintainers.

## Do not

- Raise a version, or write one into a file. The release does it.
- Edit `CHANGELOG.md`, or the changelog in `readme.txt`. The release writes both.
- Push to `release` or `alpha`, or create a tag. Each publishes a version.
- Edit a generated file by hand.
- Name or hint at a real club, league, player, brand, company, band or person, in code, tests, demo, docs or pictures.
- Raise the lowest version of WordPress or PHP. Open an issue instead.
- Commit secrets, addresses of your own sites or folders of your tools.
