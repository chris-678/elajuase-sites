# Stage A Report — Elajuase / Strip of Gaza Full Redesign (Staging)

Date: 2026-12-20 (Toronto)  
Stage: A — theme + catalogue migration on staging for both sites, including Chris's added artwork-refinement instruction (2026-12-20 16:31 Toronto: "Make the art works look more refined").  
Live sites: **not touched** in this stage (read-only inspection and clone source only).

## Verdict

Stage A is complete on staging and ready for Chris's review. Both galleries now run one shared theme system with two expressions, fully structured catalogues (53 works), cleaned pages, honest prints-lane shells, working inquiry forms proven into the correct `info@` mailboxes, SEO/OG/schema/sitemap wiring, and the artwork-refinement pass with before/after proof.

Stage B (live deployment) should proceed only after Chris reviews staging and gives the go-ahead, with a fresh live backup and the confirmation items in §9 either answered by Chigaza or explicitly accepted as staging defaults (price-on-request, drafted policy copy, placeholder viewing-room dates).

## 1. Staging environments

| Item | Elajuase staging | Strip of Gaza staging |
|---|---|---|
| URL | https://elajuase-staging.skillzversity.com | https://stripofgaza-staging.skillzversity.com |
| Docroot | `/home/elajremo/public_html/elajuase-staging.skillzversity.com` | `/home/elajremo/public_html/stripofgaza-staging.skillzversity.com` |
| Database | `elajremo_wpstage26` (prefix `wpsa_`) | `elajremo_wpstripstg` (prefix `wptd_`) |
| Protection | HTTP basic auth + WP login + `blog_public=0` (noindex) | HTTP basic auth + WP login + `blog_public=0` (noindex) |
| Theme | `elajuase-atelier` 1.0.0-stage-a (expression: elajuase) | `elajuase-atelier` 1.0.0-stage-a (expression: strip) |
| Contact mailbox | info@elajuase.com | info@stripofgaza.com |

Strip staging was created in this stage as a cPanel subdomain clone of live Strip (files + database), with basic auth and a `chris-review` WP user whose password hash was copied server-side from Elajuase staging, so one review login works on both. Credentials (including the Strip staging database password, retrieved server-side without being printed) are recorded in `staging-credentials-2026-12-20.md` (chmod 600).

**DNS need (for public review access):** Cloudflare A records `elajuase-staging → 104.207.66.94` and `stripofgaza-staging → 104.207.66.94` (proxied) are still required. All Stage A verification was done against the origin via SSH tunnel/host mapping, which the task accepts; the staging URLs will not resolve publicly until those records exist. The Cloudflare Origin wildcard certificate for `*.skillzversity.com` already covers both hosts, and unauthenticated origin requests return 401 (basic auth enforced, including with LiteSpeed caching on).

Backups taken before Stage A work: `/home/elajremo/recovery-stagea-2026-12-20/elaj-staging-before-stagea.sql.gz` and `elaj-staging-theme-before-stagea.tar.gz` on the server.

## 2. Theme — one system, two expressions

Theme source: `full-build/theme/` (deployed identically to both stagings; expression switched by the `ej_expression` option). Final sizes: CSS 33.6 KB, JS 6.2 KB — inside the build-plan budgets (CSS < 60 KB, JS < 40 KB).

Templates completed: `front-page.php`, `archive-product.php` (Works grid with server-side artist/medium/availability filters, grid/list toggle, 24 per page), `single-product.php` (matted stage, wall-label spec, trust stack, scale cue, story, artist mini-card, inquiry form, prints buy box for priced print lane, magnification lightbox, lights-down), `taxonomy-artist.php`, `page-artists.php`, `page-about.php`, `page-contact.php`, `page-exhibitions.php`, `page-restoration.php`, `page-prints.php`, `page-viewing-room.php`, `page.php`, `index.php` (Journal), `single.php`, `archive.php`, `search.php`, `searchform.php`, `404.php`, plus header/footer.

