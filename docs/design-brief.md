# Design Brief — Elajuase & Strip of Gaza: A 100x Visual Upgrade

**Prepared:** 2026-12-20 · **Status:** Design phase — nothing on the live sites has been changed
**Direction from Chris:** "Timeless, futuristic and massive 100x visual upgrade… art website, beauty above all else."
**Companion files:** `study/site-study.md` (what exists today), `study/inspiration.md` (world-class references), `mockups/` + `screenshots/` (the two directions, rendered with the real artwork), `build-plan.md` (how each direction gets built)

---

## 1. What "timeless + futuristic" means for a gallery site in 2026

The two words pull in opposite directions, and that tension is the design:

- **Timeless** = the museum disciplines that have not changed in a century: one artwork at a time, generous empty wall around it, small exact typography, a wall label that tells the truth (artist, title, year, medium, dimensions), neutral surfaces so all colour belongs to the art. A site built this way will not look dated in 2036.
- **Futuristic** = the things only the web can do, used in service of looking: cinematic scale (the painting fills your screen the way it fills a wall), deep magnification into brushwork, a "view in room" scale preview, quiet fluid motion (slow zooms, soft reveals), and a time-boxed online viewing room with prices on the wall.

The synthesis, drawn from studying David Zwirner, Gagosian, Hauser & Wirth, White Cube and Saatchi Art live (full study in `study/inspiration.md`):

1. **The wall is the interface.** Whitespace is not emptiness; it is the hang. (Zwirner)
2. **Cinematic scale, human scale.** Full-bleed heroes for awe; a chair/room reference so collectors know true size. (Gagosian)
3. **The wall label is the product page.** Artist → *italic title*, year → medium in full → dimensions in cm **and** inches → edition → price/availability, in that order, every time. (Zwirner, White Cube)
4. **Restrained chrome, light instead of decoration.** One type scale, tracked uppercase micro-labels, hairline rules. No badges, no popups, no shouting.
5. **Quiet motion, deep-looking tools.** A magnification lightbox with detail/edge/signature views is the most futuristic feature that is also timeless — because it serves looking. (Hauser & Wirth)
6. **Context beside the work, never above it.** One short story per painting, studio process photos, the artist's voice — placed after the looking, not before it.
7. **Honest commerce.** Two lanes, labelled in the navigation: **Originals → inquire** (price on request or posted, replies within 2 working days), **Prints & editions → buy** (priced openly, direct checkout). Zwirner's data: posted prices brought in 37% new-client inquiries. (White Cube, Zwirner, Saatchi Art's trust stack)

### What the current sites get wrong (from the site study)

Both sites run the same Astra + Elementor template with template residue still live (fake testimonials, 0-counters, lorem-ipsum About, "Art Business" footer), no prices, no inquiry path on any product, broken catalogue titles (5× "Art by Jude Ifesieh"), and zero differentiation between the siblings — Elajuase's GALLERY menu even links to Strip. The art itself is superb and vivid; the rooms it hangs in are not. The redesign keeps every artwork and fixes the rooms.

---

## 2. The two directions

Both directions share one design system (wall labels, two-lane commerce, viewing room, lightbox, trust stack) and differ in **light**. That is deliberate: Chris is choosing a lighting design, not two unrelated websites — so whichever wins, the build is one system with two expressions.

### Direction A — "Gallery Noir" (cinematic dark)

The gallery after hours. Near-black walls (`#0B0B0D`), warm ivory type (`#EDE6DA`), a single brass accent (`#C9A227`). Display type is **Cormorant Garamond** — a high-contrast Garamond revival with a museum voice; labels and navigation are tracked uppercase **Inter**. Paintings hang under a soft radial spotlight with deep drop shadows; the hero artwork breathes with a 26-second slow zoom. The vivid reds, ultramarines and golds of Makinde's palette *glow* against black in a way they cannot on white.

- **Feels like:** Gagosian's viewing room at night; a private opening.
- **Strengths:** maximum drama and "100x" wow; dark rooms flatter saturated figurative work; the most futuristic-feeling of the two; phone screens (OLED) make it luminous.
- **Risks:** dark interfaces demand discipline — small text must stay ivory-on-black at high contrast; printouts/press kits need a light fallback; some collectors read dark as "nightclub" if the type slips. Mitigated by the restrained chrome and museum typography.

### Direction B — "Atelier Light" (luminous minimal)

