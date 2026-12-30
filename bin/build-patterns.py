"""Writes every pattern, and the one-line templates and parts that wrap them.

Block markup is assembled from small helpers, so that the attributes in a block's
comment and its saved HTML cannot drift apart.
Run from the theme folder: python3 bin/build-patterns.py
(or pass another output folder as the first argument).
"""
import json
import os
import re
import sys

import page_patterns
import shop_patterns


def esc(s):
    return s.replace("\\", "\\\\").replace("'", "\\'")


def T(s):
    return "<?php esc_html_e( '%s', 'gunnr' ); ?>" % esc(s)


def X(s, context):
    return "<?php echo esc_html_x( '%s', '%s', 'gunnr' ); ?>" % (esc(s), esc(context))


def A(s):
    """A translated string as the whole value of a block attribute. finish() turns it into PHP that prints JSON."""
    return "@@%s@@" % s


def finish(markup):
    markup = re.sub(r'"@!(\w+)!@"', lambda m: "<?php echo $%s; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>" % m.group(1), markup)
    return re.sub(r'"@@(.+?)@@"', lambda m: "<?php echo serialize_block_attributes( __( '%s', 'gunnr' ) ); ?>" % esc(m.group(1)), markup)


def comment(name, attrs):
    return "<!-- wp:%s%s -->" % (name, " " + json.dumps(attrs, separators=(",", ":"), ensure_ascii=False) if attrs else "")


def d(name, **attrs):
    """A dynamic block, which saves no HTML."""
    if "c" in attrs:
        attrs["className"] = attrs.pop("c")
    return comment(name, attrs).replace(" -->", " /-->")


def wrap(name, inner):
    return "<!-- wp:%s -->\n%s\n<!-- /wp:%s -->" % (name, "\n\n".join(inner), name)


def cls(*parts):
    return " ".join(x for x in parts if x)


def preset(v):
    return "var(--wp--" + v[4:].replace("|", "--") + ")" if v.startswith("var:preset|") else v


def sp(slug):
    return "var:preset|spacing|" + slug


SIDES = ("top", "right", "bottom", "left")


class Box:
    """Collects a block's attributes, classes and inline style from one set of options."""

    def __init__(self, base="", c="", align=None, size=None, bg=None, pad=None, margin=None, gap=None, layout=None):
        a, k, css, st = {}, [base], [], {}
        if align:
            a["align"] = align
            k.append("align" + align)
        if c:
            a["className"] = c
        spacing = {}
        if margin:
            spacing["margin"] = margin
            css += ["margin-%s:%s" % (s, preset(margin[s])) for s in SIDES if s in margin]
        if pad:
            spacing["padding"] = pad
            css += ["padding-%s:%s" % (s, preset(pad[s])) for s in SIDES if s in pad]
        if gap is not None:
            spacing["blockGap"] = gap
        if spacing:
            st["spacing"] = spacing
        if st:
            a["style"] = st
        k.append(c)
        if bg:
            a["backgroundColor"] = bg
            k += ["has-%s-background-color" % bg, "has-background"]
        if size:
            a["fontSize"] = size
            k.append("has-%s-font-size" % size)
        if layout:
            a["layout"] = layout
        self.attrs, self.cls, self.css = a, cls(*k), ";".join(css)

    def html(self):
        return (' class="%s"' % self.cls if self.cls else "") + (' style="%s"' % self.css if self.css else "")


def p(text, c="", raw=False, **o):
    b = Box("", c, **o)
    return "%s\n<p%s>%s</p>\n<!-- /wp:paragraph -->" % (comment("paragraph", b.attrs), b.html(), text if raw else T(text))


def h(level, text, c="", raw=False, **o):
    b = Box("wp-block-heading", c, **o)
    a = {"level": level, **b.attrs} if level != 2 else b.attrs
    return "%s\n<h%d%s>%s</h%d>\n<!-- /wp:heading -->" % (comment("heading", a), level, b.html(), text if raw else T(text), level)


FLOW = {"type": "default"}
PAGE = {"type": "constrained"}
ROW = {"type": "flex", "flexWrap": "nowrap"}
WRAP = {"type": "flex", "flexWrap": "wrap"}
BETWEEN = {"type": "flex", "flexWrap": "wrap", "justifyContent": "space-between"}
APART = {"type": "flex", "flexWrap": "nowrap", "justifyContent": "space-between"}
ZERO = {"top": "0", "bottom": "0"}


def grid(count, minimum):
    return {"type": "grid", "columnCount": count, "minimumColumnWidth": minimum}


def narrow(size, side=None):
    return {"type": "constrained", "contentSize": size, **({"justifyContent": side} if side else {})}


def group(inner, c="", layout=None, tag="div", **o):
    b = Box("wp-block-group", c, layout=layout or FLOW, **o)
    a = {**({"tagName": tag} if tag != "div" else {}), **b.attrs}
    return "%s\n<%s%s>%s</%s>\n<!-- /wp:group -->" % (comment("group", a), tag, b.html(), "\n\n".join(inner), tag)


def column(inner, width=None, c="", **o):
    b = Box("wp-block-column", c, **o)
    a = {**({"width": width} if width else {}), **b.attrs}
    b.css = ";".join(x for x in (b.css, "flex-basis:" + width if width else "") if x)
    return "%s\n<div%s>%s</div>\n<!-- /wp:column -->" % (comment("column", a), b.html(), "\n\n".join(inner))


def columns(cols, c="", stacked=True, **o):
    if o.get("gap"):
        o["gap"] = {"top": o["gap"], "left": o["gap"]}
    b = Box(cls("wp-block-columns", "" if stacked else "is-not-stacked-on-mobile"), c, **o)
    a = {**({} if stacked else {"isStackedOnMobile": False}), **b.attrs}
    return "%s\n<div%s>%s</div>\n<!-- /wp:columns -->" % (comment("columns", a), b.html(), "\n\n".join(cols))


def button(text, c="", href="#"):
    a = {"className": c} if c else {}
    return '%s\n<div class="%s"><a class="wp-block-button__link wp-element-button" href="%s">%s</a></div>\n<!-- /wp:button -->' % (comment("button", a), cls("wp-block-button", c), href, T(text))


def buttons(items, c=""):
    b = Box("wp-block-buttons", c)
    return "%s\n<div%s>%s</div>\n<!-- /wp:buttons -->" % (comment("buttons", b.attrs), b.html(), "\n\n".join(items))


def ul(items, c=""):
    b = Box("wp-block-list", c)
    lis = "\n\n".join("<!-- wp:list-item -->\n<li>%s</li>\n<!-- /wp:list-item -->" % i for i in items)
    return "%s\n<ul%s>%s</ul>\n<!-- /wp:list -->" % (comment("list", b.attrs), b.html(), lis)


def table(head, rows, c="", caption=None, align=None, row_headings=False):
    """A cell that starts with a tag is markup already. The others are translated, unless they hold digits only."""
    b = Box("wp-block-table", c, align=align)
    a = {"hasFixedLayout": False, **b.attrs}
    first = '<th scope="row">%s</th>' if row_headings else "<td>%s</td>"

    def t(x):
        return x if x.startswith("<") or re.fullmatch(r"[\d\s]*", x) else T(x)

    th = "<thead><tr>%s</tr></thead>" % "".join("<th>%s</th>" % t(x) for x in head) if head else ""
    tb = "<tbody>%s</tbody>" % "".join("<tr>%s</tr>" % "".join((first if i == 0 else "<td>%s</td>") % t(x) for i, x in enumerate(r)) for r in rows)
    cap = '<figcaption class="wp-element-caption">%s</figcaption>' % T(caption) if caption else ""
    return '%s\n<figure class="%s"><table>%s%s</table>%s</figure>\n<!-- /wp:table -->' % (comment("table", a), b.cls, th, tb, cap)


def quote(text, cite, c="is-style-loud", **o):
    b = Box("wp-block-quote", c, **o)
    return "%s\n<blockquote%s>%s<cite>%s</cite></blockquote>\n<!-- /wp:quote -->" % (comment("quote", b.attrs), b.html(), p(text), T(cite))


def art(name, alt, ratio, c="", **o):
    """One of the drawings in assets/images/, as an Image block."""
    b = Box("wp-block-image", c, **o)
    k = b.cls + " size-full"
    a = {"aspectRatio": ratio, "scale": "cover", "sizeSlug": "full", "linkDestination": "none", **b.attrs}
    src = "<?php echo esc_url( get_theme_file_uri( 'assets/images/%s' ) ); ?>" % name
    return '%s\n<figure class="%s"><img src="%s" alt="<?php esc_attr_e( \'%s\', \'gunnr\' ); ?>" style="aspect-ratio:%s;object-fit:cover"/></figure>\n<!-- /wp:image -->' % (
        comment("image", a), k, src, esc(alt), ratio)


