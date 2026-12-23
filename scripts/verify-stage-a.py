#!/usr/bin/env python3
"""Stage A verification: both stagings via origin. Screenshots + perf + residue checks + inquiry tests."""
import json, re, sys, time, pathlib
from playwright.sync_api import sync_playwright

ROOT = pathlib.Path.home() / "workspace/proactivity/elajuase-redesign-2026-12-20/full-build"
SHOTS = ROOT / "screenshots"; SHOTS.mkdir(parents=True, exist_ok=True)
CRED = (ROOT.parent / "staging-credentials-2026-12-20.md").read_text()
def section(name):
    m = re.search(r"##\s*" + name + r"(.*?)(?=\n##\s|\Z)", CRED, re.I | re.S)
    return m.group(1) if m else ""
def field(text, label):
    m = re.search(label + r"\s*[:=]\s*`?([^\s`]+)", text, re.I)
    return m.group(1).strip() if m else None
basic_user = field(section(r"HTTP Basic Auth"), r"Username") or "chris-review"
basic_pass = field(section(r"HTTP Basic Auth"), r"Password")
if not basic_pass: print("CRED PARSE FAIL"); sys.exit(2)

SITES = {
 "elajuase": {"base": "https://elajuase-staging.skillzversity.com", "host": "elajuase-staging.skillzversity.com",
   "artworks": ["adunni-in-regal-pose", "focus", "the-gaze"], "artist": "adubi-makinde",
   "extra_pages": [("restoration", "/restoration/"), ("exhibitions", "/exhibitions/")],
   "filter_artist": "john-ogbeta", "inquiry_slug": "adunni-in-regal-pose"},
 "strip": {"base": "https://stripofgaza-staging.skillzversity.com", "host": "stripofgaza-staging.skillzversity.com",
   "artworks": ["fela", "dialogue", "motivation-series-i"], "artist": "lemi-ghariokwu",
   "extra_pages": [("exhibitions", "/exhibitions/")],
   "filter_artist": "jude-ifesieh", "inquiry_slug": "fela"},
}
RESIDUE = ["Art Business", "lorem ipsum", "Kimberly Garcia", "Successful Projects", "1200 m", "elementskit.com", "34 Ann Street", "reach@example.com", "Industries"]
results = {}

def perf(page):
    page.wait_for_timeout(1200)
    return page.evaluate("""() => new Promise(res => {
      const n = performance.getEntriesByType('navigation')[0];
      const r = performance.getEntriesByType('resource');
      const bytes = r.reduce((s,x)=>s+(x.transferSize||0),0);
      let lcp=null;
      new PerformanceObserver(l=>{ l.getEntries().forEach(e=>lcp=Math.round(e.startTime)); }).observe({type:'largest-contentful-paint', buffered:true});
      setTimeout(()=>res({ttfb_ms: Math.round(n.responseStart), load_ms: Math.round(n.loadEventEnd),
        lcp_ms: lcp, resources: r.length, transfer_kb: Math.round(bytes/1024)}), 900);
    })""")

def residue_check(page, label):
    html = page.content()
    found = [r for r in RESIDUE if r.lower() in html.lower()]
    return found