The gallery at 11 a.m. Warm bone walls (`#F7F2E9`), ink type (`#17150F`), one ultramarine accent (`#20309E` — a refined descendant of Elajuase's current brand blue `#060097`). Display type is **Fraunces**, a soft modern serif with editorial warmth; UI type is **Archivo**. Every painting is presented **matted** — white mat, soft shadow, caption below — exactly as a framed work meets a real wall. Numbered sections (01 — Featured works) give it a catalogue rhythm.

- **Feels like:** White Cube's quiet room meets a sunlit Lagos atelier.
- **Strengths:** the most timeless of the two; daylight trust for first-time collectors; prints and press material inherit the same look; easiest on the eyes for long browsing; accessibility is effortless.
- **Risks:** less immediate "wow" than Noir; light rooms can feel plain if spacing discipline slips. Mitigated by the matted presentation, oversized serif, and the dark viewing-room band (below).

### The recommendation (detail in `build-plan.md`)

**Atelier Light as the house style, with Gallery Noir reserved for two moments:** the seasonal **viewing room** (a dark room inside the light gallery — exactly how real galleries light a special hang) and an artwork-page **"lights down" focus mode**. This gives Chris the timeless, trustworthy, collector-friendly base *and* the cinematic future-feeling where it earns its keep — in one build, not two. If Chris prefers pure drama everywhere, Noir as the full house style is the same system with the lights turned down; the build cost is identical.

---

## 3. One family, two rooms — sibling differentiation

Today the sites are one catalogue in two skins (14 artworks duplicated across both). The redesign gives each a distinct job, on one shared system:

| | **Elajuase** | **Strip of Gaza** |
|---|---|---|
| Role | The studio gallery — smaller hang, services (restoration, commissions) | The collection room — deeper catalogue, exhibitions & fairs |
| Roster | Makinde · Ogbeta · Obasi (+ Oyelami) | 7 artists incl. Ghariokwu, Ifesieh, Olajumoke |
| Wordmark | Spaced serif "ELA**J**UASE" (brass/ultramarine J — a nod to the existing EJ monogram) | The existing Art Deco stacked wordmark, redrawn as clean type — the strongest brand asset either site owns |
| Accent | Brass (Noir) / Ultramarine (Atelier) | Vermilion red drawn from the hero painting (both directions) |
| Hero | Single-work intimacy (portrait, slow zoom / matted portrait) | The wide group scene — "Seven painters. One long table." |
| Commerce lane | Originals by inquiry + restoration/commissions | Originals by inquiry + exhibitions/fairs |

Shared across both: wall-label format, lightbox, trust stack, viewing-room format, footer cross-link ("Sister gallery — …"), one admin workflow for Chigaza.

---

## 4. Page system (mocked in both directions)

1. **Homepage** — cinematic hero with the artist's name and work identified in the first screen (never an anonymous image), three featured works hung large with wall labels, the roster, the viewing-room band, studio services, footer.
2. **Works (gallery/shop)** — filter by artist/availability; matted or spotlighted cards; wall label under every work; grid/list toggle for collectors comparing sizes.
3. **Artwork page** — one work, one room, one essay: magnification stage (detail/edge/signature views), full wall-label spec (medium, dimensions cm+in, edition, framing, location), price or honest "price on request" with a response-time promise, trust stack (certificate, insured shipping, 7-day inspection, direct-from-studio), a scale cue ("hangs at chest height… preview above your sofa"), the story of the piece, related works.
4. **About / Studio** — the working-atelier story, pull-quote, timeline, visit-by-appointment block. Replaces today's lorem ipsum and template testimonials with honest material.

Also in the full build (not mocked): artist pages, exhibitions/fairs archive, restoration service page, inquiry flow, prints shop lane, contact/visit page.

---

## 5. What the redesign needs from Chigaza — and what can proceed without her

**Needed from Chigaza (the build waits on these only for content, not for structure):**
- Prices, or a decision: posted prices vs. price-on-request per work (the design supports both, per work)
- Real titles for the generic listings (5× "Art by Jude Ifesieh", 5× "Art by Muraina Oyelami", 6× "Motivation series" — likely titles are recoverable from filenames, e.g. *Dialogue*, *Melody*, *Thinker*, but she should confirm)
- Medium + dimensions for the 14 Strip works that have none; confirmation of the four unattached 2560px master images (titles/artists)
- Which gallery owns the 14 duplicated works (or: shown on both, sold once — the system can mark "also at Strip of Gaza")
- Artist statement / studio story in her words, a portrait photograph, and replacement images for the 14 low-resolution (283–335px) product photos
- Confirmation of contact details (the Elajuase contact page currently lists Strip's emails and a +64 phone typo)

**Can proceed without her:** the entire design system and build; catalogue cleanup using filename-recovered titles (flagged for her confirmation); image cropping of the white-padded squares; removal of all template residue; the viewing-room format; SEO/OG/share previews; performance and accessibility work.

---

## 6. How to judge the mockups

Screenshots (desktop + phone, every page) are in `screenshots/`; the live mockups open from `mockups/noir/index.html` and `mockups/atelier/index.html`. Judge three things: (1) does the art feel more valuable in this room? (2) could you find, understand and inquire about a painting in under a minute? (3) does it still feel like Chigaza's galleries — Nigerian, warm, serious — rather than a generic template? Prices show as "Price on request" because every product is currently unpriced; the wall-label slot takes a posted price the moment Chigaza sets one.
