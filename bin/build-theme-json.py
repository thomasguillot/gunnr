"""Writes theme.json and every file in styles/.

Run from the theme folder: python3 bin/build-theme-json.py
(or pass another output folder as the first argument).

How the choices split, so that they can be combined in the Site Editor:
- a style (styles/*.json) sets the colors and the color scheme. Type, corners
  and rules are the same in all of them, so they are in theme.json alone.
- a palette (styles/colors/) is a style's colors alone. Everything in it sits under
  a "color" key, which is what makes WordPress list it as a palette.
- a type option (styles/typography/) sits under a "typography" key, for the same
  reason.

Home is the default, in theme.json. The other styles are files in styles/.

To change a typeface, edit FACES and SETS (the files), TYPE (weight, spacing and
line height of headlines) and FACE_SETTINGS (labels, numerals, the menu and the
site title). No other file names a font.

Every color holds two values in light-dark(): the one of the page, and its
reverse. The Ink section style turns a section to the reverse colors.
"""
import json
import os
import sys

out = sys.argv[1] if len(sys.argv) > 1 else os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SCHEMA = "https://schemas.wp.org/trunk/theme.json"

NAMES = {
    "base": "Base", "surface": "Surface", "ink": "Ink", "muted": "Muted", "line": "Line",
    "accent": "Accent", "accent-ink": "Accent Ink", "link": "Link",
    "spot": "Spot", "spot-ink": "Spot Ink", "deep": "Deep", "deep-ink": "Deep Ink",
}

# The order is the order of NAMES. "page" colors the page, "reverse" colors a section
# in the Ink style, and "scheme" says which of CSS's two schemes the page uses.
STYLES = {
    "home": {
        "title": "Home", "scheme": "light",
        "page": "#ffffff #f4f3f3 #17110f #615a59 #dcd8d7 #cf0a1d #ffffff #b80819 #17110f #ffffff #6a1024 #ffffff",
        "reverse": "#171213 #241d1e #f8f4f3 #b9aeae #42383a #d8142a #ffffff #ff8b91 #f8f4f3 #171213 #6a1024 #ffffff",
    },
    "away": {
        "title": "Away", "scheme": "dark",
        "page": "#141f45 #1e2c5e #fff6d8 #b9c2df #3a4a80 #ffd42a #141f45 #ffe16b #ff7a7d #141f45 #b90f29 #ffffff",
        "reverse": "#ffd83d #ffe678 #141f45 #3b4466 #d2ab0c #141f45 #ffd83d #141f45 #b5101f #ffffff #b90f29 #ffffff",
    },
    "third": {
        "title": "Third", "scheme": "light",
        "page": "#d6d7da #ffffff #131315 #45464a #a9abb0 #131315 #f4f4f5 #131315 #ffffff #131315 #2a2b2e #f4f4f5",
        "reverse": "#17181a #232427 #f1f1f2 #b1b2b6 #3e4044 #e9e9eb #17181a #ffffff #c6c6c8 #17181a #2a2b2e #f4f4f5",
    },
    "goalkeeper": {
        "title": "Goalkeeper", "scheme": "dark",
        "page": "#0f4a2a #0b3b21 #f6fbf3 #c3dcc8 #3f7b56 #f6fbf3 #0f4a2a #eaf7a8 #f4d64a #0c2817 #0b3b21 #f6fbf3",
        "reverse": "#f2f8ee #e0ecd9 #0c2817 #47604f #c1d5bb #12683a #ffffff #0f5a31 #f4cf3a #0c2817 #12683a #ffffff",
    },
}


# The strip behind the lead story, on the page and in reverse. On the page of Home it is
# the accent, so the block of the site title in the header runs into it.
BANDS = {
    "home": ("#cf0a1d", "#8f0c1c"),
    "away": ("#1e2c5e", "#ffe678"),
    "third": ("#a9abb0", "#232427"),
    "goalkeeper": ("#0b3b21", "#cfe3c6"),
}


# The tones of the "Print" duotone, shadows first. No style applies it: pictures are in
# full color until an editor picks it. The middle tone is a step of the first color,
# because without it navy and yellow meet in a muddy gray.
TONES = {
    "home": ("#17110f", "#cf0a1d", "#ffffff"),
    "away": ("#141f45", "#34509f", "#ffe27a"),
    "third": ("#131315", "#6f7074", "#e9e9eb"),
    "goalkeeper": ("#062414", "#2f7d46", "#dcefc4"),
}


# Labels and the short bars above section headings take the accent, except where a
# style names a color and its text here, the same on the page and in reverse.
LABELS = {"away": ("#cf1430", "#ffffff")}

# The list beside the top story stands on the color of the page, except where a style names another.
RAILS = {"third": "surface"}


def ld(light, dark):
    return light if light == dark else f"light-dark({light}, {dark})"


def pair(style, values):
    """The page and reverse values of a style, in the order light-dark() takes them."""
    return values if STYLES[style]["scheme"] == "light" else values[::-1]


def colors(style):
    return [dict(zip(NAMES, value.split(), strict=True)) for value in pair(style, (STYLES[style]["page"], STYLES[style]["reverse"]))]


def palette(style):
    """The Styles panel draws a palette from its first colors, so the ones that tell styles apart come first."""
    light, dark = colors(style)
    order = ("accent", "base", "ink", "spot", "surface", "muted", "line", "accent-ink", "link", "spot-ink", "deep", "deep-ink")
    return [{"color": ld(light[k], dark[k]), "name": NAMES[k], "slug": k} for k in order]


