"""Writes every pattern, and the one-line templates and parts that wrap them.

Block markup is assembled from small helpers, so that the attributes in a block's
comment and its saved HTML cannot drift apart.
Run from the theme folder: python3 bin/build-patterns.py
(or pass another output folder as the first argument).
"""
import json, os, re, sys


def esc(s):
    return s.replace("\\", "\\\\").replace("'", "\\'")


def T(s):
    return "<?php esc_html_e( '%s', 'gunnr' ); ?>" % esc(s)


def A(s):
    """A translated string inside a block attribute. finish() turns it into PHP."""
    return "@@%s@@" % s


def finish(markup):
    markup = re.sub(r'"@!(\w+)!@"', lambda m: "<?php echo $%s; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON for a block attribute. ?>" % m.group(1), markup)
    return re.sub(r"@@(.+?)@@", lambda m: "<?php echo esc_attr__( '%s', 'gunnr' ); ?>" % esc(m.group(1)), markup)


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


def buttons(items):
    return '<!-- wp:buttons -->\n<div class="wp-block-buttons">%s</div>\n<!-- /wp:buttons -->' % "\n\n".join(items)


def ul(items, c=""):
    b = Box("wp-block-list", c)
    lis = "\n\n".join("<!-- wp:list-item -->\n<li>%s</li>\n<!-- /wp:list-item -->" % i for i in items)
    return "%s\n<ul%s>%s</ul>\n<!-- /wp:list -->" % (comment("list", b.attrs), b.html(), lis)


def table(head, rows, c="", caption=None):
    a = {"hasFixedLayout": False, **({"className": c} if c else {})}
    t = lambda x: x if re.fullmatch(r"[\d\s:+−–’]*", x) else T(x)
    th = "<thead><tr>%s</tr></thead>" % "".join("<th>%s</th>" % t(x) for x in head) if head else ""
    tb = "<tbody>%s</tbody>" % "".join("<tr>%s</tr>" % "".join("<td>%s</td>" % t(x) for x in r) for r in rows)
    cap = '<figcaption class="wp-element-caption">%s</figcaption>' % T(caption) if caption else ""
    return '%s\n<figure class="%s"><table>%s%s</table>%s</figure>\n<!-- /wp:table -->' % (comment("table", a), cls("wp-block-table", c), th, tb, cap)


def quote(text, cite, c="is-style-loud", **o):
    b = Box("wp-block-quote", c, **o)
    return "%s\n<blockquote%s>%s<cite>%s</cite></blockquote>\n<!-- /wp:quote -->" % (comment("quote", b.attrs), b.html(), p(text), T(cite))


def art(name, alt, ratio, **o):
    """One of the drawings in assets/images/, as an Image block."""
    b = Box("wp-block-image", "", **o)
    k = b.cls + " size-full"
    a = {"aspectRatio": ratio, "scale": "cover", "sizeSlug": "full", "linkDestination": "none", **b.attrs}
    src = "<?php echo esc_url( get_theme_file_uri( 'assets/images/%s' ) ); ?>" % name
    return '%s\n<figure class="%s"><img src="%s" alt="<?php esc_attr_e( \'%s\', \'gunnr\' ); ?>" style="aspect-ratio:%s;object-fit:cover"/></figure>\n<!-- /wp:image -->' % (
        comment("image", a), k, src, esc(alt), ratio)


# Stories