def query(inner, per, layout=FLOW, c="", key=None, tax=None, place=None, sticky="ignore", inherit=False, gap=None, align=None, after=None, order_c="", **extra):
    q = {"perPage": per, "pages": 0, "offset": 0, "postType": "post", "order": "desc", "orderBy": "date", "author": "", "search": "",
         "exclude": [], "sticky": "" if inherit else sticky, "inherit": inherit,
         **({"gunnr": "@!%s!@" % place if place else key} if place or key else {}),
         **({"taxQuery": "@!%s!@" % tax} if tax else {}), **extra}
    a = {"query": q, **({"align": align} if align else {}), **({"className": c} if c else {}), "layout": FLOW}
    ta = {**({"className": order_c} if order_c else {}), **({"style": {"spacing": {"blockGap": gap}}} if gap else {}), "layout": layout}
    t = "%s\n%s\n<!-- /wp:post-template -->" % (comment("post-template", ta), "\n\n".join(inner))
    return '%s\n<div class="%s">%s</div>\n<!-- /wp:query -->' % (comment("query", a), cls("wp-block-query", "align" + align if align else "", c), "\n\n".join([t] + (after or [])))


def picture(ratio="3/2", link=True, **o):
    return d("post-featured-image", **({"isLink": True} if link else {}), aspectRatio=ratio, **o)


def kicker():
    return d("post-terms", term="category", c="is-style-kicker")


def title(level=3, size=None, **o):
    return d("post-title", level=level, isLink=True, **({"fontSize": size} if size else {}), **o)


def excerpt(words=24, **o):
    return d("post-excerpt", excerptLength=words, showMoreOnNewLine=False, **o)


READ = d("post-time-to-read", displayAsRange=False)
BY = p(X("By", "before the name of an author"), "gunnr-by", raw=True)


def byline(avatar=False, read=False):
    parts = [d("avatar", size=40)] if avatar else []
    text = [group([BY, d("post-author-name", isLink=True)], layout=WRAP, gap="0 0.3rem"), d("post-date")] + ([READ] if read else [])
    return group(parts + [group(text, "gunnr-meta", layout=WRAP, gap="0 0.75rem")], "gunnr-byline", layout=ROW, gap="0.75rem")


def card(size="xl", ratio="3/2", level=3, section=True, with_excerpt=True):
    return group([picture(ratio), group(([kicker()] if section else []) + [title(level, size)] + ([excerpt(40)] if with_excerpt else []) + [byline()], "gunnr-card-text", gap=sp("20"))], "gunnr-card", gap="0.875rem")


def strip_story(size="lg", level=3):
    """A small story: text first, a picture at the end of the line. The stylesheet hides the excerpt while there is little room."""
    return group([group([title(level, size), excerpt(28), d("post-date")], "gunnr-card-text", gap="0.375rem"), picture("3/2")], "gunnr-strip", layout=ROW, gap=sp("30"))


def when(condition, inner, nested=False):
    """Blocks that a pattern only holds if a PHP condition is true. Inside another condition, the PHP is indented."""
    tab = "\t" if nested else ""
    return "%s<?php if ( %s ) : ?>\n%s\n%s<?php endif; ?>" % (tab, condition, inner, tab)


def head(text, link=None, condition=None):
    """A section heading under a rule, with a link at the other end."""
    inner = [h(2, text, "is-style-section", raw=text.startswith("<"))]
    if link:
        more = p(link, "gunnr-more", raw=True)
        inner.append(when(condition, more) if condition else more)
    return group(inner, "gunnr-head", align="wide", layout=BETWEEN, gap="0.5rem 1.5rem")


def space(slug):
    return "0" if slug == "0" else sp(slug)


def section(inner, c="", pad="70", gap="50", bottom=None):
    """A full-width band. Its margins are zero, so that bands with a background touch."""
    return group(inner, c, align="full", layout=PAGE, margin=ZERO, pad={"top": space(pad), "bottom": space(bottom or pad)}, gap=sp(gap))


def pick(var, row):
    """PHP that finds a category for a row: its name, its address and its query. The rows are in gunnr_front_section()."""
    pad = " " * len("_place")
    return "$gunnr_%s%s = gunnr_front_section( %s );\n$gunnr_%s_place = $gunnr_%s['place'];\n$gunnr_%s_tax   = $gunnr_%s['tax'];" % (var, pad, row, var, var, var, var)


def section_head(var):
    return head("<?php echo esc_html( $gunnr_%s['name'] ); ?>" % var,
                '<a href="<?php echo esc_url( $gunnr_%s[\'url\'] ); ?>"><?php echo esc_html( $gunnr_%s[\'more\'] ); ?></a>' % (var, var), "$gunnr_%s['url']" % var)


out = []


def pattern(slug, name, description, categories, keywords, body, setup="", width=1280, inserter=True, extra="", since="1.0.0"):
    lines = ["Title: " + name, "Slug: gunnr/" + slug]
    if categories:
        lines.append("Categories: " + ", ".join(categories))
    if keywords:
        lines.append("Keywords: " + keywords)
    if extra:
        lines.append(extra)
    lines.append("Viewport width: %d" % width if inserter else "Inserter: no")
    lines.append("Description: " + description)
    out.append((slug, "<?php\n/**\n%s\n *\n * @package Gunnr\n * @since Gunnr %s\n */\n\n%s?>\n%s\n" % (
        "\n".join(" * " + x for x in lines), since, setup + "\n\n" if setup else "", finish(body))))


MAG = ["gunnr"]
PARTS_OF = ["gunnr-story-parts"]

latest_five = query([group([picture("3/2", c="gunnr-numbered-picture"), title(3, "xl"), d("post-date")], "gunnr-headline", gap="0.375rem")], 5, key="latest", gap="0", order_c="gunnr-numbered")
lead = columns([
    column([query([group([
        picture("16/10", c="gunnr-lead-picture"),
        group([d("post-title", level=2, isLink=True, c="is-style-highlight")], "gunnr-highlight"),
        group([excerpt(34, c="is-style-lead"), byline(avatar=True, read=True)], "gunnr-lead-text", gap=sp("30")),
    ], "gunnr-lead", gap="0")], 1, key="lead", sticky="")], width="66.66%"),
    column([group([h(2, "Latest stories", "is-style-label"), latest_five], "gunnr-rail gunnr-filled", gap=sp("40"))], width="33.33%"),
], "gunnr-lead-row", align="wide", gap=sp("50"))

pattern("lead-story", "Lead Story with Latest Five", "The lead story with its headline on a block of color across the picture, beside a numbered list of the five newest stories.",
        MAG + ["query", "posts"], "hero, lead, front page, latest stories, newest, numbered, magazine", group([lead], "gunnr-lead-band gunnr-filled", align="full", layout=PAGE, margin=ZERO, pad={"bottom": sp("30")}))

pattern("lead-split", "Lead Story in Color", "One story on the main color of the style: a poster headline beside a tall picture.",
        MAG + ["query", "posts", "banner"], "hero, lead, feature, poster, magazine",
        section([query([columns([
            column([d("post-terms", term="category", c="is-style-label"), d("post-title", level=2, isLink=True, c="is-style-poster"), excerpt(30, c="is-style-lead"), byline(read=True)], width="55%", gap=sp("30")),
            column([picture("4/5")], width="45%"),
        ], "gunnr-split", gap=sp("60"))], 1, key="lead", sticky="", align="wide")], "is-style-section-color gunnr-textured"))

pattern("section-row", "Section Row", "A section of the magazine, chosen from its most used categories: one large story and four small ones.",
        MAG + ["query", "posts"], "section, category, stories, news, row",
        section([section_head("row"), columns([
            column([query([card("xxl", section=False)], 1, place="gunnr_row_place", tax="gunnr_row_tax")], width="58%"),
            column([query([strip_story()], 4, place="gunnr_row_place", tax="gunnr_row_tax", gap="0", order_c="gunnr-ruled")], width="42%"),
        ], "gunnr-row-columns", align="wide", gap=sp("50"))], "gunnr-filled"), setup=pick("row", 0))

pattern("section-cards", "Section Cards", "A section of the magazine as four cards in a row, on the paper color.",
        MAG + ["query", "posts"], "section, category, stories, grid, cards",
        section([section_head("cards"), query([card("lg", "4/5", section=False, with_excerpt=False)], 4, layout=grid(4, "8rem"), place="gunnr_cards_place", tax="gunnr_cards_tax", gap="1.25rem", align="wide", order_c="gunnr-fit")], "is-style-section-paper gunnr-filled"), setup=pick("cards", 1))

