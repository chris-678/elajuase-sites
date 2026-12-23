#!/usr/bin/env python3
"""Build structured catalogue data for both stagings from site evidence (2026-12-20 study)."""
import json, pathlib
OUT = pathlib.Path("/home/platform/workspace/proactivity/elajuase-redesign-2026-12-20/full-build/scripts/catalogue-data.json")

ARTIST_STORIES = {
 "John Ogbeta": "Ogbeta builds his figures in mixed media on plywood — jute rope, collage from processed plastic bags and coloured textiles over a hard-edge relief base, resolving into oval faces, elongated noses and heavy eyes. His statement: \u201cI am therefore, I am. Recreation is the essence of my existence.\u201d",
 "Kingsley Obasi": "Obasi's figurative portraiture magnifies the eyes until they become portals to the sitter's inner nature — a distinctive treatment that reworks canonical portraiture, from Dutch Old Masters to fictional and public figures.",
 "Adubi Makinde": "Makinde's semi-abstract figurative paintings register faces and forms of age-long Afrocentric sculpture in contemporary life — his \u201cDance in Paintings\u201d project casts dance as medium, installation and chronicle at once.",
 "Jude Ifesieh": "Catalogued from the gallery's listing for Jude Ifesieh. Title and details were recovered from the work's own file record and are flagged for the artist's confirmation.",
 "Muraina Oyelami": "Oyelami, a first-generation member of the Osogbo Art School, paints Yoruba themes in a modernist language of muted colour and strong line — landscapes and portraits drawn from daily life.",
 "Lemi Ghariokwu": "Ghariokwu — the \u201cKing of Album Covers\u201d and Afrobeat's defining visual artist — turns music, politics and street energy into pop-art portraiture.",
 "Lateef Olajumoke": "Olajumoke is a self-taught artist concerned with using line to create representational art, experimenting with paint, discarded paper egg crate, rope and rubber. The Motivation works explore emotions and reactions in his cosmopolitan environment.",
}
SISTER = "Also listed at sister gallery — ownership to confirm"
DUP_TITLES = {"The Gaze","Hopeful I","Red Eyes II","Focused Youth","The Untapped","The Tamed","Lady","Sister-in-Law","Self Portrait","Untitled I","Untitled II","Adunni in Regal Pose","A Moment with Me","Not Ying Yang","Portrait of a City Girl"}

def W(slug,title,artist,medium="",w="",h="",year="",flags=None,story=None,new_slug=None,viewing=False):
    flags=list(flags or [])
    if title in DUP_TITLES: flags.append(SISTER)
    return {"slug":slug,"title":title,"new_slug":new_slug or slug,"artist":artist,"medium":medium,
            "w":w,"h":h,"year":year,"story":story if story is not None else ARTIST_STORIES[artist],
            "flags":flags,"viewing":viewing}

