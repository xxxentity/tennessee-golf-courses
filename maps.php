<?php
require_once 'includes/init.php';
require_once 'includes/seo.php';

SEO::setupMapsPage();

require_once 'includes/courses-data.php';   // built by tools/build_courses_data.py
require_once 'includes/tn-map.php';         // built by tools/build_tn_map.py

$region = isset($_GET['region']) ? trim($_GET['region']) : '';
if (!in_array($region, ['West', 'Middle', 'East'], true)) $region = '';

$counts = ['West' => 0, 'Middle' => 0, 'East' => 0];
foreach ($courses_data as $c) $counts[$c['division']]++;

// Label position above each region (x = middle of that region's span)
$label_x = ['West' => 130, 'Middle' => 440, 'East' => 810];
$pt = fn($c) => [round(($c['lng'] - $tn_map['lng0']) * $tn_map['kx'], 1), round(($tn_map['lat0'] - $c['lat']) * $tn_map['ky'], 1)];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php echo SEO::generateMetaTags(); ?>
    <?php echo SEO::generateNewsKeywords(['golf course maps', 'Tennessee', 'interactive map', 'location finder', 'Nashville', 'Memphis', 'courses near me']); ?>
    <link rel="stylesheet" href="/styles.css?v=20261202">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&amp;family=Source+Sans+3:ital,wght@0,400;0,600;0,700;1,400&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link rel="stylesheet" href="/js/vendor/leaflet/leaflet.css">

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
        /* Maps page (2026-12 redesign) */
        .mp { font-family: var(--font-body); color: var(--text); font-size: 17px; line-height: 1.55; max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        .mp h1, .mp h2 { font-family: var(--font-head); font-weight: 600; color: var(--green); line-height: 1.1; margin: 0; }
        .mp a { color: var(--green); }
        .mp-top { padding: 40px 0 8px; }
        .mp-top h1 { font-size: clamp(36px, 5vw, 56px); }
        .mp-top p { margin: 8px 0 0; color: var(--muted); font-size: 19px; max-width: 58ch; }

        .mp-picker { margin-top: 24px; }
        .mp-picker svg { width: 100%; height: auto; display: block; overflow: visible; }
        .mp-region { cursor: pointer; outline: none; }
        .mp-region path { fill: var(--tint); stroke: var(--green); stroke-width: 2; transition: fill .15s; }
        .mp-region:hover path { fill: #D4E6DE; }
        .mp-region[aria-pressed="true"] path { fill: var(--green); }
        .mp-region:focus-visible path { stroke: var(--orange); stroke-width: 4; }
        .mp-region rect { fill: transparent; }
        .mp-picker text { font-family: var(--font-head); font-weight: 600; font-size: 26px; fill: var(--green); pointer-events: none; }
        .mp-picker text.count { font-family: var(--font-body); font-weight: 400; font-size: 18px; fill: var(--muted); }
        .mp-picker text.sel, .mp-picker text.count.sel { fill: var(--text); }
        .mp-lines { fill: none; stroke: var(--green); stroke-width: 2; stroke-dasharray: 6 5; pointer-events: none; }
        .mp-dots circle { fill: var(--green); stroke: var(--white); stroke-width: 1.2; pointer-events: none; }
        .mp-dots circle.on { fill: var(--orange); }
        .mp-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-top: 14px; flex-wrap: wrap; min-height: 48px; }
        .mp-row p { margin: 0; color: var(--muted); }
        .mp-btn { font-family: var(--font-head); font-weight: 500; font-size: 17px; line-height: 1; letter-spacing: .02em; padding: 11px 18px; border-radius: 4px; border: 2px solid var(--green); background: var(--white); color: var(--green); cursor: pointer; }
        .mp-btn:hover { background: var(--tint); }
        [hidden] { display: none !important; }

        .mp-zoom { margin-top: 20px; display: grid; grid-template-columns: 2fr 1fr; border: 2px solid var(--green); border-radius: 4px; overflow: hidden; height: 560px; }
        #map { height: 100%; z-index: 0; }
        .mp-side { border-left: 2px solid var(--green); display: flex; flex-direction: column; min-height: 0; }
        .mp-side h2 { font-size: 22px; padding: 14px 16px; background: var(--light); border-bottom: 1px solid var(--border); }
        .mp-side ol { list-style: none; margin: 0; padding: 0; overflow-y: auto; }
        .mp-side li { padding: 10px 16px; border-bottom: 1px solid var(--border); }
        .mp-side li button { all: unset; cursor: pointer; font-weight: 600; color: var(--text); }
        .mp-side li button:hover { color: var(--green); text-decoration: underline; }
        .mp-side li button:focus-visible { outline: 3px solid var(--orange); outline-offset: 2px; }
        .mp-side li span { display: block; color: var(--muted); font-size: 15px; }
        .mp-note { color: var(--muted); font-size: 15px; margin: 10px 0 0; }

        .leaflet-popup-content { font-family: var(--font-body); font-size: 15px; line-height: 1.4; margin: 12px 14px; }
        .leaflet-popup-content strong { display: block; font-size: 17px; color: var(--text); }
        .leaflet-popup-content .pop-meta { color: var(--muted); }
        .leaflet-popup-content .pop-links { margin-top: 8px; display: flex; gap: 14px; flex-wrap: wrap; font-weight: 600; }
        .leaflet-popup-content a { color: var(--green); }
        .leaflet-container a.leaflet-popup-close-button { color: var(--muted); }
        a[href^="http"].leaflet-attr-link::after, .leaflet-control-attribution a::after, .leaflet-popup-content a::after { content: none !important; }

        @media (max-width: 760px) {
            .mp-picker text { font-size: 46px; transform: translateY(14px); }
            .mp-picker text.count { display: none; }
            .mp-zoom { grid-template-columns: 1fr; height: auto; }
            #map { height: 360px; }
            .mp-side { border-left: 0; border-top: 2px solid var(--green); }
            .mp-side ol { max-height: 420px; }
        }
    </style>

    <?php echo SEO::generateStructuredData(); ?>
</head>
<body>
    <?php include 'includes/navigation.php'; ?>

    <main class="mp">
        <div class="mp-top">
            <h1>Tennessee golf course map</h1>
            <p>Tap West, Middle or East Tennessee. The map zooms to that part of the state and lists its courses.</p>
        </div>

        <div class="mp-picker">
            <svg viewBox="-6 -64 <?php echo $tn_map['w'] + 12; ?> <?php echo $tn_map['h'] + 70; ?>" role="group" aria-label="Choose a region of Tennessee">
                <?php foreach (['West', 'Middle', 'East'] as $r): ?>
                <g class="mp-region" data-r="<?php echo $r; ?>" role="button" tabindex="0" aria-pressed="<?php echo $region === $r ? 'true' : 'false'; ?>" aria-label="<?php echo $r; ?> Tennessee, <?php echo $counts[$r]; ?> courses">
                    <path d="<?php echo $tn_map[$r]; ?>"/>
                </g>
                <?php endforeach; ?>
                <path class="mp-lines" d="<?php echo $tn_map['lines']; ?>"/>
                <g class="mp-dots">
                    <?php foreach ($courses_data as $c): if ($c['lat'] === null) continue; [$x, $y] = $pt($c); ?>
                    <circle cx="<?php echo $x; ?>" cy="<?php echo $y; ?>" r="4.5" data-r="<?php echo $c['division']; ?>"/>
                    <?php endforeach; ?>
                </g>
                <?php foreach (['West', 'Middle', 'East'] as $r): ?>
                <text x="<?php echo $label_x[$r]; ?>" y="-30" text-anchor="middle" data-r="<?php echo $r; ?>"><?php echo $r; ?></text>
                <text x="<?php echo $label_x[$r]; ?>" y="-8" text-anchor="middle" class="count" data-r="<?php echo $r; ?>"><?php echo $counts[$r]; ?> courses</text>
                <?php endforeach; ?>
            </svg>
            <div class="mp-row">
                <p id="picked" aria-live="polite">Showing all of Tennessee.</p>
                <button type="button" class="mp-btn" id="reset" hidden>Show all of Tennessee</button>
            </div>
        </div>

        <div class="mp-zoom">
            <div id="map" role="region" aria-label="Map of golf courses"></div>
            <div class="mp-side">
                <h2 id="list-title">All of Tennessee: <?php echo count($courses_data); ?> courses</h2>
                <ol id="list">
                    <?php foreach ($courses_data as $c): ?>
                    <li data-slug="<?php echo htmlspecialchars($c['slug']); ?>" data-r="<?php echo $c['division']; ?>"><a href="/courses/<?php echo htmlspecialchars($c['slug']); ?>"><?php echo htmlspecialchars($c['name']); ?></a><span><?php echo htmlspecialchars($c['town'] . '. ' . $c['holes'] . ' holes' . ($c['type'] ? ', ' . strtolower($c['type']) : '')); ?></span></li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
        <p class="mp-note">Click a course in the list to find it on the map. Map data from OpenStreetMap.</p>
    </main>

    <?php include 'includes/footer.php'; ?>

    <script src="/js/vendor/leaflet/leaflet.js"></script>
    <script>
    (function () {
        var courses = <?php echo json_encode(array_values(array_map(fn($c) => [
            's' => $c['slug'], 'name' => $c['name'], 'town' => $c['town'], 'type' => $c['type'], 'holes' => $c['holes'],
            'r' => $c['division'], 'lat' => $c['lat'], 'lng' => $c['lng'], 'address' => $c['address'], 'phone' => $c['phone'],
        ], array_filter($courses_data, fn($c) => $c['lat'] !== null))), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        var $ = function (id) { return document.getElementById(id); };
        function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; }

        var map = L.map('map', { scrollWheelZoom: false, zoomSnap: 0.25 });
        map.attributionControl.setPrefix('<a href="https://leafletjs.com">Leaflet</a>');
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        var markers = {};
        courses.forEach(function (c) {
            var m = L.circleMarker([c.lat, c.lng], { radius: 7, color: '#FFFFFF', weight: 2, fillColor: '#14624E', fillOpacity: 1 });
            var links = '<a href="/courses/' + encodeURIComponent(c.s) + '">Course page</a>'
                + '<a href="https://www.google.com/maps/dir/?api=1&destination=' + encodeURIComponent(c.address) + '" target="_blank" rel="noopener">Directions</a>'
                + (c.phone ? '<a href="tel:' + esc(c.phone.replace(/[^0-9+]/g, '')) + '">' + esc(c.phone) + '</a>' : '');
            m.bindPopup('<strong>' + esc(c.name) + '</strong><div class="pop-meta">' + esc(c.town) + '. ' + esc(c.holes) + ' holes' + (c.type ? ', ' + esc(c.type.toLowerCase()) : '') + '</div><div class="pop-links">' + links + '</div>');
            m.addTo(map);
            markers[c.s] = m;
        });

        // Turn list names into buttons that open the course on the map (the course page link stays in the popup)
        document.querySelectorAll('#list li').forEach(function (li) {
            var a = li.querySelector('a'), m = markers[li.getAttribute('data-slug')];
            if (!m) return;
            var b = document.createElement('button'); b.type = 'button'; b.textContent = a.textContent;
            b.addEventListener('click', function () {
                map.setView(m.getLatLng(), Math.max(map.getZoom(), 11));
                m.openPopup();
                if (window.matchMedia('(max-width: 760px)').matches) $('map').scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
            a.replaceWith(b);
        });

        var current = '';
        function pick(r, fromLoad) {
            current = r;
            document.querySelectorAll('.mp-region').forEach(function (g) { g.setAttribute('aria-pressed', g.getAttribute('data-r') === r ? 'true' : 'false'); });
            document.querySelectorAll('.mp-picker text').forEach(function (t) { t.classList.toggle('sel', t.getAttribute('data-r') === r); });
            document.querySelectorAll('.mp-dots circle').forEach(function (d) { d.classList.toggle('on', !!r && d.getAttribute('data-r') === r); });
            var shown = 0;
            document.querySelectorAll('#list li').forEach(function (li) { var on = !r || li.getAttribute('data-r') === r; li.hidden = !on; if (on) shown++; });
            var pts = courses.filter(function (c) { return !r || c.r === r; }).map(function (c) { return [c.lat, c.lng]; });
            map.fitBounds(pts, { padding: [24, 24] });  // first: markers can't be restyled until the map has a view
            courses.forEach(function (c) {
                var on = !r || c.r === r;
                markers[c.s].setStyle({ fillOpacity: on ? 1 : 0.25, opacity: on ? 1 : 0.4 });
                if (on) markers[c.s].bringToFront();
            });
            $('list-title').textContent = (r ? r + ' Tennessee' : 'All of Tennessee') + ': ' + shown + ' courses';
            $('picked').textContent = r ? 'Showing ' + r + ' Tennessee.' : 'Showing all of Tennessee.';
            $('reset').hidden = !r;
            if (!fromLoad && history.replaceState) history.replaceState(null, '', r ? '?region=' + r : location.pathname);
        }
        document.querySelectorAll('.mp-region').forEach(function (g) {
            var r = g.getAttribute('data-r');
            g.addEventListener('click', function () { pick(current === r ? '' : r); });
            g.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); pick(current === r ? '' : r); } });
        });
        $('reset').addEventListener('click', function () { pick(''); });
        pick(<?php echo json_encode($region); ?>, true);
    })();
    </script>
</body>
</html>
