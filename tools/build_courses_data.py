#!/usr/bin/env python3
"""Build includes/courses-data.php from the course pages.

Run from the repo root after adding or editing a course page:
    python3 tools/build_courses_data.py

Where each value comes from (first one found wins):
  - The page's visible "Course Information" box (Holes, Par, Yardage, Designer,
    Opened, Type, Rating, Slope). This is what visitors see, so it wins.
  - The page's $course_data array at the top of the file.
  - Photo: the page's own hero image (the file the page actually shows).
  - Address, phone and map position: tools/course-locations.json. A new course
    needs an entry there (look up the address and its latitude/longitude).
  - Grand Division (West/Middle/East): the county the course is in, by
    TOWN_DIVISION below. A new town must be added there, or the build stops.
"""
import glob, html, json, os, re, sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
OUT = os.path.join(ROOT, 'includes', 'courses-data.php')

# Town -> Grand Division, from each course's county (Tenn. Code 4-1-202).
# East Tennessee includes Cumberland and Marion; Sequatchie is Middle.
TOWN_DIVISION = {
    # West
    'Buchanan': 'West', 'Cordova': 'West', 'Counce': 'West', 'Henderson': 'West',
    'Jackson': 'West', 'Memphis': 'West', 'Millington': 'West',
    # Middle (Monterey's course is in Cumberland County, so it's East)
    'Belle Meade': 'Middle', 'Brentwood': 'Middle', 'Burns': 'Middle', 'Chapel Hill': 'Middle',
    'Clarksville': 'Middle', 'Clifton': 'Middle', 'College Grove': 'Middle',
    'Cookeville': 'Middle', 'Dickson': 'Middle', 'Franklin': 'Middle', 'Gallatin': 'Middle',
    'Hendersonville': 'Middle', 'Joelton': 'Middle', 'Kingston Springs': 'Middle',
    'Lebanon': 'Middle', 'Mount Juliet': 'Middle', 'Murfreesboro': 'Middle',
    'Nashville': 'Middle', 'Old Hickory': 'Middle', 'Sparta': 'Middle', 'Spencer': 'Middle',
    'Springfield': 'Middle', 'Winchester': 'Middle',
    # East
    'Chattanooga': 'East', 'Crossville': 'East', 'Fairfield Glade': 'East', 'Harrison': 'East',
    'Johnson City': 'East', 'Jonesborough': 'East', 'Kingsport': 'East', 'Knoxville': 'East', 'Rockford': 'East',
    'Kodak': 'East', 'Lenoir City': 'East', 'Loudon': 'East', 'Louisville': 'East',
    'Maryville': 'East', 'Monterey': 'East', 'Morristown': 'East', 'Ooltewah': 'East',
    'Sevierville': 'East', 'Signal Mountain': 'East', 'South Pittsburg': 'East',
    'Tellico Village': 'East', 'Townsend': 'East',
    # Outside Tennessee: grouped with the nearest Tennessee city
    'Olive Branch, MS': 'West', 'Lookout Mountain, GA': 'East',
}


# How the pages word the course type -> the short label shown in the table.
# 'access' drives the "Who can play" filter.
TYPE_NAMES = {
    'Public': 'Public', 'Public (MWR)': 'Public', 'Semi-Private': 'Semi-private',
    'Municipal': 'Municipal', 'Municipal Public': 'Municipal', 'Public / Municipal': 'Municipal', 'Public/Municipal': 'Municipal',
    'State Park': 'State park', 'Resort': 'Resort', 'Resort/Public': 'Resort',
    'Private': 'Private', 'Private Club': 'Private', 'Private Club Community': 'Private', 'Resort/Private': 'Private',
}


def read(path):
    with open(path, encoding='utf-8', errors='replace') as f:
        return f.read()


