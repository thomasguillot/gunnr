# Gunnr

A WordPress block theme for magazines and blogs, with a soccer soul. Headlines run across the lead picture in hoops, ranked lists carry shirt numbers, section headings hang from a line with a corner arc, and labels are scarves with a fringe. Under the metaphor it is a general magazine theme: no layout needs a match to make sense. No build step: the folder is the theme.

## Install

Copy or symlink this folder into `wp-content/themes/gunnr` and activate **Gunnr**. Needs WordPress 7.2 or later.

The front page fills itself:

- The lead is the newest sticky story, or the newest story when none is sticky.
- **Editor's picks** are the other sticky stories, topped up with the newest.
- Section rows take your most used categories in turn. The default category is left out.
- The opinion row looks for a category with the slug `opinion`, `columns`, `comment`, `op-ed` or `editorials`; the long read band for `long-reads`, `features`, `essays`, `stories` or `interviews`.
- A story shown with its picture is not shown with a picture again further down. The editor's preview does not do this, so it can show a story twice.
- When a static page is set as the front page, that page's content appears after the first section row.

Give a story the **Long Read** template for a full-width opener. Give a page the **Page, No Title** template when its content brings its own heading.

## Kits

Everything is under Appearance, Editor, Styles.

| Kit | Natural side | Colors | Type | Texture | Corners and labels |
| --- | --- | --- | --- | --- | --- |
| Home (the default) | Day | White, red, near-black | Program | Hoops | Square, labels with a fringe |
| Away | Night | Navy and pale gold | Broadsheet | Sash | Square, thin rules |
| Third | Night | Black and pink | Shirt Numbers | Dots | Round, pill labels |
| Banana | Day | Yellow and navy | Shirt Numbers | Chevrons | Square, pointed labels, thick rules |
| Grass | Night | Pitch green and chalk | Program | Mown stripes | Slightly round |
| Terrace | Day | Concrete gray and orange | Plain Speaking | Steps | Nearly square, thin rules |

Each kit also comes in its other side: Home, Night; Away, Day; Third, Day; Banana, Night; Grass, Day; Terrace, Night.

A kit sets everything. To mix, pick the kit first, then a palette (a kit's colors alone) or a type option (Program, Shirt Numbers, Broadsheet, Plain Speaking). A palette and a type option leave the rest of the kit alone.

Section styles for the Group block: **Kit Color**, **Pitch**, **Ink** (the kit's other side) and **Paper**. Everything inside follows. The class `gunnr-textured` adds the kit's texture to a section, and `gunnr-marked` draws pitch markings behind it.

### Add a kit

In `bin/build-theme-json.py`:

1. Add the colors to `KITS`, a light side and a dark side, in the order of `NAMES`, and say which side is natural.
2. Add the strip behind the lead story to `BANDS`. It must differ from `accent`, or the pennant in the header gets lost.
3. Add its texture, type, corners and label shape to `CUT`. A new texture goes in `TEXTURES`, drawn in `currentColor` and faint enough for text.
4. Run the script, then check contrast: 4.5:1 for `ink`, `muted` and `link` on `base` and `surface`, and for `accent-ink` on `accent` with the texture on top.
5. To use it with `demo/export-static.py --style`, add its name to `KITS` there.

## Structure

| Path | What it holds |
| --- | --- |
| `bin/build-theme-json.py` | Writes `theme.json` and everything in `styles/` |
| `bin/build-patterns.py` | Writes `patterns/`, `templates/` and `parts/` |
| `style.css` | What `theme.json` cannot express |
| `assets/css/gaffr.css` | Dresses the Gaffr plugin's blocks. Loaded only with the plugin |
| `functions.php` | Styles, pattern categories, and which stories the front page shows |
| `templates/`, `parts/` | One line each, pointing at a pattern |
| `patterns/hidden-*.php` | The content of the templates |
| `demo/` | The demo site |

Both scripts need Python 3 and nothing else. Run them from the theme folder, and do not edit their output by hand: the next run overwrites it and deletes files it did not write.

```sh
python3 bin/build-theme-json.py
python3 bin/build-patterns.py
```

While working on patterns, set `WP_DEVELOPMENT_MODE` to `theme` in `wp-config.php`, or WordPress keeps the old ones in its cache.

`bin/`, `demo/`, `blueprint.json` and this file are for development; `.distignore` lists what to leave out of a release zip.

`screenshot.png` (1200×900) is a capture of the demo's front page in the Home kit, signed out. Retake it when the design changes.

## Patterns

**Gunnr**: lead story with top five, lead story in kit color, section row, section cards, section columns, long read band, opinion row, latest and editor's picks, top five, story grid, story list, related stories, section heading, newsletter band, pull quote, photo essay, author card.

**Gunnr Match Day**: scoreline, league table, fixtures and results, line-up, timeline, stats comparison, form guide, people with numbers.

Two headers and two footers are under Replace in their template parts. The masthead header sets the site title across the page, so it suits a short name. The newsletter patterns hold buttons, not a form: put the block of your newsletter plugin in their place.

All of them are core blocks.

## Gaffr

[Gaffr](https://github.com/thomasguillot/gaffr) is a companion plugin with live blog and match blocks. Gunnr does not need it. With it active:

- `functions.php` loads `assets/css/gaffr.css` on the site and in the editor when the `gaffr/liveblog` block is registered. It sets the plugin's `--gaffr-*` properties from the kit, so its blocks follow every kit and section style.
- `theme.json` sets the type and text color of `gaffr/liveblog`, `gaffr/scoreboard`, `gaffr/timeline`, `gaffr/match-stats`, `gaffr/lineup`, `gaffr/form-guide`, `gaffr/player-card` and `gaffr/standings`. WordPress skips these while the plugin is not active.

## Try it in Playground

[Open Gunnr in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/thomasguillot/gunnr/main/blueprint.json). It runs in your browser with the demo content, and nothing is saved to a server.

The link works once this repository is public and `demo/` and `blueprint.json` are on `main`.

## Demo site

`demo/` seeds a fictional soccer magazine. See [demo/README.md](demo/README.md).

## Credits

Sofia Sans, Faustina and Big Shoulders are bundled under the SIL Open Font License. See `readme.txt`. The drawings were made for this theme. The demo's author photos are from Pexels; see [demo/README.md](demo/README.md#credits).

## License

GNU General Public License, version 2 or later, the same as WordPress. See `LICENSE`.
