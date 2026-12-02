<?php
// Enhanced SEO and performance initialization - UPDATED: Featured Reviews Section
require_once 'includes/init.php';
require_once 'includes/seo.php';

// Set up SEO for homepage
SEO::setupHomepage();

// Get latest 3 news articles dynamically
require_once 'includes/news-data.php';
$latest_articles = array_slice($articles, 0, 5);

// Get latest 3 featured courses
$featured_courses = [
    [
        'name' => 'Fall Creek Falls State Park Golf Course',
        'location' => 'Spencer, TN',
        'description' => 'Joe Lee designed championship golf course in scenic Cumberland Plateau setting',
        'image' => '/images/courses/fall-creek-falls-state-park-golf-course/1.webp',
        'features' => ['18 Holes', 'Par 72', 'Joe Lee'],
        'slug' => 'fall-creek-falls-state-park-golf-course'
    ],
    [
        'name' => 'The Links at Galloway',
        'location' => 'Memphis, TN',
        'description' => 'Historic municipal course featuring challenging greens and classic design',
        'image' => '/images/courses/the-links-at-galloway/1.webp',
        'features' => ['18 Holes', 'Par 70', 'Kevin Tucker'],
        'slug' => 'the-links-at-galloway'
    ],
    [
        'name' => 'Sweetens Cove Golf Club',
        'location' => 'South Pittsburg, TN',
        'description' => 'Audacious and unique 9-hole course gaining national recognition',
        'image' => '/images/courses/sweetens-cove-golf-club/1.jpeg',
        'features' => ['9 Holes', 'Par 36', 'King Collins'],
        'slug' => 'sweetens-cove-golf-club'
    ]
];

// Get latest featured review articles dynamically
require_once 'includes/reviews-data.php';
$featured_reviews = array_slice($reviews, 0, 3);

// Course counts for the homepage
require_once 'includes/courses-data.php';
$total_courses = count($courses_data);
$region_counts = ['West' => 0, 'Middle' => 0, 'East' => 0];
foreach ($courses_data as $c) $region_counts[$c['division']]++;