def course_data_array(src):
    m = re.search(r"\$course_data\s*=\s*\[(.*?)\n\];", src, re.S)
    out = {}
    if not m:
        return out
    for k, v in re.findall(r"'(\w+)'\s*=>\s*('(?:[^'\\]|\\.)*'|[0-9.]+)", m.group(1)):
        out[k] = v[1:-1].replace("\\'", "'") if v.startswith("'") else v
    return out


# A label span ending in ":" followed by a value span (pages use a few different class names)
# e.g. "Yardage:", "Yardage (Tips):" or just "Slope"; the LABELS map below decides what counts
SPEC = re.compile(r'<span[^>]*>\s*([A-Za-z][A-Za-z ]{1,24}?)\s*(?:\([^)<]*\))?\s*:?\s*</span>\s*<span[^>]*>\s*(.*?)\s*</span>', re.S)
LABELS = {
    'holes': 'holes', 'par': 'par', 'yardage': 'yards', 'total yardage': 'yards',
    'designer': 'designer', 'architect': 'designer', 'course designer': 'designer',
    'opened': 'opened', 'established': 'opened', 'year built': 'opened', 'year opened': 'opened', 'founded': 'opened',
    'type': 'type', 'course type': 'type',
    'rating': 'rating', 'course rating': 'rating',
    'slope': 'slope', 'slope rating': 'slope',
}


def spec_box(src):
    out = {}
    for label, value in SPEC.findall(src):
        key = LABELS.get(label.strip().rstrip(':').strip().lower())
        value = html.unescape(re.sub(r'<[^>]+>', '', value)).strip()
        if key and key not in out and value:
            out[key] = value
    return out


def first_int(s, lo=None, hi=None):
    for m in re.findall(r'\d[\d,]*', s or ''):
        n = int(m.replace(',', ''))
        if (lo is None or n >= lo) and (hi is None or n <= hi):
            return n
    return None


def first_float(s, lo, hi):
    for m in re.findall(r'\d+(?:\.\d+)?', s or ''):
        n = float(m)
        if lo <= n <= hi:
            return n
    return None


def maps_data():
    """Address, phone and map position per course, from tools/course-locations.json."""
    with open(os.path.join(ROOT, 'tools', 'course-locations.json'), encoding='utf-8') as f:
        locs = json.load(f)
    for loc in locs.values():
        parts = [p.strip() for p in loc['address'].split(',')]
        loc['town'] = parts[-2] if len(parts) >= 2 else None
    return locs


def php_value(v):
    if v is None:
        return 'null'
    if isinstance(v, bool):
        return 'true' if v else 'false'
    if isinstance(v, (int, float)):
        return repr(v)
    return "'" + str(v).replace('\\', '\\\\').replace("'", "\\'") + "'"


