"""The patterns that are a whole page. bin/build-patterns.py calls write() with its own helpers."""

PAGES = ["gunnr-pages"]
MAIL = '<a href="mailto:%s@example.com">%s@example.com</a>'


def write(b):
    T, X, p, h, group, column, columns, section, head = b.T, b.X, b.p, b.h, b.group, b.column, b.columns, b.section, b.head
    button, buttons, grid, sp = b.button, b.buttons, b.grid, b.sp
    COLOR, DEEP, INK, PAPER = "is-style-section-color gunnr-textured", "is-style-section-deep gunnr-textured", "is-style-section-ink", "is-style-section-paper"

    def page(slug, name, description, categories, keywords, parts, **o):
        b.pattern("page-" + slug, name, description, PAGES + categories, keywords + ", full page", "\n\n".join(parts), **o)

    def part(inner, c="", **o):
        return section(inner, b.cls("gunnr-page-part", c), **o)

    def opening(inner, c="", **o):
        """The first section of a page. It holds the level 1 heading, so inc/pages.php leaves out the page title."""
        return part(inner, b.cls("gunnr-opening", c), **{"pad": "60", **o})

    def halves(first, second, widths=("58%", "42%"), gap="30", **o):
        return columns([column(first, width=widths[0], gap=sp(gap)), column(second, width=widths[1], gap=sp(gap), **o)], align="wide", gap=sp("60"))

    def title(level, text, size="", **o):
        """A heading in the type of a poster. The two smaller sizes are in pages.css."""
        return h(level, text, b.cls("is-style-poster", "gunnr-size-" + size if size else ""), **o)

    def link(text):
        return '<a href="#">%s</a>' % T(text)

    def ticks(items):
        return b.ul([T(i) for i in items], "is-style-ruled gunnr-ticks")

    def table(headings, rows, c, **o):
        return b.table(headings, rows, c, align="wide", **o)

    def price(amount, per):
        return group([p(amount, "gunnr-figure"), p(per, "gunnr-figure-text")], "gunnr-price", layout=b.WRAP, gap="0.5rem")

    def key(heading, text):
        return group([h(2, heading, size="xl"), p(text, "gunnr-figure-text")], "gunnr-key", gap="0.375rem")

    def details(question, reply, is_open=False):
        a = {"showContent": True} if is_open else {}
        return "%s\n<details class=\"wp-block-details\"%s><summary>%s</summary>%s</details>\n<!-- /wp:details -->" % (b.comment("details", a), " open" if is_open else "", T(question), p(reply))

    def initials(text, name, c=""):
        return p('<span aria-hidden="true">%s</span>' % X(text, "initials of: " + name), b.cls("gunnr-initials", c), raw=True)

    def member(year, letters, name, text, more):
        return group([p(year, "gunnr-figure", raw=True), initials(letters, name), group([h(3, name, size="xxl"), p(text)], gap="0.375rem"), p(link(more), "gunnr-more", raw=True)], "gunnr-member", gap="0")

    page("about", "About Page", "A page about your magazine: the team as a list with the year each one came, what you stand for, and how you got here. The texts are samples: replace them with yours.",
         ["about", "team"], "about, team, staff, writers, masthead, history", [
             opening([halves([title(1, "Four people, one city")], [p("We are an independent magazine about one city and the people who keep it going. We started at a kitchen table, and we still argue at one.", "is-style-lead")], c="gunnr-end")], COLOR),
             part([head("Who writes, and since when"), group([
                 member("’09", "NE", "Name of the editor", "Reads every story twice, the second time out loud. Started this magazine with a borrowed laptop and no plan for the second issue.", "Stories by the editor"),
                 member("’14", "NR", "Name of the reporter", "Covers the city, the money behind it and the people who sweep up after. Goes to the meetings so that you do not have to.", "Stories by the reporter"),
                 member("’19", "NC", "Name of the critic", "Writes about food, films and anything else with an opening night. Pays for the ticket, and for the meal.", "Stories by the critic"),
                 member("’22", "NP", "Name of the photographer", "Takes the pictures and most of the wrong turns. Knows where the light is good at four in the afternoon.", "Pictures by the photographer"),
             ], "gunnr-members", align="wide", gap="0")]),
             part([halves([h(2, "Nobody sees a story before you do", "is-style-section")], [
                 p("No sponsor, no owner and no friend of the house. We go and look, we talk to people, and we say who told us. When we get something wrong, we say so at the top of the story and not at the bottom."),
                 p("Most of our money comes from subscribers. The rest comes from advertisements, and each one says that it is one."),
             ], widths=("42%", "58%"))], INK),
             part([head("How we got here"), group([
                 b.figure("2009", "The first issue. 300 copies, one of them upside down."),
                 b.figure("2014", "An office with a door, above a shop that repairs umbrellas."),
                 b.figure("2019", "The first story that changed a law. It was a short law."),
                 b.figure("2026", "Four people, 8,000 subscribers and the same kitchen table."),
             ], "gunnr-years", align="wide", layout=grid(4, "8rem"), gap=sp("50"))]),
         ])

    def offer(name, amount, per, text, action):
        return group([h(2, name, "is-style-section"), price(amount, per), p(text), buttons([button(action, "is-style-outline")])], "gunnr-other-offer", gap=sp("30"))

    page("subscribe-price", "Subscribe Page, One Price", "A page that sells a subscription: one offer with a very large price, two others beside it, then questions and a quote. The buttons are links: point them at a page or a product. A price of up to three characters looks best. The texts are samples: replace them with yours, above all what is in brackets.",
         ["call-to-action"], "subscribe, subscription, membership, price, pricing, plans, support", [
             opening([columns([
                 column([title(1, "Every story, for a coffee a month", "headline"), p("$5", "is-style-number gunnr-offer-price"),
                         p("a month, for [everything on the site] and [every issue] as a file. [Stop when you like.]", "is-style-lead"),
                         ticks(["[Every story], on every day", "[Every issue], to read or download", "[No ads] between the paragraphs"]),
                         buttons([button("Subscribe for $5 a month")])], width="58.33%", c=COLOR + " gunnr-offer-main", gap=sp("40")),
                 column([offer("With the magazine", "$60", "a year", "[Four] printed issues through your door, and [everything on the site].", "Get the magazine"),
                         offer("For two", "$90", "a year", "The same for you and somebody you like. We send them [a card].", "Get it for two")], width="41.66%", c=PAPER + " gunnr-offer-others", gap=sp("50")),
             ], "gunnr-offers", align="full", gap="0")], pad="0"),
             part([halves([head("Good questions"), group([
                 details("Can I stop?", "Yes, [from your account, in two clicks]. You keep what you paid for [until the end of the month].", True),
                 details("Do you ship to other countries?", "Yes. The magazine takes [about a week], and costs [$3 more] an issue."),
                 details("Is there a price for students?", "[Half.] Write to us from the address of your school."),
                 details("Can I give it to somebody?", "Yes. We send them [a card] that does not say what it cost."),
             ], gap="0")], [b.quote("I came for one story. That was six years ago.", "A reader, in a letter")], gap="40")]),
         ])

    def drop_cap(text):
        return '<!-- wp:paragraph {"dropCap":true} -->\n<p class="has-drop-cap">%s</p>\n<!-- /wp:paragraph -->' % T(text)

    def issue(name, number):
        """A cover of the magazine: a drawing of the theme with the site title and a number on it."""
        src = "<?php echo esc_url( get_theme_file_uri( 'assets/images/%s' ) ); ?>" % name
        a = {"url": src, "dimRatio": 0, "isUserOverlayColor": True, "sizeSlug": "full", "className": "gunnr-issue", "style": {"dimensions": {"aspectRatio": "3/4"}}, "layout": b.FLOW}
        inner = [b.d("site-title", level=0, isLink=False), p(number, "is-style-number", raw=True)]
        return column(['%s\n<div class="wp-block-cover gunnr-issue"><img class="wp-block-cover__image-background size-full" alt="" src="%s" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container">%s</div></div>\n<!-- /wp:cover -->' % (b.comment("cover", a), src, "\n\n".join(inner))])

    def amount(text):
        return "<strong>%s</strong>" % T(text)

    yes, no = "<strong>%s</strong>" % X("Yes", "in a table that compares"), X("No", "in a table that compares")
    page("subscribe-letter", "Subscribe Page, Letter", "A page that asks for support: a letter that says why, one price beside three covers, a table that compares, and three stories to read first. The button is a link: point it at a page or a product. The texts are samples: replace them with yours, above all what is in brackets.",
         ["call-to-action", "text"], "subscribe, subscription, membership, support, donate, letter, compare, pricing", [
             opening([columns([
                 column([title(1, "We would rather owe you than a sponsor", "title"),
                     drop_cap("Two thirds of the money that makes this magazine comes from the people who read it. That is why nobody has ever asked us to change a headline and got an answer."),
                     p("It pays for four people, a great many bus tickets and a very old printer. It does not pay for a parking lot. If you have read three stories this month, you are the sort of person we mean."),
                     p("Name of the editor", "is-style-small"),
                 ], gap=sp("40")),
                 column([columns([issue("harbor.jpg", "46"), issue("market.jpg", "47"), issue("street.jpg", "48")], stacked=False, gap=sp("20")),
                         group([h(2, "Four issues, one year"), price("$60", "or $5 a month without paper"), buttons([button("Subscribe")], "gunnr-wide-button"), p("Renews [once a year]. We write to you [two weeks before].", "is-style-small")], "gunnr-panel", gap=sp("30"))], width="38%", gap=sp("30")),
             ], "gunnr-letter", align="wide", gap=sp("60"))]),
             part([head("What you get"), table([X(x, "heading in a table that compares subscriptions") for x in ("What", "Free", "Digital", "Print")], [
                 ["[Three] stories a month", yes, yes, yes],
                 ["[Every] story", no, yes, yes],
                 ["[Every issue] as a file", no, yes, yes],
                 ["[Four] printed issues a year", no, no, yes],
                 ["Price", amount("$0"), amount("$5") + " " + T("a month"), amount("$60") + " " + T("a year")],
             ], "gunnr-compare", row_headings=True)], PAPER),
             part([head("Read one first", link("All stories")), b.query([group([b.picture(), b.title(3, "xl")], "gunnr-card", gap="0.875rem")], 3, layout=grid(3, "15rem"), gap=sp("50"), align="wide", order_c="gunnr-fit")], "gunnr-filled"),
         ])

    program = [
        ("7:00", "Doors, and soup", "The kitchen opens first, and closes when the pot is empty.", None),
        ("7:30", "The night boat, by its captain", "Seventeen years without a crossing, and what the harbor sounds like now.", ("NC", "Name of the captain")),
        ("8:15", "How to read a city budget, with volunteers", "We need three people who can add, and one who can argue.", ("NR", "Name of the reporter")),
        ("9:00", "Nineteen buses, one flask", "Slides, a map and the longest line in town.", ("NP", "Name of the photographer")),
        ("9:45", "Questions, then everybody helps with the chairs", None, None),
    ]

    page("event-poster", "Event Page, Poster", "A page for one event: the date as large as a poster, the facts, a ticket button, a picture and the program. The button is a link: point it at a page or a product. The texts are samples: replace them with yours, above all what is in brackets.",
         ["banner"], "event, date, tickets, concert, talk, festival, poster, program", [
             opening([group([
                 group([p("8", "is-style-number gunnr-day", raw=True), group([p("January", "gunnr-month"), p("Friday, from 7 until the chairs are stacked. Old Customs House, Pier Street.", "is-style-lead")], "gunnr-month-text", gap=sp("30"))], "gunnr-date", layout=b.WRAP, gap=sp("50")),
                 title(1, "Five stories, one night", "title"),
             ], align="wide", gap=sp("50"))], COLOR),
             part([group([
                 key("When", "Friday, January 8. Doors at 7:00 PM."),
                 key("Where", "Old Customs House, [3 Pier Street]. There is a ramp on the river side."),
                 key("How much", "$12, or $8 with a subscription. Soup is included."),
                 key("Getting home", "The last bus leaves at 11:10 PM, and the driver will be in the audience."),
             ], align="wide", layout=grid(4, "8rem"), gap=sp("50")),
                 group([buttons([button("Get a ticket for $12")]), p("46 of 140 seats left", "gunnr-seats")], align="wide", layout=b.WRAP, gap=sp("30"))], pad="60"),
             part([b.art("harbor.jpg", "Drawing of a ferry crossing a harbor at night", "21/9", align="full")], "gunnr-panorama", pad="0"),
             part([head("What happens"), table(["Time", X("What", "heading in the program of an event")], [[time, "<strong>%s</strong>%s" % (T(what), "<br>" + T(text) if text else "")] for time, what, text, _ in program], "gunnr-schedule")]),
         ])

    def talk(time, what, text, who):
        return group([p(time, "gunnr-figure"), group(
            [h(2, what)] + ([p(text)] if text else []) + ([group([initials(*who, "gunnr-initials-small"), p(who[1], "gunnr-figure-text")], layout=b.ROW, gap="0.625rem")] if who else []), gap="0.5rem")], "gunnr-talk", gap="0")

    page("event-program", "Event Page, Program", "A page for an event with several parts: the name on a block of color across a picture, then the program with large times beside a box with prices. The button is a link: point it at a page or a product. The texts are samples: replace them with yours, above all what is in brackets.",
         ["banner"], "event, program, schedule, tickets, conference, festival, talks, workshop", [
             part([group([
                 b.art("street.jpg", "Drawing of a red bus on a winding road between colored map pins", "21/9", c="gunnr-lead-picture"),
                 group([h(1, "Three talks and a pot of soup", "is-style-highlight")], "gunnr-highlight"),
                 p("Three talks about the city, by the people who take the bus across it. Friday, January 8, at the Old Customs House.", "is-style-lead"),
             ], "gunnr-lead-row gunnr-lead", align="wide", gap="0")], "gunnr-opening gunnr-lead-band gunnr-event-opening", pad="0"),
             part([columns([
                 column([group([h(2, "Tickets"), b.table(None, [["One seat", "$12"], ["With a subscription", "$8"], ["Four seats", "$40"]], "is-style-facts"), buttons([button("Get a ticket")], "gunnr-wide-button"),
                                p("46 of 140 seats left", "gunnr-seats"), p("Old Customs House, [3 Pier Street]. There is a ramp on the river side.", "gunnr-figure-text"),
                                p("Put the block of your ticket plugin in place of the button, if you have one.", "is-style-small")], "gunnr-panel", gap=sp("30"))], width="38%"),
                 column([group([talk(*item) for item in program], gap="0")]),
             ], "gunnr-program", align="wide", gap=sp("60"))], pad="60"),
         ])

    def desk(heading, text, address):
        return columns([column([h(2, heading, size="xxxl"), p(text)], width="58%", gap="0.25rem"), column([p(MAIL % (address, address), "gunnr-more", raw=True)], width="42%")], "gunnr-desk", align="wide", gap=sp("20"))

    page("contact", "Contact Page", "A page with one address for each reason to write, then where you are and when the door is open. The texts are samples: replace them with yours, above all what is in brackets.",
         ["contact"], "contact, email, address, phone, corrections, tips, office", [
             opening([title(1, "Write to us", align="wide"), group([
                 desk("Something happened", "Three sentences are enough. We answer within two weeks.", "desk"),
                 desk("We got it wrong", "We correct it at the top of the story, with the time.", "corrections"),
                 desk("Your subscription", "Write from the address that you signed up with.", "hello"),
                 desk("You want to advertise", "Sizes and prices are on their own page.", "ads"),
             ], align="wide", gap="0")], gap="50"),
             part([halves([title(2, "Or ring the bell", "title")], [p("[14 Tallow Street, second floor]", "gunnr-address"), p("[Weekdays from 9 to 5.] On the day we go to print, ring twice.", "gunnr-address"), p('<a href="tel:5550114">555-0114</a>', "gunnr-address", raw=True)], c="gunnr-end")], COLOR),
         ])

    page("advertise", "Advertise Page", "A page for advertisers: how many people read you, the places with their sizes and prices, and what you say no to. The texts are samples: replace them with yours.",
         ["services"], "advertise, advertising, ads, sponsors, rates, media kit, audience", [
             opening([halves([title(1, "Stand next to the story")], [p("Not in it. No sponsor sees a story before our readers do, and that is why our readers are here.", "is-style-lead")], c="gunnr-end")], DEEP),
             part([group([b.figure("61k", "people read the site in a month"), b.figure("8,140", "pay for it"), b.figure("7,900", "open the Friday email, on a Friday")], "gunnr-keys", align="wide", layout=grid(3, "13rem"), gap=sp("50"))]),
             part([head("Places and prices"), table(["Place", "Size", "Price"], [
                 ["Under the lead story", "970 by 250, and 320 by 100 on a phone", "$900 a week"],
                 ["Between two sections", "970 by 250, and 300 by 250 on a phone", "$600 a week"],
                 ["The Friday email", "One picture and 40 words", "$450 an issue"],
                 ["Inside back cover", "8.5 by 11 inches, in color", "$1,400 an issue"],
                 ["Beside the letters", "Half a page, in black and white", "$500 an issue"],
             ], "gunnr-rates", row_headings=True)], PAPER),
             part([halves([h(2, "What we say no to", "is-style-section")], [
                 p("Betting, anything that moves while people read, and stories written by the person who pays for them.", "is-style-lead"),
                 buttons([button("Write to us", href="mailto:ads@example.com"), button("Get the rates as a file", "is-style-outline")])], widths=("42%", "58%"))]),
         ])

    def older(text, date):
        return group([h(3, link(text), raw=True, size="lg"), p(date, "is-style-small")], "gunnr-older", layout=b.APART, gap=sp("30"))

    page("newsletter", "Newsletter Page", "A page for your newsletter: a large promise, the way to sign up, a look inside the last one, what is in it and older ones. The button is a link: put the sign-up form of your newsletter plugin in its place. The texts are samples: replace them with yours.",
         ["call-to-action"], "newsletter, email, subscribe, sign up, archive", [
             opening([columns([
                 column([title(1, "One email, every Friday"), p("The week’s best stories, the ones we argued about and what to do this weekend. Leave whenever you like.", "is-style-lead"),
                         buttons([button("Sign up")]), p("Replace this button with the form of your newsletter plugin.", "is-style-small"), p("12,300 people get it. We do not lend out the list.", "is-style-small")], width="58%", gap=sp("40")),
                 column([group([
                     group([group([b.d("site-title", level=0, isLink=False), p("Friday, December 18", "gunnr-figure-text")], layout=b.WRAP, gap="0 0.75rem"), p("The roof is late, the soup is not", "gunnr-subject")], "gunnr-email-head", gap="0.25rem"),
                     group([p("Good morning. It rained on the market, the market did not mind, and here is what else happened this week."),
                            b.ul([T("The night boat is back"), T("A shop that sells only string"), T("The last hand-painted sign in town")], "is-style-numerals")], "gunnr-email-body", gap=sp("30")),
                 ], "gunnr-email", gap="0")], width="42%", c="gunnr-end"),
             ], "gunnr-sign-up", align="wide", gap=sp("60"))], COLOR, bottom="0"),
             part([halves([head("What is in it"), ticks(["Five stories worth your weekend", "One picture, explained in a paragraph", "What to do, with times you can trust", "A letter from a reader who disagrees"])],
                          [head("Older ones", link("All emails")), group([older("Eleven hundred umbrellas", "December 11"), older("What a short menu is for", "December 4"), older("The bridge, again", "November 20")], gap="0")], gap="40")]),
         ])
