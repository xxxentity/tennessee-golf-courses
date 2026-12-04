# Course Page Standardization Progress

## RESUME HERE (updated 2026-12-04, end of day)

**Before anything: `git pull`.** The owner works from this PC and the home PC. The home PC needs the git-ignored
`.env` (CPANEL_* lines) to deploy; copy it by hand if it's missing. `.claude/settings.json` (in git) lets Claude run
`python3 deploy.py` without the auto-mode block.

**Status:** step 5 DONE (all 104 course pages on the shared layout, 2026-12-03). 2026-12-04 finished:
- Owner TODO walk-through: WindRiver (par 73, six tees), Windyke East/West tees, Two Rivers + Harpeth Hills 2025
  Metro fees, Windyke photo 19 (converted to .webp and uploaded via cPanel Fileman API, all 25 shown),
  Nashville G&AC photos checked (no Belle Meade photos).
- Root cleanup: 54 unused scripts/data/notes moved to `tools/old/` (blocked from the web), commit 502c335.
- SEO: plain, true titles/descriptions on the 8 main pages (`includes/seo.php`), course titles "<name> - <town>, TN",
  descriptions cut at a whole word, all keyword tags removed, logo share image `images/tennessee-golf-og.jpg`.
  Course count in titles is computed (`SEO::courseCount()`, open courses only, 102 now).
- About page rewritten: "we"/TGC LLC voice, facts only. Removed invented stats (reviews/golfers were computed by
  formula) and review/community claims.
- Leftovers: cookie banner plain (no emoji), review descriptions list their actual picks (no "Discover").

**Owner rules learned 2026-12-04:** never mention money, ads or affiliate links in site copy (no AdSense approval
yet, no income). Facts only, no made-up stats. If an item needs nothing from the owner, just do it, don't ask.

