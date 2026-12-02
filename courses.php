<?php
require_once 'includes/init.php';
require_once 'includes/seo.php';

// Set up SEO for courses page
SEO::setupCoursesPage();

// All courses, built from the course pages by tools/build_courses_data.py
require_once 'includes/courses-data.php';

// ?region=West|Middle|East (older links used area names; map them to the region)
$legacy_regions = [
    'Memphis Area' => 'West', 'West Tennessee' => 'West', 'Western Tennessee' => 'West',
    'Nashville Area' => 'Middle', 'Middle Tennessee' => 'Middle', 'Clarksville Area' => 'Middle', 'Cookeville Area' => 'Middle',
    'Knoxville Area' => 'East', 'Chattanooga Area' => 'East', 'East Tennessee' => 'East', 'Tri-Cities Area' => 'East', 'Smoky Mountains Area' => 'East',
];
$region = isset($_GET['region']) ? trim($_GET['region']) : '';
$region = $legacy_regions[$region] ?? $region;
if (!in_array($region, ['West', 'Middle', 'East'], true)) $region = '';
$search = isset($_GET['search']) ? trim(mb_substr($_GET['search'], 0, 60)) : '';

$region_counts = ['West' => 0, 'Middle' => 0, 'East' => 0];
foreach ($courses_data as $c) $region_counts[$c['division']]++;
$open_count = count(array_filter($courses_data, fn($c) => $c['access'] === 'public'));
$private_count = count(array_filter($courses_data, fn($c) => $c['access'] === 'private'));

// Browsing rows under the table
$shelves = [
    ['id' => 'state-parks', 'title' => 'Played on a state park budget',
     'text' => 'Run by Tennessee State Parks, with lodges and campgrounds close by for a golf weekend.',
     'pick' => fn($c) => $c['type'] === 'State park' || stripos($c['name'], 'State Park') !== false || strpos($c['name'], 'Bear Trace') === 0],
    ['id' => 'donald-ross', 'title' => 'Donald Ross in Tennessee',
     'text' => 'The architect behind Pinehurst No. 2 designed these, from Memphis to Knoxville.',
     'pick' => fn($c) => $c['designer'] && stripos($c['designer'], 'Donald Ross') !== false],
    ['id' => 'pre-1916', 'title' => 'Older than the PGA',
     'text' => 'These clubs were open before the PGA of America was founded in 1916.',
     'pick' => fn($c) => $c['opened'] && $c['opened'] < 1916, 'sort' => 'opened'],
    ['id' => 'nine-holes', 'title' => 'Nine holes after work',
     'text' => 'Short on daylight? Nine holes, done before dark.',
     'pick' => fn($c) => $c['holes'] === 9],
];
foreach ($shelves as &$s) {
    $s['courses'] = array_values(array_filter($courses_data, $s['pick']));
    if (($s['sort'] ?? '') === 'opened') usort($s['courses'], fn($a, $b) => $a['opened'] <=> $b['opened']);
}
unset($s);