def duotone(style):
    return [{"name": "Print", "slug": "print", "colors": list(TONES[style])}]


def c(slug):
    return f"var(--wp--preset--color--{slug})"


def fs(slug):
    return f"var(--wp--preset--font-size--{slug})"


def sp(slug):
    return f"var(--wp--preset--spacing--{slug})"


def ff(slug):
    return f"var(--wp--preset--font-family--{slug})"


def custom(*path):
    return "var(--wp--custom--" + "--".join(path) + ")"


def custom_color(style):
    """The palette again, under names a section style can read while it redefines the palette."""
    light, dark = colors(style)

    def pick(k):
        return ld(light[k], dark[k])

    label, label_ink = LABELS.get(style, (c("accent"), c("accent-ink")))

    return {"brand": pick("accent"), "brandInk": pick("accent-ink"), "deep": pick("deep"), "deepInk": pick("deep-ink"),
            "label": label, "labelInk": label_ink,
            "rail": c(RAILS.get(style, "base")),
            "band": ld(*pair(style, BANDS[style])),
            "field": ld("color-mix(in oklab, %s 62%%, %s)" % (light["ink"], light["base"]), "color-mix(in oklab, %s 62%%, %s)" % (dark["ink"], dark["base"]))}


# The shape of every style. "bar" is the short mark above a section heading.
SHAPE = {"radius": "0px", "control": "0px", "field": "0px", "labelRadius": "0px", "rule": "3px", "bar": "8px"}

# Values that depend on the typefaces, for everything but headlines. "wordmarkAdvance" is
# the width of an average letter of the site title, as a share of its size, and
# "wordmarkFloor" the size below which a long title takes another line instead.
# "rankColumn" is the room for a rank of two digits.
FACE_SETTINGS = {
    "labelWeight": "800", "labelCase": "uppercase", "labelTracking": "0.02em",
    "numeral": ff("display"), "numeralWeight": "850", "numeralLeading": "0.86", "numeralRise": "0.336", "numeralTracking": "-0.03em", "rankSize": "3.75rem",
    "wordmark": ff("display"), "wordmarkWeight": "900", "wordmarkCase": "uppercase", "wordmarkTracking": "-0.02em", "wordmarkLeading": "0.86", "wordmarkAdvance": "0.5", "wordmarkFloor": "1.125rem",
    "menu": ff("display"), "menuSize": "1.1875rem", "menuWeight": "700", "menuTracking": "0",
    "rankColumn": "3.75rem",
    "titleLeading": "0.98", "dropCap": "5.6em", "dropCapLeading": "0.76",
}

LATIN = "U+D,U+20-7E,U+A0-FF,U+131,U+152-153,U+2BB-2BC,U+2C6,U+2DA,U+2DC,U+300-301,U+303-304,U+308-309,U+323,U+2009,U+200B,U+2013-2014,U+2018-201A,U+201C-201E,U+2022,U+2026,U+2032-2033,U+2039-203A,U+2044,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215"
LATIN_EXT = "U+100-130,U+132-151,U+154-17F,U+18E-18F,U+192,U+1A0-1A1,U+1AF-1B0,U+1C4-1DD,U+1E6-1E7,U+1EA-1EB,U+1FA-21B,U+22A-22D,U+230-233,U+237,U+259,U+2B9-2BA,U+2C7,U+2DD,U+1E08-1E9E,U+1EF2-1EF9,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113"


def faces(family, slug, weight, italic=False, axis="wght", ranges=(("latin", LATIN), ("latin-ext", LATIN_EXT)), **more):
    return [{"fontFamily": family, "fontStyle": style, "fontWeight": weight, **more, "fontDisplay": "swap", "unicodeRange": rng,
             "src": [f"file:./assets/fonts/{slug}/{slug}-{subset}-{axis}-{style}.woff2"]}
            for style in (("normal", "italic") if italic else ("normal",))
            for subset, rng in ranges]


MONA = (("latin", "U+20-7E,U+A0-AC,U+AE-B4,U+B6-FF,U+131,U+152-153,U+2C6,U+2DA,U+2DC,U+300-301,U+303-304,U+308-309,U+323,U+2013-2014,U+2018-201A,U+201C-201E,U+2022,U+2026,U+2039-203A,U+2044,U+20AC,U+2122,U+2191,U+2193,U+2212"),
        ("latin-ext", "U+20,U+A0,U+100-130,U+132-137,U+139-148,U+14A-14D,U+150-151,U+154-17E,U+192,U+1A0-1A1,U+1AF-1B0,U+1E6-1E7,U+218-21B,U+237,U+2C7,U+2DD,U+300-301,U+303-304,U+308-309,U+323,U+1E80-1E85,U+1E9E,U+1EF2-1EF9,U+20A9-20AA,U+20B8-20BA,U+20BF,U+2113"))


def mona(family, width):
    """One pair of files at a set width. The browser downloads them once for both families."""
    return faces(family, "mona-sans", "200 900", axis="wdth", ranges=MONA, fontStretch=width)