pattern("section-columns", "Section Columns", "A section of the magazine as three columns of text and pictures, divided by hairlines.",
        MAG + ["query", "posts"], "section, category, stories, columns, dense",
        section([section_head("columns"), query([card(section=False)], 3, layout=grid(3, "17rem"), place="gunnr_columns_place", tax="gunnr_columns_tax", gap=sp("50"), align="wide", order_c="gunnr-divided gunnr-fit")], "gunnr-filled"), setup=pick("columns", 2))

pattern("long-read", "Long Read Band", "A long read across the whole page in the main color of the style, with a poster headline under a wide picture.",
        MAG + ["query", "posts", "banner"], "feature, long read, essay, band, full width",
        section([query([group([
            picture("21/9", c="gunnr-band-picture"),
            columns([
                column([d("post-terms", term="category", c="is-style-label"), title(2, None, c="is-style-poster")], width="62%", gap=sp("30")),
                column([excerpt(40, c="is-style-lead"), byline(avatar=True, read=True)], width="38%", gap=sp("30"), c="gunnr-end"),
            ], gap=sp("60")),
        ], "gunnr-band", gap=sp("40"))], 1, place="gunnr_feature_place", tax="gunnr_feature_tax", align="wide")], "is-style-section-color gunnr-textured gunnr-filled"), setup=pick("feature", "'feature'"))

pattern("opinion", "Opinion Row", "Four columns with the portraits of their writers.",
        MAG + ["query", "posts"], "opinion, columns, columnists, authors, portraits",
        section([section_head("opinion"), query([group([
            d("avatar", size=96), group([d("post-author-name", isLink=True), title(3, "xl")], gap="0.25rem"), excerpt(40),
        ], "gunnr-opinion", gap=sp("30"))], 4, layout=grid(4, "15rem"), place="gunnr_opinion_place", tax="gunnr_opinion_tax", gap=sp("50"), align="wide", order_c="gunnr-divided")], "is-style-section-paper gunnr-filled"), setup=pick("opinion", "'opinion'"))

more = query([group([d("post-date"), group([kicker(), title(3, "lg")], gap="0.25rem"), d("post-author-name", isLink=True)], "gunnr-dated")], 8, key="more", gap="0", order_c="gunnr-ruled")
picks = query([group([title(3, "lg"), byline()], "gunnr-headline", gap="0.25rem")], 4, key="picks", sticky="only", gap="0", order_c="gunnr-ruled")
pattern("more-and-picks", "More Stories and Editor’s Picks", "More of your stories as a dated list. It goes on after the lead and the latest five, beside a rail with the other stories you have made sticky. A site with a page at the address “newsletter” gets a box that links to it.",
        MAG + ["query", "posts"], "latest, newest, list, sidebar, rail, picks, newsletter",
        section([columns([
            column([head("More stories"), more], width="64%", gap=sp("30")),
            column([group([h(2, "Editor’s picks", "is-style-label"), picks], "gunnr-rail gunnr-filled", gap=sp("40")),
                    when("$gunnr_newsletter", group([h(2, "Get the newsletter", size="xxl"), p("Our best stories, in your inbox."), buttons([button("Sign up", href="<?php echo esc_url( $gunnr_newsletter ); ?>")])], "is-style-section-color gunnr-textured", pad={s: sp("40") for s in SIDES}, gap=sp("30")))], width="36%", gap=sp("60")),
        ], align="wide", gap=sp("60"))], "gunnr-filled"), setup="$gunnr_newsletter = get_page_by_path( 'newsletter' );\n$gunnr_newsletter = $gunnr_newsletter && 'publish' === $gunnr_newsletter->post_status ? get_permalink( $gunnr_newsletter ) : '';")

pattern("latest-five", "Latest Five", "The five newest stories, numbered with large numerals.",
        MAG + ["query", "posts"], "latest, newest, list, numbers, numbered",
        group([h(2, "Latest stories", "is-style-label"), latest_five], "gunnr-rail gunnr-filled", gap=sp("40")), width=480)

pattern("story-grid", "Story Grid", "Six stories as a grid of cards with excerpts.",
        MAG + ["query", "posts"], "grid, cards, stories, posts",
        query([card()], 6, layout=grid(3, "17rem"), gap=sp("60"), align="wide"))

pattern("story-list", "Story List, Compact", "Nine headlines in three ruled columns, without pictures.",
        MAG + ["query", "posts"], "list, headlines, compact, dense, text",
        query([group([kicker(), title(3, "lg"), d("post-date")], gap="0.25rem")], 9, layout=grid(3, "17rem"), gap="0", align="wide", order_c="gunnr-ruled"))

pattern("related", "Related Stories", "Three stories from the same section as the one being read. In other places, the latest three.",
        MAG + ["query", "posts"], "related, more, next, read next",
        section([head("More from this section"), query([card("lg", section=False, with_excerpt=False)], 3, layout=grid(3, "15rem"), key="related", gap=sp("40"), align="wide", order_c="gunnr-fit", excludeCurrent=True)], "is-style-section-paper gunnr-filled"))

pattern("section-heading", "Section Heading", "A heading under a rule, and a link at the other end.",
        MAG + ["text"], "heading, title, section, rule, label", head("Around town", '<a href="#">%s</a>' % T("All stories")))

pattern("newsletter", "Newsletter Band", "A sign-up band in the main color of the style. The button is a link: put the sign-up form of your newsletter plugin in its place. The texts are samples: replace them with yours.",
        MAG + ["call-to-action", "banner"], "newsletter, email, subscribe, sign up, band",
        section([columns([
            column([h(2, "One email, every Friday", "is-style-poster")], width="58%"),
            column([p("The week’s best stories, the ones we argued about and what to do this weekend. Leave whenever you like.", "is-style-lead"), buttons([button("Get the newsletter"), button("Read the last one", "is-style-outline")]), p("Replace these buttons with the form of your newsletter plugin.", "is-style-small")], width="42%", c="gunnr-end", gap=sp("30")),
        ], align="wide", gap=sp("60"))], "is-style-section-color gunnr-textured"))

pattern("pull-quote", "Pull Quote", "A loud quote between two rules, with its speaker. The texts are samples: replace them with yours.",
        MAG + ["testimonials", "text"], "quote, pull quote, citation, interview",
        quote("We stopped asking who was missing and started asking who was here.", "The director, after opening night", align="wide"))

pattern("photo-essay", "Photo Essay", "A wide picture and two smaller ones, with a caption column that reads as a story. The texts and pictures are samples: replace them with yours.",
        MAG + ["gallery"], "photos, gallery, essay, pictures, captions",
        section([
            group([p("Photo essay", "is-style-label"), h(2, "A morning at the harbor", "is-style-poster")], align="wide", gap=sp("30")),
            art("harbor.jpg", "Drawing of a ferry crossing a harbor at night", "21/9", align="wide"),
            columns([
                column([p("The first boat leaves at six. By then the fish has been sold and the coffee has been made twice.", "is-style-lead"), p("Replace the pictures with your own and keep the captions short: where, when, who.", "is-style-small")], width="33.33%", gap=sp("30")),
                column([art("market.jpg", "Drawing of the roof trusses of a market hall over striped stalls", "4/3")], width="33.33%"),
                column([art("street.jpg", "Drawing of a red bus on a winding road between colored map pins", "4/3")], width="33.33%"),
            ], align="wide", gap=sp("40")),
        ], "is-style-section-ink"))

pattern("author-card", "Author Card", "A writer: initials, name, a short biography and a link to their stories. The texts are samples: replace them with yours.",
        MAG + ["team", "about"], "author, writer, biography, profile, staff",
        group([p('<span aria-hidden="true">%s</span>' % X("NW", "initials of: Name of the writer"), "gunnr-initials", raw=True), group([h(3, "Name of the writer", size="xl"), p("Covers the city, the money behind it and the people who sweep up after. Has lived on the same street since 2009."), p('<a href="#">%s</a>' % T("All stories by this writer"), "is-style-small", raw=True)], gap=sp("20"))],
              "gunnr-author", layout=ROW, gap=sp("40")), width=720)

pattern("timeline", "Timeline", "Moments in order, each with its time. Any unit works: years, hours, chapters. The texts are samples: replace them with yours.",
        PARTS_OF + ["text"], "timeline, events, history, dates, chronology",
        group([head("How it happened"), table(None, [["1931", "The first ferry crosses the harbor, with eleven passengers and a goat."], ["1968", "The bridge opens. The night boat keeps running for the people who live by it."], ["2009", "The last night boat ties up in October."], ["2026", "The city finds the money, and the captain finds her old keys."]], "is-style-timeline")], gap=sp("40")), width=720)

