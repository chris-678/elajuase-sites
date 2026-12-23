# Build Plan — Elajuase & Strip of Gaza Redesign

**Status:** Design phase. Nothing here has been deployed; the live sites are untouched.
**Recommendation up front:** build **one custom theme system** on WordPress + WooCommerce, **Atelier Light as the house style with Gallery Noir for the viewing room and artwork focus mode**. Direction A (full Noir) and Direction B (full Atelier) cost the same to build — they are two lighting presets of one system, so Chris's choice is aesthetic, not budgetary.

---

## 1. Architecture decision

### Recommended: custom lightweight WordPress theme (from scratch), WooCommerce retained

- **One custom theme, two child expressions** (Elajuase / Strip of Gaza share templates; colour, wordmark and hero treatment differ via design tokens — exactly as the mockups do with two CSS files over one structure).
- **WooCommerce stays** for products, inventory status, and checkout. It already holds all 53 products; rebuilding commerce from scratch would burn effort for zero visitor benefit. What changes is presentation: custom product templates, the wall-label spec as structured fields, and two commerce lanes:
  - **Originals lane:** inquiry-first. Product page carries the wall label + trust stack + structured inquiry form (name, email, message, optional offer). No cart theatre for unique works.
  - **Prints lane (future):** priced editions with normal WooCommerce checkout, labelled separately in navigation (White Cube's Salon vs. Prints & Multiples model).
- **Custom artwork fields** (medium, dimensions cm/in, year, edition, framing, location, story) as a small set of product meta fields with a clean admin panel — this is what makes the wall label automatic instead of hand-typed per product.
- **Custom lightbox** (vanilla JS, ~15 KB): full-screen magnification, detail/edge/signature thumbnails, keyboard + swipe, wall label inside the lightbox. No plugin.
- **View-in-room scale preview:** CSS-composited room scene using the work's real dimensions (phase 2; the artwork page already carries the scale-cue copy and slot).
- **Motion:** CSS + IntersectionObserver reveals and the hero slow-zoom, all disabled under `prefers-reduced-motion`. No animation library.

### Rejected: headless / static front end

A headless build (Astro/Next + WP as API) would be marginally faster per page but doubles the moving parts (build pipeline, preview workflow, form handling, image pipeline) and makes Chigaza's self-service editing fragile. For two low-traffic gallery sites on a healthy VPS, server-rendered WordPress with a lean custom theme hits the same perceived performance with one system to maintain. Revisit only if traffic or a prints store outgrows it.

### Plugin deletions (Chris authorized "delete all the plugins and custom code them from scratch")

Current stacks are template-era bloat. The custom theme replaces presentation plugins entirely:

| Plugin (today) | Fate | Replacement |
|---|---|---|
| Elementor + ElementsKit Lite | **Delete** | Custom theme templates (the mockups' HTML/CSS, ported) |
| Astra theme + Astra Sites | **Delete** | Custom theme |
| Ultimate Addons for Gutenberg (Strip) | **Delete** | Theme blocks/patterns |
| WP Job Openings + Docs Viewer add-on | **Delete** | Nothing — template residue, no jobs board needed |
| Coming Soon (Elajuase) | **Delete** | Sites are live |
| Woo Cart Abandonment Recovery (Strip) | **Delete** | Inquiry lane has no carts to abandon; revisit if prints launch |
| Classic Editor | **Delete** | Block editor with locked patterns (below) |
| SpeedyCache + LiteSpeed Cache (both, duplicated) | **Keep one** | LiteSpeed Cache only, tuned; delete SpeedyCache |
| Fluent Forms (Elajuase) / WPForms Lite (Strip) | **Keep one** | Standardize on one form plugin for inquiry/visit forms, styled by theme |
| WP Mail SMTP (Strip) | **Keep** | Server mail already fixed; keep transport config |
| Akismet, Loginizer | **Keep** | Spam + login protection; invisible to visitors |
| WP GitHub Sync (Elajuase) | **Keep** | Code backup habit |
| WooCommerce | **Keep** | Products, inventory, future prints checkout |

Result: ~6 plugins per site, all functional (security/mail/cache/commerce), zero presentation plugins. Every pixel is theme code Assistant controls.

---

## 2. Performance & accessibility budgets

- **Performance:** LCP < 1.8 s on 4G for artwork pages (hero image preloaded, responsive `srcset` with WebP/AVIF derivatives generated per artwork — the 2560px masters become 400/800/1600px variants); total page weight < 900 KB excluding the hero artwork; CSS < 60 KB, JS < 40 KB, no jQuery on the front end; fonts self-hosted, subset, `font-display: swap` (two families max per site).
- **Images:** automatic white-bar crop on upload (the square-padded files), focal-point field so crops never decapitate a portrait, lazy loading below the fold, explicit dimensions to prevent layout shift.
- **Accessibility (WCAG 2.2 AA):** contrast ≥ 4.5:1 for all text in both lighting presets (Noir ivory-on-black is ~13:1; Atelier ink-on-bone ~13:1; brass/ultramarine accents reserved for large text and UI, never body copy); full keyboard path through lightbox and filters; visible focus rings; alt text required in the artwork admin panel (with a sensible auto-suggestion from the title); motion respects `prefers-reduced-motion`; touch targets ≥ 44 px.

---

## 3. How Chigaza updates artworks herself (non-technical by design)

The admin is the product. Chigaza (or Chris) gets:

- **"Add artwork" = one screen:** title, artist (dropdown), year, medium, dimensions (two number fields, cm — inches auto-convert), price **or** "price on request" toggle, story (one text box), photos (drag-and-drop; first photo = main view, the rest become detail/edge/signature slots automatically), availability toggle (Available / Reserved / Sold).
- The wall label, gallery card, artwork page, related works and share preview all generate from those fields. Nothing to format, nothing to break.
- **Locked block patterns** for page editing (hero, featured work, artist card, timeline) — she can change words and pictures, never the layout.
- A one-page illustrated guide ("Adding a painting in 2 minutes") and a staging preview link before anything goes live.
- Sold works stay visible with a "Sold" label (social proof) or hide — her choice per work.

---

## 4. Effort per direction

Effort is identical for Direction A and B (one system, two token sets); the hybrid recommendation adds the viewing-room/focus-mode lighting, which is a token swap, not new templates.

| Phase | Scope | Effort (Assistant build sessions) |
|---|---|---|
| **Proof slice** | Elajuase homepage + one artwork page, live on staging with real data, phone + desktop proof for Chris's eye | 1 session |
| Theme build | All templates (home, works, artwork, artist, about, exhibitions, restoration, inquiry, prints lane shell), lightbox, filters, admin panel, both lighting presets, both site expressions | 2–3 sessions |
| Content migration | 53 products into structured fields, title recovery, image crop/resize pipeline, template-residue removal, duplicate-work handling, SEO/OG, redirects | 1 session |
| Verification | Student-eye QA both sites (inquiry end-to-end, lightbox, phone/desktop, dark/light, performance + a11y checks), Chigaza guide, go-live with rollback | 1 session |
| **Total** | | **5–6 sessions** |

Each session ends with verifiable proof (screenshots/URLs), per the standing verify-before-claiming-done rule. Live sites stay untouched until the final go-live step, which is backup-first with a one-command rollback to the current Astra sites.

### Proof-slice plan (the immediate next step after Chris chooses)

1. Clone Elajuase to staging (already the house pattern).
2. Build the custom theme skeleton + homepage + artwork page in the chosen direction, wired to real products (Adunni, The Focus, Lady).
3. Chris reviews on his phone and laptop; one revision round on light/type/spacing.
4. On his go: full build per the table above; Strip of Gaza follows as the second expression of the same theme.

---

## 5. Risks & honest notes

- **Image quality ceiling:** 14 product photos are 283–335px phone screenshots; no design can make them sharp at hero size. The design mitigates (smaller stage, detail views) but re-photography by Chigaza is the real fix — listed in the brief's content needs.
- **Prices are a business decision, not a design one.** The system supports posted prices and price-on-request per work; the mockups show "Price on request" because that is today's truth.
- **Duplicate catalogue:** 14 works exist on both sites. The build can present them on both with a single inventory record ("also at Strip of Gaza") so a sale anywhere marks it sold everywhere — needs Chigaza's call on which gallery is home for each.
- **Currency:** Elajuase's store is NGN, Strip's is USD. The redesign should pick per-lane display (originals: USD with NGN reference, or Chigaza's preference) — flagged for her decision; the wall-label slot handles either.
- **No live-site risk in this phase:** everything above is a plan. The live sites keep selling the story "we're back" while the new rooms are built on staging.
