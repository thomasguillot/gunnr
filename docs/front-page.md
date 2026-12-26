# How the front page works

What shows where, and how to change it.

This page is for editors. After it, you can lead with the story you want and choose the sections. You do not have to build anything: publish stories, and the page fills itself.

<!-- site: Picture name="front" -->

## The order of the page

1. **The lead.** Your newest sticky story, or the newest story when none is sticky.
2. **Latest stories.** The five newest after the lead, numbered.
3. **Your most used category**, as a row with one large story and four small ones.
4. **A long read** across the whole page.
5. **Your next two categories**, one as cards and one as columns.
6. **Opinion**, with the portraits of the writers.
7. **More stories**, the eight newest with their dates, beside the **Editor’s picks**.

## Choose the lead and the picks

Make a story sticky. The newest sticky story leads the page. The others become the editor’s picks, and the newest stories fill the free places there.

1. Open the story and choose **Status** in the sidebar.
2. Check **Sticky**, then save.

<!-- site: Picture name="sticky" -->

To take a story off the front page again, clear the box. Sticky stories also come first on the page that lists all your stories.

## Choose the sections

The category rows take your most used categories in turn. When two are used as often, the alphabet decides. The default category, usually Uncategorized, is left out.

Opinion and long reads look at the category’s slug, which is the short name in its address. You can see it under **Posts**, **Categories**.

| Row | Slugs it looks for, in this order |
| --- | --- |
| Opinion | `opinion`, `columns`, `comment`, `op-ed`, `editorials` |
| Long read | `long-reads`, `features`, `essays`, `stories`, `interviews` |

Each row takes the first one it finds. Without one, the row is left out.

### Pick a category yourself

1. Go to **Appearance**, **Editor**, **Templates** and open **Front Page**. Click the page to edit it.
2. Click a story in the row, then choose **Edit pattern** in the sidebar.
3. Select the Query Loop block. List View helps to find it.
4. In the sidebar, under **Filters**, change **Categories**.
5. Change the heading and the link beside it as well. They do not follow the category.
6. Save.

<!-- site: Picture name="category" -->

The first row has two Query Loop blocks, one for the large story and one for the small ones. Change both.

Once you save the template, the page keeps the categories it had at that moment. New ones no longer appear by themselves. To go back to the automatic page, open **Templates**, find **Front Page**, open its **Actions** menu and choose **Reset**.

## When a story does not show twice

A story shown with its picture is not shown with a picture again further down. The numbered list and **More stories** are different: they are for headlines, so a story can be there and in its section.

## With only a few stories

Gunnr leaves out rows that would only repeat what is above.

| Stories on the site | What shows |
| --- | --- |
| None | “No stories yet.” |
| 1 | The lead, across the whole page |
| 2 to 4 | The lead, and the others beside it |
| 5 or 6 | The section rows as well |
| 7 or more | Everything, with More stories, and the picks when there are stories left for them |

The picks leave out every story that the page has shown with a picture. On a small site that can be all of them, and then their heading is left out too.

## Add your own content

Set a static page as your home page under **Settings**, **Reading**. The magazine front page stays, and the content of that page appears after the first category row. It is a good place for a table, a notice or a list of events.

## Offer a newsletter

Publish a page with the slug `newsletter`. A box that links to it appears under the editor’s picks.

## What you see in the editor

The editor shows the same lead, latest stories and picks as the site. It loads each list on its own, so a category row can repeat a story there that the site leaves out.

If the home page is the shop page of WooCommerce, your products show instead of the magazine front page.