System features in `functions.php`:

- Artist taxonomy (`/artists/…`) with editable term meta: portrait, short bio, statement, facts.
- Artwork wall-label meta box: artist, year, medium, width/height in cm (inches auto-calculated everywhere), edition, framing, location, price mode (request/posted), availability, commerce lane (original/print), story, admin notes. Low-resolution warning uses long edge < 800px; enhanced images show the "Enhanced from low-res source" notice instead (see §5).
- Responsive `<picture>` WebP delivery (400/800/1600 sizes with WebP siblings).
- SEO: per-site titles/meta descriptions, canonical URLs, Open Graph + Twitter cards with branded per-site OG images and per-artwork OG images, `VisualArtwork` JSON-LD (with Offer) on artwork pages, `ArtGallery` schema on the home page, XML sitemap enabled (users provider removed), legacy/renamed-slug 301 redirects.
- One inquiry handler for artwork/contact/restoration/prints/visit/commission forms, mailing the site's `info@` with the sender as Reply-To, nonce + honeypot protected.

**Elajuase expression (Atelier Light):** ultramarine accent, split hero led by The Focus, "Paintings that look back at you", 16 originals / 3 artists / 2 galleries stats, Studio + Restoration pages.

**Strip expression (sibling system):** vermilion accent (`#C7331B`), Deco wordmark with double rules and vermilion "OF", tagline **"Seven painters. One long table."**, wide hero using the long-table group painting, 37 originals / 7 artists / 2011 Basel debut stats, Exhibitions & Fairs timeline. Proof screenshots: `screenshots/strip-home-desktop.png`, `screenshots/strip-about-desktop.png`, `screenshots/strip-artist-lemi-ghariokwu-desktop.png`.

Gallery Noir "lights down" focus mode works site-wide on both expressions (verified in screenshots `*-home-lightsdown-desktop.png`, `*-artwork-lightsdown-desktop.png`).

## 3. Pages and content cleanup

Elajuase staging: 14 published pages (home, works/shop, artists, about & studio, exhibitions, restoration, contact, viewing room, prints, journal, shipping/inspection/returns policy page, plus WooCommerce account/cart/checkout). Strip staging: 13 published pages (home, works/shop, artists, about, exhibitions & fairs, contact, viewing room, prints, journal, Art News reframed as press archive, plus WooCommerce account/cart/checkout).