FACES = [
    {"name": "Mona Sans Condensed", "slug": "display",
     "fontFamily": "\"Mona Sans Condensed\", \"Arial Narrow\", \"Roboto Condensed\", sans-serif",
     "fontFace": mona("Mona Sans Condensed", "75%")},
    {"name": "Mona Sans Narrow", "slug": "sans",
     "fontFamily": "\"Mona Sans Narrow\", \"Segoe UI\", Roboto, \"Helvetica Neue\", Arial, sans-serif",
     "fontFace": mona("Mona Sans Narrow", "90%")},
    {"name": "Faustina", "slug": "text",
     "fontFamily": "Faustina, \"Iowan Old Style\", Charter, Georgia, serif",
     "fontFace": faces("Faustina", "faustina", "300 800", italic=True)},
]


def cut(name, slug, family, fallback, folder, axis, weight):
    return {"name": name, "slug": slug, "fontFamily": f"\"{family}\", {fallback}", "fontFace": faces(family, folder, weight, axis=axis)}


def ui(name, folder, axis, weight):
    fallback = '"Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif'
    return [cut(name, "display", name, fallback, folder, axis, weight), cut(name + " Text", "sans", name, fallback, folder, axis, weight)]


FAUSTINA = FACES[2]

# "display" sets labels and buttons, and in Stadium the numerals. "headline" sets headlines, the
# site title and the other numerals.
SETS = {
    "stadium": [cut("Archivo Expanded", "headline", "Archivo Expanded", '"Arial Black", Arial, sans-serif', "archivo", "wide-wght", "700 900"),
        *ui("Archivo", "archivo", "text-wght", "400 800"), FAUSTINA],
    "fanzine": [cut("Bricolage Grotesque Condensed", "headline", "Bricolage Grotesque Condensed", '"Arial Narrow", "Roboto Condensed", sans-serif', "bricolage-grotesque", "condensed-wght", "650 800"),
        *ui("Bricolage Grotesque", "bricolage-grotesque", "text-wght", "400 800"), FAUSTINA],
    "numbers": [cut("Saira Condensed", "headline", "Saira Condensed", '"Arial Narrow", "Roboto Condensed", sans-serif', "saira", "condensed-wght", "700 900"),
        *ui("Saira", "saira", "text-wght", "400 800"), FAUSTINA],
    "tabloid": [cut("Roboto Serif Condensed", "headline", "Roboto Serif Condensed", 'Georgia, serif', "roboto-serif", "condensed-wght", "750 850"),
        *ui("Figtree", "figtree", "wght", "400 800"), FAUSTINA],
    "encore": [cut("Instrument Serif", "headline", "Instrument Serif", '"Iowan Old Style", Charter, Georgia, serif', "instrument-serif", "400", "400"),
        *ui("Figtree", "figtree", "wght", "400 800"), FAUSTINA],
}

