# Stage B Go-Live Report — Elajuase / Strip of Gaza Redesign Deployment

Date: 2026-12-20 (Toronto) · Deployed ~21:50–22:15 UTC
Authority: Chris, "Deploy to live" (2026-12-20 16:19 Toronto). Stage A staging build promoted to live.

## Verdict

**Both sites are live on the new design and publicly verified.** elajuase.com and stripofgaza.com run the custom `elajuase-atelier` theme (Atelier Light house style, Gallery Noir viewing room + lights-down), with the full migrated catalogue (16 + 37 works), working inquiry forms into the correct `info@` mailboxes, branded OG/schema/sitemap, and zero template residue. No rollback was needed. Chigaza has not been contacted; her guide is prepared but not sent.

## 1. Deployment route (and why)

**DB-level promotion of the verified staging databases + file sync** — chosen over re-running migration scripts on live because the staging databases are the exact verified artefact (attachment IDs for refined derivatives/detail views/OG images, renamed slugs with `_wp_old_slug`, taxonomy, trashed residue). Re-running one-off migration scripts against live would recreate IDs differently and risk divergence from the verified state. Promotion is deterministic and rollback is a straight DB + files restore.

Pre-flight preservation checks (all passed before touching live):
- Admin password hashes identical live↔staging on both sites (fingerprints matched) — promotion preserves Chris's rotated live credentials exactly.
- FluentForm notification settings identical (md5 match); Strip WP Mail SMTP identical (`mailer=mail`, the live PHP-mail fix) — no live-only fix was regressed.
- Zero orders, zero comments, zero form submissions on either live site — nothing transactional to lose.
- Core/DB versions identical (WP 7.2, db 64486); table prefixes match (wpsa_ / wptd_); staging tables are a superset of live.

Per site: maintenance mode on → theme + kept-plugin dirs synced from staging (rsync --delete per plugin) → uploads synced (no-delete, preserving live `uploads/.htaccess` PHP-execution guards) → bloat plugin/theme dirs deleted → live DB reset + staging DB imported → serialized-safe search-replace (below) → `blog_public=1` → staging review user `chris-review` deleted (content reassigned to admin) → rewrite flush, transients cleared → LiteSpeed `.htaccess` block regenerated from the staging-proven block with the live postpass hash (md5 of live siteurl) → cache purge + warm → maintenance off → internal checks → public verification.

Search-replace results: Elajuase `elajuase-staging.skillzversity.com → elajuase.com` 1,265 replacements; Strip `stripofgaza-staging.skillzversity.com → stripofgaza.com` 2,234 + `stripofgaza.ca → stripofgaza.com` 3. Preview-domain and other `.ca` pairs: 0. Post-replace dry-runs: 0 residual staging/`.ca` references in either DB; GUIDs also normalised.

Post-deploy polish (theme 1.0.1, applied identically to live + staging + local source, checksum-parity verified): branded mail identity filters (`wp_mail_from`/`wp_mail_from_name` → gallery name + `info@` address) so inquiry mail no longer arrives as "WordPress" / "Art Business"; Strip WP Mail SMTP from-name/email updated to Strip of Gaza / info@stripofgaza.com. Re-tested: From headers branded, Reply-To = visitor.

## 2. Backups and rollback

Location: `/home/elajremo/recovery-elajuase-redesign-golive-2026-12-20/` (chmod 700/600, owned by elajremo)

| File | Size | SHA-256 (first 16) |
|---|---|---|
| elajuase-live-db.sql.gz | 1.8 MB | 664cf2060d8c97e3 |
| elajuase-live-files.tar.gz | 308 MB | 741e41dfa871f2e6 |
| stripofgaza-live-db.sql.gz | 2.1 MB | c27d8e2a86b13f5a |
| stripofgaza-live-files.tar.gz | 377 MB | d0ff4fa2ea78a9ca |
| elajuase-staging-source-db.sql.gz | 1.8 MB | 9fb57a35dbdc0433 |
| stripofgaza-staging-source-db.sql.gz | 2.1 MB | 95b0c8814cd09dd1 |
| elajuase-astra-theme-keep.tar.gz | 6.1 MB | 3d691a88efd0c4da |
| stripofgaza-astra-theme-keep.tar.gz | 6.1 MB | b6c3df521e40f98e |
| SHA256SUMS.txt, pre-state.txt | — | full hashes in SHA256SUMS.txt |

Elajuase file backup excludes the nested subdir sites inside `public_html` (stagings, previews, wccrm, demo, etc.) so rollback never touches them. Integrity verified: `gzip -t` on all archives, tar listings readable end-to-end (29,059 / 28,696 entries), and both live DB dumps imported into scratch databases returning correct table counts (107 / 72), product counts (16 / 37) and siteurls before the scratch DBs were dropped.