Template residue removed on both: fake testimonials, lorem ipsum pages, "Art Business" title/footer (Strip's live blogname defect is corrected on staging), 0-counters, NY placeholder pages, empty legacy shop/registration/careers pages (trashed, recoverable). A late residue find — the old home-page excerpt "Industries Fueling Creativity…" leaking into meta descriptions — was fixed in the theme (front page uses the site meta description) and the home page content/excerpt replaced with clean text on both stagings; re-verification confirms it is gone.

About/studio copy is a dignified placeholder built only from facts already on the sites (founding/artists/fairs/services/address), clearly editable, with a signed-in-only editor note on the Elajuase About page. No biography was invented. Artist portraits are wired where real portrait photos exist on the sites (Makinde, Ogbeta, Obasi on both; Muraina Oyelami on Strip); Jude Ifesieh, Lemi Ghariokwu and Lateef Olajumoke use elegant typographic monograms — never stock faces.

Journal posts render cleanly without Elementor (verified: no Elementor markup, no lorem ipsum, no broken images; screenshots `*-journal-desktop.png`, `*-journal-post-desktop.png`).

## 4. Catalogue migration — 53 works

All 53 products migrated into structured artwork fields (16 Elajuase + 37 Strip). Every work has title, artist, story, image, price-on-request mode, availability and original lane populated. Field coverage after migration:

| Field | Elajuase (16) | Strip (37) |
|---|---|---|
| Artist | 16 (100%) | 37 (100%) |
| Medium | 15 (93.8%) | 20 (54.1%) |
| Dimensions | 16 (100%) | 27 (73.0%) |
| Year | 15 (93.8%) | 17 (45.9%) |
| Story | 16 (100%) | 37 (100%) |
| Price-on-request | 16 (100%) | 37 (100%) |
| Availability | 16 (100%) | 37 (100%) |
| Image present | 16 (100%) | 37 (100%) |
| Image long edge ≥ 800px (after refinement) | 16 (100%) | 37 (100%) |

Missing medium/dimensions/year are concentrated in the Strip-only artists (Muraina Oyelami, Lemi Ghariokwu, Lateef Olajumoke, one Jude Ifesieh) where the source listings simply never stated them — each is flagged in admin notes rather than invented (see §9 and `flagged-for-chigaza.md`).

Title recovery (the five duplicate "Art by Jude Ifesieh" listings): Dialogue (2019), Melody, What Colour Is Love, Thinker recovered from file/page evidence; the fifth (DSCN0500, no title evidence) became "Untitled (Jude Ifesieh) I". Muraina Oyelami's five untitled works are numbered I–V by source-file order; Obasi's two "Untitled" works are Untitled I/II (consistent across sites by image hash); Lateef Olajumoke's six are Motivation Series I–VI by file order; Lemi Ghariokwu's "Rart race" listing typo corrected to Rat Race. Renamed slugs keep 301 redirects from the old URLs.

Duplicates: evidence shows **15 works listed at both galleries** (Ogbeta 6, Obasi 5, Makinde 4; The Focus is a product only at Elajuase). Each site keeps its own catalogue; all 15 carry the admin flag "Also listed at sister gallery — ownership to confirm" on both sites (30 flags total, confirmed in the final export).

Image pipeline: white-padding auto-crop produced 4 new cropped derivatives on Elajuase (plus 3 proof-slice crops) and 15 on Strip, originals preserved; responsive sizes regenerated; WebP siblings generated (467 WebP files on Elajuase staging, 954 on Strip staging at final count, including refinement derivatives). Strip's 600px Sister-in-Law image was replaced with the 1000px sister-gallery file. Alt text set to "{Title} by {Artist}" where it was empty or a screenshot filename.

Prices: price-on-request is ON for all 53 works (all were unpriced). The prints lane is a priced-editions shell with an honest empty state and an interest-list form — no fake products. Framing/location fields exist but are blank (display omits them) pending Chigaza's data.

## 5. Artwork refinement pass (Chris, 2026-12-20 16:31 Toronto)

Fidelity rule honoured throughout: enhancement only recovers clarity the photo lost. **No repainting, no colour invention, no generative alteration of brushwork or composition. Non-generative tools only.** Originals remain untouched in the Media Library; every refined image is a derivative and is flagged in admin.

### 5.1 Presentation refinement

- Consistent museum matting across hero, cards, feature, stage and viewing room: uniform mat proportions, hairline frame edge, soft layered shadow/depth; lights-down adds a warm spotlight glow behind the stage (gold on Elajuase, vermilion on Strip).
- Wall-label pairing: artwork pages now carry a museum caption directly under the stage mat (artist · title, year — medium · dimensions) in addition to the spec panel, so the pairing survives on phones.
- Crop discipline: white padding auto-cropped in the pipeline (§4); the low-res screenshots were inspected for phone chrome/bars — they are full-bleed painting crops with no status bars, so no chrome removal or straightening was needed (no rotation was applied; none was warranted).
- Colour: presentation images are sRGB end-to-end (GD/WebP path). No colour correction was applied to master/1000px images — none showed a visible cast. The only colour touch is inside the low-res enhancement below (a tiny +1% brightness / +2% saturation lift, documented per image).
- Detail views: every artwork now carries lightbox views generated as crops from its own presentation image — **Detail** (centre crop) and **Lower edge** (signature area) — labelled in the lightbox by view name. Added 30 views on Elajuase and 74 on Strip (104 total; proof-slice detail/signature views for Adunni/The Focus were kept).

### 5.2 Low-res enhancement — 14 listings

Method (ImageMagick, identical parameters for every image):

```
convert <original> -auto-orient -colorspace sRGB -enhance \
  -filter Lanczos -resize 300% -unsharp 0x1.0+0.5+0.02 \
  -modulate 101,102,100 -quality 90 <derivative>.jpg
```

`-enhance` is a mild non-generative denoise; Lanczos 3× upscale; gentle unsharp; tiny modulate lift. The result was test-judged on The Gaze before the batch and kept deliberately restrained — edges and paint texture read cleaner, colours stay faithful, nothing looks filtered.

Enhanced: **Elajuase 6** (The Gaze 335×516→1005×1548, Hopeful I 283×438→849×1314, Red Eyes II 332×514→996×1542, Focused Youth 331×507→993×1521, The Untapped 332×512→996×1536, The Tamed 335×512→1005×1536) and **Strip 8** (the same six Ogbeta works on Strip's own files, plus The Big Bout 328×512→984×1536 and Tranquility 327×350→981×1050). Derivatives live in `uploads/ej-refined/` as new attachments (`_ej_enhanced_from` + `_ej_enhancement` parameters stored), set as the presentation image with sizes + WebP regenerated. After refinement, **zero listings present a sub-800px image** on either site.

Admin flag confirmation: every enhanced listing shows, in the artwork meta box, "Enhanced from low-res source — re-photograph when possible…" plus a Catalogue-flags bullet naming the original attachment preserved in the Media Library. Final export counts: enhanced flags 6/6 Elajuase, 8/8 Strip. Visual proof: `refinement/admin-elajuase-the-gaze-enhanced-flag.png` and `refinement/admin-strip-the-gaze-enhanced-flag.png` (both also show the sister-gallery flag).

### 5.3 Before/after proof (for Chris's eye)

- Master: `refinement/refinement-focus-master-before-after.png` — The Focus source master (1723×2317, unchanged) vs the refined matted stage.
- Low-res enhanced: `refinement/refinement-the-gaze-lowres-before-after.png` — original 335×516 phone screenshot vs 1005×1548 derivative at the same display size, with centre-detail insets.
- Signature detail: `refinement/refinement-signature-detail-before-after.png` — full view (signature "Adubi '20" small at lower right) vs the lower-edge lightbox view at scale.

Supporting after-state screenshots are alongside them in `refinement/` (Focus/Gaze/Dialogue artwork pages, lightbox detail/lower/zoom views).

## 6. SEO / OG / schema

Verified on both stagings after refinement: per-site titles and meta descriptions (residue-free), canonical URLs, Open Graph + Twitter cards, branded per-site OG images (Elajuase OG attachment 773; Strip 1657) and per-artwork OG images, `VisualArtwork` JSON-LD with Offer on artwork pages, `ArtGallery` schema on home pages. Sitemap: `/wp-sitemap.xml` returns 8 sitemaps (users sitemap removed) including product sitemaps with 16 (Elajuase) and 37 (Strip) artwork URLs and the artist taxonomy sitemap. Staging remains noindex (`blog_public=0`, X-Robots-Tag) — sitemap generation is proven ready for live. No "WordPress" wording appears in title/OG surfaces.

## 7. Plugins (staging clones)

Deleted on Elajuase staging: Elementor, ElementsKit, Astra Sites, Coming Soon, Classic Editor, WP Job Openings, SpeedyCache, and the Astra theme. Deleted on Strip staging: Elementor, ElementsKit, Ultimate Addons for Gutenberg, Astra Sites, WP Job Openings, Docs Viewer add-on, Woo Cart Abandonment Recovery, SpeedyCache, and the Astra theme. Each batch was verified (site loads, basic auth still 401 unauthenticated, PHP fatal counts unchanged).

Kept active — Elajuase: WooCommerce 11.3.2, FluentForms 7.0.0, Akismet 5.7.2, Loginizer 2.1.4, LiteSpeed Cache 7.9.5 (installed + tuned staging-safe: page cache on, private cache off, minify off), WP GitHub Sync 2.0.1. Strip: WooCommerce, WPForms Lite 2.0.5.3, WP Mail SMTP 4.11.0, Akismet, Loginizer 2.1.4 (installed), LiteSpeed Cache 7.9.5 (tuned the same way). One forms plugin per site, as planned; the theme's own inquiry handler is what the gallery forms use.

## 8. Verification results

Verification ran against the origin via SSH tunnel (desktop 1440 + phone 390). 59 screenshots in `full-build/screenshots/` cover, per site: home (desktop/full/lights-down/phone), works, works filtered, works list view, works phone, three artwork pages, lightbox + zoom + phone lightbox, artwork lights-down, inquiry-sent, artists index, artist page, about, viewing room, prints, exhibitions (plus restoration on Elajuase), contact + contact-sent, journal + journal post, search, 404.

Functional checks passed on both sites: filters (Elajuase John Ogbeta → 6 works; Strip Jude Ifesieh → 5), list view, lights-down, lightbox with labelled Detail/Lower edge views, search ("Lady" → 1 result), 404 page, stage caption present, residue checks clean (the one "Industries" false positive was traced to the old home-page excerpt and fixed — §3).

**Form delivery proof (server-side, not just browser banners):** test artwork inquiries and contact messages from "Stage A QA Test" are present in both `info@` mailboxes. Exim log examples: `1xfOVH-00000006mcg-0xXt` — "Artwork inquiry: Adunni in Regal Pose" for info@elajuase.com (2026-12-20 21:31:39); `1xfOWQ-00000006mfk-3mnU` — "Artwork inquiry: Fela" for info@stripofgaza.com (2026-12-20 21:32:50); matching Maildir files exist in both `info@` inboxes. These labelled test messages can be ignored/deleted by the gallery.

**Performance** (SSH-tunnel-to-origin measurements — pessimistic versus public CDN delivery; budgets: LCP < 1.8s, page weight < 900 KB excl. hero):

| Page | LCP | TTFB | Load | Transfer | Resources |
|---|---|---|---|---|---|
| Elajuase home (cached) | 1172 ms | 722 ms | 1221 ms | 642 KB | 10 |
| Elajuase artwork — Adunni (cached) | 864 ms | 523 ms | 892 ms | 1039 KB | 16 |
| Strip home (cached) | 956 ms | 654 ms | 1019 ms | 746 KB | 11 |
| Strip artwork — Fela (cached) | 908 ms | 602 ms | 912 ms | 779 KB | 14 |

Pre-refinement uncached readings were in the same range (Strip home 2008 ms LCP uncached over the tunnel; 956 ms cached after refinement). Artwork transfer includes the hero painting image itself.

**PHP fatals:** none new. Elajuase staging error log holds 4 pre-existing fatals (latest 19-Dec-2026, unrelated `SV_*` WP-CLI eval classes); Strip staging holds 5, all inherited from live history (2024/2025 Astra/Elementor/SpeedyCache entries). Counts were unchanged across plugin batches and the refinement pass.

**Live untouched check (final):** elajuase.com and stripofgaza.com both return HTTP 200; live siteurls/blog names unchanged (Strip live still shows its "Art Business" defect — Stage B fixes it); live themes still Astra; live product counts unchanged (16 / 37).

## 9. Flagged for Chigaza (confirmation list)

Full list with per-work detail: `full-build/flagged-for-chigaza.md`. Summary:

1. **Titles to confirm:** recovered Jude Ifesieh titles (Dialogue, Melody, What Colour Is Love, Thinker), the Rat Race typo correction, and numbered placeholders (Untitled (Jude Ifesieh) I; Untitled (Muraina Oyelami) I–V; Obasi Untitled I/II; Motivation Series I–VI).
2. **15 duplicate works** listed at both galleries — ownership / selling-site decision per work.
3. **Missing dimensions:** 10 Strip works (Muraina 5, Lemi 4, Jude Untitled I).
4. **Missing medium:** 17 Strip + Portrait of a City Girl (Elajuase).
5. **Missing year:** 20 Strip + Portrait of a City Girl.
6. **Conflicts/assumptions:** The Focus year 2020 (signature evidence) vs listing 2021 and its medium wording; Ogbeta 116 × 178 cm series-standard dimensions to verify per work; Hopeful I / Focused Youth year conflicts (2021 vs 2020); Red Eyes II width 117 vs 116 cm; several Jude Ifesieh dimensions recorded as inches where the unit was unstated.
7. **Re-photograph list:** the 14 enhanced listings (§5.2).
8. **Decisions before live:** posted prices vs price-on-request (and currency — Elajuase store is NGN, Strip USD; left unchanged); framing/location per work; trust/policy wording (certificate, insured shipping, 7-day inspection, returns page); four unattached 2560px masters (IMG_0098/7376/0634/0109) still unidentified and unpublished; viewing-room real season dates + six hanging works (staging placeholder closes 30 Dec 2026); Strip Art News archive (ends Mar 2023) refresh-or-retire; portrait photos for Jude Ifesieh, Lemi Ghariokwu, Lateef Olajumoke if available.

Nothing has been sent to Chigaza. Per Chris's standing instruction, the message to her goes only after go-live with his exact-text approval.

## 10. Readiness for Stage B (live deployment)

**Ready, subject to Chris's review and go-ahead.** Stage B checklist:

1. Chris reviews both stagings (needs the two Cloudflare A records in §1 for public links, or origin/tunnel access).
2. Decide the §9 items that affect live truth — at minimum: prices/currency posture, policy-copy approval, viewing-room dates. Catalogue gaps (medium/dims/year) can go live flagged in admin; the front end omits missing fields gracefully.
3. Fresh full live backups (files + DB) for both sites immediately before deployment.
4. Deploy theme + migrated content to live, switch `blog_public` on, remove basic auth/noindex, keep staging URLs out of live canonicals (search-replace staging → live domains), re-verify forms into `info@`, sitemap, OG and schema on the public domains.
5. Confirm the live "Art Business" defect and old template pages are gone in the live switch, and that renamed-slug 301s resolve on the live domains.
6. Send Chigaza the go-live message with the content checklist — only on Chris's exact-text approval.

**Blockers:** none technical. The only external dependency is the Cloudflare DNS A records for public staging review (not needed for Stage B itself). Chigaza's confirmations affect catalogue completeness, not deployability.

## 11. Key artefacts

- Theme source: `full-build/theme/`
- Migration tooling: `full-build/scripts/build-catalogue.py`, `catalogue-data.json`, `migrate-stage-a.php`, `refine-stage-a.php`
- Final exports: `full-build/ej-final-elajuase.json`, `ej-final-strip.json`, `ej-refine-elajuase.json`, `ej-refine-strip.json`
- Verification: `full-build/verify-results.json`, `journal-verify.json`, `refinement/refine-verify.json`, `refinement/perf-admin-verify.json`
- Screenshots: `full-build/screenshots/` (59 files)
- Refinement proof: `full-build/refinement/` (3 before/after composites + after-state + admin flag screenshots)
- Flagged list: `full-build/flagged-for-chigaza.md`
- OG images: `full-build/og/elajuase-og.jpg`, `full-build/og/stripofgaza-og.jpg`
- Credentials: `staging-credentials-2026-12-20.md` (chmod 600 — never print)