# The lettering of the theme, Matchday, which the Styles panel lists as Default, and
# the other typesets. A typeset brings its own list of families under "faces".
TYPE = {
    "matchday": {
        "display": ff("display"), "displayWeight": "850", "displayCase": "uppercase", "displayTracking": "-0.012em", "displayLeading": "0.92",
        "displayScale": "1", "highlightLeading": "1.12",
        "head": ff("display"), "headWeight": "800", "headRise": "0.344", "headCase": "none", "headTracking": "-0.012em", "headLeading": "1.02", "headScale": "1", "headAdvance": "0.47",
        "text": ff("text"), "textSize": "1.25rem", "textLeading": "1.58",
    },
    "stadium": {
        "title": "Stadium", "faces": SETS["stadium"],
        "display": ff("headline"), "displayWeight": "850", "displayCase": "none", "displayTracking": "-0.045em", "displayLeading": "0.98",
        "displayScale": "0.66", "highlightLeading": "1.2",
        "head": ff("headline"), "headWeight": "750", "headRise": "0.354", "headCase": "none", "headTracking": "-0.03em", "headLeading": "1.08", "headScale": "0.76", "headAdvance": "0.57",
        "text": ff("text"), "textSize": "1.25rem", "textLeading": "1.58",
        "numeral": ff("display"), "numeralWeight": "800", "numeralRise": "0.357", "numeralTracking": "-0.02em", "rankSize": "3rem", "rankColumn": "3.875rem",
        "wordmark": ff("headline"), "wordmarkWeight": "900", "wordmarkCase": "none", "wordmarkTracking": "-0.045em", "wordmarkLeading": "0.95", "wordmarkAdvance": "0.86", "wordmarkFloor": "0.875rem",
        "menu": ff("display"), "menuSize": "0.8125rem", "menuWeight": "700", "menuTracking": "-0.015em",
        "titleLeading": "1.04", "dropCap": "5.95em", "dropCapLeading": "0.8",
    },
    "fanzine": {
        "title": "Fanzine", "faces": SETS["fanzine"],
        "display": ff("headline"), "displayWeight": "800", "displayCase": "none", "displayTracking": "-0.008em", "displayLeading": "0.96",
        "displayScale": "0.82", "highlightLeading": "1.18",
        "head": ff("headline"), "headWeight": "750", "headRise": "0.330", "headCase": "none", "headTracking": "-0.005em", "headLeading": "1.06", "headScale": "0.9",
        "text": ff("text"), "textSize": "1.25rem", "textLeading": "1.58",
        "numeral": ff("headline"), "numeralWeight": "800", "numeralRise": "0.330", "numeralTracking": "-0.02em", "rankSize": "3.75rem", "rankColumn": "4rem",
        "wordmark": ff("headline"), "wordmarkWeight": "800", "wordmarkCase": "none", "wordmarkTracking": "-0.025em", "wordmarkLeading": "0.95", "wordmarkAdvance": "0.52",
        "menu": ff("display"), "menuSize": "0.875rem", "menuWeight": "700", "menuTracking": "-0.01em",
        "titleLeading": "1", "dropCap": "6.19em", "dropCapLeading": "0.74",
    },
    "numbers": {
        "title": "Numbers", "faces": SETS["numbers"],
        "display": ff("headline"), "displayWeight": "850", "displayCase": "uppercase", "displayTracking": "-0.005em", "displayLeading": "0.94",
        "displayScale": "1", "highlightLeading": "1.14",
        "head": ff("headline"), "headWeight": "750", "headRise": "0.340", "headCase": "none", "headTracking": "0em", "headLeading": "1.04", "headScale": "1.04",
        "text": ff("text"), "textSize": "1.25rem", "textLeading": "1.58",
        "labelTracking": "0.03em",
        "numeral": ff("headline"), "numeralWeight": "850", "numeralRise": "0.340", "numeralTracking": "-0.01em", "rankSize": "4rem", "rankColumn": "3.25rem",
        "wordmark": ff("headline"), "wordmarkWeight": "900", "wordmarkCase": "uppercase", "wordmarkTracking": "0em", "wordmarkLeading": "0.9", "wordmarkAdvance": "0.45",
        "menu": ff("headline"), "menuSize": "1.25rem", "menuWeight": "750", "menuTracking": "0.01em",
        "titleLeading": "0.98", "dropCap": "5.93em", "dropCapLeading": "0.76",
    },
    "tabloid": {
        "title": "Tabloid", "faces": SETS["tabloid"],
        "display": ff("headline"), "displayWeight": "850", "displayCase": "none", "displayTracking": "-0.02em", "displayLeading": "0.98",
        "displayScale": "0.9", "highlightLeading": "1.16",
        "head": ff("headline"), "headWeight": "750", "headRise": "0.368", "headCase": "none", "headTracking": "-0.01em", "headLeading": "1.06", "headScale": "0.92", "headAdvance": "0.54",
        "text": ff("text"), "textSize": "1.25rem", "textLeading": "1.58",
        "numeral": ff("headline"), "numeralWeight": "850", "numeralRise": "0.368", "numeralTracking": "-0.02em", "rankSize": "3rem", "rankColumn": "3.25rem",
        "wordmark": ff("headline"), "wordmarkWeight": "850", "wordmarkCase": "none", "wordmarkTracking": "-0.02em", "wordmarkLeading": "0.95", "wordmarkAdvance": "0.68",
        "menu": ff("display"), "menuSize": "0.875rem", "menuWeight": "700", "menuTracking": "-0.01em",
        "titleLeading": "1.02", "dropCap": "5.75em", "dropCapLeading": "0.82",
    },
    "encore": {
        "title": "Encore", "faces": SETS["encore"],
        "display": ff("headline"), "displayWeight": "400", "displayCase": "none", "displayTracking": "-0.015em", "displayLeading": "0.94",
        "displayScale": "1.12", "highlightLeading": "1.12",
        "head": ff("headline"), "headWeight": "400", "headRise": "0.380", "headCase": "none", "headTracking": "-0.005em", "headLeading": "1.02", "headScale": "1.14", "headAdvance": "0.53",
        "text": ff("text"), "textSize": "1.25rem", "textLeading": "1.58",
        "numeral": ff("headline"), "numeralWeight": "400", "numeralRise": "0.404", "numeralTracking": "-0.01em", "rankSize": "4.5rem", "rankColumn": "4.25rem",
        "wordmark": ff("headline"), "wordmarkWeight": "400", "wordmarkCase": "none", "wordmarkTracking": "-0.015em", "wordmarkLeading": "0.95", "wordmarkAdvance": "0.47",
        "menu": ff("display"), "menuSize": "0.875rem", "menuWeight": "700", "menuTracking": "-0.01em",
        "titleLeading": "0.98", "dropCap": "5.67em", "dropCapLeading": "0.86",
    },
}


def type_settings(name):
    return {key: value for key, value in TYPE[name].items() if key not in ("title", "faces")}


def size(name, slug, low, high=None):
    s = {"name": name, "slug": slug, "size": high or low}
    s["fluid"] = {"min": low, "max": high} if high else False
    return s


PLAIN_LINK = {"color": {"text": "currentColor"}, "typography": {"textDecoration": "none"}}
QUIET_LINK = {"link": {**PLAIN_LINK, ":hover": {"typography": {"textDecoration": "underline"}}}}


def T(k):
    return custom("typography", k)


DISPLAY = {"fontFamily": T("display"), "fontWeight": T("display-weight"), "textTransform": T("display-case"),
           "letterSpacing": T("display-tracking"), "lineHeight": T("display-leading")}


def display(size, **more):
    return {**DISPLAY, "fontSize": f"calc({fs(size)} * {T('display-scale')})", **more}


HEAD = {"fontFamily": T("head"), "fontWeight": T("head-weight"), "textTransform": T("head-case"),
        "letterSpacing": T("head-tracking"), "lineHeight": T("head-leading")}