**One-command rollback** (restores files incl. Astra theme + original plugin set, then DB, flushes rewrites/caches, verifies homepage + theme/products):
- Elajuase: `bash /home/elajremo/recovery-elajuase-redesign-golive-2026-12-20/rollback-elajuase.sh`
- Strip: `bash /home/elajremo/recovery-elajuase-redesign-golive-2026-12-20/rollback-stripofgaza.sh`

Both scripts SHA-check the backups first, run under maintenance mode, remove redesign-only theme/plugin dirs (Elajuase: also LiteSpeed plugin dir, which did not exist pre-deploy), and chown back to elajremo. The prior Astra theme is additionally kept as standalone tarballs above for a quick theme-only revert.

## 3. Plugins — final state

**Elajuase (6 active):** WooCommerce 11.3.2, FluentForms 7.0.0, Akismet 5.7.2, Loginizer 2.1.4, LiteSpeed Cache 7.9.5 (installed at go-live, staging-tuned), WP GitHub Sync 2.0.1.
**Strip of Gaza (6 active):** WooCommerce 11.3.2, WPForms Lite 2.0.5.3, WP Mail SMTP 4.11.0 (PHP mail), Akismet 5.7.2, Loginizer 2.1.4 (installed at go-live), LiteSpeed Cache 7.9.5.

**Deleted at go-live:** Elajuase — Elementor, ElementsKit Lite, Astra Sites, Coming Soon, Classic Editor, WP Job Openings, SpeedyCache, Astra theme. Strip — Elementor, ElementsKit Lite, Ultimate Addons for Gutenberg, Astra Sites, WP Job Openings, Docs Viewer add-on, Woo Cart Abandonment Recovery, SpeedyCache, Astra theme. Uploads were restored to exact staging parity after an initial residue cleanup (the WP Job Openings application-upload folder is retained as on staging; its plugin is gone). Zero missing attachment files on either live site (one pre-existing missing Elementor-era thumbnail size on Elajuase, also missing on staging — harmless).

LiteSpeed tuning inherited from staging: page cache on, private cache off, minify off, WebP vary on (Elajuase block). `.htaccess` LSCACHE markers transplanted from staging with live postpass hashes (E `wp-postpass_8982b585…`, S `wp-postpass_ebfbc0e0…`); caches purged and key pages warmed. Note: this server does not expose an `x-litespeed-cache` header on staging or live (parity confirmed); performance below is measured by real browser loads.

## 4. Catalogue and flagged items

Live counts (public sitemap + admin agree): **Elajuase 16 works / 3 artists; Strip 37 works / 7 artists.** All 53 works: price-on-request ON (16/16, 37/37), availability populated, structured wall labels (medium/dims cm+in/year/story), detail + lower-edge lightbox views. Currencies unchanged from staging defaults: Elajuase NGN, Strip USD (Chigaza decision pending). Refined-image admin flags present on live (export-verified): enhanced attachments 6 (E) / 8 (S); sister-gallery flags 15 per site; non-empty catalogue-flag notes 17 (E) / 38 (S).