def query(inner, per, layout=FLOW, c="", key=None, tax=None, place=None, sticky=None, exclude=None, offset=0, inherit=False, gap=None, align=None, after=None, order_c="", **extra):
    q = {"perPage": per, "pages": 0, "offset": offset, "postType": "post", "order": "desc", "orderBy": "date", "author": "", "search": "",
         "exclude": "@!%s!@" % exclude if exclude else [], "sticky": "@!%s!@" % sticky if sticky else "" if inherit else "ignore", "inherit": inherit,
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


READ = group([d("post-time-to-read", displayAsRange=False), p("to read", "gunnr-by")], layout=WRAP, gap="0 0.3rem")


def byline(avatar=False, read=False):
    parts = [d("avatar", size=40)] if avatar else []
    text = [group([p("By", "gunnr-by"), d("post-author-name", isLink=True)], layout=WRAP, gap="0 0.3rem"), d("post-date")] + ([READ] if read else [])
    return group(parts + [group(text, "gunnr-meta", layout=WRAP, gap="0 0.75rem")], "gunnr-byline", layout=ROW, gap="0.75rem")


def card(size="xl", ratio="3/2", words=20, level=3):
    return group([picture(ratio), group([kicker(), title(level, size)] + ([excerpt(40)] if words else []) + [byline()], "gunnr-card-text", gap=sp("20"))], "gunnr-card", gap="0.875rem")


def strip_story(size="lg", level=3):
    """A small story: text first, a square picture at the end of the line."""
    return group([group([kicker(), title(level, size), d("post-date")], "gunnr-card-text", gap="0.375rem"), picture("1")], "gunnr-strip", layout=ROW, gap=sp("30"))


def head(text, link=None):
    """A section heading hanging from a rule, with a corner arc where the rule ends."""
    inner = [h(2, text, "is-style-section", raw=text.startswith("<"))]
    if link:
        inner.append(p(link, "gunnr-more", raw=True))
    return group(inner, "gunnr-head", align="wide", layout=BETWEEN, gap="0.5rem 1.5rem")


LEAD = "$gunnr_lead    = gunnr_front_lead();\n$gunnr_sticky  = $gunnr_lead['sticky'];\n$gunnr_exclude = $gunnr_lead['exclude'];"


def section(inner, c="", pad="70", gap="50"):
    """A full-width band. Its margins are zero, so that bands with a background touch."""
    return group(inner, c, align="full", layout=PAGE, margin=ZERO, pad={"top": sp(pad), "bottom": sp(pad)}, gap=sp(gap))


def pick(var, slugs, position):
    """PHP that finds a category for a row: its name, its address and its query."""
    wanted = "array( %s )" % ", ".join("'%s'" % s for s in slugs) if slugs else "array()"
    pad = " " * len("_place")
    return "$gunnr_%s%s = gunnr_front_section( %s, %d );\n$gunnr_%s_place = $gunnr_%s['place'];\n$gunnr_%s_tax   = $gunnr_%s['tax'];" % (var, pad, wanted, position, var, var, var, var)


def section_head(var):
    return head("<?php echo esc_html( $gunnr_%s['name'] ); ?>" % var,
                '<a href="<?php echo esc_url( $gunnr_%s[\'url\'] ); ?>"><?php echo esc_html( $gunnr_%s[\'more\'] ); ?></a>' % (var, var))


OPINION = ("opinion", "columns", "comment", "op-ed", "editorials")
FEATURES = ("long-reads", "features", "essays", "stories", "interviews")

out = []


def pattern(slug, name, description, categories, keywords, body, setup="", width=1280, inserter=True, extra=""):
    lines = ["Title: " + name, "Slug: gunnr/" + slug]
    if categories:
        lines.append("Categories: " + ", ".join(categories))
    if keywords:
        lines.append("Keywords: " + keywords)
    if extra:
        lines.append(extra)
    lines.append("Viewport width: %d" % width if inserter else "Inserter: no")
    lines.append("Description: " + description)
    out.append((slug, "<?php\n/**\n%s\n *\n * @package Gunnr\n * @since Gunnr 1.0.0\n */\n\n%s?>\n%s\n" % (
        "\n".join(" * " + x for x in lines), setup + "\n\n" if setup else "", finish(body))))


MAG = ["gunnr"]
MATCH = ["gunnr-match-day"]

top_five = query([group([picture("3/2", c="gunnr-ranked-picture"), title(3, "xl"), d("post-date")], "gunnr-ranked", gap="0.375rem")], 5, key="top", exclude="gunnr_exclude", gap="0", order_c="gunnr-numbered")
lead = columns([
    column([query([group([
        picture("16/10", c="gunnr-lead-picture"),
        group([d("post-title", level=2, isLink=True, c="is-style-hoops")], "gunnr-hoops"),
        group([excerpt(34, c="is-style-lead"), byline(avatar=True, read=True)], "gunnr-lead-text", gap=sp("30")),
    ], "gunnr-lead", gap="0")], 1, key="lead", sticky="gunnr_sticky")], width="66.66%"),
    column([group([h(2, "Top stories", "is-style-label"), top_five], "gunnr-rail gunnr-filled", gap=sp("40"))], width="33.33%"),
], "gunnr-lead-row", align="wide", gap=sp("50"))

pattern("lead-story", "Lead Story with Top Five", "The lead story with its headline in hoops across the picture, beside a ranked list of five stories.",
        MAG + ["query", "posts"], "hero, lead, front page, top stories, ranked, magazine", group([lead], "gunnr-kickoff gunnr-filled", align="full", layout=PAGE, margin=ZERO, pad={"bottom": sp("30")}), setup=LEAD)

pattern("lead-split", "Lead Story in Kit Color", "One story on the kit color: a poster headline beside a tall picture.",
        MAG + ["query", "posts", "banner"], "hero, lead, feature, poster, magazine",
        section([query([columns([
            column([d("post-terms", term="category", c="is-style-label"), d("post-title", level=2, isLink=True, c="is-style-poster"), excerpt(30, c="is-style-lead"), byline(read=True)], width="55%", gap=sp("30")),
            column([picture("4/5")], width="45%"),
        ], "gunnr-split", gap=sp("60"))], 1, key="lead", sticky="gunnr_sticky", align="wide")], "is-style-section-kit gunnr-textured"), setup=LEAD)

pattern("section-row", "Section Row", "A section of the magazine, chosen from its most used categories: one large story and four small ones.",
        MAG + ["query", "posts"], "section, category, stories, news, row",
        section([section_head("row"), columns([
            column([query([card("xxl", "3/2", 28)], 1, place="gunnr_row_place", tax="gunnr_row_tax")], width="58%"),
            column([query([strip_story()], 4, place="gunnr_row_place", tax="gunnr_row_tax", gap="0", order_c="gunnr-ruled")], width="42%"),
        ], "gunnr-row-columns", align="wide", gap=sp("50"))], "gunnr-filled"), setup=pick("row", (), 0))

pattern("section-cards", "Section Cards", "A section of the magazine as four cards in a row, on the paper color.",
        MAG + ["query", "posts"], "section, category, stories, grid, cards",
        section([section_head("cards"), query([card("lg", "4/5", 0)], 4, layout=grid(4, "8rem"), place="gunnr_cards_place", tax="gunnr_cards_tax", gap="1.25rem", align="wide", order_c="gunnr-fit")], "is-style-section-paper gunnr-filled"), setup=pick("cards", (), 1))

pattern("section-columns", "Section Columns", "A section of the magazine as three columns of text and pictures, divided by hairlines.",
        MAG + ["query", "posts"], "section, category, stories, columns, dense",
        section([section_head("columns"), query([card("xl", "3/2", 22)], 3, layout=grid(3, "17rem"), place="gunnr_columns_place", tax="gunnr_columns_tax", gap=sp("50"), align="wide", order_c="gunnr-divided gunnr-fit")], "gunnr-filled"), setup=pick("columns", (), 2))

pattern("long-read", "Long Read Band", "A long read across the whole page in the kit color, with a poster headline under a wide picture.",
        MAG + ["query", "posts", "banner"], "feature, long read, essay, band, full width",
        section([query([group([
            picture("21/9", c="gunnr-band-picture"),
            columns([
                column([d("post-terms", term="category", c="is-style-label"), title(2, None, c="is-style-poster")], width="62%", gap=sp("30")),
                column([excerpt(40, c="is-style-lead"), byline(avatar=True, read=True)], width="38%", gap=sp("30"), c="gunnr-end"),
            ], gap=sp("60")),
        ], "gunnr-band", gap=sp("40"))], 1, place="gunnr_feature_place", tax="gunnr_feature_tax", align="wide")], "is-style-section-kit gunnr-textured gunnr-filled"), setup=pick("feature", FEATURES, 0))

pattern("opinion", "Opinion Row", "Four columns with the portraits of their writers.",
        MAG + ["query", "posts"], "opinion, columns, columnists, authors, portraits",
        section([section_head("opinion"), query([group([
            d("avatar", size=96), group([d("post-author-name", isLink=True), title(3, "xl")], gap="0.25rem"), excerpt(40),
        ], "gunnr-opinion", gap=sp("30"))], 4, layout=grid(4, "15rem"), place="gunnr_opinion_place", tax="gunnr_opinion_tax", gap=sp("50"), align="wide", order_c="gunnr-divided")], "is-style-section-paper gunnr-filled"), setup=pick("opinion", OPINION, 0))

latest = query([group([d("post-date"), group([kicker(), title(3, "lg")], gap="0.25rem"), d("post-author-name", isLink=True)], "gunnr-latest")], 8, key="latest", gap="0", order_c="gunnr-ruled")
picks = query([group([title(3, "lg"), byline()], "gunnr-ranked", gap="0.25rem")], 4, key="picks", sticky="gunnr_sticky", offset=1, gap="0", order_c="gunnr-ruled")
pattern("latest-and-picks", "Latest and Editor’s Picks", "The latest stories as a dated list, beside a rail with the stories you have made sticky and a sign-up box.",
        MAG + ["query", "posts"], "latest, list, sidebar, rail, picks, newsletter",
        section([columns([
            column([head("Latest"), latest], width="64%", gap=sp("30")),
            column([group([h(2, "Editor’s picks", "is-style-label"), picks], "gunnr-rail", gap=sp("40")),
                    group([h(2, "One email, every Friday", size="xxl"), p("The week’s best stories and the ones we argued about. No daily noise."), buttons([button("Get the newsletter")])], "is-style-section-kit gunnr-textured", pad={s: sp("40") for s in SIDES}, gap=sp("30"))], width="36%", gap=sp("60")),
        ], align="wide", gap=sp("60"))], "gunnr-filled"), setup=LEAD)

pattern("top-five", "Top Five", "Five stories ranked with shirt numbers.",
        MAG + ["query", "posts"], "ranked, list, numbers, most read, popular",
        group([h(2, "Top stories", "is-style-label"), top_five], "gunnr-rail gunnr-filled", gap=sp("40")), setup=LEAD, width=480)

pattern("story-grid", "Story Grid", "Six stories as a grid of cards with excerpts.",
        MAG + ["query", "posts"], "grid, cards, stories, posts",
        query([card("xl", "3/2", 20)], 6, layout=grid(3, "17rem"), gap=sp("60"), align="wide"))

pattern("story-list", "Story List, Compact", "Nine headlines in three ruled columns, without pictures.",
        MAG + ["query", "posts"], "list, headlines, compact, dense, text",
        query([group([kicker(), title(3, "lg"), d("post-date")], gap="0.25rem")], 9, layout=grid(3, "17rem"), gap="0", align="wide", order_c="gunnr-ruled"))

pattern("related", "Related Stories", "Three stories from the same section as the one being read. In other places, the latest three.",
        MAG + ["query", "posts"], "related, more, next, read next",
        section([head("More from this section"), query([card("lg", "3/2", 0)], 3, layout=grid(3, "15rem"), key="related", gap=sp("40"), align="wide", order_c="gunnr-fit", excludeCurrent=True)], "is-style-section-paper gunnr-filled"))

pattern("section-heading", "Section Heading", "A heading that hangs from a rule with a corner arc, and a link at the other end.",
        MAG + ["text"], "heading, title, section, rule, label", head("From the terrace", '<a href="#">%s</a>' % T("All stories")))

pattern("newsletter", "Newsletter Band", "A sign-up band in the kit color. The button is a link: put the sign-up form of your newsletter plugin in its place.",
        MAG + ["call-to-action", "banner"], "newsletter, email, subscribe, sign up, band",
        section([columns([
            column([h(2, "One email, every Friday", "is-style-poster")], width="58%"),
            column([p("The week’s best stories, the ones we argued about and what to watch next. Leave whenever you like.", "is-style-lead"), buttons([button("Get the newsletter"), button("Read the last one", "is-style-outline")]), p("Replace these buttons with the form of your newsletter plugin.", "is-style-small")], width="42%", c="gunnr-end", gap=sp("30")),
        ], align="wide", gap=sp("60"))], "is-style-section-kit gunnr-textured"))

pattern("pull-quote", "Pull Quote", "A loud quote between two rules, with its speaker.",
        MAG + ["testimonials", "text"], "quote, pull quote, citation, interview",
        quote("We stopped asking who was missing and started asking who was here.", "Club captain, after the final", align="wide"))

pattern("photo-essay", "Photo Essay", "A wide picture and two smaller ones, with a caption column that reads as a story.",
        MAG + ["gallery"], "photos, gallery, essay, pictures, captions",
        section([
            group([p("Photo essay", "is-style-label"), h(2, "Ninety minutes from the far end", "is-style-poster")], align="wide", gap=sp("30")),
            art("floodlights.jpg", "Drawing of a stadium at night under its floodlights", "21/9", align="wide"),
            columns([
                column([p("The gates open two hours before kickoff. By then the first drummers have been on the steps for one.", "is-style-lead"), p("Replace the pictures with your own and keep the captions short: where, when, who.", "is-style-small")], width="33.33%", gap=sp("30")),
                column([art("scarves.jpg", "Drawing of striped scarves held up side by side", "4/3")], width="33.33%"),
                column([art("corner.jpg", "Drawing of a corner arc and flag seen from above", "4/3")], width="33.33%"),
            ], align="wide", gap=sp("40")),
        ], "is-style-section-ink"))

pattern("author-card", "Author Card", "A writer: initials, name, a short biography and a link to their stories.",
        MAG + ["team", "about"], "author, writer, biography, profile, staff",
        group([p('<span aria-hidden="true">%s</span>' % T("NW"), "gunnr-initials", raw=True), group([h(3, "Name of the writer", size="xl"), p("Covers the league, the money behind it and the people who sweep the stands after. Has missed two home matches since 2009."), p('<a href="#">%s</a>' % T("All stories by this writer"), "is-style-small", raw=True)], gap=sp("20"))],
              "gunnr-author", layout=ROW, gap=sp("40")), width=720)

# Match day

pattern("scoreline", "Scoreline", "Two sides, a big score and the status, on the pitch color. Works for any contest with two sides, a vote or a debate included.",
        MATCH + ["banner", "header"], "score, result, match, versus, final, header",
        section([
            group([p("Final score", "is-style-label"), p("Seaboard League, matchday 17", "is-style-small")], layout=WRAP, gap="0.5rem 1rem", align="wide"),
            group([
                group([h(2, "Port Ellery", size="xxxl"), p("Brandvold 12, 88. Venn 54.", "gunnr-scorers")], "gunnr-side", gap=sp("20")),
                p("3<span aria-hidden=\"true\">–</span>2", "is-style-number gunnr-score", raw=True),
                group([h(2, "Fort Adeline", size="xxxl"), p("Ruiz-Hale 31. Okonski 76.", "gunnr-scorers")], "gunnr-side", gap=sp("20")),
            ], "gunnr-scoreline", align="wide"),
            p("Lantern Yard, Port Ellery. Attendance 18,204.", "is-style-small", align="wide"),
        ], "is-style-section-pitch gunnr-marked", gap="40"))

STANDINGS = [("Port Ellery", 17, 11, 4, 2, 18, 37), ("Lakemont Athletic", 17, 10, 4, 3, 15, 34), ("Fort Adeline", 17, 10, 2, 5, 11, 32), ("Bell River", 17, 7, 5, 5, 6, 26),
             ("Quarry Town", 17, 6, 5, 6, 2, 23), ("Three Pines", 17, 4, 6, 7, -3, 18), ("Saltmarsh", 17, 3, 4, 10, -14, 13), ("Ashgrove", 17, 1, 2, 14, -35, 5)]


def standings(rows):
    return [[str(i), r[0]] + [str(x) for x in r[1:5]] + [("+" if r[5] > 0 else "−") + str(abs(r[5])), str(r[6])] for i, r in enumerate(rows, 1)]


pattern("league-table", "League Table", "Standings with rank, results, goal difference and points. The first row is the leader.",
        MATCH + ["text"], "table, standings, league, ranking, points",
        group([head("League table"), table(["Rank", "Club", "P", "W", "D", "L", "GD", "Pts"], standings(STANDINGS), "is-style-league", "P played, W won, D drawn, L lost, GD goal difference, Pts points. After matchday 17.")], align="wide", gap=sp("30")))

pattern("fixtures", "Fixtures and Results", "What was played and what is next, as two lists with dates.",
        MATCH + ["text"], "fixtures, results, schedule, calendar, events",
        columns([
            column([head("Results"), table(["Date", "Match", "Score"], [["Dec 20", "Port Ellery v Fort Adeline", "3–2"], ["Dec 19", "Bell River v Saltmarsh", "2–0"], ["Dec 19", "Quarry Town v Three Pines", "1–1"], ["Dec 18", "Ashgrove v Lakemont Athletic", "0–4"]], "is-style-fixtures")], gap=sp("20")),
            column([head("Coming up"), table(["Date", "Match", "Time"], [["Dec 27", "Lakemont Athletic v Port Ellery", "3:00 PM"], ["Dec 27", "Fort Adeline v Bell River", "5:30 PM"], ["Dec 28", "Saltmarsh v Quarry Town", "2:00 PM"], ["Dec 28", "Three Pines v Ashgrove", "4:00 PM"]], "is-style-fixtures")], gap=sp("20")),
        ], align="wide", gap=sp("60")))


def squad(names):
    return ul(["<strong>%s</strong> %s" % (n, T(x)) for n, x in names], "is-style-ruled gunnr-squad")


HOME_SIDE = [(1, "Wexley"), (2, "Osterman"), (5, "Sandoval"), (6, "Dembinski"), (3, "Lowe"), (8, "Ahlgren"), (4, "Castellan"), (10, "Venn"), (7, "Marsh"), (11, "Ito-Reyes"), (9, "Brandvold")]
AWAY_SIDE = [(13, "Pell"), (22, "Sorley"), (4, "Haddad"), (15, "Nkemelu"), (3, "Farrow"), (6, "Vance"), (8, "Ruiz-Hale"), (20, "Tibbets"), (11, "Lindgren"), (9, "Okonski"), (17, "Bray")]
pattern("lineup", "Line-up", "Two teams as numbered lists, with the shape they played and the substitutes.",
        MATCH + ["text", "team"], "lineup, team, squad, players, cast, speakers",
        columns([
            column([h(3, "Port Ellery", size="xxl"), p("4-2-3-1", "is-style-kicker"), squad(HOME_SIDE), p("Substitutes: Hartigan 19 for Marsh, 71. Obi-Lund 14 for Ahlgren, 80.", "is-style-small")], gap=sp("20")),
            column([h(3, "Fort Adeline", size="xxl"), p("4-3-3", "is-style-kicker"), squad(AWAY_SIDE), p("Substitutes: Crewe 7 for Lindgren, 63.", "is-style-small")], gap=sp("20")),
        ], align="wide", gap=sp("60")))

pattern("timeline", "Timeline", "Moments in order, each with its minute. Any unit works: years, hours, chapters.",
        MATCH + ["text"], "timeline, events, minutes, history, live",
        group([head("How it happened"), table(None, [["12’", "Brandvold heads in at the near post. 1–0."], ["31’", "Ruiz-Hale levels from a corner that should not have been given. 1–1."], ["54’", "Venn, from 25 yards, off the bar and in. 2–1."], ["76’", "Okonski rolls the penalty down the middle. 2–2."], ["88’", "Brandvold again, with his back to goal. 3–2."]], "is-style-timeline")], gap=sp("20")), width=720)


def bar(label, a, b, unit=""):
    share = round(100 * a / (a + b))
    fill = lambda w, c: column(['<!-- wp:spacer {"height":"0.75rem"} -->\n<div style="height:0.75rem" aria-hidden="true" class="wp-block-spacer"></div>\n<!-- /wp:spacer -->'], width="%d%%" % w, bg=c)
    return group([
        group([p("%d%s" % (a, unit), "gunnr-figure", raw=True), p(label, "gunnr-bar-label"), p("%d%s" % (b, unit), "gunnr-figure", raw=True)], layout=APART),
        columns([fill(share, "accent"), fill(100 - share, "ink")], "gunnr-bar", stacked=False, gap="0.25rem"),
    ], gap="0.25rem")


pattern("stats", "Stats Comparison", "Two sides compared with paired bars. Change a bar by changing the width of its two columns.",
        MATCH + ["text"], "stats, comparison, bars, numbers, chart, poll",
        group([
            group([h(3, "Port Ellery", size="lg"), h(3, "Fort Adeline", size="lg")], layout=APART),
            bar("Possession", 58, 42, "%"), bar("Shots", 17, 9), bar("Shots on target", 8, 5), bar("Corners", 7, 4), bar("Fouls", 9, 14),
        ], "gunnr-stats", gap=sp("30")), width=720)

RESULT = {"W": ("win", "Won"), "D": ("draw", "Drew"), "L": ("loss", "Lost")}


def form(results):
    chip = lambda r: p('<span aria-hidden="true">%s</span><span class="screen-reader-text">%s</span>' % (r, T(RESULT[r][1])), "is-style-result-" + RESULT[r][0], raw=True)
    return group([chip(r) for r in results], "gunnr-form", layout=ROW, gap="0.25rem")


pattern("form-guide", "Form Guide", "The last five results of a few teams as chips: filled for a win, underlined for a draw, open for a loss.",
        MATCH + ["text"], "form, results, streak, record, win, draw, loss",
        group([group([p(n, "gunnr-form-name"), form(r)], layout=APART) for n, r in (("Port Ellery", "DWDWW"), ("Lakemont Athletic", "WLWWW"), ("Fort Adeline", "WDWLL"), ("Bell River", "DDWWL"))], "gunnr-form-table", gap="0"), width=480)


def person(number, name, role, facts):
    return group([p(number, "is-style-number", raw=True), group([h(3, name, size="xxl"), p(role, "is-style-kicker")], gap="0"), table(None, facts, "is-style-fixtures")], "is-style-chalk gunnr-person", gap=sp("30"))


pattern("player-card", "People with Numbers", "Three people, each with a big number, a role and a few facts. For players, candidates, chefs or records.",
        MATCH + ["team", "about"], "player, person, profile, stats, card, number",
        group([
            person("9", "Tomas Brandvold", "Forward", [["Matches", "17"], ["Goals", "14"], ["Assists", "3"]]),
            person("10", "Dario Venn", "Midfielder", [["Matches", "16"], ["Goals", "6"], ["Assists", "9"]]),
            person("1", "Jonah Wexley", "Goalkeeper", [["Matches", "17"], ["Clean sheets", "8"], ["Saves", "51"]]),
        ], align="wide", layout=grid(3, "16rem"), gap=sp("40")))

# Headers and footers

WORDMARK = group([d("site-logo", width=56, shouldSyncIcon=False), d("site-title", level=0)], "gunnr-wordmark", layout=ROW, gap="0.5rem")
SEARCH = d("search", label=A("Site search"), showLabel=False, placeholder=A("Search"), buttonText=A("Search"), buttonPosition="button-only", buttonUseIcon=True, c="gunnr-header-search")
PAGES = d("page-list", c="gunnr-pages")


def nav(label, **o):
    return d("navigation", overlay="navigation-overlay", icon="menu", ariaLabel=A(label), **o)


pattern("header", "Header", "The site title on a pennant, the sections and a search button that opens a field.",
        ["header"], "", group([group([WORDMARK, nav("Sections", layout={"type": "flex", "justifyContent": "left"}, style={"spacing": {"blockGap": "1.5rem"}}), SEARCH], "gunnr-bar-row", align="wide", layout=APART, gap=sp("40"))], "gunnr-header", align="full", layout=PAGE),
        extra="Block Types: core/template-part/header")

pattern("header-masthead", "Header, Masthead", "The site title across the page like a front cover, with the tagline above and the sections on a line below.",
        ["header"], "", group([
            group([d("site-tagline"), SEARCH], "gunnr-masthead-top", align="wide", layout=APART),
            group([d("site-title", level=0, c="gunnr-masthead-title")], "is-style-section-kit gunnr-textured gunnr-masthead", align="full", pad={"top": "0", "bottom": "0"}),
            group([nav("Sections", layout={"type": "flex", "justifyContent": "center"}, style={"spacing": {"blockGap": "2rem"}})], "gunnr-masthead-nav", align="wide"),
        ], "gunnr-header-masthead", align="full", layout=PAGE, gap="0"),
        extra="Block Types: core/template-part/header")

pattern("navigation-overlay", "Navigation Overlay", "The small-screen menu in the kit color: the site title and a close button, the sections in poster type and a search field.",
        ["navigation"], "", group([
            group([d("site-title", level=0), d("navigation-overlay-close")], layout=APART),
            d("navigation", overlayMenu="never", showSubmenuIcon=False, submenuVisibility="always", layout={"type": "flex", "orientation": "vertical"}, style={"spacing": {"blockGap": "0"}}, ariaLabel=A("Menu")),
            d("search", label=A("Site search"), showLabel=False, placeholder=A("Search"), buttonText=A("Search")),
        ], "is-style-section-kit gunnr-textured gunnr-sheet", gap=sp("50")),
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

pattern("footer", "Footer", "The site title at poster size over three columns: about, the sections and the latest stories. Small print below.",
        ["footer"], "footer, sections, about, small print", section([
            columns([
                column([d("site-title", level=0, c="gunnr-footer-title"), d("site-tagline", c="gunnr-footer-line")], width="46%", gap=sp("30")),
                column([h(2, "Sections", "gunnr-footer-head"), d("categories", showOnlyTopLevel=True)], width="20%", gap=sp("30")),
                column([h(2, "Latest", "gunnr-footer-head"), d("latest-posts", postsToShow=4)], width="34%", gap=sp("30")),
            ], align="wide", gap=sp("60")),
            group([PAGES, CREDIT], "gunnr-small-print", align="wide", layout=BETWEEN, gap=sp("30")),
        ], "is-style-section-ink gunnr-footer", gap="60"),
        extra="Block Types: core/template-part/footer")

pattern("footer-simple", "Footer, Simple", "One line: the site title, the menu and the credit.",
        ["footer"], "footer, simple, small", group([group([d("site-title", level=0), PAGES, CREDIT], "gunnr-small-print", align="wide", layout=BETWEEN, gap=sp("30"))], "gunnr-footer-simple", align="full", layout=PAGE, pad={"top": sp("40"), "bottom": sp("40")}),
        extra="Block Types: core/template-part/footer")

# Templates

HEADER = d("template-part", slug="header", tagName="header")
FOOTER = d("template-part", slug="footer", tagName="footer")
BAND = {"align": "full", "layout": PAGE}


def ref(slug):
    return d("pattern", slug="gunnr/" + slug)


FULL_COLOR = {"style": {"color": {"duotone": "unset"}}}


templates = {}
SLOT = "<?php if ( 'page' === get_option( 'show_on_front' ) ) : ?>\n%s\n<?php endif; ?>" % d("post-content", align="full", layout=PAGE, c="gunnr-front-content")


def template(slug, name, types, description, inner):
    body = "\n\n".join([HEADER, group(["\n" + "\n\n".join(inner) + "\n"], tag="main", layout=PAGE, margin=ZERO, gap="0"), FOOTER])
    pattern("hidden-" + slug, name, description, [], "", body, inserter=False, extra="Template Types: " + types if types else "")
    templates[slug] = '<!-- wp:pattern {"slug":"gunnr/hidden-%s"} /-->\n' % slug


template("front-page", "Front Page", "front-page, home", "The lead story and the top five, then rows for the sections, a long read, the opinion columns, the latest stories and the editor’s picks.",
         [d("site-title", level=1, isLink=False, c="screen-reader-text"), ref("lead-story"), ref("section-row"), SLOT, ref("long-read"), ref("section-cards"), ref("section-columns"), ref("opinion"), ref("latest-and-picks")])

PAGING = '<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->\n<!-- wp:query-pagination-previous /-->\n\n<!-- wp:query-pagination-numbers /-->\n\n<!-- wp:query-pagination-next /-->\n<!-- /wp:query-pagination -->'
NOTHING = wrap("query-no-results", [p("Nothing here yet. Try another section, or search for a word from the story.", "is-style-lead")])

pattern("hidden-story-front", "Section Front Stories", "The stories of the current query: the first two large, the rest as a grid of cards.", [], "", group([
    query([card("xl", "3/2", 24, 2)], 10, layout=grid(3, "17rem"), inherit=True, gap=sp("60"), align="wide", order_c="gunnr-front", after=[PAGING, NOTHING]),
], pad={"top": sp("60"), "bottom": sp("80")}, **BAND), inserter=False)

pattern("hidden-story-lines", "Story Lines", "The stories of the current query as a ruled list with dates and small pictures.", [], "",
        query([group([d("post-date"), group([kicker(), title(2, "xl"), excerpt(40), d("post-author-name", isLink=True)], "gunnr-card-text", gap="0.375rem"), picture("3/2")], "gunnr-line")], 10, inherit=True, gap="0", align="wide", order_c="gunnr-ruled", after=[PAGING, NOTHING]), inserter=False)

template("index", "Blog Home", "index, home", "All stories as a dated list.", [
    group([h(1, "Latest", "is-style-poster", align="wide"), ref("hidden-story-lines")], pad={"top": sp("60"), "bottom": sp("80")}, gap=sp("50"), **BAND)])

template("archive", "Section Front", "archive", "A section: its name at poster size on the kit color, its description, then its stories.", [
    section([group([d("query-title", type="archive", showPrefix=False, level=1), d("term-description")], "gunnr-front-title", align="wide", gap=sp("30"))], "is-style-section-kit gunnr-textured gunnr-section-front", pad="60"),
    ref("hidden-story-front")])

template("author", "Author", "author", "A writer: portrait, name and biography, then their stories.", [
    section([group([d("avatar", size=160), group([p("Writer", "is-style-label"), d("query-title", type="archive", showPrefix=False, level=1), d("post-author-biography")], gap=sp("30"))], "gunnr-writer", align="wide", layout=ROW, gap=sp("50"))], "is-style-section-paper", pad="60"),
    group([ref("hidden-story-lines")], pad={"top": sp("50"), "bottom": sp("80")}, **BAND)])

template("search", "Search", "search", "A large search field, the words searched for and the stories found.", [
    group([group([d("query-title", type="search", level=1), d("search", label=A("Search stories"), showLabel=False, placeholder=A("Search stories"), buttonText=A("Search"))], align="wide", gap=sp("40")), ref("hidden-story-lines")], pad={"top": sp("60"), "bottom": sp("80")}, gap=sp("60"), **BAND)])

template("404", "Not Found", "404", "The not-found page: a scoreline, a search field and the latest headlines.", [
    section([group([p("4<span aria-hidden=\"true\">–</span>0<span aria-hidden=\"true\">–</span>4", "is-style-number", raw=True), h(1, "Offside. This page is not here.", "is-style-section"), p("It moved, or it was never on the team sheet. Search for it, or pick up one of the stories below.", "is-style-lead"),
                    d("search", label=A("Search stories"), showLabel=False, placeholder=A("Search stories"), buttonText=A("Search"))], align="wide", layout=narrow("44rem", "left"), gap=sp("40"))], "is-style-section-pitch gunnr-marked"),
    section([head("Still playing"), ref("story-list")])])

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
        d("post-title", level=1, fontSize="title"),
        group([d("post-excerpt", excerptLength=100, c="is-style-lead"), group([d("avatar", size=56), group([group([p("By", "gunnr-by"), d("post-author-name", isLink=True)], layout=WRAP, gap="0 0.3rem"), d("post-date"), READ], gap="0")], "gunnr-credits", layout=ROW, gap="0.875rem")], "gunnr-standfirst"),
    ], "gunnr-article-head", align="wide", pad={"top": sp("50"), "bottom": sp("40")}, gap=sp("40")),
    d("post-featured-image", align="wide", c="gunnr-article-picture", **FULL_COLOR),
    d("post-content", align="full", layout=PAGE, c="gunnr-story"),
    ref("hidden-story-end")])