OG_DIMS_FLAG="Dimensions repeat across the Ogbeta listings (116 × 178 cm series standard) — verify this work's exact size"
common = [
 W("the-gaze","The Gaze","John Ogbeta","Mixed media on plywood",116,178,"2020",[OG_DIMS_FLAG]),
 W("hopeful-i","Hopeful I","John Ogbeta","Mixed media on plywood",116,178,"2021",[OG_DIMS_FLAG,"Year conflict: Elajuase listing says 2021, Strip listing says 2020 — confirm"],new_slug="hopeful-i"),
 W("red-eyes-ii","Red Eyes II","John Ogbeta","Mixed media on plywood",116,178,"2020",[OG_DIMS_FLAG,"Width conflict: Elajuase listing says 117 cm, Strip says 116 cm — confirm"]),
 W("focused-youth","Focused Youth","John Ogbeta","Mixed media on plywood",116,178,"2021",[OG_DIMS_FLAG,"Year conflict: Elajuase listing says 2021, Strip listing says 2020 — confirm"]),
 W("the-untapped","The Untapped","John Ogbeta","Mixed media on plywood",116,178,"2020",[OG_DIMS_FLAG,"Year taken from Strip listing; Elajuase listing gives no year — confirm"]),
 W("the-tamed","The Tamed","John Ogbeta","Mixed media on plywood",116,178,"2020",[OG_DIMS_FLAG,"Year taken from Strip listing; Elajuase listing gives no year — confirm"]),
 W("lady","Lady","Kingsley Obasi","Acrylic on canvas",54,65,"2023",["Dimension unit not stated in listing — recorded as cm, confirm"],viewing=True),
 W("sister-in-law","Sister-in-Law","Kingsley Obasi","Acrylic on canvas",52,55,"2023",["Dimension unit not stated in listing — recorded as cm, confirm"]),
 W("self-portrait","Self Portrait","Kingsley Obasi","Acrylic on canvas",52,55,"2023",["Dimension unit not stated in listing — recorded as cm, confirm"]),
 W("untitled-2","Untitled I","Kingsley Obasi","Acrylic on canvas",52,55,"2023",["Two works were both titled 'Untitled' — numbered I/II for the catalogue, confirm titles","Dimension unit not stated in listing — recorded as cm, confirm"],new_slug="untitled-i"),
 W("untitled","Untitled II","Kingsley Obasi","Acrylic on canvas",52,55,"2023",["Two works were both titled 'Untitled' — numbered I/II for the catalogue, confirm titles","Dimension unit not stated in listing — recorded as cm, confirm"],new_slug="untitled-ii"),
 W("adunni-in-regal-pose","Adunni in Regal Pose","Adubi Makinde","Acrylic on textured canvas",91.4,121.9,"2019",[],viewing=True),
 W("a-moment-with-me","A Moment with Me","Adubi Makinde","Acrylic on textured canvas",106.7,137.2,"2022",[]),
 W("not-ying-yang","Not Ying Yang","Adubi Makinde","Acrylic on textured canvas",91.4,91.4,"2023",[]),
 W("portrait-of-a-city-girl","Portrait of a City Girl","Adubi Makinde","",61.0,81.3,"",["Medium not stated in listing — confirm","Year not stated in listing — confirm","Dimensions listed as '32 × 24' with no unit — recorded as inches (61 × 81.3 cm), confirm"]),
]
elaj = common + [
 W("focus","The Focus","Adubi Makinde","Acrylic on textured canvas",91.4,121.9,"2020",["Title shown as 'Focus' in listing; high-res master is titled 'THE FOCUS' — confirm preferred title","Year conflict: listing says 2021; signature on the painting and master filename say 2020 — recorded as 2020, confirm","Medium conflict: listing says acrylic on textured canvas; master filename says mixed media — confirm"],viewing=True),
]
# Strip uses different slugs for two Ogbeta works
strip_common=[]
for r in common:
    r=dict(r)
    if r["slug"]=="hopeful-i": r["slug"]="red-flowers"; r["new_slug"]="hopeful-i"
    if r["slug"]=="red-eyes-ii": r["slug"]="orange-flowers"; r["new_slug"]="red-eyes-ii"
    strip_common.append(r)