Flagged for Chigaza (full detail: `flagged-for-chigaza.md`, also in each artwork's admin notes):
1. Titles to confirm: recovered Jude Ifesieh titles (Dialogue, Melody, What Colour Is Love, Thinker), Rat Race typo fix, numbered placeholders (Untitled (Jude Ifesieh) I; Muraina Oyelami I–V; Obasi Untitled I/II; Motivation Series I–VI).
2. 15 works listed at both galleries — ownership/selling-site decision per work.
3. Missing dimensions (10 Strip), medium (17 Strip + 1 Elajuase), year (20 Strip + 1 Elajuase).
4. Conflicts: The Focus year 2020 (signature) vs 2021 listing + medium wording; Ogbeta 116×178 cm series-standard sizes to verify; Hopeful I/Focused Youth year conflicts; Red Eyes II width; unstated dimension units recorded as inches/cm.
5. Re-photograph list: 8 paintings / 14 listings (The Gaze, Hopeful I, Red Eyes II, Focused Youth, The Untapped, The Tamed at both galleries; The Big Bout, Tranquility at Strip) — enhanced non-generatively for now, originals preserved.
6. Decisions: posted prices vs on-request (+ currency), framing/location per work, trust/policy wording (certificate, insured shipping, 7-day inspection, returns page), 4 unidentified 2560px masters (IMG_0098/7376/0634/0109, unpublished), viewing-room real dates + six works, Strip Art News archive (ends Mar 2023) refresh-or-retire, portraits for Jude Ifesieh / Lemi Ghariokwu / Lateef Olajumoke.

**Viewing-room setting (kept from Stage A, sanity-checked):** both rooms hang 6 works with countdown to **30 December 2026** (`ej_viewing_room_end=2026-12-30`; Elajuase hang: Adunni, The Focus, Lady, The Gaze, A Moment with Me, Sister-in-Law; Strip hang: Fela, Dialogue, Motivation Series I, Adunni, Lady, The Gaze). The date is in the future and the countdown renders correctly; it remains a placeholder for Chigaza's real season dates.

## 5. Public verification results

Method: real HTTPS from outside the server (curl through public DNS + independent external fetch), plus headless-Chromium browser tests against the live vhosts via SSH tunnel to origin (the Stage A method; local sandbox proxy blocks direct Chromium egress). All checks below passed on both sites unless noted.

- **Pages:** home, gallery, artists index, artist page, about, viewing room, prints, exhibitions, contact, journal, search ("Lady"), restoration (E) all 200 with correct titles (e.g. "Elajuase — Contemporary Nigerian Art | Studio Gallery, St. Catharines"; "Strip of Gaza — Contemporary West African Art | Seven Painters"). Branded 404 returns 404. Independent external fetch of both homepages confirms the new design rendering publicly.
- **Gallery + filters:** server-side and UI-driven filters verified — Elajuase artist=John Ogbeta → exactly 6 works; Strip artist=Jude Ifesieh → exactly 5; availability filter 200; Strip gallery paginates (24 + page 2 = 37).
- **Artworks (3 per site deep-checked):** E Adunni in Regal Pose / The Focus / The Gaze; S Fela / Dialogue / Motivation Series I — wall labels with cm+in dimensions, Price on request, VisualArtwork JSON-LD, per-artwork OG images (200), canonicals on live domains, inquiry forms present.
- **Lights-down + lightbox (browser):** toggle sets `lights-down` on both; lightbox opens full-screen with labelled views (Full view / Detail / Lower edge; Elajuase Adunni also "signature area"), zoom/pan controls present; phone lightbox verified.
- **Forms → mailboxes (server-side proof):** browser submissions (artwork inquiry + contact per site) showed the sent banner and delivered to info@elajuase.com / info@stripofgaza.com. Exim IDs: E `1xfP3a-00000006pFe-42tu` (Artwork inquiry: Adunni), `1xfP3g-00000006pFv-0R9X` (Gallery inquiry); S `1xfP4U-00000006pJ3-3YJ1` (Artwork inquiry: Fela), `1xfP4Z-00000006pKX-40HA` (Gallery inquiry). After the mail-identity fix, retests arrived as `From: Elajuase <info@elajuase.com>` / `From: Strip of Gaza <info@stripofgaza.com>` with visitor Reply-To. All 6 Stage B QA test emails were deleted from the mailboxes after verification (theme handler stores no DB entries). Chigaza was not emailed.
- **SEO/OG/schema:** branded OG titles/images on live domains (home OG images 200), ArtGallery schema on homes, VisualArtwork+Offer on artworks, sitemaps live (`/wp-sitemap.xml`, 8 sub-sitemaps; product sitemaps list 16 / 37 URLs), robots.txt references the sitemap with standard WP/Woo disallows only. No "WordPress" wording in titles/OG.
- **301s:** all sampled renamed/legacy slugs redirect 301 to the correct targets (E: /shop/→/art-gallery/, /business-services/→/restoration/, /product/tamed/→/product/the-tamed/, /news/→/journal/, /artist-management/→/artists/; S: /product/art-by-jude-ifesieh/→/product/dialogue/, /product/rart-race/→/product/rat-race/, /blog/→/journal/, /art-exhibitions/→/exhibitions/, /contact/→/contact-us/, /product/motivation-series-copy/→/product/motivation-series-ii/).
- **SSL:** Let's Encrypt, verify return code 0 (server-side openssl, SNI), valid 2026-12-20 → 2027-03-20 both domains.
- **Noindex OFF:** `blog_public=1`, no robots noindex meta, no X-Robots-Tag header, robots.txt normal.
- **Residue:** rendered-page grep across 16–17 pages per site — zero hits for elajuase.ca, stripofgaza.ca, staging/preview domains, "Art Business", "Industries Fueling", lorem ipsum, testimonial, chris-review, Coming Soon, astra, elementor. Strip's live "Art Business" blogname defect is gone (now "Strip of Gaza").
- **Health:** PHP fatal counts unchanged from pre-deploy baselines (E 4, S 5 — all pre-existing); Exim queue 0; admin browser logins succeed on both live sites with live credentials (Dashboard reached; products 16/37; wall-label meta box + enhanced/catalogue flags visible).
- **Staging & previews:** staging clones intact (themes, counts, `blog_public=0`, basic-auth 401 unauthenticated); elajuase-preview / stripofgaza-preview still 200. Left live per instructions — retirement is a later Chris/Chigaza call.

### Performance (headless Chromium, desktop 1440, SSH tunnel to origin — pessimistic vs public delivery)

| Page | LCP cold | LCP warm | TTFB cold | Encoded weight | Resources |
|---|---|---|---|---|---|
| Elajuase home | 1596 ms | 620 ms | 822 ms | 647 KB | 11 |
| Elajuase artwork (Adunni) | 608 ms | 664 ms | 549 ms | ~1010 KB (incl. hero painting) | 17 |
| Strip home | 1284 ms | 540 ms | 736 ms | 752 KB | 12 |
| Strip artwork (Fela) | 740 ms | 544 ms | 476 ms | 783 KB | 15 |

All within the build-plan budgets (LCP < 1.8 s; < 900 KB excluding hero artwork). Comparable to Stage A staging numbers (E home 1172 ms, S home 956 ms cached-tunnel).

### Screenshots

`full-build/golive-screenshots/` — 28 files: per site home/works/artwork/viewing-room desktop + phone, home full-page, home lights-down, works filtered, artwork lightbox (desktop + phone), inquiry-sent. Admin/guide screenshots in `chigaza-guide/screenshots/`. Verification data: `full-build/golive-verify/` (public-checks.json, browser-checks.json, admin-checks.json + scripts).

## 6. Chigaza guide

`chigaza-guide/adding-a-painting-guide.pdf` (9 pages, A4, illustrated) + `adding-a-painting-guide.html` source + `screenshots/` (live admin captures: sign-in, products list, edit screen, wall-label panel with flags, price field, viewing room). Covers: signing in, one-screen painting fields, price-or-request toggle (+ current currencies), availability, photo tips with the 8-painting re-photograph list, yellow catalogue flags, viewing-room basics (30 Dec 2026 placeholder; changes via Chris), artists' pages, inquiry inbox behaviour, publish checklist, who to contact. No credentials in the guide. **Not sent to Chigaza.**

## 7. Residuals, stated plainly

1. **Chigaza's confirmations still open** (§4) — the sites are live with honest defaults (price-on-request, missing fields omitted gracefully, placeholders flagged in admin). The v2 message to Chigaza + this guide still await Chris's exact-text approval; nothing has been sent.
2. **Viewing-room dates are a placeholder** (closes 30 Dec 2026, starter hangs). Changing the hang/dates currently needs Chris/Assistant (theme options; no admin UI yet). Recommend a small settings screen or a Chris-confirmed season before 30 Dec.
3. **Currencies unchanged** (Elajuase NGN, Strip USD) and all prices on request — Chigaza's pricing decision pending. Policy/trust wording (certificate, insured shipping, 7-day inspection) is drafted copy awaiting her confirmation.
4. **Housekeeping:** WordPress admin shows 2 plugin updates pending per site (not applied during go-live to keep the verified stack frozen). Each `info@` inbox still holds 4 pre-existing labelled test emails from the redeploy/Stage A (Stage B's own tests were deleted).
5. **Previews + staging clones remain live** by instruction (previews public, stagings basic-auth + noindex). Retire previews once Chigaza confirms the live sites; staging public links still need the two Cloudflare A records noted in Stage A if Chris wants shareable staging URLs (not needed for live).
6. One pre-existing missing thumbnail-size file on Elajuase (Elementor-era `elementor_custom_1900x1080` WebP, also missing on staging) — no product image affected.
7. Verification-environment note: a direct-egress network probe during verification timed out on an approval card and was not retried; all public checks were completed via the standard egress proxy (curl), independent external fetch, server-side openssl, and SSH-tunnel browser tests instead. No verification item depends on that probe.

## 8. Artefacts

- This report: `full-build/golive-report.md`
- Backups + rollback: `/home/elajremo/recovery-elajuase-redesign-golive-2026-12-20/`
- Screenshots: `full-build/golive-screenshots/` (28) · Guide: `chigaza-guide/` (PDF + HTML + screenshots)
- Verification data/scripts: `full-build/golive-verify/`
- Theme source (1.0.1, parity with live+staging): `full-build/theme/`
- Flagged list: `full-build/flagged-for-chigaza.md` · Stage A report: `full-build/stage-a-report.md`
- Memory updated: `~/memory/topics/elajuase-revival.md` (redesign go-live section)
