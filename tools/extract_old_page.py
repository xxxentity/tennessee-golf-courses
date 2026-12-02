#!/usr/bin/env python3
"""Read-only: print an OLD (not yet converted) course page's facts as plain text.

Used while converting a page to the shared layout (see COURSE_PROGRESS.md).
Prints the hidden $course_data, the page text, outside links, and how many
photos the live site has for the course (plain image HEAD requests; nothing
runs or changes on the server).

Usage:  python3 tools/extract_old_page.py SLUG
"""
import html, os, re, sys, urllib.request

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SITE = 'https://tennesseegolfcourses.com/'


def photo_count(slug):
    for ext in ('webp', 'jpeg', 'jpg', 'png'):
        n = 0
        while n < 150:
            req = urllib.request.Request('%simages/courses/%s/%d.%s' % (SITE, slug, n + 1, ext),
                                         method='HEAD', headers={'User-Agent': 'tgc-data-check'})
            try:
                if urllib.request.urlopen(req, timeout=15).status != 200:
                    break
            except Exception:
                break
            n += 1
        if n:
            return n, ext
    return 0, None


slug = sys.argv[1]
s = open(os.path.join(ROOT, 'courses', slug + '.php'), encoding='utf-8', errors='replace').read()
if 'includes/course-page.php' in s:
    sys.exit('%s is already converted; its facts are in data/courses/%s.json' % (slug, slug))
m = re.search(r'\$course_data = \[(.*?)\];', s, re.S)
print('COURSE_DATA:', re.sub(r'\s+', ' ', m.group(1)) if m else None)
b = s[s.find('<body'):]
b = re.sub(r'<script.*?</script>', '', b, flags=re.S)
b = re.sub(r'<style.*?</style>', '', b, flags=re.S)
b = re.sub(r'<\?php.*?\?>', '', b, flags=re.S)
b = re.sub(r'<(h[1-4])[^>]*>', r'\n## ', b)
b = re.sub(r'<tr[^>]*>', '\n|', b)
b = re.sub(r'</t[dh]>', ' |', b)
b = re.sub(r'<(p|li|div|br)[^>]*>', '\n', b)
b = re.sub(r'<[^>]+>', '', b)
b = html.unescape(b)
b = re.sub(r'[ \t]+', ' ', b)
b = re.sub(r'\n\s*\n+', '\n', b)
b = re.sub(r'\|\s*\n\s*', ' | ', b)
cut = b.find('## Share This Course')
print(b[:cut if cut > 0 else 9000][:9000])
print('LINKS:', sorted(set(h for h in re.findall(r'href="(https?://[^"]*)"', s)
                           if not re.search(r'fonts\.|cdnjs|sharer|intent|maps/dir|twitter|facebook\.com/share', h))))
n, ext = photo_count(slug)
print('SERVER PHOTOS:', n, ext)
