<?php
// Determine if this is a main site page (should show weather bar)
$current_page = $_SERVER['REQUEST_URI'];

$is_individual_course = (strpos($current_page, '/courses/') === 0 && $current_page !== '/courses/');

$course_slug = null;
if ($is_individual_course) {
    $course_slug = substr($current_page, 9);
    if (strpos($course_slug, '?') !== false) {
        $course_slug = substr($course_slug, 0, strpos($course_slug, '?'));
    }
    if (strpos($course_slug, '/') !== false) {
        $course_slug = substr($course_slug, 0, strpos($course_slug, '/'));
    }
}

$is_main_page = (
    $current_page === '/' ||
    strpos($current_page, '/courses') === 0 ||
    strpos($current_page, '/reviews') === 0 ||
    strpos($current_page, '/news') === 0 ||
    strpos($current_page, '/about') === 0 ||
    strpos($current_page, '/contact') === 0
);
?>

<?php if ($is_main_page): ?>
<!-- Weather Bar -->
<div class="weather-bar" style="transition: transform 0.3s ease; text-align: center !important;">
    <div class="weather-container" style="display: flex !important; justify-content: center !important; align-items: center !important; width: 100% !important; text-align: center !important;">
        <div class="weather-info" style="display: flex !important; justify-content: center !important; align-items: center !important; gap: 20px !important; text-align: center !important;">
            <div class="current-time" style="text-align: center !important;">
                <span id="current-datetime">Loading...</span>
            </div>
            <div class="weather-data" style="display: flex !important; justify-content: center !important; align-items: center !important; gap: 10px !important; text-align: center !important;">
                <span class="weather-label" id="weather-location">Nashville, TN:</span>
                <span id="weather-temp">--°F</span>
                <span id="weather-precip-section">
                    <span class="weather-separator">|</span>
                    <span class="weather-label">Precip:</span>
                    <span id="weather-precip">--%</span>
                </span>
                <span class="weather-separator">|</span>
                <span class="weather-label">Wind:</span>
                <span id="weather-wind">-- mph</span>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Header -->
<?php
$nav_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (!function_exists('tgc_nav_current')) {
function tgc_nav_current($prefix, $path) {
    if ($prefix === '/') return ($path === '/' || $path === '/index.php' || $path === '/index') ? ' aria-current="page"' : '';
    return (strpos($path, $prefix) === 0) ? ' aria-current="page"' : '';
}
}
?>
<header class="tgc-header">
    <div class="tgc-header-inner">
        <a href="/" class="tgc-logo"><img src="/images/logos/logo.svg" alt="Tennessee Golf Courses" width="90" height="60"></a>
        <button class="tgc-menu-btn" type="button" aria-expanded="false" aria-controls="tgc-nav">Menu</button>
        <nav class="tgc-nav" id="tgc-nav" aria-label="Main">
            <ul>
                <li><a href="/"<?php echo tgc_nav_current('/', $nav_path); ?>>Home</a></li>
                <li><a href="/courses"<?php echo tgc_nav_current('/courses', $nav_path); ?>>Courses</a></li>
                <li><a href="/maps"<?php echo tgc_nav_current('/maps', $nav_path); ?>>Maps</a></li>
                <li><a href="/news"<?php echo tgc_nav_current('/news', $nav_path); ?>>News</a></li>
                <li><a href="/reviews"<?php echo tgc_nav_current('/reviews', $nav_path); ?>>Reviews</a></li>
                <li><a href="/tournaments"<?php echo tgc_nav_current('/tournaments', $nav_path); ?>>Tournaments</a></li>
                <li><a href="/about"<?php echo tgc_nav_current('/about', $nav_path); ?>>About</a></li>
                <li><a href="/contact"<?php echo tgc_nav_current('/contact', $nav_path); ?>>Contact</a></li>
            </ul>
        </nav>
    </div>
</header>
<script>
(function () {
    var btn = document.querySelector('.tgc-menu-btn'), nav = document.getElementById('tgc-nav');
    if (!btn || !nav) return;
    btn.addEventListener('click', function () {
        var open = nav.classList.toggle('open');
        btn.setAttribute('aria-expanded', open);
        btn.textContent = open ? 'Close' : 'Menu';
    });
})();
</script>

<?php
require_once __DIR__ . '/cookie-consent.php';
?>

<style>
/* Site header (2026-12 redesign). New class names so the old .header/.nav-* rules don't apply. */
html, body { overflow-x: clip !important; }
body { padding-top: 0 !important; }
.weather-bar { position: relative !important; top: auto !important; transform: none !important; }
.tgc-header { position: sticky; top: 0; z-index: 1000; background: #FFFFFF; border-bottom: 1px solid #E3E5E2; }
.tgc-header-inner { max-width: 1200px; margin: 0 auto; padding: 0 24px; height: 80px; display: flex; align-items: center; justify-content: space-between; position: relative; }
.tgc-logo img { height: 60px; width: auto; display: block; }
.tgc-nav ul { list-style: none; margin: 0; padding: 0; display: flex; gap: 24px; }
.tgc-nav a { display: block; padding: 8px 0; font-family: 'Oswald', 'Arial Narrow', sans-serif; font-weight: 500; font-size: 17px; line-height: 1; letter-spacing: .02em; color: #1F2421; text-decoration: none; }
.tgc-nav a:hover { color: #14624E; }
.tgc-nav a[aria-current] { color: #14624E; box-shadow: inset 0 -3px 0 #FF8200; }
.tgc-nav a::before, .tgc-nav a::after { content: none !important; }
.tgc-menu-btn { display: none; font-family: 'Oswald', 'Arial Narrow', sans-serif; font-weight: 500; font-size: 17px; line-height: 1; background: #FFFFFF; color: #14624E; border: 2px solid #14624E; border-radius: 4px; padding: 9px 14px; cursor: pointer; }
.tgc-menu-btn:focus-visible, .tgc-nav a:focus-visible { outline: 3px solid #FF8200; outline-offset: 2px; }
@media (max-width: 900px) {
    .tgc-header-inner { height: 68px; padding: 0 20px; }
    .tgc-logo img { height: 48px; }
    .tgc-menu-btn { display: block; }
    .tgc-nav { display: none; position: absolute; top: 100%; left: 0; right: 0; background: #FFFFFF; border-bottom: 2px solid #14624E; max-height: calc(100vh - 68px); overflow-y: auto; }
    .tgc-nav.open { display: block; }
    .tgc-nav ul { flex-direction: column; gap: 0; padding: 4px 20px 12px; }
    .tgc-nav li + li { border-top: 1px solid #E3E5E2; }
    .tgc-nav a { padding: 14px 0; font-size: 19px; }
    .tgc-nav a[aria-current] { box-shadow: inset 4px 0 0 #FF8200; padding-left: 12px; }
}
</style>

<?php if ($is_main_page): ?>
<!-- Weather Scripts -->
<?php if ($is_individual_course && $course_slug): ?>
<script src="/course-weather.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (window.initializeCourseWeather) {
            window.initializeCourseWeather('<?php echo htmlspecialchars($course_slug); ?>');
        }
    });
</script>
<?php else: ?>
<script src="/weather.js"></script>
<?php endif; ?>
<script src="/script.js?v=<?php echo time(); ?>"></script>
<?php endif; ?>