template("single-long-read", "Long Read", "", "A long read: the picture fills the screen with the headline in hoops across it, and the text opens with a drop cap.", [
    group([
        d("post-featured-image", align="full", c="gunnr-opener-picture", **FULL_COLOR),
        group([d("post-terms", term="category", c="is-style-label"), group([d("post-title", level=1, c="is-style-hoops")], "gunnr-hoops")], "gunnr-opener-title", align="wide", gap=sp("20")),
    ], "gunnr-opener", gap="0", **BAND),
    group([d("post-excerpt", excerptLength=100, c="is-style-lead"), byline(avatar=True, read=True)], "gunnr-long-intro", pad={"top": sp("60"), "bottom": sp("50")}, gap=sp("40")),
    d("post-content", align="full", layout=PAGE, c="gunnr-story gunnr-long-story"),
    ref("hidden-story-end")])

template("page", "Page", "page", "A page: its title at poster size, then its content.", [
    group([d("post-title", level=1, c="is-style-poster", align="wide")], pad={"top": sp("60")}, **BAND),
    d("post-featured-image", align="wide", **FULL_COLOR),
    d("post-content", align="full", layout=PAGE, c="gunnr-story", style={"spacing": {"padding": {"bottom": sp("80")}}})])

template("page-no-title", "Page, No Title", "", "A page whose content brings its own heading.", [d("post-content", align="full", layout=PAGE)])

PARTS = ("header", "header-masthead", "footer", "footer-simple", "navigation-overlay")

if __name__ == "__main__":
    root = sys.argv[1] if len(sys.argv) > 1 else os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
    files = {os.path.join("patterns", slug + ".php"): body for slug, body in out}
    files.update({os.path.join("templates", slug + ".html"): body for slug, body in templates.items()})
    files.update({os.path.join("parts", slug + ".html"): '<!-- wp:pattern {"slug":"gunnr/%s"} /-->\n' % slug for slug in PARTS})
    for folder in ("patterns", "templates", "parts"):
        os.makedirs(os.path.join(root, folder), exist_ok=True)
        for f in os.listdir(os.path.join(root, folder)):
            if os.path.join(folder, f) not in files:
                os.remove(os.path.join(root, folder, f))
    for path, body in files.items():
        with open(os.path.join(root, path), "w") as f:
            f.write(body)
    print(f"{len(files)} files")
