# Tennessee Golf Courses Project - Development Guidelines

## ⚠️ CRITICAL: ALWAYS PUSH TO GITHUB ⚠️

**MANDATORY RULE:** After ANY file change, update, or creation:
1. **git add [files]**
2. **git commit -m "descriptive message"** 
3. **git push**

**NO EXCEPTIONS!** This must be done automatically without being reminded.

## Critical Workflow Requirements

### 1. Git Workflow - ALWAYS Push After Updates
**IMPORTANT:** After EVERY file update or creation, you MUST:
1. Commit the changes with a descriptive message
2. Push to GitHub immediately

This ensures:
- All changes are backed up
- Version history is maintained
- Work is never lost
- Collaboration is seamless

### 2. Course Page Standards

#### Gallery Format (MUST match across all courses):
- Button text: "View Full Gallery (25 Photos)"
- Modal title: "[Course Name] - Complete Photo Gallery"
- Section class: `.photo-gallery`
- Preview images: Exactly 3 images (not 4 or 6)
- Image formats: Check actual file extensions (.jpeg vs .webp)

#### Template to Use:
- **Public Courses**: Use Bear Trace template
- **Private Clubs**: Use Belle Meade template for pricing structure
- Always verify course details from multiple sources

#### Course Data Requirements:
1. Holes (9 or 18)
2. Par
3. Yardage
4. Course Rating
5. Slope Rating
6. Year Established
7. Course Designer (use "N/A" if unknown)
8. Public/Private status

### Current Work (read first)
The redesign is converting course pages to one shared layout. **Before doing anything, read the
"RESUME HERE" section at the top of `COURSE_PROGRESS.md`**: where the work stopped, the owner's rules,
and the safety rules. It replaces the older "Course Page Standards" and gallery rules above for converted pages.

### Design Brief
**Before any design, layout or copy work, read `DESIGN.md`** (audience, rules, banned AI-site tells, process).

### Deploying
Commit → push → `python3 deploy.py`. The cPanel repo is the live website folder, so the pull is the deploy (needs `CPANEL_*` lines in the git-ignored `.env`). Never "test" the live site by loading URLs that run scripts (admin, setup, migrate, delete pages).
There is no PHP on the work PC, so PHP changes can't be tested before deploy. After any change to a shared include (`includes/*.php`), check `/`, `/courses`, `/maps`, `/news` and one course page right after deploying. Never `include` a data file such as `courses-data.php` inside a function: the pages' own `require_once` of it then skips and the page dies with a 500 (happened 2026-12-04).

### Brand Colors (use ONLY these — no gradients, no Tailwind/Bootstrap defaults)
| Role | Hex |
|---|---|
| Green (logo green: headings, buttons, nav, accents) | `#14624E` |
| Orange (Vols orange: small accents only, stars, tee) | `#FF8200` |
| White | `#FFFFFF` |
| Light background | `#F6F7F5` |
| Light green tint (success / highlight backgrounds) | `#E7F0EC` |
| Border / divider | `#E3E5E2` |
| Body text | `#1F2421` |
| Muted text | `#5C6560` |

Orange is too light for body text on white. Use it for accents, never paragraphs.
Logo files: `images/logos/logo.svg` (master), `logo-mark.svg` (no text), `favicon.svg`; `logo.webp` and `tab-logo.webp` are rasters of the same.

### 3. File Organization

See the `add-tennessee-course` skill for the required-updates checklist when adding a new course.

### 4. Database Status
- Tracking file (old, from before the redesign): `tools/old/tennessee-golf-courses-database.txt`. Current course data: `data/courses/*.json`

### 5. Testing Requirements
- Test search functionality after adding courses
- Verify gallery loads correctly
- Check clean URLs work properly
- Ensure all links are functional

## Project Goals
Create a comprehensive database of ALL Tennessee golf courses, including:
- Major championship courses
- Public municipal courses
- Private country clubs
- Small town 9-hole courses
- Resort courses
- State park courses

## Remember
- Always verify data from multiple sources
- Maintain consistent formatting across all pages
- Push to GitHub after EVERY update