pattern("fact-box", "Fact Box", "What a reader needs in a few lines: where, when, how much. The texts are samples: replace them with yours.",
        PARTS_OF + ["text"], "facts, info, details, practical, address, recipe, sidebar",
        group([h(2, "Good to know", "is-style-label"), table(None, [["Where", "Lantern Yard, east gate"], ["Open", "Thursday to Sunday, 8 AM to 2 PM"], ["Price", "Free, and $4 for a bag of pears"], ["Getting there", "Bus 9, or ten minutes on foot from the harbor"]], "is-style-facts")],
              "gunnr-panel", gap=sp("30")), width=720)

pattern("review", "Review", "A verdict with a score, the case for and against, and the details of the thing reviewed. The texts are samples: replace them with yours.",
        PARTS_OF + ["text"], "review, rating, score, stars, verdict, film, book, restaurant, album",
        group([
            group([p('4 <span class="gunnr-out-of">%s</span>' % T("out of 5"), "is-style-number", raw=True), group([h(2, "The verdict", "is-style-label"), p("A quiet film that trusts you to keep up. It is at its best when nobody is talking.", "is-style-lead")], gap=sp("30"))], "gunnr-verdict", gap=sp("40")),
            columns([
                column([h(3, X("For", "heading of the points in favor in a review"), raw=True, size="lg"), ul([T("The light, in every scene"), T("Two leads who listen to each other"), T("An ending that does not explain itself")], "is-style-ruled")], gap=sp("20")),
                column([h(3, X("Against", "heading of the points against in a review"), raw=True, size="lg"), ul([T("A slow first half hour"), T("One storm too many")], "is-style-ruled")], gap=sp("20")),
            ], gap=sp("40")),
            table(None, [["Director", "Name of the director"], ["Length", "104 minutes"], ["In theaters", "Friday"]], "is-style-facts"),
        ], "gunnr-panel gunnr-review", gap=sp("40")), width=720)


def figure(number, text):
    return group([p(number, "gunnr-figure", raw=bool(re.fullmatch(r"[\d\s]*", number))), p(text, "gunnr-figure-text")], "gunnr-key", gap=sp("20"))


pattern("key-figures", "Key Figures", "Three large numbers, each with a line that says what it counts. The texts are samples: replace them with yours.",
        PARTS_OF + ["text"], "numbers, figures, statistics, data, facts",
        group([figure("17", "years since the last night boat"), figure("$2.50", "for a crossing, the same as the bus"), figure("240", "passengers, and room for 30 bicycles")], "gunnr-keys", align="wide", layout=grid(3, "13rem"), gap=sp("40")))


def answer(question, reply):
    return group([h(3, question, size="lg"), p(reply)], "gunnr-answer", gap=sp("20"))


pattern("question-and-answer", "Questions and Answers", "An interview as questions and answers, with the questions in bold type. The texts are samples: replace them with yours.",
        PARTS_OF + ["text"], "interview, questions, answers, conversation, faq",
        group([
            answer("What did you miss most?", "The quiet after the engine stops. You hear the ropes, then the gulls, then somebody asking whether this is the right pier."),
            answer("And least?", "February."),
            answer("What should a first-time passenger know?", "Stand on the left going out and on the right coming back. The city looks better than it does from anywhere else, and it is out of the wind."),
        ], "gunnr-answers", gap="0"), width=720)

pattern("listings", "Listings", "What is on and when, as a table with dates, events and places. The texts are samples: replace them with yours.",
        PARTS_OF + ["text"], "listings, events, calendar, schedule, what is on, agenda, program",
        group([head("What’s on"), table(["Date", "Event", "Where"], [["Fri, Jan 8", "Late opening at the print museum", "Tallow Street"], ["Sat, Jan 9", "Winter market, with soup", "Lantern Yard"], ["Sat, Jan 9", "A concert for two pianos and a kettle", "Old Customs House"], ["Sun, Jan 10", "Harbor walk, three miles, dogs welcome", "Pier 4"]], "is-style-listings")], align="wide", gap=sp("30")))

WORDMARK = group([d("site-logo", width=56, shouldSyncIcon=False), d("site-title", level=0)], "gunnr-wordmark", layout=ROW, gap="0.5rem")
SEARCH = d("search", label=A("Site search"), showLabel=False, placeholder=A("Search"), buttonText=A("Search"), buttonPosition="button-only", buttonUseIcon=True, c="gunnr-header-search")
PAGES = d("page-list", c="gunnr-pages")
ACCOUNT_AND_CART = when("class_exists( 'WooCommerce' )", "\n\n".join([
    d("woocommerce/customer-account", displayStyle="icon_only", iconStyle="line", iconClass="wc-block-customer-account__account-icon"),
    d("woocommerce/mini-cart", miniCartIcon="bag", cartAndCheckoutRenderStyle="removed")]))


def nav(label, **o):
    return d("navigation", overlay="navigation-overlay", icon="menu", ariaLabel=A(label), **o)


pattern("header", "Header", "The site title on a block of color, the menu and a search button that opens a field.",
        ["header"], "", group([group([WORDMARK, group([nav("Menu", layout={"type": "flex", "justifyContent": "left"}, style={"spacing": {"blockGap": "1.5rem"}}), SEARCH, ACCOUNT_AND_CART], "gunnr-tools", layout=APART, gap=sp("40"))], "gunnr-bar-row", align="wide", layout=APART, gap=sp("40"))], "gunnr-header", align="full", layout=PAGE),
        extra="Block Types: core/template-part/header")

pattern("header-masthead", "Header, Masthead", "The site title across the page like a front cover, with the tagline above and the menu on a line below.",
        ["header"], "", group([
            group([d("site-tagline"), SEARCH, ACCOUNT_AND_CART], "gunnr-masthead-top", align="wide", layout=APART),
            group([d("site-title", level=0, c="gunnr-masthead-title")], "is-style-section-color gunnr-textured gunnr-masthead", align="full", pad={"top": "0", "bottom": "0"}),
            group([nav("Menu", layout={"type": "flex", "justifyContent": "center"}, style={"spacing": {"blockGap": "2rem"}})], "gunnr-masthead-nav", align="wide"),
        ], "gunnr-header-masthead", align="full", layout=PAGE, gap="0"),
        extra="Block Types: core/template-part/header")

pattern("navigation-overlay", "Navigation Overlay", "The small-screen menu in the main color of the style: the site title and a close button, the menu in poster type and a search field.",
        ["navigation"], "", group([
            group([d("site-title", level=0), d("navigation-overlay-close")], layout=APART),
            d("navigation", overlayMenu="never", showSubmenuIcon=False, submenuVisibility="always", layout={"type": "flex", "orientation": "vertical"}, style={"spacing": {"blockGap": "0"}}, ariaLabel=A("Menu")),
            d("search", label=A("Search from the menu"), showLabel=False, placeholder=A("Search"), buttonText=A("Search")),
        ], "is-style-section-color gunnr-textured gunnr-sheet", gap=sp("50")),
        extra="Block Types: core/template-part/navigation-overlay")

CREDIT = p("""
<?php
printf(
	/* translators: %s: WordPress link. */
	esc_html__( 'Built with %s', 'gunnr' ),
	'<a href="' . esc_url( __( 'https://wordpress.org', 'gunnr' ) ) . '" rel="nofollow">WordPress</a>'
);
?>
""", "is-style-small", raw=True)

SECTIONS = '%s\n<div class="wp-block-terms-query">%s</div>\n<!-- /wp:terms-query -->' % (
    comment("terms-query", {"termQuery": {"perPage": 8, "taxonomy": "category", "order": "desc", "orderBy": "count", "include": [], "hideEmpty": True, "showNested": False, "inherit": False}}),
    wrap("term-template", [d("term-name", isLink=True)]).replace("term-template -->", 'term-template {"className":"gunnr-sections"} -->', 1))

pattern("footer", "Footer", "The site title at poster size over three columns: about, the most used sections and the latest stories. Small print below.",
        ["footer"], "footer, sections, about, small print", section([
            columns([
                column([d("site-title", level=0, c="gunnr-footer-title"), d("site-tagline", c="gunnr-footer-line")], width="46%", gap=sp("30")),
                column([h(2, "Sections", "gunnr-footer-head"), SECTIONS], width="20%", gap=sp("30")),
                column([h(2, "Latest", "gunnr-footer-head"), d("latest-posts", postsToShow=4)], width="34%", gap=sp("30")),
            ], align="wide", gap=sp("60")),
            group([PAGES, CREDIT], "gunnr-small-print", align="wide", layout=BETWEEN, gap=sp("30")),
        ], "is-style-section-ink gunnr-footer", gap="60"),
        extra="Block Types: core/template-part/footer")

