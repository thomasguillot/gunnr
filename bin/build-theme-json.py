"""Writes theme.json and every file in styles/.

Run from the theme folder: python3 bin/build-theme-json.py
(or pass another output folder as the first argument).

How the choices split, so that they can be combined in the Site Editor:
- a style (styles/*.json) sets everything: colors, texture, type, corners, rules,
  and whether the site is light or dark.
- a palette (styles/colors/) is a style's colors alone. Everything in it sits under
  a "color" key, which is what makes WordPress list it as a palette.
- a type option (styles/typography/) sits under a "typography" key, for the same
  reason.

To change a typeface, edit FACES (the files), TYPE (weight, spacing and line
height of headlines) and FACE_SETTINGS (labels, numerals and the site title). Only
gunnr_preload_font() in functions.php names a font file as well.

Every color holds its light and its dark side in light-dark(). The Ink section
style works by switching to the other side.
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

# The order is the order of NAMES. Each style has a light side and a dark side.
STYLES = {
    "signal": {
        "title": "Signal", "scheme": "light",
        "light": "#ffffff #f4f3f3 #17110f #615a59 #dcd8d7 #cf0a1d #ffffff #b80819 #17110f #ffffff #173f4d #ffffff",
        "dark": "#171213 #241d1e #f8f4f3 #b9aeae #42383a #d8142a #ffffff #ff8b91 #f8f4f3 #171213 #1b3f4b #ffffff",
    },
    "gazette": {
        "title": "Gazette", "scheme": "dark",
        "light": "#ffffff #eef1f8 #0b1533 #4d587a #d2d9e8 #14296b #f6dfa6 #163a9e #d9b45b #0b1533 #5c1a2b #ffffff",
        "dark": "#0b1533 #14214a #eff3fc #a9b6d6 #2f3f70 #e6c67d #0b1533 #f0d89c #8fd0ee #0b1533 #14214a #eff3fc",
    },
    "velvet": {
        "title": "Velvet", "scheme": "dark",
        "light": "#ffd6e4 #ffc4d8 #160d11 #64404f #eba4bf #160d11 #ff9cc0 #8a0f48 #ffffff #160d11 #160d11 #ffd6e4",
        "dark": "#0d0b0c #1c191a #f8f5f6 #b5acb0 #3b3538 #ff5c9a #0d0b0c #ff8bb7 #ffffff #0d0b0c #1c191a #ffb3cf",
    },
    "citrus": {
        "title": "Citrus", "scheme": "light",
        "light": "#ffdd33 #ffe978 #0c1c4a #3a4260 #d6b10f #0c1c4a #ffdd33 #0c1c4a #c4161c #ffffff #0c1c4a #ffdd33",
        "dark": "#0c1c4a #162962 #fff8d6 #b7bfdc #33457f #ffdd33 #0c1c4a #ffe566 #ff8a80 #0c1c4a #162962 #ffdd33",
    },
    "fern": {
        "title": "Fern", "scheme": "dark",
        "light": "#f2f8ee #e0ecd9 #0c2817 #47604f #c1d5bb #12683a #ffffff #0f5a31 #f4cf3a #0c2817 #12683a #ffffff",
        "dark": "#0f4a2a #0b3b21 #f6fbf3 #c3dcc8 #3f7b56 #f6fbf3 #0f4a2a #eaf7a8 #f4d64a #0c2817 #0b3b21 #f6fbf3",
    },
    "concrete": {
        "title": "Concrete", "scheme": "light",
        "light": "#e5e5e2 #d7d7d3 #1a1b1c #4a4c4d #b5b6b2 #a83408 #ffffff #942d06 #1a1b1c #e5e5e2 #4a4c4d #ffffff",
        "dark": "#222426 #2d3033 #f0f0ed #b8bbba #4c5053 #ff8f45 #1a1b1c #ffab74 #f0f0ed #222426 #2d3033 #f0f0ed",
    },
}


# The strip behind the lead story. It is never the color of the title's block in the header.
BANDS = {
    "signal": ("#17110f", "#2c2325"), "gazette": ("#d9e0f1", "#1b2b5e"), "velvet": ("#ff9cc0", "#262123"),
    "citrus": ("#ffef9f", "#1d3579"), "fern": ("#cfe3c6", "#0b3b21"), "concrete": ("#4a4c4d", "#34383b"),
}


# The tones of story pictures, shadows first, by day and by night. The middle one is
# a step of the first color: without it, navy and yellow meet in a muddy gray. Signal
# keeps its pictures in full color; its tones are for pictures an editor opts in.
TONES = {
    "signal": (("#17110f", "#cf0a1d", "#ffffff"), ("#17110f", "#cf0a1d", "#ffffff")),
    "gazette": (("#14296b", "#3b55ad", "#f6e7c2"), ("#0b1533", "#3a5396", "#dfe7fb")),
    "velvet": (("#160d11", "#8f2454", "#ff9cc0"), ("#0d0b0c", "#8a2f57", "#ffc4d8")),
    "citrus": (("#0c1c4a", "#2747a3", "#ffe978"), ("#0c1c4a", "#2f52b8", "#fff3b0")),
    "fern": (("#0c3a20", "#2f8a52", "#f2f8ee"), ("#062414", "#2f7d46", "#dcefc4")),
    "concrete": (("#1a1b1c", "#ecece9"), ("#141516", "#dededa")),
}


def ld(light, dark):
    return light if light == dark else f"light-dark({light}, {dark})"


def sides(style):
    return [dict(zip(NAMES, STYLES[style][side].split(), strict=True)) for side in ("light", "dark")]


def palette(style):
    """The Styles panel draws a palette from its first colors, so the ones that tell styles apart come first."""
    light, dark = sides(style)
    order = ("accent", "base", "ink", "spot", "surface", "muted", "line", "accent-ink", "link", "spot-ink", "deep", "deep-ink")
    return [{"color": ld(light[k], dark[k]), "name": NAMES[k], "slug": k} for k in order]


def duotone(style, scheme):
    return [{"name": "Print", "slug": "print", "colors": list(TONES[style][scheme == "dark"])}]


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
    light, dark = sides(style)

    def pick(k):
        return ld(light[k], dark[k])

    return {"brand": pick("accent"), "brandInk": pick("accent-ink"), "deep": pick("deep"), "deepInk": pick("deep-ink"),
            "band": ld(*BANDS[style]),
            "field": ld("color-mix(in oklab, %s 62%%, %s)" % (light["ink"], light["base"]), "color-mix(in oklab, %s 62%%, %s)" % (dark["ink"], dark["base"]))}


# Textures are drawn in the ink color of the surface they sit on, faint enough
# for text on top to keep its contrast.
def tone(pct):
    return f"color-mix(in oklab, currentColor {pct}%, transparent)"


# The pixel between two stripes keeps their slanted edges from looking jagged.
STRIPE = "clamp(4.5rem, 10vw, 9rem)"

TEXTURES = {
    "none": "none",
    "columns": f"repeating-linear-gradient(to right, {tone(14)} 0 1px, transparent 1px calc(100% / 12))",
    "halftone": f"radial-gradient({tone(14)} 22%, transparent 24%) 0 0 / 0.75rem 0.75rem",
    "stripes": f"repeating-linear-gradient(110deg, transparent 0 {STRIPE}, {tone(7)} calc({STRIPE} + 1px) calc(2 * {STRIPE}), transparent calc(2 * {STRIPE} + 1px))",
    "ruled": f"repeating-linear-gradient(to bottom, transparent 0 calc(1.5rem - 1px), {tone(12)} calc(1.5rem - 1px) 1.5rem)",
    "grid": f"linear-gradient(to right, {tone(10)} 1px, transparent 1px) 0 0 / 2rem 2rem, linear-gradient(to bottom, {tone(10)} 1px, transparent 1px) 0 0 / 2rem 2rem",
}

# What a style changes besides color. "bar" is the short mark above a section heading.
SHAPE = {
    "signal": {"texture": "none", "type": "poster", "radius": "0px", "control": "0px", "field": "0px", "labelRadius": "0px", "rule": "3px", "bar": "8px"},
    "gazette": {"texture": "columns", "type": "broadsheet", "radius": "0px", "control": "0px", "field": "0px", "labelRadius": "0px", "rule": "1px", "bar": "3px"},
    "velvet": {"texture": "halftone", "type": "marquee", "radius": "1rem", "control": "9999px", "field": "0.5rem", "labelRadius": "9999px", "rule": "2px", "bar": "2px"},
    "citrus": {"texture": "stripes", "type": "banner", "radius": "0px", "control": "0px", "field": "0px", "labelRadius": "0px", "rule": "5px", "bar": "12px"},
    "fern": {"texture": "ruled", "type": "essay", "radius": "0.5rem", "control": "0.375rem", "field": "0.375rem", "labelRadius": "0.25rem", "rule": "2px", "bar": "6px"},
    "concrete": {"texture": "grid", "type": "plain", "radius": "2px", "control": "2px", "field": "2px", "labelRadius": "2px", "rule": "2px", "bar": "2px"},
}

# Values that depend on the typefaces, for everything but headlines. "wordmarkAdvance" is
# the width of an average letter of the site title, as a share of its size.
FACE_SETTINGS = {
    "labelWeight": "800", "labelCase": "uppercase", "labelTracking": "0.02em",
    "numeral": ff("display"), "numeralWeight": "850", "numeralLeading": "0.86", "numeralRise": "0.336", "numeralTracking": "-0.03em", "rankSize": "3.75rem",
    "wordmark": ff("display"), "wordmarkWeight": "900", "wordmarkCase": "uppercase", "wordmarkTracking": "-0.02em", "wordmarkLeading": "0.86", "wordmarkAdvance": "0.5",
    "titleLeading": "0.98", "dropCap": "5.6em", "dropCapLeading": "0.76",
}

TYPE = {
    "poster": {
        "display": ff("display"), "displayWeight": "850", "displayCase": "uppercase", "displayTracking": "-0.012em", "displayLeading": "0.92",
        "displayScale": "1", "highlightLeading": "1.12",
        "head": ff("display"), "headWeight": "800", "headRise": "0.344", "headCase": "none", "headTracking": "-0.012em", "headLeading": "1.02", "headScale": "1",
        "text": ff("text"), "textSize": "1.25rem", "textLeading": "1.58",
    },
    "broadsheet": {
        "display": ff("text"), "displayWeight": "700", "displayCase": "none", "displayTracking": "-0.03em", "displayLeading": "1",
        "displayScale": "0.86", "highlightLeading": "1.2",
        "head": ff("text"), "headWeight": "650", "headRise": "0.235", "headCase": "none", "headTracking": "-0.015em", "headLeading": "1.12", "headScale": "0.9",
        "text": ff("text"), "textSize": "1.25rem", "textLeading": "1.58",
    },
    "marquee": {
        "display": ff("display"), "displayWeight": "600", "displayCase": "uppercase", "displayTracking": "0.005em", "displayLeading": "0.96",
        "displayScale": "0.96", "highlightLeading": "1.14",
        "head": ff("display"), "headWeight": "600", "headRise": "0.344", "headCase": "uppercase", "headTracking": "0.01em", "headLeading": "1.08", "headScale": "0.88",
        "text": ff("text"), "textSize": "1.25rem", "textLeading": "1.58",
    },
    "banner": {
        "display": ff("display"), "displayWeight": "900", "displayCase": "uppercase", "displayTracking": "-0.025em", "displayLeading": "0.88",
        "displayScale": "1.04", "highlightLeading": "1.08",
        "head": ff("display"), "headWeight": "900", "headRise": "0.344", "headCase": "uppercase", "headTracking": "-0.02em", "headLeading": "1", "headScale": "0.88",
        "text": ff("text"), "textSize": "1.25rem", "textLeading": "1.58",
    },
    "essay": {
        "display": ff("display"), "displayWeight": "650", "displayCase": "none", "displayTracking": "-0.025em", "displayLeading": "0.96",
        "displayScale": "1", "highlightLeading": "1.16",
        "head": ff("display"), "headWeight": "650", "headRise": "0.344", "headCase": "none", "headTracking": "-0.015em", "headLeading": "1.06", "headScale": "1",
        "text": ff("text"), "textSize": "1.25rem", "textLeading": "1.58",
    },
    "plain": {
        "display": ff("display"), "displayWeight": "900", "displayCase": "none", "displayTracking": "-0.028em", "displayLeading": "0.94",
        "displayScale": "1", "highlightLeading": "1.14",
        "head": ff("display"), "headWeight": "800", "headRise": "0.344", "headCase": "none", "headTracking": "-0.015em", "headLeading": "1.02", "headScale": "1",
        "text": ff("sans"), "textSize": "1.125rem", "textLeading": "1.6",
    },
}


def type_settings(name):
    return dict(TYPE[name])


def shape(style):
    k = dict(SHAPE[style])
    k.pop("type")
    k["texture"] = TEXTURES[k["texture"]]
    return k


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
    names = ("scoreboard", "timeline", "match-stats", "lineup", "form-guide", "player-card", "standings")
    # The results of Gaffr Racing stand beside the league table, so they are set like it.
    # Its weights are here, not in gaffr.css, so a site without the extension gets none of them.
    # !important, because WordPress gives this CSS less weight than the bold position of the extension.
    results = {**rail, "css": "& td{font-weight:500}"
                              "& thead .gaffr-racing-results__position{font-weight:600 !important}"
                              "& tbody .gaffr-racing-results__position{font-weight:500 !important}"}
    return {"gaffr/liveblog": {"typography": {"fontFamily": T("text"), "fontSize": "1.125rem", "lineHeight": "1.55"}},
            **{"gaffr/" + n: rail for n in names},
            "gaffr-racing/results": results}


theme = {
    "$schema": SCHEMA,
    "version": 3,
    "settings": {
        "appearanceTools": True,
        "useRootPaddingAwareAlignments": True,
        "viewport": {"mobile": "600px", "tablet": "960px"},
        "border": {"radiusSizes": [
            {"name": "Card", "slug": "card", "size": custom("shape", "radius")},
            {"name": "Control", "slug": "control", "size": custom("shape", "control")},
            {"name": "Round", "slug": "round", "size": "9999px"},
        ]},
        "color": {"defaultDuotone": False, "defaultGradients": False, "defaultPalette": False, "duotone": duotone("signal", "light"), "palette": palette("signal")},
        "custom": {
            "colorScheme": "light", "colorSchemeInverse": "dark",
            "color": custom_color("signal"),
            "shape": shape("signal"),
            "typography": {**FACE_SETTINGS, **type_settings("poster")},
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
                ":focus-visible": {"outline": {"color": c("ink"), "style": "solid", "width": "3px", "offset": "3px"}},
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
                "typography": {"fontFamily": ff("display"), "fontSize": "1.1875rem", "fontWeight": "700", "lineHeight": "1.2", "letterSpacing": "0"},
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
    ],
    "templateParts": [
        {"area": "header", "name": "header", "title": "Header"},
        {"area": "header", "name": "header-masthead", "title": "Header, Masthead"},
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
# gives the light side, so a dark style names its dark colors there.
order = 0
for style, k in STYLES.items():
    for scheme in ((k["scheme"], "dark" if k["scheme"] == "light" else "light")):
        natural = scheme == k["scheme"]
        if style == "signal" and natural:
            continue
        order += 1
        side = "Night" if scheme == "dark" else "Day"
        other = "light" if scheme == "dark" else "dark"
        data = {
            "$schema": SCHEMA, "version": 3, "title": f"{k['title']}, {side}",
            "settings": {
                "color": {"duotone": duotone(style, scheme), "palette": palette(style)},
                "custom": {"colorScheme": scheme, "colorSchemeInverse": other, "color": custom_color(style), "shape": shape(style), "typography": type_settings(SHAPE[style]["type"])},
            },
        }
        if scheme == "dark":
            dark = sides(style)[1]
            data["styles"] = {"color": {"background": ld(dark["base"], "var(--wp--preset--color--base, transparent)"), "text": ld(dark["ink"], "var(--wp--preset--color--ink, currentColor)")}}
        if style != "signal":
            data.setdefault("styles", {})["blocks"] = {"core/post-featured-image": {"filter": {"duotone": "var(--wp--preset--duotone--print)"}}}
        write(f"styles/{order:02d}-{style}{'' if natural else '-' + side.lower()}.json", data)

for i, (style, k) in enumerate(STYLES.items(), 1):
    write(f"styles/colors/{i:02d}-{style}.json", {"$schema": SCHEMA, "version": 3, "title": k["title"],
          "settings": {"color": {"duotone": duotone(style, k["scheme"]), "palette": palette(style)}, "custom": {"color": custom_color(style)}}})

# A type option has the name of the first style that uses it, like a palette, so there is one set of names to learn.
type_titles = {SHAPE[style]["type"]: STYLES[style]["title"] for style in reversed(STYLES)}
for i, (name, t) in enumerate(TYPE.items(), 1):
    write(f"styles/typography/{i:02d}-{name}.json", {"$schema": SCHEMA, "version": 3, "title": type_titles[name],
          "settings": {"custom": {"typography": type_settings(name)}, "typography": {"fontFamilies": FACES}},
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
    return "&{" + "".join(f"--wp--preset--color--{k}:{v};" for k, v in values.items()) + f"--wp--custom--color--field:{mix(text, 70, ground)};" + "}"


SECTION_PAD = {"padding": {"top": sp("70"), "bottom": sp("70"), "left": "var(--wp--style--root--padding-left)", "right": "var(--wp--style--root--padding-right)"}}
GROUP = ["core/group", "core/column"]
BRAND, BRAND_INK = custom("color", "brand"), custom("color", "brand-ink")
DEEP, DEEP_INK = custom("color", "deep"), custom("color", "deep-ink")

variation("section-color", "Color", "section-color", GROUP, {"color": {"background": BRAND, "text": BRAND_INK}, "spacing": SECTION_PAD, "css": repaint(BRAND, BRAND_INK, 100)})
variation("section-deep", "Deep", "section-deep", GROUP, {"color": {"background": DEEP, "text": DEEP_INK}, "spacing": SECTION_PAD, "css": repaint(DEEP, DEEP_INK)})
variation("section-ink", "Ink", "section-ink", GROUP, {"color": {"background": c("base"), "text": c("ink")}, "spacing": SECTION_PAD, "css": "&{color-scheme:var(--wp--custom--color-scheme-inverse);}"})
variation("section-paper", "Paper", "section-paper", GROUP, {"color": {"background": c("surface"), "text": c("ink")}, "spacing": SECTION_PAD})
variation("group-box", "Box", "box", GROUP, {"border": {"color": "currentColor", "width": "2px", "style": "solid", "radius": custom("shape", "radius")}, "spacing": {"padding": {k: sp("40") for k in ("top", "bottom", "left", "right")}}})

TEXT = ["core/paragraph", "core/post-terms", "core/heading"]
variation("text-label", "Label", "label", TEXT, {"color": {"background": c("accent"), "text": c("accent-ink")}, "typography": {**LABEL}, "elements": {"link": {**PLAIN_LINK, ":hover": {"typography": {"textDecoration": "underline"}}}}})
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
variation("quote-loud", "Loud", "loud", ["core/quote", "core/pullquote"], {**LOUD, "typography": display("xxxl", fontStyle="normal")})
variation("separator-short", "Short Bar", "short", ["core/separator"], {"color": {"text": c("accent")}})
variation("image-offset", "Offset Color", "offset", ["core/image", "core/post-featured-image"], {"border": {"radius": "0"}})

for root, _, files in os.walk(os.path.join(out, "styles")):
    for f in files:
        if os.path.join(root, f) not in written:
            os.remove(os.path.join(root, f))
print(f"{len(written)} files")