SMALL = {"fontFamily": ff("sans"), "fontSize": fs("sm"), "fontWeight": "500", "lineHeight": "1.35"}
LABEL = {"fontFamily": ff("display"), "fontSize": fs("sm"), "fontWeight": T("label-weight"), "textTransform": T("label-case"), "letterSpacing": T("label-tracking"), "lineHeight": "1.2"}
META = {"color": {"text": c("muted")}, "typography": SMALL, "elements": QUIET_LINK}
FIELD = {
    "border": {"radius": custom("shape", "field"), "width": "1px", "style": "solid", "color": custom("color", "field")},
    "color": {"background": c("base"), "text": c("ink")},
    "spacing": {"padding": {"top": "0.625rem", "bottom": "0.625rem", "left": "0.75rem", "right": "0.75rem"}},
    "typography": {"fontFamily": ff("sans"), "fontSize": "1rem", "lineHeight": "1.35"},
}
BUTTON_PAD = {"top": "0.625rem", "bottom": "0.625rem", "left": "1.125rem", "right": "1.125rem"}
BUTTON_OVER = {"color": {"background": c("base"), "text": c("ink")}, "border": {"color": c("ink")}}
LOUD = {
    "border": {**{s: {"color": c("ink"), "style": "solid", "width": custom("shape", "rule")} for s in ("top", "bottom")},
               **{s: {"width": "0"} for s in ("left", "right")}},
    "spacing": {"padding": {"top": "1.5rem", "bottom": "1.25rem", "left": "0", "right": "0"}},
}


def gaffr():
    """Gaffr's blocks. WordPress skips these while the plugin is not active."""
    rail = {"typography": {"fontFamily": ff("sans"), "fontSize": "1rem", "lineHeight": "1.4"}}
    names = ("scoreboard", "timeline", "match-stats", "lineup", "form-guide", "player-card", "standings", "live-scores")
    # The results of Gaffr Racing stand beside the league table, so they are set like it.
    # Its weights are here, not in gaffr.css, so a site without the extension gets none of them.
    results = {**rail, "css": "& td{font-weight:500}"}
    return {"gaffr/liveblog": {"typography": {"fontFamily": T("text"), "fontSize": "1.125rem", "lineHeight": "1.55"}},
            **{"gaffr/" + n: rail for n in names},
            "gaffr-racing/results": results}


# How long things move, by what they are for, and along which curve. The same in
# Plastc, Base Layr and Gunnr. The stylesheets set the times to zero for visitors
# who ask for reduced motion.
MOTION = {
    "press": "160ms",
    "hover": "125ms",
    "small": "200ms",
    "large": "300ms",
    "leave": "150ms",
    "easeOut": "cubic-bezier(0.23, 1, 0.32, 1)",
    "easeDrawer": "cubic-bezier(0.32, 0.72, 0, 1)",
}