pattern("footer-simple", "Footer, Simple", "The site title, the menu and the credit, on one line when they fit.",
        ["footer"], "footer, simple, small", group([group([d("site-title", level=0), PAGES, CREDIT], "gunnr-small-print", align="wide", layout=BETWEEN, gap=sp("30"))], "gunnr-footer-simple", align="full", layout=PAGE, pad={"top": sp("40"), "bottom": sp("40")}),
        extra="Block Types: core/template-part/footer")

HEADER = d("template-part", slug="header", tagName="header")
FOOTER = d("template-part", slug="footer", tagName="footer")
BAND = {"align": "full", "layout": PAGE}


def ref(slug):
    return d("pattern", slug="gunnr/" + slug)


FULL_COLOR = {"style": {"color": {"duotone": "unset"}}}


templates = {}
EMPTY = section(['%s\n<div class="wp-block-query alignwide">%s</div>\n<!-- /wp:query -->' % (
    comment("query", {"query": {"perPage": 1, "pages": 0, "offset": 0, "postType": "post", "order": "desc", "orderBy": "date", "author": "", "search": "", "exclude": [], "sticky": "ignore", "inherit": False}, "align": "wide", "layout": FLOW}),
    wrap("query-no-results", [p("No stories yet.", "is-style-lead")]))], "gunnr-no-stories")
SLOT = "<?php if ( 'page' === get_option( 'show_on_front' ) ) : ?>\n%s\n<?php endif; ?>" % d("post-content", align="full", layout=PAGE, c="gunnr-front-content")


def template(slug, name, types, description, inner, setup="", files=None, header=HEADER, footer=FOOTER, main=True, frame=True):
    """A pattern with a whole page, and the templates that hold it. Without "frame" the header and footer are in the template itself."""
    parts = [group(["\n" + "\n\n".join(inner) + "\n"], tag="main", layout=PAGE, margin=ZERO, gap="0")] if main else inner
    pattern("hidden-" + slug, name, description, [], "", "\n\n".join([header, *parts, footer] if frame else parts), setup=setup, inserter=False, extra="Template Types: " + types if types else "")
    for f in [slug] if files is None else files:
        it = '<!-- wp:pattern {"slug":"gunnr/hidden-%s"} /-->\n' % slug
        templates[f] = it if frame else "\n".join([header + "\n", it, footer + "\n"])


template("front-page", "Front Page", "front-page, home", "The lead story and the five newest, then rows for the sections, a long read, the opinion columns, more stories and the editor’s picks.",
         [d("site-title", level=1, isLink=False, c="screen-reader-text"), when("$gunnr_empty", EMPTY), ref("lead-story"), ref("section-row"), SLOT, ref("long-read"), ref("section-cards"), ref("section-columns"), ref("opinion"), ref("more-and-picks")],
         setup="$gunnr_page  = 'page' === get_option( 'show_on_front' ) ? get_post( get_option( 'page_on_front' ) ) : null;\n$gunnr_empty = ! wp_count_posts()->publish && ( ! $gunnr_page || '' === trim( $gunnr_page->post_content ) );")

PAGING = '<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->\n<!-- wp:query-pagination-previous /-->\n\n<!-- wp:query-pagination-numbers /-->\n\n<!-- wp:query-pagination-next /-->\n<!-- /wp:query-pagination -->'


def nothing(text):
    return wrap("query-no-results", [p(text, "is-style-lead")])


def story_lines(when_empty):
    return query([group([d("post-date"), group([kicker(), title(2, "xl"), excerpt(40), d("post-author-name", isLink=True)], "gunnr-card-text", gap="0.375rem"), picture("3/2")], "gunnr-line")], 10, inherit=True, gap="0", align="wide", order_c="gunnr-ruled", after=[PAGING, nothing(when_empty)])


EMPTY_LIST = "No stories here yet."

pattern("hidden-story-front", "Section Front Stories", "The stories of the current query: the first two large, the rest as a grid of cards.", [], "", group([
    query([card(level=2)], 10, layout=grid(3, "17rem"), inherit=True, gap=sp("60"), align="wide", order_c="gunnr-front", after=[PAGING, nothing(EMPTY_LIST)]),
], pad={"top": sp("60"), "bottom": sp("80")}, **BAND), inserter=False)

pattern("hidden-story-lines", "Story Lines", "The stories of the current query as a ruled list with dates and small pictures.", [], "", story_lines(EMPTY_LIST), inserter=False)

pattern("hidden-search-lines", "Search Lines", "The stories that a search found, as a ruled list with dates and small pictures.", [], "", story_lines("Nothing found. Try another word."), inserter=False)

template("index", "Blog Home", "index, home", "All stories as a dated list.", [
    group([h(1, "All stories", "is-style-poster", align="wide"), ref("hidden-story-lines")], pad={"top": sp("60"), "bottom": sp("80")}, gap=sp("50"), **BAND)])

template("archive", "Section Front", "archive", "A section: its name at poster size on the main color of the style, its description, then its stories.", [
    section([group([d("query-title", type="archive", showPrefix=False, level=1), d("term-description")], "gunnr-front-title", align="wide", gap=sp("30"))], "is-style-section-color gunnr-textured gunnr-section-front", pad="60"),
    ref("hidden-story-front")])

template("author", "Author", "author", "A writer: portrait, name and biography, then their stories.", [
    section([group([d("avatar", size=160), group([p("Writer", "is-style-label"), d("query-title", type="archive", showPrefix=False, level=1), d("post-author-biography")], gap=sp("30"))], "gunnr-writer", align="wide", layout=ROW, gap=sp("50"))], "is-style-section-paper", pad="60"),
    group([ref("hidden-story-lines")], pad={"top": sp("50"), "bottom": sp("80")}, **BAND)])

template("search", "Search", "search", "A large search field, the words searched for and the stories found.", [
    group([group([d("query-title", type="search", level=1), d("search", label=A("Search stories"), showLabel=False, placeholder=A("Search stories"), buttonText=A("Search"))], align="wide", gap=sp("40")), ref("hidden-search-lines")], pad={"top": sp("60"), "bottom": sp("80")}, gap=sp("60"), **BAND)])

template("404", "Not Found", "404", "The not-found page: a large number, a search field and the latest headlines.", [
    section([group([p('<span aria-hidden="true">404</span>', "is-style-number", raw=True), h(1, "This page is not here", "is-style-section"), p("It has moved, or the address has a typo. Search for it, or read one of the stories below.", "is-style-lead"),
                    d("search", label=A("Search stories"), showLabel=False, placeholder=A("Search stories"), buttonText=A("Search"))], align="wide", layout=narrow("44rem", "left"), gap=sp("40"))], "is-style-section-deep gunnr-textured"),
    section([head("Latest stories"), ref("story-list")])])

AUTHOR = group([d("avatar", size=96), group([d("post-author-name", isLink=True), d("post-author-biography")], gap="0.25rem")], "gunnr-author", layout=ROW, gap=sp("40"))
COMMENTS = """<!-- wp:comments {"className":"gunnr-comments"} -->
<div class="wp-block-comments gunnr-comments"><!-- wp:comments-title {"level":2} /-->

<!-- wp:comment-template -->
%s
<!-- /wp:comment-template -->

<!-- wp:comments-pagination -->
<!-- wp:comments-pagination-previous /-->

<!-- wp:comments-pagination-next /-->
<!-- /wp:comments-pagination -->

<!-- wp:post-comments-form /--></div>
<!-- /wp:comments -->""" % group([d("avatar", size=48), group([group([d("comment-author-name"), d("comment-date")], layout=WRAP, gap="0 0.75rem"), d("comment-content"), group([d("comment-reply-link"), d("comment-edit-link")], layout=WRAP, gap="1rem")], gap="0.375rem")], "gunnr-comment", layout=ROW, gap=sp("30"))

pattern("hidden-story-end", "End of a Story", "Tags, the author, related stories and comments.", [], "", "\n\n".join([
    group([d("post-terms", term="post_tag", separator=" ", c="gunnr-tags"), AUTHOR], "gunnr-story-end", margin={"top": sp("60"), "bottom": sp("70")}, gap=sp("50")),
    ref("related"),
    group([COMMENTS], pad={"top": sp("70"), "bottom": sp("80")}, **BAND),
]), inserter=False)