strip = strip_common + [
 W("the-big-bout","The Big Bout","John Ogbeta","Mixed media on plywood",116,178,"2020",[OG_DIMS_FLAG]),
 W("tranquility","Tranquility","John Ogbeta","Mixed media on plywood",116,178,"2020",[OG_DIMS_FLAG]),
 W("art-by-jude-ifesieh","Dialogue","Jude Ifesieh","Acrylic",76.2,152.4,"2019",["Title recovered from file record (Jude-Ifesieh_Dialogue_2019_Acrylic_5ft-by-2.5ft) — confirm","Support (canvas/panel) not stated — confirm","Dimensions 5ft × 2.5ft recorded as height × width — confirm orientation"],new_slug="dialogue",viewing=True),
 W("art-by-jude-ifesieh-2","Melody","Jude Ifesieh","Acrylic on canvas",76.2,91.4,"",["Title recovered from file record (Melody, acrylic on canvas, 2.5ft × 3ft) — confirm","Year not stated — confirm","Dimensions recorded as 2.5ft wide × 3ft tall — confirm orientation"],new_slug="melody"),
 W("art-by-jude-ifesieh-3","What Colour Is Love","Jude Ifesieh","Acrylic",58.4,71.1,"",["Title recovered from file record (What colour is love, 23×28, acrylic) — confirm","Year not stated — confirm","Dimension unit not stated — recorded as inches, confirm"],new_slug="what-colour-is-love"),
 W("art-by-jude-ifesieh-4","Thinker","Jude Ifesieh","Watercolour",38.1,27.9,"",["Title recovered from file record (Thinker.WC.15by11) — confirm","Medium listed as 'WC' — recorded as watercolour, confirm","Year not stated — confirm","Dimension unit not stated — recorded as inches, confirm"],new_slug="thinker"),
 W("art-by-jude-ifesieh-5","Untitled (Jude Ifesieh) I","Jude Ifesieh","","","","",["No title evidence found (file DSCN0500) — numbered placeholder, real title needed","Medium not stated — confirm","Dimensions not stated — confirm","Year not stated — confirm"],new_slug="untitled-jude-ifesieh-i"),
]
muraina_map=[("art-by-muraina-oyelami-2","I"),("art-by-muraina-oyelami-5","II"),("art-by-muraina-oyelami-3","III"),("art-by-muraina-oyelami","IV"),("art-by-muraina-oyelami-4","V")]
for slug,roman in muraina_map:
    strip.append(W(slug,f"Untitled (Muraina Oyelami) {roman}","Muraina Oyelami","","","","",
        ["No title in listing — numbered placeholder (numbered by source file order), real title needed","Medium not stated — confirm (artist is known for oil painting, but this work's medium is unrecorded)","Dimensions not stated — confirm","Year not stated — confirm"],
        new_slug=f"untitled-muraina-oyelami-{roman.lower()}"))
for slug,title in [("fela","Fela"),("brain-drain","Brain Drain"),("rart-race","Rat Race"),("afrolicious-seeds-of-creation","Afrolicious Seeds of Creation")]:
    fl=["Medium not stated in listing — confirm","Dimensions not stated — confirm","Year not stated — confirm"]
    if slug=="rart-race": fl.append("Title corrected from listing typo 'Rart race' (file is rat-race.jpg) — confirm")
    strip.append(W(slug,title,"Lemi Ghariokwu","","","","",fl,new_slug="rat-race" if slug=="rart-race" else slug,viewing=(slug=="fela")))
lateef_map=[("motivation-series","I"),("motivation-series-copy","II"),("motivation-series-copy-copy","III"),("motivation-series-2","IV"),("motivation-series-3","V"),("motivation-series-4","VI")]
for slug,roman in lateef_map:
    strip.append(W(slug,f"Motivation Series {roman}","Lateef Olajumoke","",91.4,91.4,"",
        ["Six works share the title 'Motivation series' — numbered I–VI by source file order, confirm individual titles","Medium not stated per work — confirm (artist's process uses paint, egg crate, rope and rubber)","Year not stated — confirm"],
        new_slug=f"motivation-series-{roman.lower()}",viewing=(roman=="I")))
# viewing picks
for r in elaj:
    if r["slug"] in ("the-gaze","a-moment-with-me","sister-in-law"): r["viewing"]=True
for r in strip:
    if r["title"] in ("The Gaze",): r["viewing"]=True