**Still open (owner must supply, no rush):** Timber Truss photos; rating/slope disputes for Stones River, Five Oaks,
Morristown, Legacy, Whittle Springs (see TODO lines under "Problems found while converting"). Admin password change
(owner, don't touch admin).

**NEXT: news catch-up.** Last article 2026-06-29, so July to December 2026 is missing. Start with QUESTIONS, no
writing yet: which stories (Tennessee events, Vols, PGA/LIV recaps, state amateurs), how many, voice (DESIGN.md
section 5 still blank). News article titles/descriptions are AI-ish too ("Ultimate", "Hidden Gems" in review
titles; long news descriptions); fold that in. Later: About-style plain rewrite of other old pages if the owner wants.

Owner said: when a fact isn't published, put a dash ("–") as a string in the tee's
rating/slope so the table shows a dash, and keep the TODO line open.

**To fix one course's facts later:** edit `data/courses/<slug>.json`, run `python3 tools/check_course_data.py <slug>`,
`python3 tools/build_courses_data.py`, commit, push, `python3 deploy.py`. Adding a NEW course: copy a similar
JSON + the 3-line stub in `courses/`, add the town to TOWN_DIVISION if new, and the address/lat/lng to
`tools/course-locations.json`.

**Per page:** `python3 tools/extract_old_page.py SLUG` (old page text + live photo count), plus
`grep -A2 '"SLUG"' tools/course-locations.json` (map list). Then do steps 1-6 below. To find what's left:
any `courses/*.php` without a `data/courses/<slug>.json`.

**Owner's rules for this job (all confirmed by the owner):**
- Page by page, by hand. No bulk-edit scripts.
- The old facts came from an early AI and are often wrong. Look facts up and fix them without asking:
  club's own site first, then agreeing scorecard sites (GolfPass/GolfNow/GolfLink/18Birdies), then directories.
  Drop claims that can't be confirmed (rankings, awards, "#1 in Tennessee", invented hole descriptions).
- If a fact can't be found or sources disagree, **leave it blank** and add a TODO line under
  "Problems found while converting" below. Owner fills those in later.
- Leave out staff names (they change). Keep the Share button. Check that pages work on phones.
- Renamed courses get a "now X" notice page that links to the new name (see eagles-landing, springhouse).
  Closed and out-of-state border courses stay on the site on purpose.
- Report each batch to the owner as a short table (page, what was found or changed) plus source links.

**Safety rules:** don't touch anything admin on the live site; never load URLs that run scripts
(admin, setup, migrate, delete); don't test the newsletter signup; never print the cPanel token from `.env`.
News images are AI/basic on purpose (legal), leave them.

**Commits:** one page per commit, then push, then `python3 deploy.py` (needs the git-ignored `.env` with the
`CPANEL_*` lines; it is not in git, so copy it to the home PC by hand if it isn't there).
Author: `git -c user.name=xxxentity -c user.email=xxxentity@users.noreply.github.com commit ...`
Bump only the "### Converted to the shared layout (N / 104)" counter below; the old "Completed (44)" and
"Remaining (61)" lists further down are legacy, leave them alone.

**After course pages are done:** catch up on news (last article 2026-06-29), fix SEO meta text, owner to
change the admin password (don't touch admin yourself), clean up root junk files, replace the wrong
signal-mountain photo 1, go through the owner TODO list below.

## 2026-12 redesign: shared layout (do this for every page)

Each course page is now 3 lines that load `includes/course-page.php`. The course's facts live in
`data/courses/<slug>.json`. One page at a time, by hand, never a bulk script:

1. Read the old page (copy it to the scratchpad first). Move its facts into `data/courses/<slug>.json`.
   Keep facts as they are; don't invent missing numbers; drop sales talk ("premier", "world-class").
   Rating/slope that only appear in the about text go in the tees table.
   If the page and the map list disagree (address, phone), check the club's own website first: it beats
   directory sites (GolfNow, Superpages...), which are often outdated. Fix both files to match.
2. Replace `courses/<slug>.php` with the 3-line stub (see bear-trace-at-tims-ford.php).
3. `python3 tools/check_course_data.py <slug>` (checks keys, numbers, and that each photo is on the site).
4. `python3 tools/build_courses_data.py`, then `git diff includes/courses-data.php`: changes must be explained.
5. Commit (one page per commit), push, `python3 deploy.py`, curl the page for PHP errors, screenshot desktop + phone (500px).
6. Add the page to the list below, with anything odd found.

Data keys: name, town, summary, description, type, closed, notice, designer, opened, courses[] (name, holes, par,
yards, yards_tee, rating, slope, designer, opened, tees[]), key_price, fees (title, tables[label, columns, rows], note),
membership (title, text[], items[]) for private clubs, address, phone, phone_label, contact_title, website{url,label},
about[], amenities[], amenities_title, photos{count, ext, alts}. Leave a key out when there's no data; its section hides.

### Converted to the shared layout (104 / 104)

- ✅ bear-trace-at-tims-ford — full info, two fee seasons
- ✅ hermitage-golf-course — 2 courses (switch buttons); no tee/rating data on the old page; fees are ranges
- ✅ lake-tansi-golf-course — six tees moved from about text into the tee table
- ✅ avalon-golf-country-club — old star/review leftovers removed
- ✅ bear-trace-cumberland-mountain — $course_data pointed to .webp; server has .jpeg
- ✅ bear-trace-harrison-bay — all 103 server photos now viewable (old page: "100+")
- ✅ belle-acres-golf-course — slope only (no rating) on old page
- ✅ belle-meade-country-club — private: Membership box; split men's/women's tee ratings kept
- ✅ blackthorn-club — designer was "N/A" in hidden data, Arthur Hills on page
- ✅ bluegrass-yacht-country-club — only Black tee has a yardage on the old page
- ✅ brainerd-golf-course
- ✅ brown-acres-golf-course
- ✅ cedar-crest-golf-club
- ✅ chattanooga-golf-country-club — old page pointed to .jpeg; server has .webp
- ✅ cheekwood-golf-club
- ✅ cherokee-country-club
- ✅ chickasaw-country-club — 14 photos (old page claimed 25); dropped rating range 67.5–73.2 that conflicted with 72.3
- ✅ chickasaw-golf-course — dropped "one hour east of Memphis" (it's about 85 miles)
- ✅ clarksville-country-club — old page pointed to .jpeg; server has .webp
- ✅ colonial-country-club — club + golf shop phones; .webp photos (old page said .jpeg)
- ✅ council-fire-golf-club — .webp photos (old page said .jpeg); dropped "114 acres" (too small for 7,186 yds, unverified)
- ✅ cumberland-cove-golf-course — yardage 6,675 (Blue) added from GolfPass/GolfAdvisor (matches page's 71.7/126); no designer known; fees = call only; .webp photos
- ✅ dead-horse-lake-golf-course — tee chart from 18Birdies + Golfify (agree; Blue 6,303 vs old page 6,297). Other sites differ (GolfPass 6,116); confirm with course scorecard
- ✅ dorchester-golf-club — designer Bobby Greenwood added (several sources); opened year left blank (sources say 1979, 1980, 1981); website fairfieldglade.com
- ✅ druid-hills-golf-club — guest and member rate tables
- ✅ eagles-landing-golf-club — renamed (now sevierville-golf-club): history page with notice; old rates dropped; 1 photo; dropped unverified "Golf Advisor Top 50 US"
- ✅ egwani-farms-golf-course — town Rockford (was Knoxville); designer D.J. DeVictor and Gold 72.3/128 + tee ratings from GolfPass/Golf Digest/Golfify/GolfNow
- ✅ fall-creek-falls-state-park-golf-course
- ✅ forrest-crossing-golf-course — now Franklin Bridge (URL kept); opened year left blank: old page said 1970, sources say 1986/1987/1988
- ✅ fox-den-country-club — map list had wrong address/phone (6000 Fox Den Dr 37918, 922-3035); fixed to 12284 N Fox Den Dr 37934, 966-9771 (most listings + OSM). Golf shop line from TGA
- ✅ gaylord-springs-golf-links — all 26 photos
- ✅ glen-eagle-golf-course — old page mixed tees (6,895 with 71.5/139); now GolfPass+GolfNow tee chart (Black 6,895, 73.4/133)
- ✅ greystone-golf-course — name Greystone Golf Club; map list phone fixed to 446-0044 (was 441-8888)
- ✅ harpeth-hills-golf-course — rating/slope 73.5/132 (Greenfee Tracker, USGA-sourced; 18Birdies agrees). GolfPass/GolfNow show older 73.3/126
- ✅ heatherhurst-brae-golf-course — town Fairfield Glade (like the other Glade courses); designer Gary Roger Baird added; opened left blank (1986/1988/1989 in sources)
- ✅ heatherhurst-crag-golf-course — street address from map list (page only said "Fairfield Glade Resort"); front nine 1989, back nine 2000
- ✅ henry-horton-state-park-golf-course — designer Charles Graves (Golf Tennessee); old "Bob Cupp redesign" not supported by any source
- ✅ hillwood-country-club
- ✅ holston-hills-country-club — rating 73.4 (GolfLink, matches page's 6,932/134); added Korn Ferry Tour Visit Knoxville Open (pgatour.com) and Tom Doak 1997 bunker work
- ✅ honky-tonk-national-golf-course — was RiverWatch GC; now listed Public (most sources, Chronogolf booking), not Private; "opened 2023" was the rename, year left blank; rating 73.1/130
- ✅ island-pointe-golf-club
- ✅ jackson-country-club — .webp photos (old page said .jpeg); golf shop line
- ✅ lambert-acres-golf-club — 27 holes (three nines); par/yards shown for an 18-hole round
- ✅ laurel-valley-country-club — shown under its current name Wild Laurel Golf Course (old page already said so); 1994 year dropped (only in old list, no source)
- ✅ lookout-mountain-club — old slope 136 dropped (sources give 128 or 126, all before the 2023 restoration; rating left blank); added Banks/Silva/Franz restoration history; pro shop line
- ✅ mccabe-golf-course — 27 holes; par/yards vary by pair of nines (70-71, ~6,000-6,100) so list values left blank
- ✅ memphis-country-club — 21 photos on server (old page said 25); opened = 1915 Ross course (club founded 1905)
- ✅ mirimichi-golf-course — back tee 7,479 at 77.0/147 (GolfPass, Fairway Finder); opened 2009 (Bergin rebuild), not 1995; made-up fee ranges removed; kept Public (GolfNow tee times, GreenFeeTracker May 2026) though Golfshake/1Golf say private. Big Creek's original designer is uncertain: B.G. vs Bob vs William F. Mitchell
- ✅ moccasin-bend-golf-course — back-tee 70.4/118 from old page's range; staff name and odd gmail address left off
- ✅ montgomery-bell-state-park-golf-course — old 6,614 / 72.9 / 144 matched no source; now GolfPass tee chart (Blue 6,311, 69.3/121, GolfLink+1Golf agree); unverified "Golf Digest Top 100" dropped; pro shop line
- ✅ nashville-golf-athletic-club — OLD PAGE DESCRIBED BELLE MEADE CC (Ross, 1901, 1955 Senior Am). Real club: ex-Crockett Springs National, Devlin/von Hagge, 1972, Brentwood (GolfLink, GolfAdvisor, Tennessean). Tees from GolfPass (sources vary a lot). Photos not checked for which club they show
- ✅ nashville-national-golf-links — par 71 not 72 (GolfAdvisor, GolfLink); 70.2/123; designers Kirkley Sr. & Mary Mills, 1998; Public; map address town Joelton
- ✅ old-fort-golf-course — name Old Fort Golf Club (own website); vague fee ranges replaced with booking-site prices (Chronogolf ~$40/$44); Griffiths renovation
- ✅ old-hickory-country-club — tee chart from GolfPass (GolfNow agrees): Blue 6,617, 71.7/128. Course of the month (Dec) text checked, matches
- ✅ overton-park-9
- ✅ paris-landing-state-park-golf-course — opened 1971 (Wikipedia, GolfPass; list said 1964); old 130-room inn razed 2019, new 91-room lodge 2022 (TDEC); unverified Golf Digest 4-star claim dropped
- ✅ percy-warner-golf-course — Hepner renovation, reopened 2024-06-29 (Metro Parks, WSMV, GCA); old par 34/35 + 2,600 yds + fees predate it, left blank — fill in from course scorecard later
- ✅ pickwick-landing-state-park — opened May 1973 (page) not 1976 (list); unverified Golf Digest 3-star claim dropped
- ✅ pine-oaks-golf-course — par 71 (list said 72); tee chart GolfPass+GolfNow (Gold 6,561, 71.3/125)
- ✅ richland-country-club — Nelson won 1944 (not 1945), Hogan 1945 (not 1956), both on the OLD course; current Nicklaus course opened 1988 (shown as opened); unverified 'Bill Bergin 2021 renovation' dropped (sources say Jacobson)
- ✅ ross-creek-landing-golf-course
- ✅ sevierville-golf-club — 2 courses: River 7,120 74.5/136 (GolfLink; GolfPass River listing copies Highlands numbers), Highlands 6,200 70.4/128 (GolfPass tees); unverified Golf Advisor/Golf Digest awards dropped; '9-hole course' not confirmed (just a 9-hole rate)
- ✅ signal-mountain-golf-country-club — photo 1 still the wrong (seaside) course, shows as main photo until replaced on server
- ✅ southern-hills-golf-country-club — full tee chart from old page; staff name left off
- ✅ sparta-country-club — real name Sparta Golf & Country Club, Semi-Private (GolfLink, GolfN); map list address fixed to 129 Lester Flatt Rd and pin moved to the OSM golf course; slope 112 (GolfLink) not 117
- ✅ springhouse-golf-club — rename page pointing to Gaylord Springs (like eagles-landing); old disconnected 452-1730 number replaced with Gaylord's
- ✅ stonehenge-golf-club — unverified '#1 resort course in TN' and 'Golfweek #2' softened to 'Golfweek best you can play'; links to the other Glade courses
- ✅ stones-river-country-club — designer Bob Renault (GolfN, others) not 'Classic Design'; website fixed (old .com dead → stonesrivercountryclub.com); par/rating blank, see TODO
- ✅ sweetens-cove-golf-club — old fees ($110/$135 all day, '$15 9-hole') outdated/misread; now GreenFeeTracker Apr 2026: all-day cart Thu-Sun $190 peak / $135 off + $15 booking fee. Mon-Wed rates not found
- ✅ tanasi-golf-course — list said Private; now Semi-Private (publishes daily-fee and non-member rates); staff names and 'Congressional/Sawgrass' puffery dropped; clubhouse phone line
- ✅ ted-rhodes-golf-course — back-tee 72.2/126 from old page's range
- ✅ temple-hills-country-club — three nines named (Deercrest, Quail Run, Dogwood; club site on invitedclubs.com); list par was 27 (bug), now blank; nine pars unknown
- ✅ tennessee-grasslands-fairvue — opened 2004 (club site, PR); was Club at Fairvue Plantation; links to Foxland
- ✅ tennessee-grasslands-foxland — opened 2007; was Foxland Harbor G&CC; merged into Grasslands (NBJ 2025 calls it 'Grasslands Club', name kept as-is); links to Fairvue
- ✅ tennessee-national-golf-club — opened 2006 (GolfNow, GolfLink; page said 2007, list 2000); Semi-Private (public daily fee + memberships; old page also said 'private members only'); Black 75.8/135 (GolfNow) replaces unsourced slope 139; staff names dropped
- ✅ the-club-at-five-oaks — Private (GolfLink, 1Golf; list said Semi-Private); opened 2001; rating blank (TODO)
- ✅ the-club-at-gettysvue — opened 1995 (GolfLink, GolfN; list said 1992); Heritage Golf Group bought it Nov 2024; tee chart from old page
- ✅ the-country-club — old 6,921 / 73.9 / 147 matched nothing; now Gold 7,056, slope 133 (GolfLink+GolfPass agree), rating TODO; Langford 1955 confirmed
- ✅ the-golf-club-of-tennessee — par 71 (page, Wikipedia; list said 72); dated Golf Digest '#199' number dropped
- ✅ the-governors-club — opened 1999 (GolfLink, ForeTee, 1Golf; page said 1993, list 1991); Palmer tees 73.8/139 (GolfPass+GolfNow) replaces 73.4/129
- ✅ the-grove — opened 2012 (Golf Digest, GolfN, GolfLink; page 2013); LIV Nashville 2024 + 3x Korn Ferry confirmed (club brochure, livgolf.com); invented-looking signature holes and unverified '2022 Tournament of the Year' dropped; yardage 7,438 kept (privateIQ says 7,368)
- ✅ the-honors-course — added 2011 Sr Women's Am, 2026 US Women's Am (held), 2031 US Am (USGA); '2024 will host' now past tense
- ✅ the-legacy-golf-course — opened 1996 (GolfLink; list said 1998); unverified '#2 public in TN' replaced by Golf Advisor top-15 since 2016; rating TODO
- ✅ the-links-at-audubon — reopened 2024-08-01 after Bergin rebuild (Daily Memphian; Golf Digest's 2023 wrong); opened 1952 (GolfLink); post-rebuild par 71 / 6,985 / 73.4 / 125 from old page only (no official scorecard found)
- ✅ the-links-at-fox-meadows — .webp photos (old page .jpeg); false 'longest in Memphis Public Links' dropped (Audubon is longer); manager name left off
- ✅ the-links-at-galloway — opened 1926 (directories; list said 1925), Tucker redesign 2002; .webp photos (old page .jpeg); vague $18-35 junior/senior ranges dropped; GM name left off
- ✅ the-links-at-kahite — Semi-Private (daily fees, was 'Resort/Private'); town Tellico Village like Tanasi; Blue tee 72.6/135 added (GolfPass); unverified turfgrass award, Nationwide qualifiers, par-6 hole dropped; phone TODO; staff names dropped
- ✅ the-links-at-whitehaven — 3,271 yds black (GolfPass; old 2,460 was the red tees); opened 1973, city reopened 2006; .webp photos; vague senior $7-10 range dropped; manager name left off
- ✅ three-ridges-golf-course — opened 1991 (several sources; page 1993, list 1994); 73.2/128 + 4-tee chart (GolfPass+GolfLink) replaces 73.3/140; website knoxcounty.org (was knoxvilletn.gov)
- ✅ timber-truss-golf-course — designer William Leather, opened 1990 (GolfN, GolfLink; page said N/A); 72.6/125 (GolfPass+18Birdies); no photos on server (TODO)
- ✅ toqua-golf-course — Semi-Private (was Resort); 74.5/137 confirmed (FairwayFinder, TeeOff); 2008 rework by Tom Clark (GolfLink); unconfirmed 2019 clubhouse and Nationwide qualifiers dropped; links to Tanasi + Kahite
- ✅ tpc-southwind — Private (list said Semi-Private); 2026 FedEx St. Jude held there (PGA Tour); 2004 + 2024-25 renovations added; Green/Zoeller consultants; rating TODO; 45 photos
- ✅ troubadour-golf-field-club — par 71, 74.4/135 (GolfPass); formerly Hideaway at Arrington; opened year TODO (list had 2007)
- ✅ two-rivers-golf-course — 71.4/124 (Stymie, GolfN, 18Birdies; GolfPass 71.5/120) + tee yardages; fees left out (Metro raised fees 2025, TODO); unconfirmed 2016 Ultradwarf greens + 'most photographed hole' dropped
- ✅ vanderbilt-legends-club — 2 courses (North 7,190 par 72, rating TODO; South 7,100 par 71 74.4/132 GolfPass+GolfLink); Simmons Bank Open there since 2024 (PGA Tour; old page implied longer); unconfirmed LPGA, NCAA, 2024 Golf House, 19-acre claims dropped
- ✅ warriors-path-state-park-golf-course — opened 1972 (Wikipedia; list said 1976); 71.5/123 + White 69.1/118 (GolfNow+GolfPass); name spelled Warriors' Path (official); Audubon 2010 added; unverified signature-hole details dropped
- ✅ white-plains-golf-course — 70.4/124 + tee ratings (GolfAdvisor); opened year TODO (1988/1989, not 1998/2004)
- ✅ whittle-springs-golf-course — 1932 + resort land bought ~1930 (city, Billy Casper release); 2006 reopening, 2014 greens, 2015 paths (city news); bunker-free and Hogan/Nelson claims dropped (TODO); rating TODO
- ✅ williams-creek-golf-course — opened 2003 (GolfLink etc; page 2007); designer TODO (Fazio vs Oliphant); impossible 70.0/110 par-3 rating dropped; Wee Course 2012 + First Tee (city news)
- ✅ willow-creek-golf-club — opened 1988 (GolfLink; list said 2003); website found: willowcreekgolf.net (same address/phone); 'best public course in Knoxville' dropped; rating/fees TODO
- ✅ windriver-golf-club — OPEN (club site 2026; MapQuest/GolfLink 'closed' is stale); Semi-Private: public $150 green fee Tue-Sun (club site), was Private; formerly Rarity Pointe; club office phone + address 350 Lighthouse Pointe Dr kept as extra phone only; rating TODO; director name left off
- ✅ windtree-golf-course — closed 2017 (GolfAdvisor, GolfPass, Golf Digest); unconfirmed 'Windtree Pines 351 homes voted down' story and dead phone dropped; what the land is now: unknown
- ✅ windyke-country-club — 3 courses (East, West, Par-3 1,983 yds par 54 GolfPass); 54 holes (list said 36); yardage/ratings TODO (sources disagree); 18 of 25 photos shown (19 is .jpeg); unconfirmed '1,000 families' and founder name dropped
- ✅ big-creek-golf-club — closed; only 1 photo exists on the server (old page linked 25); par blank (old 72 was an unshown default)

### Problems found while converting (for the owner)
- **DONE (2026-12-04): checked nashville-golf-athletic-club photos.** Compared all 25 with Belle Meade's 25 (image fingerprints + contact sheets): no copies, and none show Belle Meade's columned clubhouse. The set is one club throughout (same green-roof clubhouse in 2 and 13, same plaid-carpet rooms in 7 and 14, hilly Brentwood views). Not compared with the club's own website photos.
- DONE 2026-12-03 (owner supplied): Percy Warner par 33, 2,234 yds (Black 62/101, White 60.4/98, Green 59/97), fees $17 weekday / $22 weekend / $12 senior 60+ Mon-Thu, walking only, pull cart $2.50.
- **TODO (owner, 2026-12-02): Stones River rating/slope.** Par 71 and tee yardages (Black 7,004 to Blue 4,417) filled from the club scorecard the owner supplied 2026-12-03. Rating and slope are not on the card; still blank (sources gave 69.3/120, 70.5/118, 72.9/131, 73.5/138).
- **TODO (owner, 2026-12-02): Five Oaks rating/slope.** Tees filled 2026-12-03 from the club site (Blue 6,954, White 6,421, Yellow 5,871, Red 5,016; old page said 4,936 forward). Rating/slope shown as dashes: GolfLink 73.8/131, GolfN 73.4/129, club does not publish.
- **TODO (owner, 2026-12-02): The Country Club (Morristown) rating.** Owner confirmed par 72, 7,056 yds (Gold), slope 133 on 2026-12-03. Rating still unknown (75.1 GolfLink vs 74.5 GolfPass); page shows "– / 133".
- **TODO (owner, 2026-12-02): The Legacy (Springfield) rating/slope.** Owner confirmed par 72, 6,755 yds 2026-12-03. Rating/slope shown as dashes (sources 72.5/137, 73.0/134, 73.3/131).
- DONE 2026-12-03 (owner supplied club scorecard): Kahite phone (423) 884-6108; par 72 with an 808-yd par-6 9th confirmed; six tees with ratings (Black 74.4/131, Blue 71.6/125 replace old 74.9/139 and 72.6/135; Blue is 6,548 not 6,682).
- **TODO (owner, 2026-12-03): Timber Truss photos.** No images/courses/timber-truss-golf-course/ folder on the server, so the page has no gallery and the Courses list no picture. Upload photos, then add "photos" to its JSON.
- DONE 2026-12-03 (owner supplied club scorecard dated 06/22): TPC Southwind PGA Tour tees 7,230, par 70, 75.6/149, plus six more tees (par 71; Forward par 72). Old page 7,244 "Tournament" was wrong (Tournament tee is 6,748). Card predates the 2024-25 green rebuild; update if a newer card appears.
- DONE 2026-12-03 (owner supplied): Troubadour opened 2018.
- **DONE (owner supplied, 2026-12-04): Two Rivers green fees.** From the Metro Two Rivers page (fees effective 2025-04-01): weekday 9/18 $17/$34, weekend $22/$44, senior $12/$24, riding $25/$50/$30/$60/$20/$40; private cart fee $10, pull cart $2.50. Harpeth Hills updated the same day from its Metro page (same rates, plus rental clubs $24); old $29-$34 / $34-$39 was pre-2025. Percy Warner not rechecked.
- DONE 2026-12-03 (owner supplied tee summary): Legends North Gold 7,190 par 72 74.9/140, plus Black/Blue/White tees.
- DONE 2026-12-03 (owner supplied): White Plains opened 1988.
- **TODO (owner, 2026-12-03): Whittle Springs middle/forward ratings, bunkers, Hogan/Nelson.** Club scorecard (owner screenshot) confirmed par 70, back 5,729 at 67.5/112, middle 5,391 slope 109, forward 4,781 par 71 slope 109; the first digits of the middle and forward ratings were cut off in the image (look like 65.8 and 67.9), shown as dashes. Bunkers and Hogan/Nelson/Finsterwald exhibitions still unconfirmed; left out.
- DONE 2026-12-03 (owner supplied): Williams Creek designed by Tom Fazio with co-designer Bill Oliphant.
- DONE 2026-12-03 (owner screenshots of club site): Willow Creek five tees with ratings (Black 7,211 74.7/128 ... Red 5,426 par 73 72.8/128) and 2026 rates ($74 weekday, $82 weekend, $68 twilight, $64 senior, $44 nine; cart and tax included).
- **DONE (owner supplied, 2026-12-04): WindRiver rating/slope.** Club scorecard (clubwindriver.com): six tees, par 73 (old page said 72), Green tee 4,448 (old text said 4,146). Club lists Black 72.2/132, a typo (lower than Orange 74.2 at 7,010); used 76.2/132 from GolfPass, slope matches (owner OK'd 76.2).
- **DONE (owner supplied, 2026-12-04): Windyke yardage/ratings.** Club scorecard: East five tees, Black 7,209 75.0/134; West four tees, Blue 6,813 72.7/128; split M/W ratings on White and Red.
- **DONE (2026-12-04): Windyke photo 19.** Converted the server's 19.jpeg (680x453, smaller than the rest) to 19.webp and uploaded it next to the original via cPanel; page shows all 25.

- avalon: sources disagree on the address. Owner confirmed 700 Turnberry Cir (2026-12-02); map list updated.
- bluegrass-yacht: club's own site (invitedclubs.com directions page) gives 550 Johnny Cash Blvd, (615) 824-6528. Map list corrected from Parkway / 824-6566.
- chattanooga-golf-country-club: old 75.4/132 (6,702 yds) only matched GolfLink. Now uses GolfPass scorecard (Black 6,694, 72.8/130; OpenGolfAPI agrees on 72.8/130). USGA NCRDB blocks automated lookups and the club site has no scorecard; confirm from the club scorecard if possible.
- springhouse-golf-club (marked closed) has the same address as Gaylord Springs (18 Springhouse Ln): it's Gaylord Springs' earlier name (Springhouse Links). Owner confirmed (2026-12-02): bought and turned into Gaylord Springs. Convert as a renamed page pointing to gaylord-springs-golf-links ("used to be Springhouse"), like eagles-landing.
- signal-mountain-golf-country-club photo 1 is a seaside links course, not Signal Mountain.
- Server photo check (2026-12-02, cPanel file list; photos live on the server only, not in git). Most folders have 25.
  Different: big-creek 1, eagles-landing 1, springhouse 1, chickasaw 14, memphis-country-club 21,
  gaylord-springs 26, hermitage 28 (now shows all 28), tpc-southwind 45, bear-trace-harrison-bay 103,
  windyke 24 webp + 1 jpeg (mixed), timber-truss NO photo folder at all.
  Use the real count in each data file's photos.count; the checker confirms every photo loads.

---

## Earlier standardization (before the shared layout)

Three-box standard: Course Information | Green Fees | Location & Contact
Also: About paragraphs rewritten with verified facts | Amenities updated

Legend: ✅ Done | 🔄 In Progress | ⬜ Not Started

---

## Completed (44 / 104)

- ✅ avalon-golf-country-club.php
- ✅ bear-trace-at-tims-ford.php
- ✅ bear-trace-cumberland-mountain.php
- ✅ bear-trace-harrison-bay.php
- ✅ belle-acres-golf-course.php
- ✅ belle-meade-country-club.php
- ✅ big-creek-golf-club.php — permanently closed, historical page only
- ✅ blackthorn-club.php
- ✅ bluegrass-yacht-country-club.php — private, tee box table added, rating/slope verified
- ✅ brainerd-golf-course.php — corrected rating/slope, fixed fees, inline styles
- ✅ brown-acres-golf-course.php — corrected rating/year, fixed fees, inline styles
- ✅ cedar-crest-golf-club.php — fixed designer, removed fabricated signature holes, inline styles
- ✅ chattanooga-golf-country-club.php — corrected rating/slope, fixed par, standardized
- ✅ cheekwood-golf-club.php — fixed designer/year/rating, standardized
- ✅ cherokee-country-club.php — fixed par/yardage/rating/slope, added address/phone, replaced non-standard layout
- ✅ chickasaw-country-club.php — fixed rating/slope, renamed Membership→Green Fees, fixed location text, amenity widths
- ✅ southern-hills-golf-country-club.php — real green fees from screenshot, removed false Perry Maxwell credit, removed dead review system
- ✅ chickasaw-golf-course.php — year_built 1995→2000, green fees table, removed dead review/star CSS and JS, footer include
- ✅ clarksville-country-club.php — designer N/A→George Cobb, added rating 73.4/slope 128, merged amenities into About, removed dead star-rating block and JS
- ✅ colonial-country-club.php — designer N/A→Joe Finger, added rating 75.3/slope 138, fixed gallery JS in head (was breaking on load), merged amenities, favicon include
- ✅ council-fire-golf-club.php — year_built 1990→1992, added rating 74.7/slope 142, fixed gallery JS in head, merged amenities, favicon include
- ✅ cumberland-cove-golf-course.php — location Crossville→Monterey, year_built 1985→1967 (formerly Mountain Ridge GC), added rating 71.7/slope 126, three-box standard, removed dead star block
- ✅ dead-horse-lake-golf-course.php — year_built 1992→1972, preserved real green fees (season/off-season/junior), removed dead star block, standardized three-box inline layout, favicon include
- ✅ dorchester-golf-club.php — replaced hard-coded inline footer with footer include, removed booking section, standardized three-box inline layout, amenity width:100%, improved about text
- ✅ druid-hills-golf-club.php — designer N/A→Leon Howard, year_built 1975→1970, removed dead star block, inline hero, favicon include, amenity width:100%, standard 2fr/1fr about grid
- ✅ eagles-landing-golf-club.php — rebranded course (→Sevierville Golf Club); designer N/A→D.J. DeVictor, year 1992→1994, replaced broken closure modal with inline notice banner, removed dead star block, standardized layout
- ✅ egwani-farms-golf-course.php — removed dead star block, inline hero, favicon include, amenity width:100%, 2fr/1fr about grid, expanded about paragraphs with farm history and 2016 renovation details
- ✅ fall-creek-falls-state-park-golf-course.php — Joe Lee 1972 design, 3x Golf Digest Top 100, real green fees (in/off season), removed booking section, favicon include, amenity width:100%, 2fr/1fr about grid
- ✅ forrest-crossing-golf-course.php — rebranded Franklin Bridge Golf Club; opened 1970 as Forrest Crossing, renamed The Crossing 2022 then Franklin Bridge; Gary Roger Baird design; Harpeth River on 9 holes; island green #9; standard layout, footer include, favicon include
- ✅ fox-den-country-club.php — fixed address (6000→12284 N Fox Den Dr), phone (wrong→965-9771), year (1987→1969), designer (N/A→Willard Byrd); 2004 Bergin redesign noted; hosted Nike Tour 1990–1999; private membership box, favicon include
- ✅ gaylord-springs-golf-links.php — corrected yardage (7069→6981), added rating 73.1/slope 133, fixed green fees ($85-145 range→~$179 dynamic w/ cart), springhouse history, favicon include, 2fr/1fr about grid
- ✅ glen-eagle-golf-course.php — inline CSS three-box, replaced hard-coded footer with include, removed booking section and weather JS, 2fr/1fr about grid, preserved real fees ($29/$45) and tee data
- ✅ greystone-golf-course.php — fixed year (1992→1998), phone (441-8888→446-0044), yardage (7046→6858), added rating 73.1/slope 132, corrected green fees (~$40-75), favicon include, dead star block removed, 2fr/1fr about grid
- ✅ harpeth-hills-golf-course.php — designer N/A→Allen Brown & Herschel Eaton, removed dead star block and broken star JS, inline hero, favicon include, 2fr/1fr about grid, standard three-box layout
- ✅ heatherhurst-brae-golf-course.php — inline hero, standard three-box, green fees table (Fairfield Glade resort rates), footer include, booking section removed, weather JS removed, 2fr/1fr about grid
- ✅ heatherhurst-crag-golf-course.php — inline hero, standard three-box, green fees table (Fairfield Glade resort rates), footer include, booking section removed, weather JS removed, 2fr/1fr about grid
- ✅ henry-horton-state-park-golf-course.php — favicon include, inline hero, standard three-box, green fees table (in/off season), booking section removed, 2fr/1fr about grid
- ✅ hermitage-golf-course.php — favicon include, removed dead star block and broken star JS, standard three-box, green fees table (dual-course format), 2fr/1fr about grid
- ✅ hillwood-country-club.php — favicon include, removed dead star block and broken star JS, standard three-box, private membership box (green gradient), location to <p> format, 2fr/1fr about grid
- ✅ holston-hills-country-club.php — favicon include, CSS-class hero→inline, class-based layout→inline, hard-coded footer→include, removed broken star JS, private membership box, 2fr/1fr about grid
- ✅ honky-tonk-national-golf-course.php — year_built 2001→2023, course_type Public→Private, fixed gallery JS from head into body, removed dead star/review block, brown gradient→green gradient membership box, Peter Jacobsen & Jim Hardy design
- ✅ island-pointe-golf-club.php — year_built 2000→1991, removed dead star block, CSS classes→inline, hard-coded footer→include, favicon include, standard three-box, 2fr/1fr about grid; Arthur Hills 1991 design, 7,001 yds, slope 146, 3 French Broad River island holes
- ✅ jackson-country-club.php — removed gallery JS from head (DOM error), removed dead star block and dead rating JS, brown gradient→green gradient membership box, removed huge commented-out duplicate, removed Google Fonts; designer N/A→Hugh H. Miller, rating 73.4/slope 134, favicon include, 2fr/1fr about grid
- ✅ lake-tansi-golf-course.php — removed dead star block, Google Fonts, CSS style block, dead star JS; CSS classes→inline; favicon include; 2fr/1fr about grid; kept 6-tee data in about text; green fees table with seasonal rates; year_built corrected to 1961

---

## Remaining (61 / 104)
- ⬜ lambert-acres-golf-lab.php
- ⬜ laurel-valley-country-club.php
- ⬜ lookout-mountain-club.php
- ⬜ mccabe-golf-course.php
- ⬜ memphis-country-club.php
- ⬜ mirimichi-golf-course.php
- ⬜ moccasin-bend-golf-course.php
- ⬜ montgomery-bell-state-park-golf-course.php
- ⬜ nashville-golf-athletic-club.php
- ⬜ nashville-national-golf-links.php
- ⬜ old-fort-golf-course.php
- ⬜ old-hickory-country-club.php
- ⬜ overton-park-9.php
- ⬜ paris-landing-state-park-golf-course.php
- ⬜ percy-warner-golf-course.php
- ⬜ pickwick-landing-state-park.php
- ⬜ pine-oaks-golf-course.php
- ⬜ richland-country-club.php
- ⬜ ross-creek-landing-golf-course.php
- ⬜ sevierville-golf-club.php
- ⬜ signal-mountain-golf-country-club.php
- ⬜ southern-hills-golf-country-club.php
- ⬜ sparta-country-club.php
- ⬜ springhouse-golf-club.php
- ⬜ stonehenge-golf-club.php
- ⬜ stones-river-country-club.php
- ⬜ sweetens-cove-golf-club.php
- ⬜ tanasi-golf-course.php
- ⬜ ted-rhodes-golf-course.php
- ⬜ temple-hills-country-club.php
- ⬜ tennessee-grasslands-fairvue.php
- ⬜ tennessee-grasslands-foxland.php
- ⬜ tennessee-national-golf-club.php
- ⬜ the-club-at-five-oaks.php
- ⬜ the-club-at-gettysvue.php
- ⬜ the-country-club.php
- ⬜ the-golf-club-of-tennessee.php
- ⬜ the-governors-club.php
- ⬜ the-grove.php
- ⬜ the-honors-course.php
- ⬜ the-legacy-golf-course.php
- ⬜ the-links-at-audubon.php
- ⬜ the-links-at-fox-meadows.php
- ⬜ the-links-at-galloway.php
- ⬜ the-links-at-kahite.php
- ⬜ the-links-at-whitehaven.php
- ⬜ three-ridges-golf-course.php
- ⬜ timber-truss-golf-course.php
- ⬜ toqua-golf-course.php
- ⬜ tpc-southwind.php
- ⬜ troubadour-golf-field-club.php
- ⬜ two-rivers-golf-course.php
- ⬜ vanderbilt-legends-club.php
- ⬜ warriors-path-state-park-golf-course.php
- ⬜ white-plains-golf-course.php
- ⬜ whittle-springs-golf-course.php
- ⬜ williams-creek-golf-course.php
- ⬜ willow-creek-golf-club.php
- ⬜ windriver-golf-club.php
- ⬜ windtree-golf-course.php
- ⬜ windyke-country-club.php