template("single", "Article", "single", "A news article: section, headline, standfirst and byline over a wide picture, then the story, its author, related stories and comments.", [
    group([
        d("post-terms", term="category", c="is-style-label"),
        d("post-title", level=1),
        group([d("post-excerpt", excerptLength=100, c="is-style-lead"), group([d("avatar", size=56), group([group([BY, d("post-author-name", isLink=True)], layout=WRAP, gap="0 0.3rem"), d("post-date"), READ], gap="0")], "gunnr-credits", layout=ROW, gap="0.875rem")], "gunnr-standfirst"),
    ], "gunnr-article-head", align="wide", pad={"top": sp("50"), "bottom": sp("40")}, gap=sp("40")),
    d("post-featured-image", align="wide", c="gunnr-article-picture", **FULL_COLOR),
    d("post-content", align="full", layout=PAGE, c="gunnr-story"),
    ref("hidden-story-end")])

template("single-long-read", "Long Read", "", "A long read: the picture fills the screen with the headline on a block of color across it, and the text opens with a drop cap.", [
    group([
        d("post-featured-image", align="full", c="gunnr-opener-picture", **FULL_COLOR),
        group([d("post-terms", term="category", c="is-style-label"), group([d("post-title", level=1, c="is-style-highlight")], "gunnr-highlight")], "gunnr-opener-title", align="wide", gap=sp("20")),
    ], "gunnr-opener", gap="0", **BAND),
    group([d("post-excerpt", excerptLength=100, c="is-style-lead"), byline(avatar=True, read=True)], "gunnr-long-intro", pad={"top": sp("60"), "bottom": sp("50")}, gap=sp("40")),
    d("post-content", align="full", layout=PAGE, c="gunnr-story gunnr-long-story"),
    ref("hidden-story-end")])

template("page", "Page", "page", "A page: its title at poster size, then its content.", [
    group([d("post-title", level=1, c="is-style-poster", align="wide")], pad={"top": sp("60")}, **BAND),
    d("post-featured-image", align="wide", **FULL_COLOR),
    d("post-content", align="full", layout=PAGE, c="gunnr-story", style={"spacing": {"padding": {"bottom": sp("80")}}})])

template("page-no-title", "Page, No Title", "", "A page whose content brings its own heading.", [d("post-content", align="full", layout=PAGE)])

page_patterns.write(sys.modules[__name__])

# The shop. Everything below needs WooCommerce. Without it, inc/no-woocommerce.php hides these templates and patterns.

def woo(name, inner=(), c="", save="", **attrs):
    """A block of WooCommerce that saves a div around its inner blocks. "save" is a class that the block adds itself."""
    b = Box("wp-block-woocommerce-" + name, c)
    k = cls("wp-block-woocommerce-" + name, "align" + attrs["align"] if attrs.get("align") else "", save, c)
    return '%s\n<div class="%s">%s</div>\n<!-- /wp:woocommerce/%s -->' % (comment("woocommerce/" + name, {**attrs, **b.attrs}), k, "\n\n".join(inner), name)


def bare(name, inner, **attrs):
    """A block of WooCommerce that saves its inner blocks and nothing else."""
    return "%s\n%s\n<!-- /wp:woocommerce/%s -->" % (comment("woocommerce/" + name, attrs), "\n\n".join(inner), name)


def w(name, **attrs):
    return d("woocommerce/" + name, **attrs)


def bound(source, c):
    """A paragraph whose text comes from a block binding of the theme."""
    return p("", c, raw=True).replace("<!-- wp:paragraph {", '<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"%s"}}},' % source)


NOTICES = group([w("store-notices")], "gunnr-notices", align="wide")
NAME = {"__woocommerceNamespace": "woocommerce/product-title"}


def product_card(level=3, size="lg", ratio="4/5"):
    """One product in a list: its picture with the sale label, its name, its price, and whether it is gone."""
    return group([
        bare("product-image", [w("product-sale-badge", align="left")], showSaleBadge=False, imageSizing="thumbnail", aspectRatio=ratio),
        group([title(level, size, **NAME), w("product-price"), w("product-stock-indicator")], "gunnr-card-text", gap="0.375rem"),
    ], "gunnr-product-card", gap="0.875rem")


def products(card, per, cols, c="", collection=None, inherit=False, head=(), after=(), align="wide", key=0, **query):
    """A list of products. "collection" is the last part of the name of one of WooCommerce's own lists, such as best-sellers."""
    q = {"perPage": per, "pages": 0 if inherit else 1, "offset": 0, "postType": "product", "order": "asc", "orderBy": "title", "search": "", "exclude": [],
         "inherit": inherit, "taxQuery": {}, "isProductCollectionBlock": True, "featured": False, "woocommerceOnSale": False,
         "woocommerceStockStatus": ["instock", "outofstock", "onbackorder"] if inherit else ["instock", "onbackorder"],
         "woocommerceAttributes": [], "woocommerceHandPickedProducts": [], "filterable": inherit, "relatedBy": {"categories": True, "tags": True}, **query}
    a = {"queryId": key, "query": q, "tagName": "div", "displayLayout": {"type": "flex", "columns": cols, "shrinkColumns": True},
         "dimensions": {"widthType": "fill"}, **({"collection": "woocommerce/product-collection/" + collection} if collection else {}),
         "queryContextIncludes": ["collection"], **({"align": align} if align else {})}
    return woo("product-collection", [*head, bare("product-template", [card]), *after], c, **a)


def filter_block(name, heading, view, c="", level=3, raw=False, **attrs):
    return woo("product-filter-" + name, [h(level, heading, raw=raw), woo("product-filter-" + view, save="wc-block-product-filter-" + view)], c, **attrs)


def attribute_filters(c):
    """A filter for each of the first six attributes: short values as chips, the others as a list."""
    a = {"attributeId": "@!gunnr_id!@", "showCounts": True}
    name = "<?php echo esc_html( $gunnr_attribute->attribute_label ); ?>"

    def one(view):
        return filter_block("attribute", name, view, c, raw=True, **a, **({"displayStyle": "woocommerce/product-filter-chips"} if view == "chips" else {}))

    return ("<?php\nforeach ( $gunnr_attributes as $gunnr_attribute ) :\n\t$gunnr_id = (int) $gunnr_attribute->attribute_id;\n"
            "\tif ( gunnr_has_short_values( $gunnr_attribute ) ) :\n\t\t?>\n%s\n<?php else : ?>\n%s\n<?php endif; ?>\n<?php endforeach; ?>" % (one("chips"), one("checkbox-list")))


ATTRIBUTES = "$gunnr_attributes = function_exists( 'gunnr_has_short_values' ) ? array_slice( wc_get_attribute_taxonomies(), 0, 6 ) : array();"


def filters(c, item="", kind=True):
    return woo("product-filters", [h(2, "Filters", c="gunnr-filters-title")]
               + ([filter_block("taxonomy", "Category", "checkbox-list", item, taxonomy="product_cat", showCounts=True)] if kind else [])
               + [attribute_filters(item), filter_block("price", "Price", "price-slider", item), filter_block("rating", "Rating", "checkbox-list", item, showCounts=True),
                  filter_block("status", "Availability", "checkbox-list", item, showCounts=True)], c, save="wc-block-product-filters", overlayMode="mobile")


CHOSEN = woo("product-filters", [woo("product-filter-active", [
    woo("product-filter-removable-chips", save="wc-block-product-filter-removable-chips"),
    bare("product-filter-clear-button", ['<!-- wp:buttons -->\n<div class="wp-block-buttons"><!-- wp:button {"className":"wc-block-product-filter-clear-button gunnr-clear"} -->\n<div class="wp-block-button wc-block-product-filter-clear-button gunnr-clear"><a class="wp-block-button__link wp-element-button">%s</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->' % T("Clear all")]),
])], "gunnr-chosen", save="wc-block-product-filters is-filter-drawer-disabled", overlayMode="off")

NO_PRODUCTS = bare("product-collection-no-results", [group([p("Nothing here.", "is-style-lead"), p("Try another word or fewer filters.")], "gunnr-no-products", gap=sp("20"))])


def catalog(c, cols, card):
    return products(card, 20, cols, c, inherit=True, after=[PAGING, NO_PRODUCTS])


FAMILY = '%s\n<div class="wp-block-terms-query gunnr-family">%s</div>\n<!-- /wp:terms-query -->' % (
    comment("terms-query", {"termQuery": {"perPage": 12, "taxonomy": "product_cat", "order": "asc", "orderBy": "name", "include": [], "hideEmpty": True, "showNested": False, "inherit": False}, "className": "gunnr-family"}),
    wrap("term-template", [d("term-name", isLink=True)]))
CATALOG = "archive-product, taxonomy-product_cat, taxonomy-product_tag, taxonomy-product_brand, taxonomy-product_attribute"

