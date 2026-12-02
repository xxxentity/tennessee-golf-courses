<?php
/**
 * Shared course page layout (2026-12 redesign).
 *
 * A course page is two lines:
 *     $course_slug = 'bear-trace-at-tims-ford';
 *     require __DIR__ . '/../includes/course-page.php';
 * and its facts live in data/courses/<slug>.json. Sections with no data are left out.
 * Check the JSON with: python3 tools/check_course_data.py
 * Keep this file PHP 7.4 compatible (the server's minimum).
 */
require_once __DIR__ . '/performance.php';
require_once __DIR__ . '/seo.php';
Performance::start();

$tgc_json = __DIR__ . '/../data/courses/' . basename($course_slug) . '.json';
$c = is_file($tgc_json) ? json_decode(file_get_contents($tgc_json), true) : null;
if (!is_array($c)) {
    http_response_code(500);
    error_log('course-page: missing or invalid ' . $tgc_json);
    echo 'This course page is being updated. Please check back soon.';
    return;
}

// Small helpers
if (!function_exists('tgc_e')) {
    function tgc_e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
    function tgc_num($v) { return is_numeric($v) && $v >= 1000 ? number_format($v) : (string)$v; }
    function tgc_tee_color($name) {
        $colors = ['gold' => '#D4A017', 'blue' => '#1E5AA8', 'white' => '#FFFFFF', 'red' => '#C0392B', 'black' => '#1F2421',
                   'green' => '#14624E', 'silver' => '#A8A9AD', 'yellow' => '#F1C40F', 'orange' => '#FF8200', 'gray' => '#8A8F8C',
                   'grey' => '#8A8F8C', 'purple' => '#6C3483', 'copper' => '#B87333', 'tan' => '#C8A97E', 'maroon' => '#7B241C', 'pink' => '#E89BB5', 'brown' => '#7A5230'];
        $key = strtolower(trim(strtok($name, ' /')));
        return $colors[$key] ?? null;
    }
}

$slug     = basename($course_slug);
$name     = $c['name'];
$courses  = $c['courses'] ?? [];
$multi    = count($courses) > 1;
$photos   = $c['photos'] ?? null;
$img_base = '/images/courses/' . $slug . '/';
$hero     = $photos ? $img_base . '1.' . $photos['ext'] : null;

// Region and nearby courses, from the generated list of all courses
require __DIR__ . '/courses-data.php';
$me = null;
foreach ($courses_data as $row) { if ($row['slug'] === $slug) { $me = $row; break; } }
$region = $me['division'] ?? null;
$nearby = [];
if ($me && $me['lat'] !== null) {
    foreach ($courses_data as $row) {
        if ($row['slug'] === $slug || $row['lat'] === null || $row['access'] === 'closed') continue;
        $dlat = deg2rad($row['lat'] - $me['lat']);
        $dlng = deg2rad($row['lng'] - $me['lng']);
        $a = sin($dlat / 2) ** 2 + cos(deg2rad($me['lat'])) * cos(deg2rad($row['lat'])) * sin($dlng / 2) ** 2;
        $row['miles'] = 3958.8 * 2 * asin(sqrt($a));
        $nearby[] = $row;
    }
    usort($nearby, function ($x, $y) { return $x['miles'] <=> $y['miles']; });
    $nearby = array_slice($nearby, 0, 4);
}

// SEO
$first = $courses[0] ?? [];
SEO::setTitle($name . ' Golf Course - ' . $c['town'] . ', TN');
SEO::setDescription($c['description'] ?? $c['summary'] ?? $name);
SEO::setKeywords([$name, $c['town'] . ' golf', 'Tennessee golf course', $c['designer'] ?? 'golf course']);
SEO::setCanonicalUrl('https://tennesseegolfcourses.com/courses/' . $slug);
if ($hero) SEO::setOgImage($hero);
SEO::setPageType('article');
SEO::addBreadcrumb('Home', '/');
SEO::addBreadcrumb('Golf Courses', '/courses');
SEO::addBreadcrumb($name);
SEO::generateBreadcrumbStructuredData();
$schema = ['@context' => 'https://schema.org', '@type' => 'GolfCourse', 'name' => $name,
           'url' => 'https://tennesseegolfcourses.com/courses/' . $slug, 'description' => $c['description'] ?? $c['summary'] ?? null];
