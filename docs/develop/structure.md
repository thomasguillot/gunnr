# How the theme is built

Where things are, and what writes what.

This page is for developers. After it, you can find the file behind anything you see, and change it without the next build undoing your work.

## Two scripts write most of it

There is no bundler. The folder is the theme, and you can edit the CSS and the PHP functions directly. The rest is written by two Python scripts:

| Script | Writes |
| --- | --- |
| `bin/build-theme-json.py` | `theme.json` and everything in `styles/` |
| `bin/build-patterns.py` | `patterns/`, `templates/` and `parts/`. The full pages are in `bin/page_patterns.py`, which it runs |

Do not edit those files by hand. The next run overwrites them, and deletes files it did not write. Change the script, then run it from the theme folder:

```sh
python3 bin/build-theme-json.py
python3 bin/build-patterns.py
```

They need Python 3.10 or later and nothing else. `npm run build` runs both.

## Where to look

- **A color, a font, a size or a space:** `theme.json`, so `bin/build-theme-json.py`.
- **The blocks on a page:** the pattern behind its template. A template is one line that points to a pattern, and those patterns start with `hidden-`.
- **Something `theme.json` cannot express:** `style.css`.
- **Which stories a list shows:** `functions.php`.
- **The full pages:** `bin/page_patterns.py` for the blocks, `assets/css/pages.css` for what `theme.json` cannot say, and `inc/pages.php`.
- **The blocks of Gaffr:** `assets/css/gaffr.css`, which only loads with that plugin. Their type, and that of the results of Gaffr Racing, is in `gaffr()` in `bin/build-theme-json.py`.

The [README](../../README.md#structure) has the full list, with every function, the classes that `functions.php` reads and the places a story list can have.

## How a style works

Each color holds two values, the one of the page and its reverse, with the CSS function `light-dark()`. A style says which of CSS’s two color schemes its page uses. The section style **Ink** switches to the other one, and everything inside follows.

Shapes and type are custom properties too, such as `--wp--custom--shape--radius`. So a block never needs a rule for one style.

## How the front page finds its stories

A Query Loop block can say which place it has, in the `gunnr` key of its `query`: `lead`, `latest`, `fresh`, `picks` and so on. The theme then adds what WordPress cannot do itself: leave out stories that the page has already shown, and put sticky stories first without going over the number asked for. What an editor sets in the block still counts.

A row that finds no story is left out, heading included.

## How a full page works

Every section of a full page has the class `gunnr-page-part`. When one is printed, `inc/pages.php` asks for `assets/css/pages.css`, so other pages do without it. The editors always load it.

The first section also has `gunnr-opening`. While it is the first block of a page and holds a level 1 heading, `gunnr_leave_out_page_title()` puts the template Page, No Title ahead of Pages, so that the page has one main heading. A template picked for the page, or made for its address, comes first, and a page behind a password keeps its title. It looks for the class and not for any heading at the top, so pages from before these patterns stay as they are.

In Event Page, Program the prices come before the program, because a phone shows them first. On wide screens the stylesheet puts them at the end of the line.

## Work on it

While you work on patterns, set `WP_DEVELOPMENT_MODE` to `theme` in `wp-config.php`. Otherwise WordPress keeps the old ones in its cache.

`demo/` holds a site to work on. [Contribute](../CONTRIBUTING.md) says how to start it and which checks to run.
