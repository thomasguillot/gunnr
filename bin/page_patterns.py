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

    page("about", "About Page", "A page about your magazine: the team as a list with the year each one came, what you stand for, and how you got here. Replace the zeros and the text in brackets.",
         ["about", "team"], "about, team, staff, writers, masthead, history", [
             opening([halves([title(1, "[Four people, one city]")], [p("We are an independent magazine about [one city] and the people who keep it going. [Where you started, and with what.]", "is-style-lead")], c="gunnr-end")], COLOR),
             part([head("Who writes, and since when"), group([
                 member("’00", "NE", "[Name of the editor]", "[What the editor does all day, and what they did before. One thing that only colleagues know.]", "Stories by the editor"),
                 member("’00", "NR", "[Name of the reporter]", "[What the reporter covers, and since when. Where readers may have met them.]", "Stories by the reporter"),
                 member("’00", "NC", "[Name of the critic]", "[What the critic writes about, and who pays for the ticket.]", "Stories by the critic"),
                 member("’00", "NP", "[Name of the photographer]", "[What the photographer looks for, and with which camera.]", "Pictures by the photographer"),
             ], "gunnr-members", align="wide", gap="0")]),
             part([halves([h(2, "[Nobody] sees a story before you do", "is-style-section")], [
                 p("[Who owns the magazine, and who has no say in what you write.] We go and look, we talk to people, and we say who told us. When we get something wrong, we say so [where in the story]."),
                 p("Most of our money comes from [whom]. The rest comes from [whom], and each advertisement says that it is one."),
             ], widths=("42%", "58%"))], INK),
             part([head("How we got here"), group([
                 b.figure("0000", "[The first issue, and how many copies.]"),
                 b.figure("0000", "[When you got a place of your own, and where.]"),
                 b.figure("0000", "[The first story that changed something.]"),
                 b.figure("0000", "[Who you are now, and who reads you.]"),
             ], "gunnr-years", align="wide", layout=grid(4, "8rem"), gap=sp("50"))]),
         ])

    def offer(name, amount, per, text, action):
        return group([h(2, name, "is-style-section"), price(amount, per), p(text), buttons([button(action, "is-style-outline")])], "gunnr-other-offer", gap=sp("30"))

    page("subscribe-price", "Subscribe Page, One Price", "A page that sells a subscription: one offer with a very large price, two others beside it, then questions and a quote. The buttons are links: point them at a page or a product. A price of up to three characters looks best. Replace the zeros and the text in brackets.",
         ["call-to-action"], "subscribe, subscription, membership, price, pricing, plans, support", [
             opening([columns([
                 column([title(1, "Every story, for [a coffee] a month", "headline"), p("$00", "is-style-number gunnr-offer-price"),
                         p("a month, for [everything on the site]. [How somebody can stop.]", "is-style-lead"),
                         ticks(["[Every story, on every day]", "[Every issue, to read or download]", "[No ads between the paragraphs]"]),
                         buttons([button("Subscribe for [price] a month")])], width="58.33%", c=COLOR + " gunnr-offer-main", gap=sp("40")),
                 column([offer("With the magazine", "$00", "a year", "[How many printed issues, and what else comes with them.]", "Get the magazine"),
                         offer("For two", "$00", "a year", "[What the second person gets, and how you tell them.]", "Get it for two")], width="41.66%", c=PAPER + " gunnr-offer-others", gap=sp("50")),
             ], "gunnr-offers", align="full", gap="0")], pad="0"),
             part([halves([head("Good questions"), group([
                 details("Can I stop?", "[How to stop, and until when somebody keeps what they paid for.]", True),
                 details("Do you ship to other countries?", "[Where to, how long it takes and what it costs.]"),
                 details("Is there a price for students?", "[How much it is, and how to ask for it.]"),
                 details("Can I give it to somebody?", "[How a gift works, and what you send.]"),
             ], gap="0")], [b.quote("[What a reader wrote to you, in a sentence or two.]", "[Name], [since when they read you]")], gap="40")]),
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
    page("subscribe-letter", "Subscribe Page, Letter", "A page that asks for support: a letter that says why, one price beside three covers, a table that compares, and three stories to read first. The button is a link: point it at a page or a product. Replace the zeros and the text in brackets.",
         ["call-to-action", "text"], "subscribe, subscription, membership, support, donate, letter, compare, pricing", [
             opening([columns([
                 column([title(1, "We would rather owe you than a sponsor", "title"),
                     drop_cap("Of the money that makes this magazine, [how much] comes from the people who read it. [What that lets you do, and to whom you say no. Two or three sentences, the way you would tell somebody at the next table.]"),
                     p("It pays for [how many people, and what else]. It does not pay for [what you do without]. If you have read three stories this month, you are the sort of person we mean."),
                     p("[Name of the editor]", "is-style-small"),
                 ], gap=sp("40")),
                 column([columns([issue("harbor.jpg", "00"), issue("market.jpg", "00"), issue("street.jpg", "00")], stacked=False, gap=sp("20")),
                         group([h(2, "[Number] issues, one year"), price("$00", "or [price] a month without paper"), buttons([button("Subscribe")], "gunnr-wide-button"), p("[When it renews, and how you say so before.]", "is-style-small")], "gunnr-panel", gap=sp("30"))], width="38%", gap=sp("30")),
             ], "gunnr-letter", align="wide", gap=sp("60"))]),
             part([head("What you get"), table([X(x, "heading in a table that compares subscriptions") for x in ("What", "Free", "Digital", "Print")], [
                 ["[Number] stories a month", yes, yes, yes],
                 ["Every story", no, yes, yes],
                 ["Every issue as a file", no, yes, yes],
                 ["[Number] printed issues a year", no, no, yes],
                 ["Price", amount("$0"), amount("$00") + " " + T("a month"), amount("$00") + " " + T("a year")],
             ], "gunnr-compare", row_headings=True)], PAPER),
             part([head("Read one first", link("All stories")), b.query([group([b.picture(), b.title(3, "xl")], "gunnr-card", gap="0.875rem")], 3, layout=grid(3, "15rem"), gap=sp("50"), align="wide", order_c="gunnr-fit")], "gunnr-filled"),
         ])

    program = [
        ("0:00", "[Doors, and soup]", "[What is open, and until when.]", None),
        ("0:00", "[The first talk]", "[What it is about, in a line.]", ("NS", "[Name of the first speaker]")),
        ("0:00", "[The second talk, with volunteers]", "[What it is about, and whom you need.]", ("NS", "[Name of the second speaker]")),
        ("0:00", "[The third talk]", "[What it is about, and what there is to see.]", ("NS", "[Name of the third speaker]")),
        ("0:00", "[Questions, and the end]", None, None),
    ]

    page("event-poster", "Event Page, Poster", "A page for one event: the date as large as a poster, the facts, a ticket button, a picture and the program. The button is a link: point it at a page or a product. Replace the zeros and the text in brackets.",
         ["banner"], "event, date, tickets, concert, talk, festival, poster, program", [
             opening([group([
                 group([p("00", "is-style-number gunnr-day", raw=True), group([p("[Month]", "gunnr-month"), p("[Day], from [time] until the chairs are stacked. [Place and street].", "is-style-lead")], "gunnr-month-text", gap=sp("30"))], "gunnr-date", layout=b.WRAP, gap=sp("50")),
                 title(1, "[Five stories, one night]", "title"),
             ], align="wide", gap=sp("50"))], COLOR),
             part([group([
                 key("When", "[Day and date]. Doors at [time]."),
                 key("Where", "[Place, street and number]. [How to get in with a wheelchair.]"),
                 key("How much", "[Price], or [price] with a subscription. [What is included.]"),
                 key("Getting home", "[When the last bus leaves, and from where.]"),
             ], align="wide", layout=grid(4, "8rem"), gap=sp("50")),
                 group([buttons([button("Get a ticket for [price]")]), p("[Number] of [number] seats left", "gunnr-seats")], align="wide", layout=b.WRAP, gap=sp("30"))], pad="60"),
             part([b.art("harbor.jpg", "Drawing of a ferry crossing a harbor at night", "21/9", align="full")], "gunnr-panorama", pad="0"),
             part([head("What happens"), table(["Time", X("What", "heading in the program of an event")], [[time, "<strong>%s</strong>%s" % (T(what), "<br>" + T(text) if text else "")] for time, what, text, _ in program], "gunnr-schedule")]),
         ])

    def talk(time, what, text, who):
        return group([p(time, "gunnr-figure"), group(
            [h(2, what)] + ([p(text)] if text else []) + ([group([initials(*who, "gunnr-initials-small"), p(who[1], "gunnr-figure-text")], layout=b.ROW, gap="0.625rem")] if who else []), gap="0.5rem")], "gunnr-talk", gap="0")

    page("event-program", "Event Page, Program", "A page for an event with several parts: the name on a block of color across a picture, then the program with large times beside a box with prices. The button is a link: point it at a page or a product. Replace the zeros and the text in brackets.",
         ["banner"], "event, program, schedule, tickets, conference, festival, talks, workshop", [
             part([group([
                 b.art("street.jpg", "Drawing of a red bus on a winding road between colored map pins", "21/9", c="gunnr-lead-picture"),
                 group([h(1, "[Three talks and a pot of soup]", "is-style-highlight")], "gunnr-highlight"),
                 p("[What it is about, and who speaks.] [Day and date], at [place].", "is-style-lead"),
             ], "gunnr-lead-row gunnr-lead", align="wide", gap="0")], "gunnr-opening gunnr-lead-band gunnr-event-opening", pad="0"),
             part([columns([
                 column([group([h(2, "Tickets"), b.table(None, [["One seat", "$00"], ["With a subscription", "$00"], ["Four seats", "$00"]], "is-style-facts"), buttons([button("Get a ticket")], "gunnr-wide-button"),
                                p("[Number] of [number] seats left", "gunnr-seats"), p("[Place, street and number]. [How to get in with a wheelchair.]", "gunnr-figure-text"),
                                p("Put the block of your ticket plugin in place of the button, if you have one.", "is-style-small")], "gunnr-panel", gap=sp("30"))], width="38%"),
                 column([group([talk(*item) for item in program], gap="0")]),
             ], "gunnr-program", align="wide", gap=sp("60"))], pad="60"),
         ])

    def desk(heading, text, address):
        return columns([column([h(2, heading, size="xxxl"), p(text)], width="58%", gap="0.25rem"), column([p(MAIL % (address, address), "gunnr-more", raw=True)], width="42%")], "gunnr-desk", align="wide", gap=sp("20"))

    page("contact", "Contact Page", "A page with one address for each reason to write, then where you are and when the door is open. Replace the addresses and the text in brackets.",
         ["contact"], "contact, email, address, phone, corrections, tips, office", [
             opening([title(1, "Write to us", align="wide"), group([
                 desk("Something happened", "Three sentences are enough. [How soon you answer.]", "desk"),
                 desk("We got it wrong", "[Where you correct it, and how you say so.]", "corrections"),
                 desk("Your subscription", "Write from the address that you signed up with.", "hello"),
                 desk("You want to advertise", "[Where your sizes and prices are.]", "ads"),
             ], align="wide", gap="0")], gap="50"),
             part([halves([title(2, "Or ring the bell", "title")], [p("[Street and number], [floor]", "gunnr-address"), p("[Which days, and from when until when.] On the day we go to print, ring twice.", "gunnr-address"), p('<a href="#">%s</a>' % T("[Phone number]"), "gunnr-address", raw=True)], c="gunnr-end")], COLOR),
         ])

    page("advertise", "Advertise Page", "A page for advertisers: how many people read you, the places with their sizes and prices, and what you say no to. Replace the zeros and the text in brackets.",
         ["services"], "advertise, advertising, ads, sponsors, rates, media kit, audience", [
             opening([halves([title(1, "Stand next to the story")], [p("Not in it. [Who sees a story before your readers do, and who does not.]", "is-style-lead")], c="gunnr-end")], DEEP),
             part([group([b.figure("00k", "people read the site in a month"), b.figure("0,000", "pay for it"), b.figure("0,000", "open the newsletter")], "gunnr-keys", align="wide", layout=grid(3, "13rem"), gap=sp("50"))]),
             part([head("Places and prices"), table(["Place", "Size", "Price"], [
                 ["Under the lead story", "[Size], and [size] on a phone", "$000 a week"],
                 ["Between two sections", "[Size], and [size] on a phone", "$000 a week"],
                 ["The newsletter", "[One picture, and how many words]", "$000 an issue"],
                 ["Inside back cover", "[Size], in color", "$0,000 an issue"],
                 ["Beside the letters", "[Size], in black and white", "$000 an issue"],
             ], "gunnr-rates", row_headings=True)], PAPER),
             part([halves([h(2, "What we say no to", "is-style-section")], [
                 p("[What you never take money for, such as stories written by the person who pays for them.]", "is-style-lead"),
                 buttons([button("Write to us", href="mailto:ads@example.com"), button("Get the rates as a file", "is-style-outline")])], widths=("42%", "58%"))]),
         ])

    def older(text, date):
        return group([h(3, link(text), raw=True, size="lg"), p(date, "is-style-small")], "gunnr-older", layout=b.APART, gap=sp("30"))

    page("newsletter", "Newsletter Page", "A page for your newsletter: a large promise, the way to sign up, a look inside the last one, what is in it and older ones. The button is a link: put the sign-up form of your newsletter plugin in its place. Replace the text in brackets.",
         ["call-to-action"], "newsletter, email, subscribe, sign up, archive", [
             opening([columns([
                 column([title(1, "One email, every [Friday]"), p("[What is in it, in a line or two.] Leave whenever you like.", "is-style-lead"),
                         buttons([button("Sign up")]), p("Replace this button with the form of your newsletter plugin.", "is-style-small"), p("[Number] people get it. [What you do with their addresses.]", "is-style-small")], width="58%", gap=sp("40")),
                 column([group([
                     group([group([b.d("site-title", level=0, isLink=False), p("[Day and date]", "gunnr-figure-text")], layout=b.WRAP, gap="0 0.75rem"), p("[The subject of your last email]", "gunnr-subject")], "gunnr-email-head", gap="0.25rem"),
                     group([p("Good morning. [How it goes on, in a sentence or two.]"),
                            b.ul([T("[The first story]"), T("[The second story]"), T("[The third story]")], "is-style-numerals")], "gunnr-email-body", gap=sp("30")),
                 ], "gunnr-email", gap="0")], width="42%", c="gunnr-end"),
             ], "gunnr-sign-up", align="wide", gap=sp("60"))], COLOR, bottom="0"),
             part([halves([head("What is in it"), ticks(["[Five stories worth your weekend]", "[One picture, explained in a paragraph]", "[What to do, with times you can trust]", "[A letter from a reader who disagrees]"])],
                          [head("Older ones", link("All emails")), group([older("[An earlier subject]", "[Date]"), older("[The one before that]", "[Date]"), older("[And one more]", "[Date]")], gap="0")], gap="40")]),
         ])
