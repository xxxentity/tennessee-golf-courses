#!/usr/bin/env python3
"""Check every data/courses/*.json file before deploying.

Catches typos and missing pieces so a bad file never reaches the site:
JSON errors, unknown or misspelled keys, wrong value types, fee rows that
don't match their columns, photos that don't exist, and HTML other than links.

Usage:  python3 tools/check_course_data.py            (all courses)
        python3 tools/check_course_data.py SLUG ...   (just these)
Exit code 1 if anything is wrong.
"""
import glob, json, os, re, sys, urllib.request

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
DATA = os.path.join(ROOT, 'data', 'courses')
SITE = 'https://tennesseegolfcourses.com/'

TOP = {'name': str, 'town': str, 'summary': str, 'description': str, 'type': str, 'closed': bool,
       'designer': str, 'opened': int, 'notice': str, 'courses': list, 'key_price': dict, 'fees': dict,
       'membership': dict, 'address': str, 'phone': str, 'phone_label': str, 'extra_phones': list, 'contact_title': str, 'website': dict,
       'about': list, 'amenities': list, 'amenities_title': str, 'photos': dict}
REQUIRED = ('name', 'town', 'courses')
COURSE = {'name': str, 'holes': int, 'par': int, 'yards': int, 'yards_tee': str, 'rating': (int, float),
          'slope': int, 'designer': str, 'opened': int, 'tees': list}
# rating/slope may be text for split men's/women's values, e.g. "68.8 / 74.9 W"
TEE = {'tee': str, 'yards': (int, type(None)), 'rating': (int, float, str, type(None)), 'slope': (int, str, type(None)),
       'par': (int, type(None))}
TYPES = {'Public', 'Semi-Private', 'Municipal', 'State Park', 'Resort', 'Private', 'Private Club'}
ALLOWED_HTML = re.compile(r'</?(a|em|strong)\b[^>]*>', re.I)