if (!empty($c['address'])) {
    $parts = array_map('trim', explode(',', $c['address']));
    $statezip = explode(' ', end($parts));
    $schema['address'] = ['@type' => 'PostalAddress', 'streetAddress' => $parts[0], 'addressLocality' => $parts[count($parts) - 2] ?? $c['town'],
                          'addressRegion' => $statezip[0] ?? 'TN', 'postalCode' => $statezip[1] ?? null, 'addressCountry' => 'US'];
}
if (!empty($c['phone'])) $schema['telephone'] = $c['phone'];
if ($me && $me['lat'] !== null) $schema['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => $me['lat'], 'longitude' => $me['lng']];
if ($hero) $schema['image'] = 'https://tennesseegolfcourses.com' . $hero;
SEO::addStructuredData(array_filter($schema, function ($v) { return $v !== null; }));

// Key numbers under the title
$keys = [];
if ($multi) {
    $keys['Courses'] = count($courses);
    $keys['Holes'] = array_sum(array_map(function ($x) { return $x['holes'] ?? 0; }, $courses));
} else {
    if (!empty($first['par'])) $keys['Par'] = $first['par'];
    if (!empty($first['yards'])) $keys['Yards'] = tgc_num($first['yards']);
    if (!empty($first['slope'])) $keys['Slope'] = $first['slope'];
}
if (!empty($c['key_price'])) $keys[$c['key_price']['label']] = $c['key_price']['value'];

$fees = $c['fees'] ?? null;
$membership = $c['membership'] ?? null;
$has_contact = !empty($c['address']) || !empty($c['phone']) || !empty($c['website']);
$share_text = $name . ' in ' . $c['town'] . ', Tennessee';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo SEO::generateMetaTags(); ?>
    <link rel="stylesheet" href="/styles.css?v=20261202">
    <link rel="stylesheet" href="/course-page.css?v=1">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&amp;family=Source+Sans+3:ital,wght@0,400;0,600;0,700;1,400&amp;display=swap" rel="stylesheet">
    <?php include __DIR__ . '/favicon.php'; ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-7VPNPCDTBP"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-7VPNPCDTBP');
    </script>
    <?php echo SEO::generateStructuredData(); ?>
</head>
<body>
<?php include __DIR__ . '/navigation.php'; ?>

<main class="cpg">
    <p class="cpg-crumbs"><a href="/courses">Courses</a><?php if ($region): ?> / <a href="/courses?region=<?php echo tgc_e($region); ?>"><?php echo tgc_e($region); ?> Tennessee</a><?php endif; ?></p>

    <?php if (!empty($c['notice'])): ?>
    <div class="cpg-notice" role="note"><?php echo $c['notice']; ?></div>
    <?php endif; ?>

    <div class="cpg-title">
        <div>
            <h1><?php echo tgc_e($name); ?></h1>
            <?php if (!empty($c['summary'])): ?><p class="cpg-sub"><?php echo tgc_e($c['summary']); ?></p><?php endif; ?>
        </div>
        <?php if ($keys): ?>
        <dl class="cpg-keys">
            <?php foreach ($keys as $k => $v): ?><div><dt><?php echo tgc_e($k); ?></dt><dd><?php echo tgc_e($v); ?></dd></div><?php endforeach; ?>
        </dl>
        <?php endif; ?>
    </div>

    <?php if ($photos): $alts = $photos['alts'] ?? []; $alt = function ($i) use ($alts, $name, $photos) { return $alts[(string)$i] ?? ($name . ', photo ' . $i . ' of ' . $photos['count']); }; ?>
    <div class="cpg-photos<?php echo $photos['count'] < 3 ? ' one' : ''; ?>">
        <button type="button" class="cpg-ph big" data-i="1"><img src="<?php echo tgc_e($hero); ?>" alt="<?php echo tgc_e($alt(1)); ?>" fetchpriority="high"></button>
        <?php if ($photos['count'] >= 3): ?>
        <button type="button" class="cpg-ph" data-i="2"><img src="<?php echo tgc_e($img_base . '2.' . $photos['ext']); ?>" alt="<?php echo tgc_e($alt(2)); ?>" loading="lazy"></button>
        <div class="cpg-ph-last">
            <button type="button" class="cpg-ph" data-i="3"><img src="<?php echo tgc_e($img_base . '3.' . $photos['ext']); ?>" alt="<?php echo tgc_e($alt(3)); ?>" loading="lazy"></button>
            <button type="button" class="cpg-btn line cpg-all" data-i="1">See all <?php echo (int)$photos['count']; ?> photos</button>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="cpg-boxes<?php echo ($fees || $membership) ? '' : ' two'; ?>">
        <section class="cpg-box">
            <h2>Course information</h2>
            <?php if ($multi): ?>
            <div class="cpg-seg" role="group" aria-label="Course">
                <?php foreach ($courses as $i => $x): ?><button type="button" aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>" data-panel="info-<?php echo $i; ?>"><?php echo tgc_e($x['name']); ?></button><?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php foreach ($courses as $i => $x): ?>
            <dl class="cpg-spec" id="info-<?php echo $i; ?>"<?php echo $i > 0 ? ' hidden' : ''; ?>>
                <?php if (!empty($x['holes'])): ?><div><dt>Holes</dt><dd><?php echo (int)$x['holes']; ?></dd></div><?php endif; ?>
                <?php if (!empty($x['par'])): ?><div><dt>Par</dt><dd><?php echo tgc_e($x['par']); ?></dd></div><?php endif; ?>
                <?php if (!empty($x['yards'])): ?><div><dt>Yardage</dt><dd><?php echo tgc_num($x['yards']) . (!empty($x['yards_tee']) ? ' (' . tgc_e($x['yards_tee']) . ')' : ''); ?></dd></div><?php endif; ?>
                <?php if (!empty($x['rating']) || !empty($x['slope'])): ?><div><dt>Rating / slope</dt><dd><?php echo tgc_e(($x['rating'] ?? '–') . ' / ' . ($x['slope'] ?? '–')); ?></dd></div><?php endif; ?>
                <?php $des = $x['designer'] ?? $c['designer'] ?? null; if ($des): ?><div><dt>Designer</dt><dd><?php echo tgc_e($des); ?></dd></div><?php endif; ?>
                <?php $op = $x['opened'] ?? $c['opened'] ?? null; if ($op): ?><div><dt>Opened</dt><dd><?php echo tgc_e($op); ?></dd></div><?php endif; ?>
                <?php if (!empty($c['type'])): ?><div><dt>Type</dt><dd><?php echo tgc_e($c['type']); ?></dd></div><?php endif; ?>
            </dl>
            <?php endforeach; ?>
        </section>

        <?php if ($fees): ?>
        <section class="cpg-box">
            <h2><?php echo tgc_e($fees['title'] ?? 'Green fees'); ?></h2>
            <?php $tables = $fees['tables'] ?? []; if (count($tables) > 1): ?>
            <div class="cpg-seg" role="group" aria-label="Rates">
                <?php foreach ($tables as $i => $t): ?><button type="button" aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>" data-panel="fees-<?php echo $i; ?>"><?php echo tgc_e($t['label']); ?></button><?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php foreach ($tables as $i => $t): ?>
            <table class="cpg-fees" id="fees-<?php echo $i; ?>"<?php echo $i > 0 ? ' hidden' : ''; ?>>
                <?php if (count($tables) === 1 && !empty($t['label'])): ?><caption><?php echo tgc_e($t['label']); ?></caption><?php endif; ?>
                <?php if (!empty($t['columns'])): ?><thead><tr><th><span class="sr">Rate</span></th><?php foreach ($t['columns'] as $col): ?><th><?php echo tgc_e($col); ?></th><?php endforeach; ?></tr></thead><?php endif; ?>
                <tbody>
                    <?php foreach ($t['rows'] as $r): ?>
                    <tr><td><?php echo tgc_e($r[0]); ?></td><?php for ($j = 1; $j < count($r); $j++): ?><?php echo $r[$j] === '' ? '<td class="na">&ndash;</td>' : '<td>' . tgc_e($r[$j]) . '</td>'; ?><?php endfor; ?></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endforeach; ?>
            <?php if (!empty($fees['note'])): ?><p class="cpg-small"><?php echo tgc_e($fees['note']); ?></p><?php endif; ?>
        </section>
        <?php elseif ($membership): ?>
        <section class="cpg-box">
            <h2><?php echo tgc_e($membership['title'] ?? 'Membership'); ?></h2>
            <?php foreach ($membership['text'] ?? [] as $p): ?><p><?php echo $p; ?></p><?php endforeach; ?>
            <?php if (!empty($membership['items'])): ?>
            <dl class="cpg-spec"><?php foreach ($membership['items'] as $it): ?><div><dt><?php echo tgc_e($it[0]); ?></dt><dd><?php echo tgc_e($it[1]); ?></dd></div><?php endforeach; ?></dl>
            <?php endif; ?>
        </section>
        <?php endif; ?>

        <?php if ($has_contact): ?>
        <section class="cpg-box cpg-contact">
            <h2><?php echo tgc_e($c['contact_title'] ?? 'Location and contact'); ?></h2>
            <?php if (!empty($c['address'])): $ap = array_map('trim', explode(',', $c['address'], 2)); ?>
            <p><strong>Address</strong><?php echo tgc_e($ap[0]); ?><?php if (isset($ap[1])): ?><br><?php echo tgc_e($ap[1]); ?><?php endif; ?></p>
            <?php endif; ?>
            <?php if (!empty($c['phone'])): ?><p><strong><?php echo tgc_e($c['phone_label'] ?? 'Phone'); ?></strong><a href="tel:<?php echo tgc_e(preg_replace('/[^0-9+]/', '', $c['phone'])); ?>"><?php echo tgc_e($c['phone']); ?></a></p><?php endif; ?>
            <?php foreach ($c['extra_phones'] ?? [] as $ph): ?><p><strong><?php echo tgc_e($ph[0]); ?></strong><a href="tel:<?php echo tgc_e(preg_replace('/[^0-9+]/', '', $ph[1])); ?>"><?php echo tgc_e($ph[1]); ?></a></p><?php endforeach; ?>
            <?php if (!empty($c['website'])): ?><p><strong>Website</strong><a href="<?php echo tgc_e($c['website']['url']); ?>" rel="noopener"><?php echo tgc_e($c['website']['label']); ?></a></p><?php endif; ?>
            <?php if (!empty($c['address'])): ?><a class="cpg-btn" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?php echo urlencode($c['address']); ?>" rel="noopener">Get directions</a><?php endif; ?>
        </section>
        <?php endif; ?>
    </div>

    <?php $with_tees = array_values(array_filter($courses, function ($x) { return !empty($x['tees']); })); if ($with_tees): ?>
    <section class="cpg-tees">
        <h2>Tees</h2>
        <?php foreach ($with_tees as $x): ?>
        <?php if ($multi): ?><h3><?php echo tgc_e($x['name']); ?></h3><?php endif; ?>
        <?php
        // Only show columns that have at least one value
        $tnames = ['yards' => 'Yards', 'rating' => 'Rating', 'slope' => 'Slope', 'par' => 'Par'];
        $tcols = [];
        foreach ($tnames as $k => $label) {
            foreach ($x['tees'] as $t) { if (isset($t[$k]) && $t[$k] !== '') { $tcols[] = $k; break; } }
        }
        ?>
        <div class="cpg-scroll">
        <table>
            <thead><tr><th>Tee</th><?php foreach ($tcols as $k): ?><th><?php echo $tnames[$k]; ?></th><?php endforeach; ?></tr></thead>
            <tbody>
                <?php foreach ($x['tees'] as $t): $col = tgc_tee_color($t['tee']); ?>
                <tr>
                    <td><?php if ($col): ?><span class="cpg-dot" style="background:<?php echo $col; ?>"></span><?php endif; ?><?php echo tgc_e($t['tee']); ?></td>
                    <?php foreach ($tcols as $k): ?>
                    <?php echo isset($t[$k]) && $t[$k] !== '' && $t[$k] !== null ? '<td>' . tgc_e($k === 'yards' ? tgc_num($t[$k]) : $t[$k]) . '</td>' : '<td class="na">&ndash;</td>'; ?>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endforeach; ?>
    </section>
    <?php endif; ?>

    <?php if (!empty($c['about']) || !empty($c['amenities'])): ?>
    <div class="cpg-about<?php echo empty($c['amenities']) ? ' solo' : ''; ?>">
        <?php if (!empty($c['about'])): ?>
        <section>
            <h2>About <?php echo tgc_e($name); ?></h2>
            <?php foreach ($c['about'] as $p): ?><p><?php echo $p; ?></p><?php endforeach; ?>
        </section>
        <?php endif; ?>
        <?php if (!empty($c['amenities'])): ?>
        <aside>
            <h2><?php echo tgc_e($c['amenities_title'] ?? 'At the course'); ?></h2>
            <ul><?php foreach ($c['amenities'] as $a): ?><li><?php echo tgc_e($a); ?></li><?php endforeach; ?></ul>
        </aside>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="cpg-share">
        <button type="button" class="cpg-btn line" id="cpg-share">Share this course</button>
        <div class="cpg-share-menu" id="cpg-share-menu" hidden>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://tennesseegolfcourses.com/courses/' . $slug); ?>" target="_blank" rel="noopener">Facebook</a>
            <a href="https://x.com/intent/post?url=<?php echo urlencode('https://tennesseegolfcourses.com/courses/' . $slug); ?>&amp;text=<?php echo urlencode($share_text); ?>" target="_blank" rel="noopener">X</a>
            <a href="mailto:?subject=<?php echo rawurlencode($share_text); ?>&amp;body=<?php echo rawurlencode('https://tennesseegolfcourses.com/courses/' . $slug); ?>">Email</a>
            <button type="button" id="cpg-copy">Copy link</button>
        </div>
    </div>

    <?php if ($nearby): ?>
    <section class="cpg-nearby">
        <div class="cpg-head"><h2>Courses near <?php echo tgc_e($name); ?></h2><a href="/maps<?php echo $region ? '?region=' . tgc_e($region) : ''; ?>">See them on the map</a></div>
        <div class="cpg-tiles">
            <?php foreach ($nearby as $n): ?>
            <a class="cpg-tile" href="/courses/<?php echo tgc_e($n['slug']); ?>">
                <?php if ($n['image']): ?><img src="<?php echo tgc_e($n['image']); ?>" alt="<?php echo tgc_e($n['name']); ?>" loading="lazy"><?php endif; ?>
                <strong><?php echo tgc_e($n['name']); ?></strong>
                <span><?php echo tgc_e($n['town'] . '. ' . ($n['type'] ? $n['type'] . ', ' : '') . $n['holes'] . ' holes'); ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php if ($photos): ?>
<dialog class="cpg-box-view" id="cpg-view" aria-label="Photos">
    <div class="cpg-view-bar"><span id="cpg-count"></span><span><button type="button" id="cpg-prev">Previous</button> <button type="button" id="cpg-next">Next</button> <button type="button" id="cpg-close">Close</button></span></div>
    <img id="cpg-big" alt="">
</dialog>
<?php endif; ?>

<?php include __DIR__ . '/footer.php'; ?>

<script>
(function () {
    // Season / course buttons switch which panel shows
    document.querySelectorAll('.cpg-seg').forEach(function (seg) {
        seg.addEventListener('click', function (e) {
            var b = e.target.closest('button'); if (!b) return;
            seg.querySelectorAll('button').forEach(function (x) {
                var on = x === b; x.setAttribute('aria-pressed', on ? 'true' : 'false');
                document.getElementById(x.getAttribute('data-panel')).hidden = !on;
            });
        });
    });

    // Share: the phone's own share menu when there is one, otherwise a small menu
    var shareBtn = document.getElementById('cpg-share'), menu = document.getElementById('cpg-share-menu');
    var url = 'https://tennesseegolfcourses.com/courses/<?php echo tgc_e($slug); ?>';
    shareBtn.addEventListener('click', function () {
        if (navigator.share) { navigator.share({ title: <?php echo json_encode($name, JSON_HEX_TAG); ?>, text: <?php echo json_encode($share_text, JSON_HEX_TAG); ?>, url: url }).catch(function () {}); return; }
        menu.hidden = !menu.hidden;
    });
    document.getElementById('cpg-copy').addEventListener('click', function () {
        var b = this;
        (navigator.clipboard ? navigator.clipboard.writeText(url) : Promise.reject()).then(function () { b.textContent = 'Link copied'; }, function () { prompt('Copy this link:', url); });
    });

    <?php if ($photos): ?>
    // Photo viewer
    var view = document.getElementById('cpg-view'), big = document.getElementById('cpg-big');
    var total = <?php echo (int)$photos['count']; ?>, ext = <?php echo json_encode($photos['ext']); ?>, base = <?php echo json_encode($img_base); ?>, n = 1;
    var alts = <?php echo json_encode((object)($photos['alts'] ?? []), JSON_HEX_TAG); ?>, name = <?php echo json_encode($name, JSON_HEX_TAG); ?>;
    function show(i) {
        n = ((i - 1) % total + total) % total + 1;
        big.src = base + n + '.' + ext;
        big.alt = alts[n] || (name + ', photo ' + n + ' of ' + total);
        document.getElementById('cpg-count').textContent = 'Photo ' + n + ' of ' + total;
    }
    document.querySelectorAll('[data-i]').forEach(function (b) {
        b.addEventListener('click', function () { show(+b.getAttribute('data-i')); if (view.showModal) view.showModal(); else view.setAttribute('open', ''); });
    });
    document.getElementById('cpg-next').addEventListener('click', function () { show(n + 1); });
    document.getElementById('cpg-prev').addEventListener('click', function () { show(n - 1); });
    document.getElementById('cpg-close').addEventListener('click', function () { view.close ? view.close() : view.removeAttribute('open'); });
    view.addEventListener('click', function (e) { if (e.target === view) view.close(); });
    document.addEventListener('keydown', function (e) {
        if (!view.open) return;
        if (e.key === 'ArrowRight') show(n + 1);
        if (e.key === 'ArrowLeft') show(n - 1);
    });
    <?php endif; ?>
})();
</script>
</body>
</html>
