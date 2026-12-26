# Demo site

Gunnr, the magazine, covers the fictional Seaboard League from the fictional city of Port Ellery, whose team is top of the table and the reigning champion. Every club, player, coach, writer and place is made up. `demo/` is listed in `.distignore` and is not part of a release.

## Seed an env

Use a WordPress site with no content of its own, with this theme available as `wp-content/themes/gunnr`. Replace `<container>` with the env's container name. In a Newspack workspace env the theme is linked in with `docker exec <container> /var/scripts/link-repos.sh`.

```sh
docker exec <container> sh -c "cd /var/www/html && wp plugin deactivate --all --allow-root && wp plugin install simple-local-avatars --allow-root && wp theme activate gunnr --allow-root"
docker exec <container> sh -c "cd /var/www/html && wp eval-file wp-content/themes/gunnr/demo/seed.php --allow-root"
```

To seed again, run only the second line. It restores the demo content and creates no duplicates. It overwrites edits made in wp-admin to the items it created, so make lasting changes in the files here.

The authors' photos need [Simple Local Avatars](https://wordpress.org/plugins/simple-local-avatars/). The seed activates it. Without it, the seed warns and carries on without photos.

## Add a live match

The demo is complete without it.

This needs the [Gaffr](https://github.com/thomasguillot/gaffr) plugin, active, and goes on top of the site: run `seed.php` first.

```sh
docker exec <container> sh -c "cd /var/www/html && wp plugin activate gaffr --allow-root"
docker exec <container> sh -c "cd /var/www/html && wp eval-file wp-content/themes/gunnr/demo/seed-gaffr.php --allow-root"
```

It adds *Live: Lakemont Athletic v Port Ellery*, with a live blog of 20 entries, a scoreboard that follows it, a timeline, stats and line-ups. The report on the Fort Adeline match and the League Table page change to Gaffr's blocks. Running it again starts the live match over, as if it had kicked off 82 minutes ago, and creates no duplicates. Without the plugin it does nothing.

Once it has run, `seed.php` keeps Gaffr's versions, so the two can be run again in either order. To go back to the site without Gaffr, deactivate the plugin and run `seed.php`: it restores the core blocks and sets the live match to draft.

## What the site contains

- 33 stories in eight sections, dated November 6 to December 23, 2026, three of them sticky and four with the Long Read template. All but a few are about soccer; Off the Field holds food, film and travel.
- Five writers with photos and biographies, and seven comments on four stories.
- Pages: Home (front page), Latest (posts page), About, Contact, Newsletter, League Table and Fixtures.
- One navigation menu with the eight sections.
- The default "Hello world!" post, "Sample Page" and any other published navigation menu are set to draft.
- Posts and pages of an earlier version of the demo go to the trash.

The voice is US English, calm and a little dry: soccer and field, with match, club and league where the game uses them.

## Facts to keep straight

- Last season: 28 matches, Port Ellery 63 points, Fort Adeline 61, Lakemont Athletic 55. The title was won on the last day, May 17, 2026, 2–1 at home to Bell River, by Cal Osterman in the 84th minute. It was the first since 1987.
- This season, after matchday 17 of 28: Port Ellery 37 points (11 won, 4 drawn, 2 lost, goals 36:18), Lakemont Athletic 34, Fort Adeline 32.
- The two defeats: 1–0 at Lakemont in September and at Fort Adeline in early November.
- The last five: 1–1 at Three Pines, 4–0 against Ashgrove, 0–0 at Saltmarsh, 1–0 at Bell River, 3–2 against Fort Adeline.
- Next: Lakemont Athletic away on December 27, matchday 18. The live match is that one.

## Files

| Path | What it holds |
| --- | --- |
| `seed.php` | Creates and updates the site |
| `seed-gaffr.php` | Adds the live match and Gaffr's blocks. Runs after `seed.php` |
| `helpers.php` | What the two seeds share |
| `content/data.php` | Titles, authors, dates, sections, tags, excerpts, comments and menu |
| `content/pages/`, `content/posts/` | Block markup, one file per page or story, named by slug |
| `content/gaffr/` | The live match, in `data.php`, and the markup that replaces a story or page when Gaffr is in use |
| `media/` | The pictures |
| `media/avatars/` | Author photos. These are photographs, not rendered from `media-src/` |
| `media-src/` | One HTML source per picture, and the stylesheet and the drawing helpers they share |
| `render-media.sh` | Renders the sources to `media/` |
| `static-export-switch.php` | A must-use plugin that shows the site in another style on request |
| `export-static.py` | Saves the site as plain files |

In the block markup, `{{url:slug}}` is replaced by a page's address, and `{{image_url:name}}`, `{{image_id:name}}` and `{{image_alt:name}}` by the matching picture from `media/`. Stories and pages hold copies of the theme's pattern markup; a change to a pattern does not reach them.

## Pictures

The pictures are drawn in SVG by a few lines of script and rendered at 1800 x 1200. `gunnr-parts.js` holds what they share: players in a few poses, a ball, crowds, a cup, lamp towers, water and dot screens. Keep to the palette in `gunnr-parts.css`, and to people, places and things that belong to no real club or brand. Apart from two painted numbers the pictures hold no lettering, so they do not depend on the theme's fonts.

```sh
demo/render-media.sh
demo/render-media.sh champions fog
```

The first line renders every picture, the second only the ones named. Rendering needs Google Chrome or Chromium; set `CHROME` if the script does not find it. Then run the seed, which replaces a picture in the media library when its file has changed. The alternative texts are in `content/data.php`.

Three pictures are also in the theme, smaller, as `assets/images/harbor.jpg` (from `night-ferry`), `market.jpg` (from `market-roof`) and `street.jpg` (from `bus-stop`). The Photo Essay pattern uses them; the first two are not in the demo itself.

## Look at a style without saving it

The seed puts `static-export-switch.php` in `wp-content/mu-plugins/`. A request with the cookie `wp_static_export=citrus` gets the site in that style; `signal`, `signal-night`, `gazette`, `gazette-day` and so on work the same. Add `.nolive`, or send it alone, to leave out the live match. It saves nothing, and visitors see the site as before. Anyone who sends the cookie gets the same view, so keep it to demo sites.

## Static copy

[`export-static.py`](export-static.py) saves the running demo, as a signed-out visitor sees it, as plain files for a static host. It needs Python 3 only.

```sh
demo/export-static.py https://gunnr.test https://gunnr.example.com --style gazette --search goal
```

The first address is the demo site, the second the address the copy will be served from. The files go to `demo/.export/`, which Git ignores. `--style` picks a style; without it the copy shows the one the site has saved. The live match is left out, because its page asks the server for news; the report and the league table keep Gaffr's blocks, which need no server. The script stops with an error if a live blog is still in the copy. Every search opens one sample results page. The comment form is shown with its button disabled, and every page asks search engines not to index it. The script only writes files; publishing them is a separate step.

## Try it locally in Playground

```sh
npx @wp-playground/cli@latest server --blueprint=demo/blueprint-local.json --mount=.:/wordpress/wp-content/themes/gunnr
```

[`blueprint-local.json`](blueprint-local.json) does what `../blueprint.json` does with your checkout in place of GitHub. A change to the steps in one needs the same change in the other.

## Credits

The author photos in `media/avatars/` are from Pexels and are used under the [Pexels License](https://www.pexels.com/license/). They are part of the demo only, not of the shipped theme. They show real people who have no connection with the fictional ones named here.

| Used for | Photographer | Photo |
| --- | --- | --- |
| June Halloran | Andrea Piacquadio | https://www.pexels.com/photo/woman-in-black-crew-neck-shirt-wearing-silver-framed-eyeglasses-3765151/ |
| Marisol Quint | Daniel & Hannah Snipes | https://www.pexels.com/photo/professional-headshot-of-smiling-woman-in-black-top-30004320/ |
| Theo Varley | Daniel & Hannah Snipes | https://www.pexels.com/photo/professional-headshot-of-smiling-businessman-30004315/ |
| Wes Calloway | Christoph Sixt | https://www.pexels.com/photo/professional-portrait-of-a-smiling-man-in-business-attire-29856511/ |
| Anika Dessai | Jeff Denlea | https://www.pexels.com/photo/close-up-shot-of-a-woman-smiling-8095706/ |