function tgc_cell($v, $fmt = null) {
    if ($v === null || $v === '') return '<td class="na">&ndash;</td>';
    $shown = $fmt === 'yards' ? number_format($v) : ($fmt === 'rating' ? number_format($v, 1) : $v);
    return '<td>' . htmlspecialchars((string)$shown) . '</td>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php echo SEO::generateMetaTags(); ?>
    <?php echo SEO::generateNewsKeywords(['golf courses', 'Tennessee', 'directory', 'golf guide', 'Nashville', 'Memphis', 'sports']); ?>
    <link rel="stylesheet" href="/styles.css?v=20261202">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&amp;family=Source+Sans+3:ital,wght@0,400;0,600;0,700;1,400&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    
    <?php include 'includes/favicon.php'; ?>
    
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-7VPNPCDTBP"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-7VPNPCDTBP');
    </script>

    <style>
        /* Courses page (2026-12 redesign) */
        .cp { font-family: var(--font-body); color: var(--text); font-size: 17px; line-height: 1.55; max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .cp h1, .cp h2 { font-family: var(--font-head); font-weight: 600; color: var(--green); line-height: 1.1; margin: 0; }
        .cp h2 { font-size: 30px; }
        .cp a { color: var(--green); }
        .cp :focus-visible { outline: 3px solid var(--orange); outline-offset: 2px; }
        .cp-top { padding: 40px 0 22px; display: flex; justify-content: space-between; align-items: end; gap: 16px 32px; flex-wrap: wrap; }
        .cp-top h1 { font-size: clamp(36px, 5vw, 56px); }
        .cp-top p { margin: 8px 0 0; color: var(--muted); font-size: 19px; max-width: 58ch; }
        .cp-top > a { font-weight: 600; }

        .cp-card { border: 2px solid var(--green); border-radius: 4px; overflow: hidden; background: var(--white); }
        .cp-filters { display: flex; flex-wrap: wrap; gap: 12px 22px; align-items: center; padding: 14px 16px; background: var(--light); border-bottom: 2px solid var(--green); }
        .cp-filters input[type=search] { font: inherit; font-size: 18px; padding: 9px 12px; border: 1px solid #C9CDCA; border-radius: 4px; width: min(300px, 100%); }
        .cp-filters label { color: var(--muted); font-size: 16px; display: inline-flex; gap: 8px; align-items: center; }
        .cp-filters select { font: inherit; color: var(--text); padding: 8px 10px; border: 1px solid #C9CDCA; border-radius: 4px; background: var(--white); }
        .cp-seg { display: inline-flex; border: 2px solid var(--green); border-radius: 4px; overflow: hidden; }
        .cp-seg button { font-family: var(--font-head); font-weight: 500; font-size: 16px; line-height: 1; letter-spacing: .02em; padding: 10px 14px; border: 0; background: var(--white); color: var(--green); cursor: pointer; }
        .cp-seg button + button { border-left: 2px solid var(--green); }
        .cp-seg button[aria-pressed="true"] { background: var(--green); color: var(--white); }
        .cp-sort-m { display: none !important; }
        .cp-chip { display: none; padding: 10px 16px; background: var(--tint); border-bottom: 1px solid var(--border); font-weight: 600; }
        .cp-chip button { font: inherit; font-weight: 600; color: var(--green); background: none; border: 0; text-decoration: underline; cursor: pointer; padding: 0; margin-left: 8px; }

        .cp table { width: 100%; border-collapse: collapse; font-variant-numeric: tabular-nums; }
        .cp thead th { background: var(--green); color: var(--white); font-weight: 600; font-size: 16px; text-align: right; padding: 0; white-space: nowrap; }
        .cp thead th:nth-child(-n+3) { text-align: left; }
        .cp thead button { all: unset; cursor: pointer; display: block; padding: 11px 12px; }
        .cp thead button:focus-visible { outline: 3px solid var(--orange); outline-offset: -3px; }
        .cp thead th[aria-sort] button { box-shadow: inset 0 -4px 0 var(--orange); }
        .cp tbody td { padding: 10px 12px; border-bottom: 1px solid var(--border); text-align: right; white-space: nowrap; }
        .cp tbody td:nth-child(-n+3) { text-align: left; }
        .cp tbody tr:nth-child(even) td { background: #FAFBFA; }
        .cp tbody tr:hover td { background: var(--tint); }
        .cp td a { font-weight: 600; color: var(--text); text-decoration: none; }
        .cp td a:hover { color: var(--green); text-decoration: underline; }
        .cp td.na { color: #A6ACA8; }
        .cp td .m { display: none; }
        .cp tr.is-closed td { color: var(--muted); }
        .cp-empty td { text-align: left !important; white-space: normal !important; }
        .cp-foot { display: flex; justify-content: space-between; align-items: center; gap: 12px 24px; flex-wrap: wrap; padding: 12px 16px; background: var(--tint); border-top: 2px solid var(--green); font-weight: 600; }
        .cp-btn { font-family: var(--font-head); font-weight: 500; font-size: 17px; line-height: 1; letter-spacing: .02em; padding: 11px 18px; border-radius: 4px; border: 2px solid var(--green); background: var(--white); color: var(--green); cursor: pointer; }
        .cp-btn:hover { background: var(--tint); }

        .cp-shelf { padding-top: 56px; }
        .cp-head { display: flex; justify-content: space-between; align-items: baseline; gap: 12px 24px; flex-wrap: wrap; margin-bottom: 18px; }
        .cp-head p { margin: 6px 0 0; color: var(--muted); max-width: 62ch; }
        .cp-head button { font: inherit; font-weight: 600; color: var(--green); background: none; border: 0; text-decoration: underline; cursor: pointer; padding: 0; white-space: nowrap; }
        .cp-tiles { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
        .cp-tile { text-decoration: none; color: var(--text) !important; display: block; }
        .cp-tile img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; display: block; border-radius: 4px; background: var(--tint); }
        .cp-tile strong { display: block; margin-top: 10px; line-height: 1.3; font-size: 18px; }
        .cp-tile span { display: block; color: var(--muted); font-size: 16px; }
        .cp-tile:hover strong { color: var(--green); text-decoration: underline; }
        .cp-missing { margin-top: 56px; padding: 24px; background: var(--light); border-left: 4px solid var(--green); }
        .cp-missing h2 { font-size: 24px; }
        .cp-missing p { margin: 6px 0 0; }

        @media (max-width: 900px) { .cp-tiles { grid-template-columns: repeat(2, 1fr); gap: 18px; } }
        @media (max-width: 760px) {
            .cp-sort-m { display: inline-flex !important; }
            .cp-filters { gap: 12px; }
            .cp-filters input[type=search] { width: 100%; }
            .cp thead { display: none; }
            .cp tbody td { display: none; }
            .cp tbody td:first-child { display: block; white-space: normal; padding: 12px 16px; }
            .cp td a { font-size: 18px; }
            .cp td .m { display: block; color: var(--muted); font-size: 15px; }
        }
    </style>

    <?php echo SEO::generateStructuredData(); ?>
</head>
<body>
    <?php include 'includes/navigation.php'; ?>

    <main class="cp">
        <div class="cp-top">
            <div>
                <h1>Golf courses in Tennessee</h1>
                <p>Sort by slope to find the hardest, by year to find the oldest, or search your town. Click a course for fees, photos and directions.</p>
            </div>
            <a href="/maps">See them on the map</a>
        </div>

        <div class="cp-card" id="table">
            <div class="cp-filters">
                <input id="q" type="search" placeholder="Course or town" aria-label="Search courses by name or town" value="<?php echo htmlspecialchars($search); ?>">
                <div class="cp-seg" role="group" aria-label="Region">
                    <button type="button" aria-pressed="<?php echo $region === '' ? 'true' : 'false'; ?>" data-r="">All</button>
                    <?php foreach (['West', 'Middle', 'East'] as $r): ?>
                    <button type="button" aria-pressed="<?php echo $region === $r ? 'true' : 'false'; ?>" data-r="<?php echo $r; ?>"><?php echo $r; ?></button>
                    <?php endforeach; ?>
                </div>
                <label>Who can play <select id="access"><option value="">Anyone</option><option value="public">Open to the public</option><option value="private">Members only</option></select></label>
                <label>Holes <select id="holes"><option value="">Any</option><option value="9">9</option><option value="18">18</option><option value="27">27 or more</option></select></label>
                <label class="cp-sort-m">Sort by <select id="sortm"><option value="name">Name</option><option value="slope">Slope, hardest first</option><option value="yards">Yards, longest first</option><option value="opened">Opened, oldest first</option><option value="town">Town</option></select></label>
            </div>
            <div class="cp-chip" id="chip" aria-live="polite"></div>
            <table>
                <thead><tr>
                    <th data-k="name" aria-sort="ascending"><button type="button">Course</button></th>
                    <th data-k="town"><button type="button">Town</button></th>
                    <th data-k="type"><button type="button">Type</button></th>
                    <th data-k="holes"><button type="button">Holes</button></th>
                    <th data-k="par"><button type="button">Par</button></th>
                    <th data-k="yards"><button type="button">Yards</button></th>
                    <th data-k="rating"><button type="button">Rating</button></th>
                    <th data-k="slope"><button type="button">Slope</button></th>
                    <th data-k="opened"><button type="button">Opened</button></th>
                </tr></thead>
                <tbody id="rows">
                    <?php foreach ($courses_data as $c):
                        $m = $c['town'] . '. ' . $c['holes'] . ' holes' . ($c['par'] ? ', par ' . $c['par'] : '') . ($c['yards'] ? ', ' . number_format($c['yards']) . ' yd' : '') . ($c['type'] ? '. ' . $c['type'] : '');
                    ?>
                    <tr data-slug="<?php echo htmlspecialchars($c['slug']); ?>"<?php echo $c['access'] === 'closed' ? ' class="is-closed"' : ''; ?>>
                        <td><a href="/courses/<?php echo htmlspecialchars($c['slug']); ?>"><?php echo htmlspecialchars($c['name']); ?></a><span class="m"><?php echo htmlspecialchars($m); ?></span></td>
                        <?php echo tgc_cell($c['town']), tgc_cell($c['type']), tgc_cell($c['holes']), tgc_cell($c['par']), tgc_cell($c['yards'], 'yards'), tgc_cell($c['rating'], 'rating'), tgc_cell($c['slope']), tgc_cell($c['opened']); ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="cp-foot"><span id="tot"><?php echo count($courses_data); ?> courses: <?php echo $open_count; ?> open to the public, <?php echo $private_count; ?> members only</span><button type="button" class="cp-btn" id="more" hidden></button></div>
        </div>

        <?php foreach ($shelves as $s): ?>
        <section class="cp-shelf" aria-labelledby="shelf-<?php echo $s['id']; ?>">
            <div class="cp-head">
                <div><h2 id="shelf-<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['title']); ?></h2><p><?php echo htmlspecialchars($s['text']); ?></p></div>
                <button type="button" data-shelf="<?php echo $s['id']; ?>" data-title="<?php echo htmlspecialchars($s['title']); ?>" data-slugs="<?php echo htmlspecialchars(implode(' ', array_column($s['courses'], 'slug'))); ?>">See all <?php echo count($s['courses']); ?> in the list</button>
            </div>
            <div class="cp-tiles">
                <?php foreach (array_slice(array_values(array_filter($s['courses'], fn($c) => $c['image'])), 0, 4) as $c): ?>
                <a class="cp-tile" href="/courses/<?php echo htmlspecialchars($c['slug']); ?>">
                    <img src="<?php echo htmlspecialchars($c['image']); ?>" alt="<?php echo htmlspecialchars($c['name']); ?>" loading="lazy">
                    <strong><?php echo htmlspecialchars($c['name']); ?></strong>
                    <span><?php echo htmlspecialchars($c['town'] . ($c['opened'] ? ', opened ' . $c['opened'] : '')); ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endforeach; ?>

        <div class="cp-missing">
            <h2>Course not here?</h2>
            <p>We add courses one at a time. <a href="/submit-missing-course">Tell us which one you want next</a>.</p>
        </div>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script>
    (function () {
        var tbody = document.getElementById('rows');
        var data = <?php echo json_encode(array_map(fn($c) => [
            's' => $c['slug'], 'name' => $c['name'], 'town' => $c['town'], 'type' => $c['type'], 'access' => $c['access'],
            'holes' => $c['holes'], 'par' => $c['par'], 'yards' => $c['yards'], 'rating' => $c['rating'], 'slope' => $c['slope'],
            'opened' => $c['opened'], 'region' => $c['division'],
        ], $courses_data), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        var rowOf = {};
        Array.prototype.forEach.call(tbody.rows, function (tr) { rowOf[tr.getAttribute('data-slug')] = tr; });
        var state = { region: <?php echo json_encode($region); ?>, sort: 'name', dir: 1, all: false, shelf: null };
        var numeric = { holes: 1, par: 1, yards: 1, rating: 1, slope: 1, opened: 1 };
        var $ = function (id) { return document.getElementById(id); };
        var CAP = 25;

        function defaultDir(k) { return numeric[k] && k !== 'opened' ? -1 : 1; }
        function setSort(k, d) { state.sort = k; state.dir = d; $('sortm').value = k; render(); }

        document.querySelectorAll('.cp thead th').forEach(function (th) {
            th.querySelector('button').addEventListener('click', function () {
                var k = th.getAttribute('data-k');
                setSort(k, state.sort === k ? -state.dir : defaultDir(k));
            });
        });
        $('sortm').addEventListener('input', function () { setSort(this.value, defaultDir(this.value)); });
        document.querySelectorAll('.cp-seg button').forEach(function (b) {
            b.addEventListener('click', function () {
                state.region = b.getAttribute('data-r');
                document.querySelectorAll('.cp-seg button').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
                render();
            });
        });
        ['q', 'access', 'holes'].forEach(function (id) { $(id).addEventListener('input', render); });
        $('more').addEventListener('click', function () { state.all = true; render(); });
        document.querySelectorAll('[data-shelf]').forEach(function (b) {
            b.addEventListener('click', function () {
                state.shelf = { title: b.getAttribute('data-title'), slugs: b.getAttribute('data-slugs').split(' ') };
                state.all = true; render();
                $('table').scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });
        $('chip').addEventListener('click', function (e) { if (e.target.tagName === 'BUTTON') { state.shelf = null; render(); } });

        function render() {
            var q = $('q').value.trim().toLowerCase(), access = $('access').value, holes = $('holes').value;
            var list = data.filter(function (c) {
                if (state.shelf && state.shelf.slugs.indexOf(c.s) < 0) return false;
                if (state.region && c.region !== state.region) return false;
                if (q && (c.name + ' ' + c.town).toLowerCase().indexOf(q) < 0) return false;
                if (access && c.access !== access) return false;
                if (holes && (holes === '27' ? c.holes < 27 : c.holes != holes)) return false;
                return true;
            });
            var k = state.sort;
            list.sort(function (a, b) {
                var x = a[k], y = b[k];
                if (x == null || x === '') return 1;
                if (y == null || y === '') return -1;
                return (numeric[k] ? x - y : String(x).localeCompare(String(y))) * state.dir || a.name.localeCompare(b.name);
            });
            document.querySelectorAll('.cp thead th').forEach(function (th) {
                if (th.getAttribute('data-k') === k) th.setAttribute('aria-sort', state.dir > 0 ? 'ascending' : 'descending');
                else th.removeAttribute('aria-sort');
            });
            var cap = state.all || q ? list.length : CAP;
            Array.prototype.forEach.call(tbody.rows, function (tr) { tr.hidden = true; });
            var old = tbody.querySelector('.cp-empty'); if (old) old.remove();
            list.forEach(function (c, i) { var tr = rowOf[c.s]; tr.hidden = i >= cap; tbody.appendChild(tr); });
            if (!list.length) {
                var tr = document.createElement('tr'); tr.className = 'cp-empty';
                tr.innerHTML = '<td colspan="9">No courses match. Try a shorter search, or set Region to All.</td>';
                tbody.appendChild(tr);
            }
            var pub = list.filter(function (c) { return c.access === 'public'; }).length;
            var priv = list.filter(function (c) { return c.access === 'private'; }).length;
            $('tot').textContent = list.length + ' courses: ' + pub + ' open to the public, ' + priv + ' members only';
            $('more').hidden = list.length <= cap;
            $('more').textContent = 'Show all ' + list.length;
            var chip = $('chip');
            if (state.shelf) { chip.style.display = 'block'; chip.innerHTML = ''; chip.appendChild(document.createTextNode('Showing: ' + state.shelf.title + '.')); var x = document.createElement('button'); x.type = 'button'; x.textContent = 'Show all courses'; chip.appendChild(x); }
            else chip.style.display = 'none';
        }
        render();
    })();
    </script>
</body>
</html>