with sync_playwright() as pw:
    for name, cfg in SITES.items():
        base = cfg["base"]; res = {"pages": {}, "residue": {}}
        browser = pw.chromium.launch(args=[f"--host-resolver-rules=MAP {cfg[chr(104)+chr(111)+chr(115)+chr(116)]} 127.0.0.1", "--no-proxy-server"])
        ctx = browser.new_context(ignore_https_errors=True, http_credentials={"username": basic_user, "password": basic_pass},
                                  viewport={"width": 1440, "height": 1000}, device_scale_factor=1)
        page = ctx.new_page()
        def go(path, shot, full=False):
            page.goto(base + path, wait_until="networkidle", timeout=90000)
            page.wait_for_timeout(900)
            page.screenshot(path=str(SHOTS / shot), full_page=full)
            res["pages"][shot] = {"url": page.url, "title": page.title()}
            f = residue_check(page, shot)
            if f: res["residue"][shot] = f
        # home + perf
        page.goto(base + "/", wait_until="networkidle", timeout=90000)
        res["home_perf"] = perf(page)
        page.screenshot(path=str(SHOTS / f"{name}-home-desktop.png"))
        page.screenshot(path=str(SHOTS / f"{name}-home-desktop-full.png"), full_page=True)
        res["pages"]["home"] = {"title": page.title()}
        f = residue_check(page, "home")
        if f: res["residue"]["home"] = f
        # lights down home
        page.click("#lightsToggle"); page.wait_for_timeout(800)
        page.screenshot(path=str(SHOTS / f"{name}-home-lightsdown-desktop.png"))
        res["lights_down_home"] = page.evaluate("document.body.classList.contains('lights-down')")
        page.click("#lightsToggle"); page.wait_for_timeout(400)
        # works + filters
        go("/art-gallery/", f"{name}-works-desktop.png")
        res["works_count"] = page.locator("#worksGrid .work").count()
        page.goto(base + f"/art-gallery/?ej_artist={cfg['filter_artist']}", wait_until="networkidle", timeout=90000)
        page.wait_for_timeout(700)
        page.screenshot(path=str(SHOTS / f"{name}-works-filtered-desktop.png"))
        res["works_filtered_count"] = page.locator("#worksGrid .work").count()
        # list view toggle
        page.click("#viewList"); page.wait_for_timeout(500)
        page.screenshot(path=str(SHOTS / f"{name}-works-listview-desktop.png"))
        res["list_view"] = page.evaluate("document.getElementById('worksGrid').classList.contains('list-view')")
        # artworks
        for i, slug in enumerate(cfg["artworks"]):
            page.goto(base + f"/product/{slug}/", wait_until="networkidle", timeout=90000)
            if i == 0: res["artwork_perf"] = perf(page)
            page.wait_for_timeout(700)
            page.screenshot(path=str(SHOTS / f"{name}-artwork-{slug}-desktop.png"))
            f = residue_check(page, slug)
            if f: res["residue"][slug] = f
            if i == 0:
                page.click("#magnifyBtn"); page.wait_for_timeout(1100)
                page.screenshot(path=str(SHOTS / f"{name}-artwork-lightbox.png"))
                res["lightbox_open"] = page.evaluate("document.getElementById('lightbox').classList.contains('open')")
                page.click("#lbZoom"); page.wait_for_timeout(600)
                page.screenshot(path=str(SHOTS / f"{name}-artwork-lightbox-zoom.png"))
                page.keyboard.press("Escape"); page.wait_for_timeout(400)
                page.evaluate("window.scrollTo(0,0)")
                page.click("#lightsToggle"); page.wait_for_timeout(700)
                page.screenshot(path=str(SHOTS / f"{name}-artwork-lightsdown-desktop.png"))
                page.click("#lightsToggle"); page.wait_for_timeout(300)
        # inquiry test on artwork
        page.goto(base + f"/product/{cfg['inquiry_slug']}/", wait_until="networkidle", timeout=90000)
        page.fill("#inquire input[name=ej_name]", "Stage A QA Test")
        page.fill("#inquire input[name=ej_email]", "qa-test@skillzversity.com")
        page.fill("#inquire textarea[name=ej_message]", f"STAGE A TEST inquiry from the redesigned {name} artwork page — please ignore. Verifying delivery to the gallery mailbox.")
        page.click("#inquire button[type=submit]")
        page.wait_for_load_state("networkidle", timeout=90000); page.wait_for_timeout(800)
        res["artwork_inquiry_sent"] = page.locator(".inquiry .sent").count() > 0
        page.screenshot(path=str(SHOTS / f"{name}-artwork-inquiry-sent.png"))
        # artists
        go("/artists/", f"{name}-artists-desktop.png")
        go(f"/artists/{cfg['artist']}/", f"{name}-artist-{cfg['artist']}-desktop.png")
        # about, viewing room, prints, contact
        go("/about-us/", f"{name}-about-desktop.png")
        go("/viewing-room/", f"{name}-viewing-room-desktop.png")
        go("/prints/", f"{name}-prints-desktop.png")
        for label, path in cfg["extra_pages"]:
            go(path, f"{name}-{label}-desktop.png")
        go("/contact-us/", f"{name}-contact-desktop.png")
        # contact form test
        page.fill("#contact-form input[name=ej_name]", "Stage A QA Test")
        page.fill("#contact-form input[name=ej_email]", "qa-test@skillzversity.com")
        page.fill("#contact-form textarea[name=ej_message]", f"STAGE A TEST contact message from the redesigned {name} contact page — please ignore.")
        page.click("#contact-form button[type=submit]")
        page.wait_for_load_state("networkidle", timeout=90000); page.wait_for_timeout(800)
        res["contact_form_sent"] = page.locator(".inquiry .sent").count() > 0
        page.screenshot(path=str(SHOTS / f"{name}-contact-sent.png"))
        # 404 + search
        go("/this-wall-does-not-exist/", f"{name}-404-desktop.png")
        go("/?s=Lady", f"{name}-search-desktop.png")
        res["search_results"] = page.locator(".grid .work, .grid .search-result").count()
        # phone
        pctx = browser.new_context(ignore_https_errors=True, http_credentials={"username": basic_user, "password": basic_pass},
                                   viewport={"width": 390, "height": 844}, is_mobile=True, has_touch=True, device_scale_factor=2)
        pp = pctx.new_page()
        pp.goto(base + "/", wait_until="networkidle", timeout=90000); pp.wait_for_timeout(1100)
        pp.screenshot(path=str(SHOTS / f"{name}-home-phone.png"))
        pp.goto(base + f"/product/{cfg['artworks'][0]}/", wait_until="networkidle", timeout=90000); pp.wait_for_timeout(900)
        pp.screenshot(path=str(SHOTS / f"{name}-artwork-phone.png"))
        pp.click("#magnifyBtn"); pp.wait_for_timeout(900)
        pp.screenshot(path=str(SHOTS / f"{name}-artwork-lightbox-phone.png"))
        pp.goto(base + "/art-gallery/", wait_until="networkidle", timeout=90000); pp.wait_for_timeout(900)
        pp.screenshot(path=str(SHOTS / f"{name}-works-phone.png"))
        browser.close()
        results[name] = res
        print(f"== {name} done ==")
        print(json.dumps(res, indent=1)[:3000])

(ROOT / "verify-results.json").write_text(json.dumps(results, indent=1))
print("VERIFY COMPLETE")