template("shop-catalog", "Product Catalog", CATALOG, "The shop, a category, a tag, a brand or an attribute: its name at poster size on the main color of the style, the categories below it, and its products with the first two large. Filters open from buttons.", [
    section([group([d("query-title", type="archive", showPrefix=False, level=1), d("term-description"), FAMILY], "gunnr-front-title", align="wide", gap=sp("30"))], "is-style-section-color gunnr-textured gunnr-section-front", pad="60"),
    group([NOTICES, group([w("product-results-count"), filters("gunnr-filter-keys", "is-style-key", kind=False), w("catalog-sorting")], "gunnr-shop-bar", align="wide"), CHOSEN,
           catalog("gunnr-shop-front", 3, product_card(2))], "gunnr-shop", pad={"top": "0", "bottom": sp("80")}, gap="0", **BAND)],
    setup=ATTRIBUTES, files=[x.strip() for x in CATALOG.split(",")])

template("shop-catalog-rail", "Product Catalog, with Filter Rail", CATALOG, "The same pages for hundreds of products: the filters beside the list, and four products in a row.", [
    group([NOTICES, w("breadcrumbs"), group([d("query-title", type="archive", showPrefix=False, level=1), w("product-results-count")], "gunnr-shop-title", align="wide", layout=WRAP, gap="0.25rem 1rem"), d("term-description", align="wide"),
           columns([column([filters("gunnr-filter-rail")], "16rem"),
                    column([group([CHOSEN, w("catalog-sorting")], "gunnr-shop-bar"), catalog("gunnr-shop-grid", 4, product_card(2, "md")).replace(" alignwide", "").replace(',"align":"wide"', "")])],
                   "gunnr-shop-columns", align="wide", gap=sp("60"))], "gunnr-shop", pad={"top": sp("50"), "bottom": sp("80")}, gap=sp("30"), **BAND)],
    setup=ATTRIBUTES, files=[])

template("shop-search", "Product Search Results", "product-search-results", "Product search: the words searched for, a large search field and the products found.", [
    group([NOTICES, group([d("query-title", type="search", level=1), d("search", label=A("Search products"), showLabel=False, placeholder=A("Search products"), buttonText=A("Search"), query={"post_type": "product"})], "gunnr-shop-search", align="wide", gap=sp("40")),
           group([w("product-results-count"), filters("gunnr-filter-keys", "is-style-key"), w("catalog-sorting")], "gunnr-shop-bar", align="wide"), CHOSEN,
           catalog("gunnr-shop-grid", 4, product_card(2, "lg"))], "gunnr-shop", pad={"top": sp("60"), "bottom": sp("80")}, gap="0", **BAND)],
    setup=ATTRIBUTES, files=["product-search-results"])

GALLERY = woo("product-gallery", [
    w("product-gallery-thumbnails", thumbnailSize="25%"),
    woo("product-gallery-large-image", [w("product-image", showProductLink=False, showSaleBadge=False, aspectRatio="3/2")], save="wc-block-product-gallery-large-image__inner-blocks"),
], save="wc-block-product-gallery", hoverZoom=False)
SUMMARY = {"excerptLength": 100, "__woocommerceNamespace": "woocommerce/product-summary"}
ALL_LIKE_IT = d("post-terms", term="product_cat", c="gunnr-more")
RETURNS = ("$gunnr_returns = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'refund_returns' ) : 0;\n"
           "$gunnr_returns = $gunnr_returns > 0 && 'publish' === get_post_status( $gunnr_returns ) ? get_post( $gunnr_returns ) : null;")

pattern("hidden-shop-returns", "Shipping and Returns Line", "One line under a rule, with the start of the page about returns and a link to it. A shop without such a page has none.", [], "",
        when("$gunnr_returns", group([group([
            p("<?php echo esc_html( get_the_title( $gunnr_returns ) ); ?>", "gunnr-ship-title", raw=True),
            p('<?php echo esc_html( wp_trim_words( preg_match( \'#<p[^>]*>(.+?)</p>#s\', $gunnr_returns->post_content, $gunnr_first ) ? $gunnr_first[1] : $gunnr_returns->post_content, 28 ) ); ?> <a href="<?php echo esc_url( get_permalink( $gunnr_returns ) ); ?>"><?php esc_html_e( \'More about it\', \'gunnr\' ); ?></a>', raw=True),
        ], align="wide", layout=BETWEEN, gap="0.5rem 2rem")], "gunnr-ship", align="full", layout=PAGE, margin=ZERO)), setup=RETURNS, inserter=False)


def shelf(text, collection, c, card, cols, per, key, tone="", **query):
    """A row of products under a section heading. The heading goes with the products when there are none."""
    line = group([h(2, text, "is-style-section"), ALL_LIKE_IT], "gunnr-head", align="wide", layout=BETWEEN, gap="0.5rem 1.5rem")
    return section([line, products(card, per, cols, cls("gunnr-shelf", c), collection, key=key, **query)], cls(tone, "gunnr-stocked", "gunnr-" + collection))


REVIEWS = section([columns([
    column([h(2, "What people say", "is-style-section"), group([bound("gunnr/average-rating", "gunnr-average-number"), p("out of 5", "gunnr-out-of-five")], "gunnr-average", layout=ROW, gap="0.75rem")], "42%"),
    column([woo("product-reviews", [
        bare("product-review-template", [group([w("product-review-rating"), w("product-review-content"), group([w("product-review-author-name"), w("product-review-date")], "gunnr-review-by", layout=WRAP, gap="0 0.75rem")], "gunnr-shop-review", gap="0.5rem")]),
        bare("product-reviews-pagination", [w("product-reviews-pagination-previous"), w("product-reviews-pagination-numbers"), w("product-reviews-pagination-next")]),
        '<!-- wp:details {"className":"gunnr-write-review"} -->\n<details class="wp-block-details gunnr-write-review"><summary>%s</summary>%s</details>\n<!-- /wp:details -->' % (T("Write a review"), w("product-review-form")),
    ])], "58%"),
], align="wide", gap=sp("60"))], "gunnr-reviews")

MORE_TABS = '%s\n<div class="wp-block-woocommerce-product-details alignwide"><!-- wp:accordion -->\n<div role="group" class="wp-block-accordion"><!-- wp:accordion-item -->\n<div class="wp-block-accordion-item"><!-- wp:accordion-heading {"level":2} -->\n<h2 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">%s</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h2>\n<!-- /wp:accordion-heading -->\n\n<!-- wp:accordion-panel -->\n<div role="region" class="wp-block-accordion-panel"></div>\n<!-- /wp:accordion-panel --></div>\n<!-- /wp:accordion-item --></div>\n<!-- /wp:accordion --></div>\n<!-- /wp:woocommerce/product-details -->' % (
    comment("woocommerce/product-details", {"align": "wide", "metadata": {"name": A("Tabs added by plugins")}}), T("More details"))
PRICE = group([w("product-price"), group([w("product-sale-badge")], "gunnr-product-price-note")], "gunnr-product-price", layout=WRAP, gap="0.5rem 1.25rem")

template("shop-product", "Single Product", "single-product", "A product: its name on a block of color across its picture, the price as a large numeral, sizes as buttons and the facts beside it. Then the reviews and what goes with it.", [
    group([NOTICES, group([
        group([GALLERY, group([d("post-title", level=1, c="is-style-highlight", **NAME)], "gunnr-highlight gunnr-product-name"),
               group([d("post-excerpt", c="is-style-lead", **SUMMARY), w("product-description")], "gunnr-product-text gunnr-story", gap=sp("30"))], "gunnr-product-story", gap="0"),
        group([PRICE, w("product-rating"), w("add-to-cart-with-options"), w("product-specifications")], "gunnr-product-buy", gap=sp("40")),
    ], "gunnr-product-row", align="wide"), MORE_TABS], "gunnr-product", pad={"bottom": sp("70")}, gap="0", **BAND),
    shelf("Goes with it", "upsells", "", product_card(), 4, 4, 1, "is-style-section-paper"),
    shelf("More like this", "related", "", product_card(), 4, 4, 2, "is-style-section-paper"),
    REVIEWS, ref("hidden-shop-returns")], files=["single-product"], frame=False)

NUMBER = bound("gunnr/issue-number", "is-style-number gunnr-issue-number")