theme = {
    "$schema": SCHEMA,
    "version": 3,
    "settings": {
        "appearanceTools": True,
        "useRootPaddingAwareAlignments": True,
        "viewport": {"mobile": "37.5em", "tablet": "60em"},
        "border": {"radiusSizes": [
            {"name": "Card", "slug": "card", "size": custom("shape", "radius")},
            {"name": "Control", "slug": "control", "size": custom("shape", "control")},
            {"name": "Round", "slug": "round", "size": "9999px"},
        ]},
        "color": {"defaultDuotone": False, "defaultGradients": False, "defaultPalette": False, "duotone": duotone("home"), "palette": palette("home")},
        "custom": {
            "colorScheme": "light", "colorSchemeInverse": "dark",
            "color": custom_color("home"),
            "motion": MOTION,
            "shape": SHAPE,
            "typography": {**FACE_SETTINGS, **type_settings("matchday")},
        },
        "layout": {"contentSize": "42rem", "wideSize": "80rem"},
        "shadow": {"defaultPresets": False},
        "spacing": {
            "defaultSpacingSizes": False,
            "spacingSizes": [
                {"name": "2X-Small", "slug": "10", "size": "0.25rem"},
                {"name": "X-Small", "slug": "20", "size": "0.5rem"},
                {"name": "Small", "slug": "30", "size": "1rem"},
                {"name": "Medium", "slug": "40", "size": "1.5rem"},
                {"name": "Large", "slug": "50", "size": "2rem"},
                {"name": "X-Large", "slug": "60", "size": "3rem"},
                {"name": "2X-Large", "slug": "70", "size": "clamp(3rem, 6vw, 4.5rem)"},
                {"name": "3X-Large", "slug": "80", "size": "clamp(4rem, 9vw, 7rem)"},
            ],
            "units": ["%", "px", "em", "rem", "vh", "vw"],
        },
        "typography": {
            "defaultFontSizes": False,
            "fluid": False,
            "fontFamilies": FACES,
            "fontSizes": [
                size("X-Small", "xs", "0.875rem"),
                size("Small", "sm", "0.9375rem"),
                size("Base", "base", "1.0625rem"),
                size("Medium", "md", "1.25rem"),
                size("Large", "lg", "1.5rem"),
                size("X-Large", "xl", "clamp(1.5rem, 1.4rem + 0.4vw, 1.75rem)"),
                size("2X-Large", "xxl", "clamp(1.875rem, 1.7rem + 0.8vw, 2.375rem)"),
                size("3X-Large", "xxxl", "clamp(2.25rem, 1.9rem + 1.4vw, 3.25rem)"),
                size("Headline", "headline", "clamp(2.75rem, 1.9rem + 3.2vw, 4.75rem)"),
                size("Title", "title", "clamp(2.75rem, 1.4rem + 5.4vw, 6.25rem)"),
                size("Poster", "poster", "3.25rem", "8rem"),
                size("Number", "number", "5rem", "13rem"),
            ],
        },
    },
    "styles": {
        "color": {"background": c("base"), "text": c("ink")},
        "spacing": {"blockGap": sp("40"), "padding": {"top": "0px", "bottom": "0px", "left": "clamp(1rem, 3vw, 2rem)", "right": "clamp(1rem, 3vw, 2rem)"}},
        "typography": {"fontFamily": T("text"), "fontSize": T("text-size"), "lineHeight": T("text-leading")},
        "elements": {
            "link": {
                "color": {"text": c("link")}, "typography": {"textDecoration": "underline"},
                ":hover": {"typography": {"textDecoration": "none"}},
                ":focus-visible": {"outline": {"color": "currentColor", "style": "solid", "width": "3px", "offset": "3px"}},
            },
            "heading": {"typography": HEAD},
            "h1": {"typography": {"fontSize": f"calc({fs('headline')} * {T('display-scale')})"}},
            "h2": {"typography": {"fontSize": fs("xxl")}},
            "h3": {"typography": {"fontSize": fs("xl")}},
            "h4": {"typography": {"fontSize": fs("lg")}},
            "h5": {"typography": {"fontSize": fs("md")}},
            "h6": {"typography": {"fontSize": fs("base")}},
            "button": {
                "border": {"radius": custom("shape", "control"), "width": "2px", "style": "solid", "color": c("accent")},
                "color": {"background": c("accent"), "text": c("accent-ink")},
                "spacing": {"padding": BUTTON_PAD},
                "typography": {"fontFamily": ff("display"), "fontSize": fs("md"), "fontWeight": T("label-weight"), "letterSpacing": "0.02em", "lineHeight": "1.1", "textDecoration": "none"},
                ":hover": BUTTON_OVER,
                ":active": BUTTON_OVER,
                ":focus-visible": {"outline": {"color": c("ink"), "style": "solid", "width": "3px", "offset": "3px"}, "shadow": f"0 0 0 3px {c('base')}"},
            },
            "caption": {"color": {"text": c("muted")}, "typography": SMALL},
            "cite": {"color": {"text": c("muted")}, "typography": {**SMALL, "fontStyle": "normal"}},
            "label": {"typography": {**SMALL, "fontWeight": "700"}},
            "textInput": {**FIELD, "::placeholder": {"color": {"text": c("muted")}}, ":focus-visible": {"outline": {"color": c("ink"), "style": "solid", "width": "3px", "offset": "1px"}}},
            "select": {**FIELD, ":focus-visible": {"outline": {"color": c("ink"), "style": "solid", "width": "3px", "offset": "1px"}}},
        },
        "blocks": {
            "core/avatar": {"border": {"radius": custom("shape", "radius")}},
            "core/breadcrumbs": META,
            "core/button": {"variations": {"outline": {
                "border": {"color": "currentColor", "width": "2px", "style": "solid"},
                "color": {"background": "transparent", "text": c("ink")},
                "spacing": {"padding": BUTTON_PAD},
                ":hover": {"color": {"background": c("ink"), "text": c("base")}},
            }}},
            "core/buttons": {"spacing": {"blockGap": "0.75rem"}},
            "core/categories": {"typography": SMALL},
            "core/code": {"color": {"background": c("surface"), "text": c("ink")}, "spacing": {"padding": {"top": sp("30"), "bottom": sp("30"), "left": sp("30"), "right": sp("30")}}, "typography": {"fontFamily": "ui-monospace, SFMono-Regular, Menlo, Consolas, monospace", "fontSize": "1rem", "lineHeight": "1.6"}},
            "core/columns": {"spacing": {"blockGap": sp("50")}},
            "core/comment-author-name": {"typography": {**SMALL, "fontSize": fs("base"), "fontWeight": "700"}, "elements": {"link": PLAIN_LINK}},
            "core/comment-content": {"typography": {"fontSize": "1.125rem", "lineHeight": "1.5"}},
            "core/comment-date": META,
            "core/comment-edit-link": {"typography": SMALL},
            "core/comment-reply-link": {"typography": SMALL},
            "core/details": {"typography": {"fontSize": "1.125rem"}},
            "core/latest-posts": {"typography": SMALL},
            "core/navigation": {
                "typography": {"fontFamily": T("menu"), "fontSize": T("menu-size"), "fontWeight": T("menu-weight"), "lineHeight": "1.2", "letterSpacing": T("menu-tracking")},
                "elements": {"link": {**PLAIN_LINK, ":hover": {"typography": {"textDecoration": "underline"}}}},
            },
            "core/post-author-biography": {"typography": {"fontSize": "1.125rem", "lineHeight": "1.45"}},
            "core/post-author-name": {"color": {"text": c("ink")}, "typography": {**SMALL, "fontWeight": "700"}, "elements": QUIET_LINK},
            "core/post-comments-form": {"typography": {"fontFamily": ff("sans"), "fontSize": "1rem", "lineHeight": "1.4"}},
            "core/post-date": META,
            "core/post-excerpt": {"typography": {"fontSize": "1.125rem", "lineHeight": "1.42"}},
            "core/post-featured-image": {"border": {"radius": custom("shape", "radius")}},
            "core/post-navigation-link": {"typography": {**HEAD, "fontSize": fs("lg")}, "elements": QUIET_LINK},
            "core/post-terms": {"typography": SMALL, "elements": QUIET_LINK},
            "core/post-time-to-read": {"color": {"text": c("muted")}, "typography": SMALL},
            "core/post-title": {"elements": QUIET_LINK},
            "core/image": {"border": {"radius": custom("shape", "radius")}},
            "core/pullquote": {**LOUD, "typography": {**HEAD, "fontSize": fs("xxl")}},
            "core/query-pagination": {"typography": {**LABEL, "fontSize": fs("md"), "textTransform": "none"}, "elements": QUIET_LINK},
            "core/query-title": {"typography": display("poster")},
            "core/quote": {"typography": {"fontSize": fs("lg"), "fontStyle": "italic", "lineHeight": "1.35"}},
            "core/separator": {"color": {"text": c("line")}},
            "core/site-tagline": {"color": {"text": c("muted")}, "typography": SMALL},
            "core/site-title": {"typography": {"fontFamily": T("wordmark"), "fontWeight": T("wordmark-weight"), "textTransform": T("wordmark-case"), "letterSpacing": T("wordmark-tracking"), "fontSize": "2.5rem", "lineHeight": T("wordmark-leading")}, "elements": {"link": {**PLAIN_LINK, ":hover": {"typography": {"textDecoration": "none"}}}}},
            "core/tab-list": {"typography": {"fontFamily": ff("sans")}},
            "core/table": {"typography": {"fontFamily": ff("sans"), "fontSize": "1rem", "lineHeight": "1.3"}},
            "core/term-count": META,
            "core/term-template": {"typography": SMALL},
            "core/term-description": {"typography": {"fontSize": fs("lg"), "lineHeight": "1.35"}},
            **gaffr(),
        },
    },
    "customTemplates": [
        {"name": "single-long-read", "title": "Long Read", "postTypes": ["post"]},
        {"name": "page-no-title", "title": "Page, No Title", "postTypes": ["page"]},
        {"name": "single-product-to-read", "title": "Product, to Read", "postTypes": ["product"]},
    ],
    "templateParts": [
        {"area": "header", "name": "header", "title": "Header"},
        {"area": "header", "name": "header-masthead", "title": "Header, Masthead"},
        {"area": "header", "name": "checkout-header", "title": "Header, Checkout"},
        {"area": "footer", "name": "footer", "title": "Footer"},
        {"area": "footer", "name": "footer-simple", "title": "Footer, Simple"},
        {"area": "navigation-overlay", "name": "navigation-overlay", "title": "Navigation Overlay"},
    ],
}