// Course of the month (edit this file each month)
require_once 'includes/course-of-the-month.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php echo SEO::generateMetaTags(); ?>
    <?php echo SEO::generateNewsKeywords(['golf', 'Tennessee', 'courses', 'reviews', 'sports', 'Nashville', 'Memphis']); ?>
    <link rel="stylesheet" href="styles.css?v=20261202">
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
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9809687352497578"
     crossorigin="anonymous"></script>
    
    <style>
        /* Homepage (2026-12 redesign). Colors and fonts come from styles.css :root. */
        .home { font-family: var(--font-body); color: var(--text); font-size: 17px; line-height: 1.55; }
        .home h1, .home h2, .home h3 { font-family: var(--font-head); font-weight: 600; color: var(--green); line-height: 1.1; margin: 0; }
        .home h2 { font-size: 30px; }
        .home a { color: var(--green); }
        .home a:focus-visible, .home button:focus-visible, .home input:focus-visible { outline: 3px solid var(--orange); outline-offset: 2px; }
        .home-wrap { max-width: 1200px; margin: 0 auto; padding-left: 24px; padding-right: 24px; }
        .home-btn { display: inline-block; font-family: var(--font-head); font-weight: 500; font-size: 17px; line-height: 1; letter-spacing: .02em; text-decoration: none; padding: 13px 20px; border-radius: 4px; border: 2px solid var(--green); background: var(--green); color: var(--white) !important; cursor: pointer; }
        .home-btn:hover { background: var(--text); border-color: var(--text); }

        .cotm { background: var(--light); border-bottom: 1px solid var(--border); }
        .cotm-inner { display: grid; grid-template-columns: minmax(0, 554px) 1fr; gap: 48px; align-items: center; padding-top: 48px; padding-bottom: 48px; }
        .cotm figure { margin: 0; }
        .cotm figure img { width: 100%; height: auto; aspect-ratio: 554 / 510; object-fit: cover; display: block; border-radius: 4px; }
        .cotm-strip { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px; }
        .cotm .cotm-strip img { aspect-ratio: 3 / 2; }
        .cotm-when { font-family: var(--font-head); font-weight: 500; font-size: 18px; line-height: 1; letter-spacing: .02em; color: var(--text); margin: 0 0 14px; padding-left: 12px; border-left: 4px solid var(--orange); }
        .cotm h1 { font-size: clamp(38px, 5vw, 60px); margin-bottom: 10px; }
        .cotm-where { margin: 0 0 18px; color: var(--muted); font-size: 18px; }
        .cotm-story { margin: 0 0 24px; max-width: 46ch; font-size: 18px; }
        .cotm-facts { display: flex; gap: 8px 36px; flex-wrap: wrap; margin: 0 0 28px; padding: 16px 0; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
        .cotm-facts dt { color: var(--muted); font-size: 15px; }
        .cotm-facts dd { margin: 0; font-family: var(--font-head); font-weight: 600; font-size: 28px; line-height: 1.1; color: var(--text); font-variant-numeric: tabular-nums; }
        .cotm-actions { display: flex; gap: 12px 20px; align-items: center; flex-wrap: wrap; }
        .cotm-actions span { color: var(--muted); font-size: 16px; }

        .find { padding-top: 40px; display: grid; grid-template-columns: 1fr auto; gap: 16px 32px; align-items: end; }
        .find h2 { margin-bottom: 6px; }
        .find p { margin: 0; color: var(--muted); }
        .find-form { display: flex; gap: 8px; }
        .find-box { position: relative; }
        .find-box input { font: inherit; font-size: 18px; padding: 11px 14px; border: 1px solid #C9CDCA; border-radius: 4px; width: 320px; max-width: 100%; }
        .find-links { grid-column: 1 / -1; display: flex; gap: 10px 24px; flex-wrap: wrap; font-weight: 600; }
        .search-results { position: absolute; top: 100%; left: 0; right: 0; background: var(--white); border: 1px solid var(--border); border-radius: 4px; max-height: 360px; overflow-y: auto; z-index: 50; display: none; margin-top: 4px; text-align: left; }
        .search-result-item { padding: 10px 14px; border-bottom: 1px solid var(--border); cursor: pointer; }
        .search-result-item:hover { background: var(--tint); }
        .search-result-item:last-child { border-bottom: 0; }
        .search-result-name { font-weight: 600; }
        .search-result-location { color: var(--muted); font-size: 15px; }
        .search-no-results { padding: 14px; color: var(--muted); }

        .home-block { padding-top: 56px; }
        .head-row { display: flex; justify-content: space-between; align-items: baseline; gap: 12px 24px; flex-wrap: wrap; margin-bottom: 18px; }
        .head-row > a { font-weight: 600; white-space: nowrap; }
        .tiles { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        .tile { text-decoration: none; color: var(--text) !important; display: block; }
        .tile img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; display: block; border-radius: 4px; background: var(--tint); }
        .tile strong { display: block; margin-top: 10px; line-height: 1.3; font-size: 18px; }
        .tile span { display: block; color: var(--muted); font-size: 16px; }
        .tile:hover strong { color: var(--green); text-decoration: underline; }

        .news-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
        .news-lead { text-decoration: none; color: var(--text) !important; background: var(--light); border-left: 4px solid var(--green); padding: 24px; align-self: start; }
        .news-lead h3 { font-size: 28px; color: var(--text); margin-bottom: 10px; }
        .news-lead:hover h3 { color: var(--green); text-decoration: underline; }
        .news-lead p { margin: 0 0 12px; }
        .news-lead time, .news-list time { display: block; color: var(--muted); font-size: 15px; }
        .news-list { list-style: none; margin: 0; padding: 0; }
        .news-list li { padding: 14px 0; border-bottom: 1px solid var(--border); }
        .news-list li:first-child { padding-top: 0; }
        .news-list a { color: var(--text); font-weight: 600; font-size: 18px; text-decoration: none; line-height: 1.35; }
        .news-list a:hover { color: var(--green); text-decoration: underline; }

        .about { display: grid; grid-template-columns: 3fr 2fr; gap: 48px; border-top: 1px solid var(--border); margin-top: 56px; padding-top: 48px; }
        .about p { margin: 12px 0 0; max-width: 60ch; }
        .signup { background: var(--tint); border-radius: 4px; padding: 24px; align-self: start; }
        .signup h2 { font-size: 24px; }
        .signup p { margin: 8px 0 14px; }
        .signup-form { display: flex; gap: 8px; flex-wrap: wrap; }
        .signup-form input { font: inherit; padding: 11px 12px; border: 1px solid #C9CDCA; border-radius: 4px; flex: 1 1 200px; }

        @media (max-width: 900px) {
            .cotm-inner { grid-template-columns: 1fr; gap: 24px; padding-top: 24px; padding-bottom: 36px; }
            .find { grid-template-columns: 1fr; }
            .find-box { flex: 1; min-width: 0; }
            .find-box input { width: 100%; }
            .tiles { grid-template-columns: repeat(2, 1fr); gap: 18px; }
            .news-grid, .about { grid-template-columns: 1fr; gap: 28px; }
        }
        @media (max-width: 400px) { .tiles { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <!-- Dynamic Navigation -->
    <?php include 'includes/navigation.php'; ?>

    <main class="home">
    <?php $cotm = $course_of_the_month; ?>
    <!-- Course of the month (edit includes/course-of-the-month.php) -->
    <section class="cotm">
        <div class="home-wrap cotm-inner">
            <figure>
                <a href="/courses/<?php echo htmlspecialchars($cotm['slug']); ?>"><img src="<?php echo htmlspecialchars($cotm['photo'][0]); ?>" alt="<?php echo htmlspecialchars($cotm['photo'][1]); ?>" width="554" height="510"></a>
                <?php if (!empty($cotm['photos_small'])): ?>
                <div class="cotm-strip">
                    <?php foreach ($cotm['photos_small'] as $ph): ?>
                    <img src="<?php echo htmlspecialchars($ph[0]); ?>" alt="<?php echo htmlspecialchars($ph[1]); ?>" loading="lazy">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </figure>
            <div>
                <p class="cotm-when">Course of the month: <?php echo htmlspecialchars($cotm['month']); ?></p>
                <h1><?php echo htmlspecialchars($cotm['name']); ?></h1>
                <p class="cotm-where"><?php echo htmlspecialchars($cotm['where']); ?></p>
                <p class="cotm-story"><?php echo htmlspecialchars($cotm['story']); ?></p>
                <dl class="cotm-facts">
                    <?php foreach ($cotm['facts'] as $label => $value): ?>
                    <div><dt><?php echo htmlspecialchars($label); ?></dt><dd><?php echo htmlspecialchars($value); ?></dd></div>
                    <?php endforeach; ?>
                </dl>
                <div class="cotm-actions">
                    <a class="home-btn" href="/courses/<?php echo htmlspecialchars($cotm['slug']); ?>">See the course</a>
                    <?php if (!empty($cotm['access'])): ?><span><?php echo htmlspecialchars($cotm['access']); ?></span><?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Find a course -->
    <section class="home-wrap find">
        <div>
            <h2>Find a course</h2>
            <p><?php echo $total_courses; ?> courses so far, from Memphis to the Tri-Cities.</p>
        </div>
        <form class="find-form" action="/courses" method="get" role="search">
            <div class="find-box">
                <input type="search" name="search" id="hero-search-input" placeholder="Course name or town" aria-label="Search courses by name or town" autocomplete="off">
                <div class="search-results" id="hero-search-results"></div>
            </div>
            <button type="submit" class="home-btn">Search</button>
        </form>
        <div class="find-links">
            <a href="/courses">All courses</a>
            <a href="/maps">Map</a>
            <?php foreach ($region_counts as $r => $n): ?>
            <a href="/courses?region=<?php echo $r; ?>"><?php echo $r; ?> Tennessee (<?php echo $n; ?>)</a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Featured courses -->
    <section class="home-wrap home-block" id="courses">
        <div class="head-row"><h2>Featured courses</h2><a href="/courses">All <?php echo $total_courses; ?> courses</a></div>
        <div class="tiles">
            <?php foreach ($featured_courses as $course):
                $town = preg_replace('/,\s*TN$/', '', $course['location']);
                list($holes, $par, $designer) = $course['features'];
            ?>
            <a class="tile" href="/courses/<?php echo htmlspecialchars($course['slug']); ?>">
                <img src="<?php echo htmlspecialchars($course['image']); ?>" alt="<?php echo htmlspecialchars($course['name']); ?>" loading="lazy">
                <strong><?php echo htmlspecialchars($course['name']); ?></strong>
                <span><?php echo htmlspecialchars($town . '. ' . $designer . ' design, ' . strtolower($holes) . ', ' . strtolower($par)); ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Golf news -->
    <section class="home-wrap home-block" id="news">
        <div class="head-row"><h2>Golf news</h2><a href="/news">All news</a></div>
        <div class="news-grid">
            <?php $lead = $latest_articles[0]; ?>
            <a class="news-lead" href="/news/<?php echo htmlspecialchars($lead['slug']); ?>">
                <h3><?php echo htmlspecialchars($lead['title']); ?></h3>
                <p><?php echo htmlspecialchars($lead['excerpt']); ?></p>
                <time datetime="<?php echo htmlspecialchars($lead['date']); ?>"><?php echo date('F j, Y', strtotime($lead['date'])); ?></time>
            </a>
            <ul class="news-list">
                <?php foreach (array_slice($latest_articles, 1) as $article): ?>
                <li><a href="/news/<?php echo htmlspecialchars($article['slug']); ?>"><?php echo htmlspecialchars($article['title']); ?></a><time datetime="<?php echo htmlspecialchars($article['date']); ?>"><?php echo date('F j, Y', strtotime($article['date'])); ?></time></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- Reviews and guides -->
    <section class="home-wrap home-block" id="reviews">
        <div class="head-row"><h2>Reviews and guides</h2><a href="/reviews">All reviews</a></div>
        <div class="tiles">
            <?php foreach ($featured_reviews as $review): ?>
            <a class="tile" href="/reviews/<?php echo htmlspecialchars($review['slug']); ?>">
                <img src="<?php echo htmlspecialchars($review['image']); ?>" alt="" loading="lazy">
                <strong><?php echo htmlspecialchars($review['title']); ?></strong>
                <span><?php echo date('F j, Y', strtotime($review['date'])); ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- About + email -->
    <section class="home-wrap about" id="about">
        <div>
            <h2>About this site</h2>
            <p>Tennessee Golf Courses is a guide to golf courses across the state. Each course page has the par, yardage, ratings, designer, photos, address and phone number, so you can decide where to play and call the pro shop.</p>
            <p>We add courses one at a time. If yours isn't here yet, <a href="/submit-missing-course">tell us which one</a>.</p>
        </div>
        <aside class="signup" id="newsletter">
            <h2>Get new courses by email</h2>
            <p>An email when we add courses or post Tennessee golf news.</p>
            <div class="signup-form">
                <input type="email" id="newsletter-email" placeholder="Email address" aria-label="Email address" required>
                <button type="button" id="newsletter-submit" class="home-btn">Subscribe</button>
            </div>
            <div id="newsletter-message" style="margin-top: 12px; display: none;"></div>
        </aside>
    </section>
    </main>

    <!-- Footer -->
    <?php include __DIR__ . '/includes/footer.php'; ?>

    <script src="/weather.js?v=6"></script>
    <script src="/script.js?v=6"></script>
    
    <script>
        // Course search: suggestions while typing; Enter or the button goes to /courses?search=
        (function () {
            var input = document.getElementById('hero-search-input');
            var box = document.getElementById('hero-search-results');
            if (!input || !box) return;
            var timer;
            function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : s; return d.innerHTML; }
            input.addEventListener('input', function () {
                clearTimeout(timer);
                var q = input.value.trim();
                if (q.length < 2) { box.style.display = 'none'; return; }
                timer = setTimeout(function () {
                    fetch('/search-courses?q=' + encodeURIComponent(q))
                        .then(function (r) { return r.json(); })
                        .then(function (list) {
                            if (!list.length) { box.innerHTML = '<div class="search-no-results">No courses match. Try a town name.</div>'; }
                            else {
                                box.innerHTML = list.map(function (c) {
                                    return '<div class="search-result-item" data-slug="' + esc(c.slug) + '"><div class="search-result-name">' + esc(c.name) + '</div><div class="search-result-location">' + esc(c.location) + '</div></div>';
                                }).join('');
                            }
                            box.style.display = 'block';
                        })
                        .catch(function () { box.style.display = 'none'; });
                }, 300);
            });
            box.addEventListener('click', function (e) {
                var item = e.target.closest('.search-result-item');
                if (item) window.location.href = '/courses/' + item.getAttribute('data-slug');
            });
            document.addEventListener('click', function (e) { if (!e.target.closest('.find-box')) box.style.display = 'none'; });
        })();
    </script>
    
    <?php echo SEO::generateStructuredData(); ?>
</body>
</html>