def main():
    maps = maps_data()
    courses, problems = [], []
    for path in sorted(glob.glob(os.path.join(ROOT, 'courses', '*.php'))):
        slug = os.path.basename(path)[:-4]
        src = read(path)
        cd, box, mp = course_data_array(src), spec_box(src), maps.get(slug, {})

        hero = re.search(r"url\(['\"]?\.\./images/courses/" + re.escape(slug) + r"/([^'\")]+)", src)
        image = '/images/courses/%s/%s' % (slug, hero.group(1)) if hero else cd.get('image')

        # Town without ", TN"; keep the state for the few courses outside Tennessee
        town = re.sub(r',\s*TN$', '', (cd.get('location') or '').strip()) or mp.get('town')
        if mp.get('address', '').endswith(('GA 30750',)) or ', GA ' in mp.get('address', ''):
            town = mp['town'] + ', GA'
        typ = box.get('type') or cd.get('course_type') or ''
        typ = re.sub(r'\s+', ' ', typ).strip()
        closed = 'closed' in (cd.get('course_type') or '').lower() or 'PERMANENTLY CLOSED' in src
        if typ and typ not in TYPE_NAMES:
            problems.append('%s: course type "%s" is not in TYPE_NAMES' % (slug, typ))
        label = 'Closed' if closed else TYPE_NAMES.get(typ)
        access = 'closed' if closed else ('private' if label == 'Private' else 'public' if label else None)
        designer = box.get('designer') or cd.get('designer') or ''
        if designer.upper() in ('N/A', 'UNKNOWN', ''):
            designer = None

        c = {
            'slug': slug,
            'name': html.unescape(cd.get('name') or slug.replace('-', ' ').title()),
            'town': town,
            'type': label,
            'access': access,
            'holes': first_int(box.get('holes')) or first_int(cd.get('holes')),
            'par': first_int(box.get('par'), 27, 80) or first_int(cd.get('par'), 27, 80),
            'yards': first_int(box.get('yards'), 1000, 9000),
            'rating': first_float(box.get('rating'), 50, 80),
            'slope': first_int(box.get('slope'), 55, 155),
            'opened': first_int(box.get('opened'), 1850, 2030) or first_int(cd.get('year_built'), 1850, 2030),
            'designer': designer,
            'image': image,
            'division': TOWN_DIVISION.get(town),
            'address': mp.get('address'), 'phone': mp.get('phone') or None,
            'lat': mp.get('lat'), 'lng': mp.get('lng'),
        }
        # Converted pages (shared layout): facts come from data/courses/<slug>.json, not the old HTML
        jpath = os.path.join(ROOT, 'data', 'courses', slug + '.json')
        if os.path.exists(jpath):
            with open(jpath, encoding='utf-8') as f:
                j = json.load(f)
            first = (j.get('courses') or [{}])[0]
            multi = len(j.get('courses') or []) > 1
            jt = j.get('type') or ''
            if jt and jt not in TYPE_NAMES:
                problems.append('%s: course type "%s" is not in TYPE_NAMES' % (slug, jt))
            label = 'Closed' if j.get('closed') else TYPE_NAMES.get(jt)
            town = j['town'] if not town.endswith(', GA') else town
            c.update({
                'town': town,
                'division': TOWN_DIVISION.get(town),
                'name': j['name'],
                'type': label,
                'access': 'closed' if j.get('closed') else ('private' if label == 'Private' else 'public' if label else None),
                'holes': sum(x.get('holes') or 0 for x in j['courses']) or None,
                'par': None if multi else first.get('par'),
                'yards': None if multi else first.get('yards'),
                'rating': None if multi else first.get('rating'),
                'slope': None if multi else first.get('slope'),
                'opened': j.get('opened') or first.get('opened'),
                'designer': j.get('designer') or first.get('designer'),
                'image': '/images/courses/%s/1.%s' % (slug, j['photos']['ext']) if j.get('photos') else c['image'],
            })
            if j.get('address'):
                c['address'] = j['address']
            if j.get('phone'):
                c['phone'] = j['phone']
        if not mp:
            problems.append('%s: no entry in tools/course-locations.json' % slug)
        if not c['division']:
            problems.append('%s: town "%s" is not in TOWN_DIVISION' % (slug, town))
        courses.append(c)

    if problems:
        print('\n'.join(problems))
        sys.exit('Stopped: add the towns above to TOWN_DIVISION in tools/build_courses_data.py')

    courses.sort(key=lambda c: c['name'].lower())
    keys = list(courses[0].keys())
    lines = ['<?php', '// GENERATED by tools/build_courses_data.py from the course pages. Do not edit by hand:',
             '// fix the course page, then run: python3 tools/build_courses_data.py', '$courses_data = [']
    for c in courses:
        lines.append('    [' + ', '.join("'%s' => %s" % (k, php_value(c[k])) for k in keys) + '],')
    lines.append('];')
    with open(OUT, 'w', encoding='utf-8', newline='\n') as f:
        f.write('\n'.join(lines) + '\n')
    missing = {k: sum(1 for c in courses if c[k] in (None, '')) for k in keys}
    print('Wrote %d courses to %s' % (len(courses), os.path.relpath(OUT, ROOT)))
    print('Blank values:', {k: v for k, v in missing.items() if v})


if __name__ == '__main__':
    main()