ARTISTS = {
 "Adubi Makinde": {
   "short":"Semi-abstract figurative painting — red-lidded gazes, gold spirals, and the \u201cDance in Paintings\u201d series.",
   "statement":"My body of work is currently entrenched in identifying African customs' subtle yet effective resistance against the tension and complexities of contemporaneous global cultural diffusion.",
   "facts":["James OlaDapo Makinde, known as Adubi Mydaz; born in Oyo State, Nigeria","Self-taught professional artist; B.A. History & Diplomatic Studies, Olabisi Onabanjo University (2007)","Solo exhibitions: True Colours I & II","Group exhibitions and art fairs including Art Vancouver","Lives and works in Nigeria, painting full-time from a private studio"],
   "bio":"<p>James OlaDapo Makinde — known as Adubi Mydaz — was born in Oyo State and is a self-taught professional artist. He graduated in 2007 from Olabisi Onabanjo University with a bachelor's degree in History and Diplomatic Studies.</p><p>Makinde consistently exhibits work of a broad representational style: expressive, semi-abstract compositions inspired by contemporary life. Examined closely, his pictures symbolise faces and forms of age-long Afrocentric sculpture, re-registering the uniqueness embedded in African originality.</p><p>His \u201cDance in Paintings\u201d series casts the discipline of dance as the work's medium — an art installation and a chronicle of dance in a broader spectrum, proposing an ongoing secret history of modernity. His recent solo exhibitions were <i>True Colours I</i> and <i>II</i>, and he has participated in group exhibitions and art fairs including Art Vancouver. He lives in Nigeria, where he explores his artistic passion in a private studio as a full-time painter.</p>"},
 "John Ogbeta": {
   "short":"Mixed media on plywood with jute rope and textile collage — oval faces, elongated noses, heavy eyes.",
   "statement":"I am therefore, I am. Recreation is the essence of my existence.",
   "facts":["Born 25 September 1971","HND in Fine and Applied Art, Auchi Polytechnic, Nigeria (1998)","Featured in group exhibitions and international shows including the Art Vancouver Art Fair","Works in major collections in West Africa, Europe, Australia and North America","Lives and works in Lagos, Nigeria"],
   "bio":"<p>John Ogbeta (b. 1971) studied Fine and Applied Art at Auchi Polytechnic, Nigeria, graduating with an HND in 1998. He has featured in group exhibitions and international shows such as the Art Vancouver Art Fair, and his works can be found in major collections in West Africa, Europe, Australia and North America. He currently lives and works in Lagos, Nigeria.</p><p>Ogbeta's style is known for its expressive quality and decorative design. His works elevate the formal status of painting by combining jute rope, collages made from processed plastic bags and coloured textiles. The result is the hard-edge relief base that defines carefully woven braids, oval-shaped faces, elongated noses and heavy eyes.</p>"},
 "Kingsley Obasi": {
   "short":"Figurative portraiture with oversized, unforgettable eyes — shown in London, sold at major auction houses.",
   "statement":"",
   "facts":["Born in Abia State, Nigeria, in 1981","Trained at the School of Art and Design, Yaba College of Technology; began as an art teacher in Lagos","Solo show at Signature African Art, London (2019); group exhibition One's Guise (2021)","Solo show at chilliart projects, London (2022)","Works sold at Sotheby's, Christie's, Phillips and Bonhams"],
   "bio":"<p>Kingsley Obasi has gained recognition for his distinctive figurative style. He trained at the School of Art and Design at Yaba College of Technology before commencing a career as an art teacher in Lagos. Now working as an artist full-time, Obasi has garnered significant attention from the international art world: a solo show at Signature African Art, London in 2019, the group exhibition <i>One's Guise</i> in 2021, and a solo show at chilliart projects, London in 2022. His works have succeeded at auction houses including Sotheby's, Christie's, Phillips and Bonhams.</p><p>Depicting fictional, historical and popular figures, Obasi seeks to reveal what lies beneath the veneer of respectability upheld by many individuals in public life. His idiosyncratic approach is characterised by an exaggeration of the subjects' eyes — magnified, these oversized eyes are conceived as portals to the true, inner nature of the individual. He introduces this treatment to canonical portraiture from art history: in <i>Overseer 2</i> (2019) he reimagines Vermeer's <i>Girl with a Pearl Earring</i> (1665), and a 2020 work takes inspiration from Rembrandt's self-portraits, questioning the power dynamics of representation in the canon.</p>"},
 "Jude Ifesieh": {
   "short":"Acrylic and watercolour works catalogued from the gallery's listings — titles recovered from the works' file records.",
   "statement":"",
   "facts":["Represented by Strip of Gaza","Works in acrylic and watercolour, including Dialogue (2019)"],
   "bio":"<p>Jude Ifesieh's works at Strip of Gaza — <i>Dialogue</i>, <i>Melody</i>, <i>What Colour Is Love</i> and <i>Thinker</i> among them — were catalogued from the gallery's listings, with titles recovered from each work's own file record. A full artist statement is being prepared with the artist; the paintings, meanwhile, speak first.</p>"},
 "Muraina Oyelami": {
   "short":"First-generation Osogbo modernist — Yoruba themes in muted colour and strong line; held by the Smithsonian.",
   "statement":"",
   "facts":["First-generation member of the Osogbo Art School; part of the Osogbo Art movement","Drummer and actor with Duro Ladipo's theatre company; taught traditional music and dance at the University of Ife","Birds in the Garden (1971) — Smithsonian National Museum of African Art, Washington, D.C.","Village on the Hillside (1971) — Tyler Collection, University of Tasmania","Works also in the Studio Museum in Harlem, ICA London, Staatliche Kunsthalle Berlin and the National Gallery of Modern Art, Lagos","Shown with Susanne Wenger's collection (2016) and at Art Dubai (2017)"],
   "bio":"<p>As a first-generation member of the Osogbo Art School, Muraina Oyelami is considered part of the Osogbo Art movement. His style is modernist, his oil paintings displaying a direct sense of design and a juxtaposition of subtle muted colours with strong lines. His themes are influenced by Yoruba culture, and the subject matter of his landscapes and portraits is often derived from daily life and individuals.</p><p>Oyelami's early oil paintings involved abstract representations of life in the city, while by the 1980s his work had become more figurative. He was a drummer and actor with the theatre company of Duro Ladipo, taught traditional music and dance at the University of Ile Ife, and trained in the dùndún and bata drums.</p><p>He has participated in dozens of solo and group exhibitions. His 1971 painting <i>Birds in the Garden</i> is in the Smithsonian Institution's National Museum of African Art in Washington, D.C., and <i>Village on the Hillside</i> (1971) is in the Tyler Collection at the University of Tasmania. His works are also held by the National Gallery of Modern Art in Lagos, the Studio Museum in Harlem, the Institute of Contemporary Arts in London and the Staatliche Kunsthalle in Berlin.</p>"},
 "Lemi Ghariokwu": {
   "short":"The \u201cKing of Album Covers\u201d — Afrobeat's defining visual artist, in pop-art portraiture.",
   "statement":"",
   "facts":["Known as the \u201cKing of Album Covers\u201d; Afrobeat visual artist","Presented by Strip of Gaza at FOCUS 11, Art Basel (2011) and Art Vancouver (2016)"],
   "bio":"<p>Lemi Ghariokwu is the \u201cKing of Album Covers\u201d — the visual artist whose sleeves gave Afrobeat its face. At Strip of Gaza his pop-art portraits, including <i>Fela</i>, <i>Brain Drain</i>, <i>Rat Race</i> and <i>Afrolicious Seeds of Creation</i>, carry the same charge: music, politics and street energy rendered in saturated colour. The gallery presented his work at FOCUS 11 during Art Basel in 2011 and at Art Vancouver in 2016.</p>"},
 "Lateef Olajumoke": {
   "short":"Self-taught line artist working in paint, discarded egg crate, rope and rubber — the Motivation series.",
   "statement":"",
   "facts":["Self-taught artist","Two solo exhibitions; several group exhibitions within and outside Nigeria","Featured in art auctions and art fairs, including Art Vancouver 2017 with Strip of Gaza"],
   "bio":"<p>Lateef Olajumoke is a self-taught artist concerned with using lines to create representational art. His primary interest is exploring investigated or self-experienced emotions and reactions of people in his immediate cosmopolitan environment, suggesting solutions through visual rendering.</p><p>His process is experimental, exploring media such as paint, discarded paper egg crate, rope and rubber. He has participated in several group exhibitions within and outside the country, holds two solo exhibitions to his credit, has featured in many art auctions and participated in a couple of art fairs. His aspiration is to expand his artistic horizon through openness to new possibilities and material exploration, evoking social dialogue with global and contemporary issues.</p>"},
}
data={"elajuase":elaj,"strip":strip,"artists":ARTISTS}
OUT.write_text(json.dumps(data,indent=1,ensure_ascii=False))
print("elaj",len(elaj),"strip",len(strip))
for site in ("elajuase","strip"):
    rows=data[site]
    for f in ("medium","year","story"):
        print(site,f,sum(1 for r in rows if r[f]),"/",len(rows))
    print(site,"dims",sum(1 for r in rows if r["w"] and r["h"]),"/",len(rows))
    print(site,"flagged",sum(1 for r in rows if r["flags"]))