def check(path):
    slug = os.path.basename(path)[:-5]
    errs = []
    try:
        with open(path, encoding='utf-8') as f:
            c = json.load(f)
    except ValueError as e:
        return ['not valid JSON: %s' % e]

    def typed(where, obj, spec):
        for k, v in obj.items():
            if k not in spec:
                errs.append('%s: unknown key "%s" (typo?)' % (where, k))
            elif not isinstance(v, spec[k]) or (spec[k] is int and isinstance(v, bool)):
                errs.append('%s: "%s" has the wrong kind of value: %r' % (where, k, v))

    typed('top', c, TOP)
    for k in REQUIRED:
        if not c.get(k):
            errs.append('missing "%s"' % k)
    if c.get('type') and c['type'] not in TYPES:
        errs.append('type "%s" should be one of %s' % (c['type'], sorted(TYPES)))
    if not os.path.exists(os.path.join(ROOT, 'courses', slug + '.php')):
        errs.append('no courses/%s.php for this data file' % slug)

    courses = c.get('courses') or []
    for i, x in enumerate(courses):
        if not isinstance(x, dict):
            errs.append('courses[%d] is not an object' % i); continue
        typed('courses[%d]' % i, x, COURSE)
        if len(courses) > 1 and not x.get('name'):
            errs.append('courses[%d]: a club with several courses needs a name on each' % i)
        if x.get('holes') not in (None, 9, 18, 27, 36, 6, 12):
            errs.append('courses[%d]: holes %r looks wrong' % (i, x.get('holes')))
        if x.get('par') and not 27 <= x['par'] <= 80:
            errs.append('courses[%d]: par %r looks wrong' % (i, x['par']))
        if x.get('slope') and not 55 <= x['slope'] <= 155:
            errs.append('courses[%d]: slope %r is outside 55-155' % (i, x['slope']))
        if x.get('rating') and not 25 <= x['rating'] <= 80:
            errs.append('courses[%d]: rating %r looks wrong' % (i, x['rating']))
        for j, t in enumerate(x.get('tees') or []):
            typed('courses[%d].tees[%d]' % (i, j), t, TEE)
            if not t.get('tee'):
                errs.append('courses[%d].tees[%d]: missing tee name' % (i, j))

    fees = c.get('fees')
    if fees:
        typed('fees', fees, {'title': str, 'tables': list, 'note': str})
        for i, t in enumerate(fees.get('tables') or []):
            typed('fees.tables[%d]' % i, t, {'label': str, 'columns': list, 'rows': list})
            if len(fees['tables']) > 1 and not t.get('label'):
                errs.append('fees.tables[%d]: needs a label for its button' % i)
            width = len(t.get('columns') or []) + 1
            for r in t.get('rows') or []:
                if not isinstance(r, list) or not all(isinstance(v, str) for v in r):
                    errs.append('fees.tables[%d]: row %r must be a list of text' % (i, r))
                elif t.get('columns') and len(r) != width:
                    errs.append('fees.tables[%d]: row "%s" has %d values, needs %d' % (i, r[0], len(r), width))
    if c.get('membership'):
        typed('membership', c['membership'], {'title': str, 'text': list, 'items': list})
    if c.get('website'):
        w = c['website']
        if not str(w.get('url', '')).startswith('https://') or not w.get('label'):
            errs.append('website needs an https:// "url" and a "label"')
    if c.get('phone') and len(re.sub(r'\D', '', c['phone'])) not in (10, 11):
        errs.append('phone "%s" does not have 10 digits' % c['phone'])
    for ph in c.get('extra_phones') or []:
        if not (isinstance(ph, list) and len(ph) == 2 and len(re.sub(r'\D', '', ph[1])) == 10):
            errs.append('extra_phones: each must be ["Label", "(xxx) xxx-xxxx"]: %r' % (ph,))
    if c.get('key_price') and set(c['key_price']) != {'label', 'value'}:
        errs.append('key_price needs exactly "label" and "value"')

    for where, texts in (('about', c.get('about') or []), ('notice', [c.get('notice') or '']),
                         ('membership.text', (c.get('membership') or {}).get('text') or [])):
        for p in texts:
            left = ALLOWED_HTML.sub('', p)
            if '<' in left or '>' in left:
                errs.append('%s: only <a>, <em>, <strong> HTML is allowed: %s...' % (where, p[:60]))
            for href in re.findall(r'href="([^"]*)"', p):
                if not href.startswith(('https://', '/')):
                    errs.append('%s: link "%s" should start with https:// or /' % (where, href))

    ph = c.get('photos')
    if ph:
        typed('photos', ph, {'count': int, 'ext': str, 'alts': dict})
        # Course photos are uploaded to the server by hand (not in git), so ask the live site.
        # These are plain image requests; nothing runs or changes.
        for n in range(1, (ph.get('count') or 0) + 1):
            rel = 'images/courses/%s/%d.%s' % (slug, n, ph.get('ext'))
            if os.path.exists(os.path.join(ROOT, rel)):
                continue
            try:
                req = urllib.request.Request(SITE + rel, method='HEAD', headers={'User-Agent': 'tgc-data-check'})
                ok = urllib.request.urlopen(req, timeout=15).status == 200
            except Exception:
                ok = False
            if not ok:
                errs.append('photos: %s is not on the site' % rel)
    return errs


def main(slugs):
    paths = [os.path.join(DATA, s + '.json') for s in slugs] if slugs else sorted(glob.glob(os.path.join(DATA, '*.json')))
    bad = 0
    for p in paths:
        errs = check(p) if os.path.exists(p) else ['file not found']
        if errs:
            bad += 1
            print(os.path.basename(p))
            for e in errs:
                print('   ' + e)
    print('%d checked, %d with problems' % (len(paths), bad))
    sys.exit(1 if bad else 0)


if __name__ == '__main__':
    main(sys.argv[1:])