template("shop-product-to-read", "Product, to Read", "", "An issue, a book or a subscription: its number as large as the page allows, the cover hanging over the edge of the color, the contents, and the ways to buy it as a list.", [
    section([NOTICES, group([
        group([NUMBER, d("post-title", level=1, **NAME), d("post-excerpt", c="is-style-lead", **SUMMARY)], "gunnr-cover-text", gap=sp("30")),
        w("product-image", showProductLink=False, showSaleBadge=False, c="gunnr-cover"),
    ], "gunnr-cover-row", align="wide")], "is-style-section-color gunnr-textured gunnr-cover-band", pad="60"),
    group([group([PRICE, w("add-to-cart-with-options"), w("product-rating")], "gunnr-product-buy", gap=sp("30")),
           w("product-description")], "gunnr-to-read gunnr-story", align="full"),
    REVIEWS,
    shelf("Goes with it", "upsells", "", product_card(), 4, 4, 2, "is-style-section-paper"),
    shelf("Other issues", "related", "gunnr-rack", product_card(3, "md", "3/4"), 6, 6, 1, order="desc", orderBy="date").replace(" gunnr-related", ""),
    ref("hidden-shop-returns")], files=["single-product-to-read"], frame=False)

pattern("checkout-header", "Header, Checkout", "The site title and a link back to the cart, with nothing else to click.", [], "",
        group([group([WORDMARK, w("cart-link", cartIcon="bag", content=A("Back to the cart"))], "gunnr-bar-row", align="wide", layout=APART, gap=sp("40"))], "gunnr-header gunnr-checkout-header", align="full", layout=PAGE), inserter=False)


def store_page(name, inner):
    return bare("page-content-wrapper", inner, page=name)


def page_main(inner, c="", bottom="80", pad="60"):
    return group(["\n" + "\n\n".join(inner) + "\n"], c, tag="main", layout=PAGE, margin=ZERO, pad={"top": sp(pad), "bottom": sp(bottom)}, gap=sp("50"))


template("shop-cart", "Cart", "page-cart", "The cart: the products with their prices, what it comes to in a panel, and what goes with them below.", [
    store_page("cart", [group(["\n" + "\n\n".join([
        group([NOTICES, d("post-title", level=1, c="is-style-poster", align="wide"), d("post-content", align="wide")], "gunnr-cart", pad={"top": sp("60"), "bottom": sp("70")}, gap=sp("50"), **BAND),
        section([group([h(2, "Goes with it", "is-style-section")], "gunnr-head", align="wide", layout=BETWEEN), products(product_card(), 4, 4, "gunnr-shelf", "cross-sells", key=1)], "is-style-section-paper gunnr-stocked gunnr-cart-more"),
    ]) + "\n"], tag="main", layout=PAGE, margin=ZERO, gap="0")]),
], files=["page-cart"], main=False)

template("shop-checkout", "Checkout", "page-checkout", "The checkout: a header without a menu, the steps one under the other and the order in a panel beside them.", [
    store_page("checkout", [page_main([NOTICES, d("post-title", level=1, c="gunnr-checkout-title", align="wide"), d("post-content", align="wide")], "gunnr-checkout", pad="50")]),
], files=["page-checkout"], main=False, header=d("template-part", slug="checkout-header", tagName="header"), footer=d("template-part", slug="footer-simple", tagName="footer"))

template("shop-account", "My Account", "page-my-account", "The account: its title, then the menu beside the orders, addresses and details.", [
    page_main([d("post-title", level=1, c="is-style-poster", align="wide"), d("post-content", align="wide", layout=FLOW)], "gunnr-account"),
], files=["page-my-account"], main=False)


def order_part(name, text, inner=()):
    return bare("order-confirmation-%s-wrapper" % name, [h(2, text), *inner])


LOCKED = {"lock": {"remove": True}}
WAIT = query([group([p("While you wait", "is-style-label"), title(2, "xl"), excerpt(20)], gap=sp("20"))], 1, c="gunnr-panel gunnr-wait")
CREATE_ACCOUNT = woo("order-confirmation-create-account", [
    h(2, '<?php /* translators: %s: Site title. */ echo esc_html( sprintf( __( \'Create an account with %s\', \'gunnr\' ), wp_specialchars_decode( get_bloginfo( \'name\' ), ENT_QUOTES ) ) ); ?>', raw=True),
    ul([T("See where your order is"), T("Fill in your address once")])], "gunnr-panel").replace('class="wp-block-woocommerce-order-confirmation-create-account', 'class="wp-block-woocommerce-order-confirmation-create-account alignwide', 1)

template("shop-order", "Order Confirmation", "order-confirmation", "What a shopper sees after paying: the thanks and the order on the main color of the style, what was bought, where it goes and a story to read.", [
    section([w("order-confirmation-status", fontSize="lg"), w("order-confirmation-summary")], "is-style-section-color gunnr-textured gunnr-order-band", pad="60"),
    group([columns([
        column([bare("order-confirmation-totals-wrapper", [head("What you ordered").replace(' alignwide', '').replace('"align":"wide",', ''), w("order-confirmation-totals", **LOCKED)]),
                order_part("downloads", "Downloads", [w("order-confirmation-downloads", **LOCKED)]),
                order_part("additional-fields", "Also in your order", [w("order-confirmation-additional-fields")]),
                w("order-confirmation-additional-information")]),
        column([order_part("shipping", "Goes to", [w("order-confirmation-shipping-address", **LOCKED)]),
                order_part("billing", "Paid by", [w("order-confirmation-billing-address", **LOCKED)]),
                CREATE_ACCOUNT, WAIT], "25rem"),
    ], "gunnr-order-columns", align="wide", gap=sp("60"))], "gunnr-order", pad={"top": sp("50"), "bottom": sp("80")}, **BAND)],
    files=["order-confirmation"])

CLOSED = "$gunnr_shop_only = 'yes' === get_option( 'woocommerce_store_pages_only', 'no' );"
pattern("hidden-shop-coming-soon", "Coming Soon", "What visitors see before a shop opens: its name at poster size on the main color of the style and a way to log in. When only the shop is closed, the header and the footer stay.", [], "",
        woo("coming-soon", ["\n".join([
            when("$gunnr_shop_only", HEADER),
            group([group([
                p("Coming soon", "is-style-label"),
                h(1, "<?php echo $gunnr_shop_only ? esc_html__( 'The shop opens soon', 'gunnr' ) : esc_html( get_bloginfo( 'name' ) ); ?>", "is-style-poster", raw=True),
                p("We are still stacking the shelves. Come back in a while.", "is-style-lead"),
                buttons([button("Log in", "is-style-outline", href="<?php echo esc_url( wp_login_url() ); ?>")]),
            ], align="wide", gap=sp("40"))], "is-style-section-color gunnr-textured gunnr-soon", tag="main", align="full", layout=PAGE, margin=ZERO),
            when("$gunnr_shop_only", FOOTER)])], "gunnr-coming-soon"),
        setup=CLOSED, inserter=False, extra="Template Types: coming-soon")
templates["coming-soon"] = '<!-- wp:pattern {"slug":"gunnr/hidden-shop-coming-soon"} /-->\n'


def cart_block(name, inner=()):
    return woo(name, inner)


pattern("mini-cart", "Mini Cart", "The cart that opens beside the page: its title on the main color of the style, the products, the subtotal and two buttons.", [], "",
        cart_block("mini-cart-contents", [
            cart_block("filled-mini-cart-contents-block", [
                cart_block("mini-cart-title-block", [cart_block("mini-cart-title-label-block"), cart_block("mini-cart-title-items-counter-block")]),
                cart_block("mini-cart-items-block", [cart_block("mini-cart-products-table-block")]),
                cart_block("mini-cart-footer-block", [cart_block("mini-cart-cart-button-block"), cart_block("mini-cart-checkout-button-block")])]),
            cart_block("empty-mini-cart-contents-block", [h(2, "Nothing in here yet", "is-style-section"), p("What you pick shows up here."), cart_block("mini-cart-shopping-button-block")])]), inserter=False)

shop_patterns.write(sys.modules[__name__])

SHOP_PARTS = ("checkout-header", "mini-cart")

PARTS = ("header", "header-masthead", "footer", "footer-simple", "navigation-overlay")

if __name__ == "__main__":
    root = sys.argv[1] if len(sys.argv) > 1 else os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
    files = {os.path.join("patterns", slug + ".php"): body for slug, body in out}
    files.update({os.path.join("templates", slug + ".html"): body for slug, body in templates.items()})
    files.update({os.path.join("parts", slug + ".html"): '<!-- wp:pattern {"slug":"gunnr/%s"} /-->\n' % slug for slug in PARTS + SHOP_PARTS})
    for folder in ("patterns", "templates", "parts"):
        os.makedirs(os.path.join(root, folder), exist_ok=True)
        for f in os.listdir(os.path.join(root, folder)):
            if os.path.join(folder, f) not in files:
                os.remove(os.path.join(root, folder, f))
    for path, body in files.items():
        with open(os.path.join(root, path), "w") as f:
            f.write(body)
    print(f"{len(files)} files")
