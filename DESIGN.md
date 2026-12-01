# TGC Design Brief

Read this before any design, layout or copy work. If a request conflicts with this file, ask first.

Status: DRAFT (2026-12-01). Sections marked **YOU** need the owner's input before the redesign starts.

---

## 1. Who the site is for

Tennessee golfers deciding **where to play next**, and Tennessee golf fans who want **news**.

What they come to do, in order:
1. Find courses near a city or region.
2. Compare them: public or private, green fees, par, yardage, rating/slope, designer.
3. Get the address, phone and website so they can book.
4. See what the course actually looks like (real photos).
5. Read golf news and equipment reviews.

The site is small and has little traffic. Build it slowly and correctly. Don't add features for an audience that doesn't exist yet.

---

## 2. Brand

- **Logo:** `images/logos/logo.svg` (master), `logo-mark.svg` (no text), `favicon.svg`. Don't recolor, stretch or add effects.
- **Colors:** use only the table in `CLAUDE.md` > Brand Colors. Green `#14624E` is the main color. Vols orange `#FF8200` is an accent only (small touches, never body text).
- **Typography:** NOT DECIDED. The site uses Inter today, which is one of the most common AI-site defaults.
  - Proposal: headings in **Oswald**, the condensed face in the logo, so the site and logo match. Body text in a plain, highly readable face. Decide with a mockup.

---

## 3. Rules

**Layout**
- Content first: real course data and real photos do the work, not decoration.
- Use tables for data (fees, specs, comparisons), with numbers aligned (`font-variant-numeric: tabular-nums`).
- Use cards only for lists of like items (courses, articles). Not every section is a card.
- One corner radius sitewide (small), one subtle shadow at most, or none.
- Generous whitespace. Group related things by spacing, not by boxes and borders.
- The top menu always starts with a visible "Home" link. Visitors don't know the logo goes home (owner request, 2026-12-01).
- Every page uses the shared stylesheet. No inline colors in new or redesigned pages.

**Imagery**
- Real photos of real Tennessee courses only. No stock or AI-generated images.
- The current homepage hero (`images/logos/header1.webp`, putter and ball) gets replaced.

**Icons**
- Only where they carry information (phone, map pin). One icon style. Never as decoration next to every heading.

**Words**
- Headlines say something specific: "104 Tennessee golf courses, from Memphis to Mountain City", not "Discover Tennessee's Premier Golf Courses".
- Facts over adjectives. Numbers, names, places.
- Never claim something the site doesn't do (no "verified reviews", no "easy booking", no "exclusive deals").

---

## 4. Banned (AI-site tells)

- Marketing words: *discover, premier, finest, premium, ultimate, unparalleled, trusted guide, your destination, stay in the loop, elevate, experience the*.
- A subtitle under every section heading.
- Three-column "feature" rows with an icon, a bold title and one line each.
- Gradients (buttons, backgrounds, text, overlays).
- Cards that lift or grow on hover. Count-up number animations. Fade-in-on-scroll everywhere.
- Emoji in the interface.
- Filler badges and labels ("Featured", "Popular", "New!") that aren't based on real data.
- Colored glow shadows; pill buttons everywhere; more than one accent color.
- Tailwind or Bootstrap default colors.

---

## 5. Voice (YOU)

Write one short paragraph about a course the way you'd tell a friend about it. Every page's copy gets checked against it.

Placeholder example, to replace with your own words:

> Bear Trace at Tims Ford is a Jack Nicklaus course on Tims Ford Lake, outside Winchester. It's a state park course, so it's a good deal for what you get: $69 with a cart on a weekday in season. Bring extra balls for the holes along the water.

---

## 6. Reference sites (YOU)

List 2 or 3 sites whose look you like, and one sentence on *why* for each (layout, photos, how they show data, fonts, plainness). They don't have to be golf sites.

1.
2.
3.

Also list one site you **don't** want to look like, and why.

---

## 7. Process

1. **Questions first.** Claude asks until the goal is clear. Nothing is built until the owner says go.
2. **Mockups** of the homepage and one course page (Bear Trace at Tims Ford) go in `design-previews/` (local only, never deployed).
3. **Self-check.** Claude screenshots the mockups and checks them against this file before showing them.
4. **Owner approves** or asks for changes.
5. **Roll out in phases:** shared stylesheet → homepage → course pages (folded into the remaining standardization work) → news → reviews. Track progress in `SESSION_NOTES.md`.
6. Every phase: commit, push, `python3 deploy.py`, check the live page.

---

## 8. Scope for now (proposal, owner decides)

Focus the site on **courses, news and reviews**. User accounts, comments, the contest and the newsletter add maintenance and security risk with no traffic to use them. Hide or remove them until they're needed.
