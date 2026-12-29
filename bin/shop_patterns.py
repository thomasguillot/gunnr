"""The patterns of the shop: home pages, and products for stories and pages. bin/build-patterns.py calls write() with its own helpers."""

SHOP = ["gunnr-shop"]
SHOP_URL = "<?php echo esc_url( (string) get_post_type_archive_link( 'product' ) ); ?>"


def setup(*pairs):
    """PHP that gives variables their values, with the equals signs below each other."""
    wide = max(len(name) for name, _ in pairs)
    return "\n".join("$gunnr_%s = %s;" % (name.ljust(wide), value) for name, value in pairs)


def rows(number):
    return ("rows", "function_exists( 'gunnr_shop_rows' ) ? gunnr_shop_rows( %d ) : array()" % number)


def tax(name, index):
    return (name, "isset( $gunnr_rows[%d] ) ? $gunnr_rows[%d]['tax'] : '{}'" % (index, index))


def write(b):
    T, p, h, d, w, woo, group, column, columns, section, head = b.T, b.p, b.h, b.d, b.w, b.woo, b.group, b.column, b.columns, b.section, b.head
    button, buttons, grid, sp, cls, when, title, products = b.button, b.buttons, b.grid, b.sp, b.cls, b.when, b.title, b.products
    COLOR, PAPER = "is-style-section-color gunnr-textured", "is-style-section-paper"
    SELLING = {"orderBy": "popularity", "order": "desc"}
    NEWEST = {"orderBy": "date", "order": "desc"}
    ANY_STOCK = {"woocommerceStockStatus": ["instock", "outofstock", "onbackorder"]}
    EVERYTHING = '<a href="%s">%s</a>' % (SHOP_URL, T("Everything in the shop"))
    BUY = w("product-button")
    PRICE = w("product-price")

    def home(slug, name, description, keywords, parts, setup=""):
        b.pattern("shop-" + slug, name, description, SHOP, keywords + ", shop, home page", "\n\n".join([*parts, b.ref("hidden-shop-returns")]), setup=setup)

    def part(inner, c="", **o):
        return section(inner, cls("gunnr-shop-part", c), **o)

    def stocked(inner, c="", **o):
        """A section that goes when there is no product for it."""
        return part(inner, cls("gunnr-stocked", c), **o)

    def summary(words, c=""):
        return d("post-excerpt", **{**b.SUMMARY, "excerptLength": words}, showMoreOnNewLine=False, **({"c": c} if c else {}))

    def name(level, size=None, **o):
        return title(level, size, **o, **b.NAME)

    def image(ratio, c="", **o):
        return w("product-image", showSaleBadge=False, aspectRatio=ratio, **o, **({"c": c} if c else {}))

    def strip(level=3, size="lg", words=0, buy=False):
        """A product in a list: text first, and a small picture at the end of the line."""
        text = [name(level, size)] + ([summary(words)] if words else []) + [group([PRICE, BUY], "gunnr-buy-line", layout=b.WRAP, gap="0.5rem 1rem") if buy else PRICE, w("product-stock-indicator")]
        return group([group(text, "gunnr-card-text", gap="0.375rem"), image("1", imageSizing="thumbnail")], "gunnr-product-card gunnr-product-strip", layout=b.ROW, gap=sp("30"))

    def ranked(level=3, size="lg"):
        return group([name(level, size), PRICE], "gunnr-product-card gunnr-card-text", gap="0.25rem")

    def row_head(row, level=2):
        return head("<?php echo esc_html( %s['name'] ); ?>" % row, '<a href="<?php echo esc_url( %s[\'url\'] ); ?>"><?php echo esc_html( %s[\'more\'] ); ?></a>' % (row, row))

    def single(var, inner, c=""):
        """One product, chosen when the pattern is added. The editor can choose another."""
        return woo("single-product", inner, c, save="woocommerce", productId="@!%s!@" % var)

    def stands(per, c):
        """The categories of the shop, each with the number of its products. The first one is the largest."""
        q = {"perPage": per, "taxonomy": "product_cat", "order": "desc", "orderBy": "count", "include": [], "hideEmpty": True, "showNested": False, "inherit": False}
        x = b.Box("wp-block-terms-query", cls("gunnr-stands", c), align="full" if c == "gunnr-wall" else "wide")
        return "%s\n<div%s>%s</div>\n<!-- /wp:terms-query -->" % (b.comment("terms-query", {"termQuery": q, **x.attrs}), x.html(), b.wrap("term-template", [d("term-name", level=2, isLink=True), d("term-count", bracketType="none")]))

    def wall(per):
        return group([stands(per, "gunnr-wall")], "gunnr-shop-part gunnr-has-stands", align="full", layout=b.PAGE, margin=b.ZERO)

    def spread(var, level, c, flip=False):
        """One product across the page: its picture, its name over the edge of it, and its price as a large numeral."""
        return group([single(var, [
            image("1", "gunnr-spread-picture"),
            group([group([d("post-title", level=level, isLink=True, c="is-style-highlight", **b.NAME)], "gunnr-highlight"), summary(34, "is-style-lead"), b.PRICE, BUY], "gunnr-spread-text", gap=sp("30")),
        ], "gunnr-spread" + (" gunnr-spread-flip" if flip else ""))], cls("gunnr-shop-part gunnr-one-product", c), align="full", layout=b.FLOW, margin=b.ZERO, pad={"top": "0", "right": "0", "bottom": "0", "left": "0"})

    def panel(var, c):
        return group([single(var, [image("3/4"), group([name(2, "xxl"), summary(20), group([b.PRICE, BUY], "gunnr-panel-buy", layout=b.BETWEEN, gap="0.75rem")], "gunnr-panel-text", gap="0.5rem")])], cls("gunnr-one-product gunnr-shop-panel", c), gap="0")

    # The home pages.

    first = "$gunnr_rows[0]"
    second = "$gunnr_rows[1]"
    home("front", "Shop Home Page, Front Page", "A shop edited like a magazine: one product leads with its name on a block of color, the best sellers are numbered beside it, then come the newest products and rows for your two largest categories.",
         "lead, featured, best sellers, new", [
             group([columns([
                 column([products(group([
                     image("16/10", "gunnr-lead-picture"),
                     group([d("post-title", level=1, isLink=True, c="is-style-highlight", **b.NAME)], "gunnr-highlight"),
                     group([summary(34, "is-style-lead"), group([PRICE, BUY, b.ALL_LIKE_IT], "gunnr-buy-line gunnr-lead-buy", layout=b.WRAP, gap="0.75rem 1.5rem")], "gunnr-lead-text", gap=sp("30")),
                 ], "gunnr-lead gunnr-lead-product", gap="0"), 1, 1, "gunnr-one", align=None, key=1, gunnrShop="lead", **NEWEST)], width="66.66%"),
                 column([group([h(2, "Best sellers", "is-style-label"), products(ranked(size="xl"), 5, 1, "gunnr-ranked", align=None, key=2, gunnrShop="sellers", **SELLING)], "gunnr-rail gunnr-stocked", gap=sp("40")),
                         group([h(2, "Also in the shop", "is-style-label"), products(strip(), 4, 1, "gunnr-strips", align=None, key=3, gunnrShop="others", **NEWEST)], "gunnr-rail gunnr-stocked", gap=sp("40"))], width="33.33%"),
             ], "gunnr-lead-row", align="wide", gap=sp("50"))], "gunnr-shop-part gunnr-stocked gunnr-opening gunnr-lead-band", align="full", layout=b.PAGE, margin=b.ZERO, pad={"bottom": sp("60")}),
             part([head("Departments", EVERYTHING), stands(24, "gunnr-stand-line")], "gunnr-has-stands gunnr-over-100", pad="50", gap="40"),
             stocked([columns([
                 column([h(2, "New in the shop", "is-style-poster"), p("What came in last. Everything else is one click away.", "is-style-lead"), buttons([button("See everything", href=SHOP_URL)])], width="42%", gap=sp("40")),
                 column([products(b.product_card(3, "lg"), 3, 3, "gunnr-three", align=None, key=4, gunnrShop="rest", **NEWEST)], width="58%", c="gunnr-end"),
             ], align="wide", gap=sp("60"))], COLOR),
             when("$gunnr_rows", stocked([row_head(first), columns([
                 column([products(group([image("3/2"), group([name(3, "xxl"), summary(30), PRICE], "gunnr-card-text", gap="0.5rem")], "gunnr-product-card", gap="0.875rem"), 1, 1, "gunnr-one", align=None, key=5, gunnrShop="rest", taxQuery="@!gunnr_first_tax!@", orderBy="menu_order")], width="58%"),
                 column([products(strip(), 4, 1, "gunnr-strips", align=None, key=6, gunnrShop="rest", taxQuery="@!gunnr_first_tax!@", orderBy="menu_order")], width="42%"),
             ], "gunnr-shop-row", align="wide", gap=sp("50"))])),
             when("isset( %s )" % second, stocked([row_head(second), products(b.product_card(3), 4, 4, "gunnr-shelf", key=7, gunnrShop="rest", taxQuery="@!gunnr_second_tax!@", orderBy="menu_order")], PAPER)),
         ], setup=setup(("rows", "function_exists( 'gunnr_shop_rows' ) ? gunnr_shop_rows( 2, 0, true ) : array()"), tax("first_tax", 0), tax("second_tax", 1)))

    table_row = group([image("1", imageSizing="thumbnail"), group([name(2, "xl"), d("post-terms", term="product_cat")], "gunnr-table-name", gap="0.25rem"), w("product-stock-indicator", c="gunnr-says-in-stock"), PRICE, BUY], "gunnr-product-card gunnr-table-row")

    def department(i):
        row = "$gunnr_rows[%d]" % i
        return when("isset( %s )" % row, group([h(3, '<a href="<?php echo esc_url( %s[\'url\'] ); ?>"><?php echo esc_html( %s[\'name\'] ); ?></a>' % (row, row), raw=True, size="xl"),
                                                products(ranked(4), 3, 1, "gunnr-ranked", align=None, key=2 + i, gunnrShop="all", taxQuery="@!gunnr_tax_%d!@" % i, **SELLING)], "gunnr-department gunnr-stocked", gap=sp("30")), nested=i > 0)

    home("table", "Shop Home Page, Table", "The shop as a league table: the ten products that sell most with large numerals, their stock and price, then the first three of your largest categories and the newest products. It works without pictures.",
         "best sellers, ranking, numbered, table, list", [
             part([group([h(1, "The table", "is-style-poster"), p("The more a thing sells, the higher it stands. A new shop starts level.", "is-style-lead")], "gunnr-table-top", align="wide", layout=b.BETWEEN, gap="1rem 3rem")], cls("gunnr-opening", COLOR), pad="60", bottom="50"),
             stocked([group([p("Rank"), p("Product"), p("Stock"), p("Price")], "gunnr-table-head", align="wide"),
                      products(table_row, 10, 1, "gunnr-table", key=1, gunnrShop="all", **SELLING, **ANY_STOCK), p(EVERYTHING, "gunnr-more", raw=True, align="wide")], pad="30", bottom="70", gap="0"),
             when("count( $gunnr_rows ) > 1", stocked([head("Top of each department", EVERYTHING), group([department(i) for i in range(3)], align="wide", layout=grid(3, "16rem"), gap=sp("50"))], cls("gunnr-over-10", PAPER))),
             stocked([head("New in the shop"), products(b.product_card(3), 4, 4, "gunnr-shelf", key=5, gunnrShop="rest", **NEWEST)], "gunnr-over-10"),
         ], setup=setup(rows(3), *(tax("tax_%d" % i, i) for i in range(3))))

    home("stands", "Shop Home Page, Stands", "A wall of color blocks, one for each of your main categories, up to 24 and the largest first, with its name at poster size and how many products it has. The number of all products and a search field come first. It works without pictures.",
         "categories, departments, search, large shop, colors", [
             part([group([b.bound("gunnr/product-count", "gunnr-figure gunnr-total"), group([h(1, "Things in the shop", "is-style-section"), d("search", label=b.A("Search products"), showLabel=False, placeholder=b.A("What are you looking for?"), buttonText=b.A("Search"), query={"post_type": "product"})], gap=sp("30"))], "gunnr-total-row", align="wide")], "gunnr-opening", pad="60"),
             wall(24),
             stocked([head("Just in", EVERYTHING), products(b.product_card(3, "md", "3/4"), 5, 5, "gunnr-five", key=1, gunnrShop="rest", **NEWEST)]),
         ])

    five = ["one", "two", "three", "four", "five"]
    home("five-things", "Shop Home Page, Five Things", "No list: each product has a place of its own, with its price as large as the page allows and a button to buy it. For a shop with up to eight products, or for the five that matter.",
         "single products, featured, small shop, band, fan shop", [
             spread("gunnr_one", 1, cls("gunnr-opening", COLOR)),
             when("$gunnr_two", spread("gunnr_two", 2, "", flip=True)),
             when("$gunnr_three", group([panel("gunnr_three", PAPER), when("$gunnr_four", panel("gunnr_four", "is-style-section-deep"), nested=True), when("$gunnr_five", panel("gunnr_five", PAPER), nested=True)], "gunnr-shop-part gunnr-shop-panels", align="full", margin=b.ZERO)),
         ], setup="list( %s ) = array_pad( function_exists( 'gunnr_shop_picks' ) ? gunnr_shop_picks( 5 ) : array(), 5, 0 );" % ", ".join("$gunnr_" + x for x in five))

    def offer(what, text, amount, per):
        return group([group([h(3, what, size="xxl"), p(text)], gap="0.25rem"), group([p(amount, "gunnr-figure"), p(per, "gunnr-figure-text")], "gunnr-offer-price", gap="0"), buttons([button("Sign up")])], "gunnr-offer-line")

    home("newsstand", "Shop Home Page, Newsstand", "For a magazine that sells itself: the newest issue on the main color of the style, subscriptions with large prices, a rack of older issues, and rows for two other categories. The contents of the issue and the prices of the subscriptions are samples: replace them with yours.",
         "magazine, issues, subscriptions, covers, books, prints", [
             group([single("gunnr_issue", [
                 image("3/4", "gunnr-front-cover"),
                 group([d("post-title", level=1, isLink=True, c="is-style-poster", **b.NAME),
                        b.table(None, [["12", "The first story, and why it comes first"], ["34", "The one that people will talk about"], ["58", "What something costs, and who pays for it"], ["72", "Letters, one of them angry"]], "is-style-contents"),
                        group([PRICE, BUY, buttons([button("Subscribe", "is-style-outline", href="#subscribe")])], "gunnr-buy-line gunnr-lead-buy", layout=b.WRAP, gap="0.75rem 1.25rem")], "gunnr-front-text", gap=sp("40")),
             ], "gunnr-newsstand-front")], cls("gunnr-shop-part gunnr-one-product gunnr-opening", COLOR), align="full", layout=b.PAGE, margin=b.ZERO, pad={"top": sp("50"), "bottom": sp("50")}),
             part([head("Subscribe").replace('<h2 class="', '<h2 id="subscribe" class="'), group([
                 offer("Digital", "Every story on the site, and every issue as a file.", "$5", "a month"),
                 offer("Print and digital", "Four issues a year through your door, and all of the above.", "$60", "a year"),
                 offer("Everything we print", "All of the above, and our book of the year before the shop has it.", "$90", "a year"),
             ], align="wide", gap="0")]),
             when("$gunnr_row", stocked([row_head("$gunnr_row"), products(b.product_card(3, "md", "3/4"), 6, 6, "gunnr-shelf gunnr-rack", key=1, gunnrShop="rest", taxQuery="@!gunnr_row_tax!@", **NEWEST, **ANY_STOCK)], PAPER)),
             when("$gunnr_rows", part([columns([
                 column([group([row_head(first), products(strip(words=18, buy=True), 3, 1, "gunnr-strips gunnr-strips-first", align=None, key=2, gunnrShop="rest", taxQuery="@!gunnr_first_tax!@", orderBy="menu_order")], "gunnr-stocked", gap=sp("40"))], width="58%"),
                 when("isset( %s )" % second, column([group([row_head(second), products(b.product_card(3, "lg", "3/2"), 2, 1, "gunnr-pair", align=None, key=3, gunnrShop="rest", taxQuery="@!gunnr_second_tax!@", orderBy="menu_order")], "gunnr-stocked", gap=sp("40"))], width="42%"), nested=True),
             ], "gunnr-shop-columns-two", align="wide", gap=sp("50"))])),
         ], setup=setup(("issue", "function_exists( 'gunnr_newest_issue' ) ? gunnr_newest_issue() : 0"), ("row", "$gunnr_issue ? gunnr_shop_row_of( $gunnr_issue ) : array()"), ("row_tax", "$gunnr_row ? $gunnr_row['tax'] : '{}'"),
                                                 ("rows", "$gunnr_issue ? gunnr_shop_rows( 2, $gunnr_issue ) : array()"), tax("first_tax", 0), tax("second_tax", 1)))

    # The sections.

    PICK = "$gunnr_one = function_exists( 'gunnr_shop_picks' ) ? (int) current( gunnr_shop_picks( 1 ) ) : 0;"

    def piece(slug, name, description, categories, keywords, body, setup="", **o):
        b.pattern("shop-" + slug, name, description, SHOP + categories, keywords + ", shop, product", body, setup=setup, **o)

    piece("product-band", "One Product, Full Width", "A band across the page for one product: its picture, its name over the edge of it, and its price as a large numeral.",
          ["banner"], "featured, hero, band", spread("gunnr_one", 2, COLOR), PICK)

    piece("product-panel", "Product in a Story", "The product that a story is about, in a panel: a small picture, a few words, the price and a button.",
          [], "story, inline, panel, buy",
          group([single("gunnr_one", [group([image("1", imageSizing="thumbnail"), group([name(3, "xl"), summary(24), group([PRICE, BUY], "gunnr-buy-line", layout=b.WRAP, gap="0.5rem 1rem")], "gunnr-card-text", gap="0.5rem")], "gunnr-panel-row")])], "gunnr-shop-part gunnr-one-product gunnr-panel"), PICK, width=720)

    piece("end-of-story", "Products at the End of a Story", "Three products under a rule, with small pictures.",
          [], "story, related, three, end",
          group([head("From the shop", EVERYTHING), products(strip(), 3, 3, "gunnr-story-products", key=1, gunnrShop="rest", **NEWEST)], "gunnr-shop-part gunnr-stocked", align="wide", gap=sp("40")))

    piece("category-row", "Category Blocks", "Your four largest categories as blocks of color, each with its name and how many products it has.",
          [], "categories, departments, colors", wall(4))

    piece("sale", "Sale", "Your largest discount as a numeral as large as the page allows, beside three products on sale. It hides while nothing is on sale.",
          ["banner"], "sale, discount, offer, percent",
          stocked([group([
              group([p("Up to", "is-style-label"), b.bound("gunnr/top-discount", "gunnr-figure gunnr-discount"), h(2, "On sale now", "is-style-section"), buttons([button("Go to the shop", href=SHOP_URL)])], gap=sp("30")),
              products(strip(), 3, 1, "gunnr-strips", align=None, key=1, gunnrShop="all", woocommerceOnSale=True, **NEWEST),
          ], "gunnr-sale", align="wide")], COLOR))

    piece("shipping", "Shipping and Returns", "The numbers are samples: replace them with yours before you publish. Three large numerals for what people ask before they buy: what shipping costs, when it leaves and how long they can change their mind.",
          ["text"], "shipping, returns, delivery, terms, facts",
          part([head("Shipping and returns", '<a href="<?php echo esc_url( get_permalink( $gunnr_returns ) ); ?>">%s</a>' % T("More about it"), "$gunnr_returns"),
                group([b.figure("$6", "to ship, and nothing from $80"), b.figure("2", "working days before it leaves us"), b.figure("30", "days to change your mind")], "gunnr-keys", align="wide", layout=grid(3, "13rem"), gap=sp("40"))]), b.RETURNS)