written = set()


def write(path, data):
    path = os.path.join(out, path)
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, "w") as f:
        json.dump(data, f, indent="\t", ensure_ascii=False)
        f.write("\n")
    written.add(path)


write("theme.json", theme)

# The Styles panel draws its cards on the light admin page, where light-dark()
# gives the light value, so a style with a dark page names its colors there.
others = [style for style in STYLES if style != "home"]
for i, style in enumerate(others, 1):
    scheme = STYLES[style]["scheme"]
    other = "light" if scheme == "dark" else "dark"
    data = {
        "$schema": SCHEMA, "version": 3, "title": STYLES[style]["title"],
        "settings": {
            "color": {"duotone": duotone(style), "palette": palette(style)},
            "custom": {"colorScheme": scheme, "colorSchemeInverse": other, "color": custom_color(style)},
        },
    }
    if scheme == "dark":
        dark = colors(style)[1]
        data["styles"] = {"color": {"background": ld(dark["base"], "var(--wp--preset--color--base, transparent)"), "text": ld(dark["ink"], "var(--wp--preset--color--ink, currentColor)")}}
    write(f"styles/{i:02d}-{style}.json", data)

# A palette brings its color scheme along, so that it has its own colors on every
# style. It is under "color", which keeps the file a palette.
for i, (style, k) in enumerate(STYLES.items(), 1):
    scheme = k["scheme"]
    other = "light" if scheme == "dark" else "dark"
    text = {"background": c("base"), "text": c("ink")}
    if scheme == "dark":
        dark = colors(style)[1]
        text = {"background": ld(dark["base"], c("base")), "text": ld(dark["ink"], c("ink"))}
    write(f"styles/colors/{i:02d}-{style}.json", {"$schema": SCHEMA, "version": 3, "title": k["title"],
          "settings": {"color": {"duotone": duotone(style), "palette": palette(style)},
                       "custom": {"color": {**custom_color(style), "scheme": scheme, "schemeInverse": other}}},
          "styles": {"color": text}})

# Matchday has no file: it is theme.json, and a file would list it a second time.
others = [name for name in TYPE if name != "matchday"]
for i, name in enumerate(others, 1):
    t = TYPE[name]
    write(f"styles/typography/{i:02d}-{name}-type.json", {"$schema": SCHEMA, "version": 3, "title": t["title"],
          "settings": {"custom": {"typography": type_settings(name)}, "typography": {"fontFamilies": t["faces"]}},
          # The preview in the Styles panel reads the families from this file alone, by the names of their presets.
          "styles": {"typography": {"fontFamily": t["text"]}, "elements": {"heading": {"typography": {"fontFamily": t["head"]}}}}})


def variation(fname, title, slug, types, styles):
    write(f"styles/blocks/{fname}.json", {"$schema": SCHEMA, "version": 3, "title": title, "slug": slug, "blockTypes": types, "styles": styles})


def mix(a, pct, b):
    return f"color-mix(in oklab, {a} {pct}%, {b})"


def repaint(ground, text, muted=86):
    """Points the whole palette at one ground and one text color, so blocks inside need no rules of their own."""
    values = {"base": ground, "ink": text, "surface": mix(text, 10, ground), "muted": mix(text, muted, ground) if muted < 100 else text, "line": mix(text, 35, ground),
              "accent": text, "accent-ink": ground, "link": text, "spot": text, "spot-ink": ground}
    own = {"field": mix(text, 70, ground), "label": text, "label-ink": ground, "rail": ground}
    return "&{" + "".join(f"--wp--preset--color--{k}:{v};" for k, v in values.items()) + "".join(f"--wp--custom--color--{k}:{v};" for k, v in own.items()) + "}"


SECTION_PAD = {"padding": {"top": sp("70"), "bottom": sp("70"), "left": "var(--wp--style--root--padding-left)", "right": "var(--wp--style--root--padding-right)"}}
GROUP = ["core/group", "core/column"]
BRAND, BRAND_INK = custom("color", "brand"), custom("color", "brand-ink")
DEEP, DEEP_INK = custom("color", "deep"), custom("color", "deep-ink")

variation("section-color", "Color", "section-color", GROUP, {"color": {"background": BRAND, "text": BRAND_INK}, "spacing": SECTION_PAD, "css": repaint(BRAND, BRAND_INK, 100)})
variation("section-deep", "Deep", "section-deep", GROUP, {"color": {"background": DEEP, "text": DEEP_INK}, "spacing": SECTION_PAD, "css": repaint(DEEP, DEEP_INK)})
variation("section-ink", "Ink", "section-ink", GROUP, {"color": {"background": c("base"), "text": c("ink")}, "spacing": SECTION_PAD, "css": "&{color-scheme:var(--wp--custom--color--scheme-inverse, var(--wp--custom--color-scheme-inverse));}"})
variation("section-paper", "Paper", "section-paper", GROUP, {"color": {"background": c("surface"), "text": c("ink")}, "spacing": SECTION_PAD})
variation("group-box", "Box", "box", GROUP, {"border": {"color": "currentColor", "width": "2px", "style": "solid", "radius": custom("shape", "radius")}, "spacing": {"padding": {k: sp("40") for k in ("top", "bottom", "left", "right")}}})

TEXT = ["core/paragraph", "core/post-terms", "core/heading"]
variation("text-label", "Label", "label", TEXT, {"color": {"background": custom("color", "label"), "text": custom("color", "label-ink")}, "typography": {**LABEL}, "elements": {"link": {**PLAIN_LINK, ":hover": {"typography": {"textDecoration": "underline"}}}}})
variation("text-kicker", "Kicker", "kicker", TEXT, {"color": {"text": c("link")}, "typography": {**LABEL}, "elements": {"link": {**PLAIN_LINK, ":hover": {"typography": {"textDecoration": "underline"}}}}})
variation("text-lead", "Lead", "lead", ["core/paragraph", "core/post-excerpt"], {"typography": {"fontSize": fs("lg"), "lineHeight": "1.35"}, "@mobile": {"typography": {"fontSize": fs("md")}}})
variation("text-small", "Small Print", "small", ["core/paragraph", "core/list"], {"color": {"text": c("muted")}, "typography": SMALL})
variation("text-number", "Big Number", "number", ["core/paragraph", "core/heading"], {"typography": {"fontFamily": T("numeral"), "fontSize": fs("number"), "fontWeight": T("numeral-weight"), "lineHeight": T("numeral-leading"), "letterSpacing": T("numeral-tracking")}})
variation("heading-poster", "Poster", "poster", ["core/heading", "core/post-title", "core/query-title"], {"typography": display("poster")})
variation("heading-highlight", "Highlight", "highlight", ["core/heading", "core/post-title"], {"typography": display("headline", lineHeight=T("highlight-leading"))})
variation("heading-section", "Section", "section", ["core/heading", "core/term-name"], {"typography": display("xxxl")})
variation("list-ruled", "Ruled", "ruled", ["core/list"], {"typography": {"fontFamily": ff("sans"), "fontSize": fs("base"), "lineHeight": "1.35"}})
variation("list-numerals", "Numerals", "numerals", ["core/list"], {"typography": {**HEAD, "fontSize": fs("lg")}})
variation("table-facts", "Facts", "facts", ["core/table"], {"typography": {"fontFamily": ff("sans"), "fontSize": "1.0625rem", "lineHeight": "1.25"}})
variation("table-listings", "Listings", "listings", ["core/table"], {"typography": {"fontFamily": ff("sans"), "fontSize": "1.0625rem", "lineHeight": "1.25"}})
variation("table-timeline", "Timeline", "timeline", ["core/table"], {"typography": {"fontFamily": ff("sans"), "fontSize": "1.0625rem", "lineHeight": "1.4"}})
variation("table-contents", "Contents", "contents", ["core/table"], {"typography": {**HEAD, "fontSize": f"calc({fs('xl')} * {T('head-scale')})"}})
variation("quote-loud", "Loud", "loud", ["core/quote", "core/pullquote"], {**LOUD, "typography": display("xxxl", fontStyle="normal")})
variation("separator-short", "Short Bar", "short", ["core/separator"], {"color": {"text": c("accent")}})
variation("image-offset", "Offset Color", "offset", ["core/image", "core/post-featured-image"], {"border": {"radius": "0"}})

for root, _, files in os.walk(os.path.join(out, "styles")):
    for f in files:
        if os.path.join(root, f) not in written:
            os.remove(os.path.join(root, f))
print(f"{len(written)} files")
