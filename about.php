<?php
require_once 'includes/init.php';
require_once 'includes/seo.php';

// Set up SEO for about page
SEO::setupAboutPage();

// Open courses on the site (same count as the homepage title)
$course_count = SEO::courseCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php echo SEO::generateMetaTags(); ?>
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
        /* About page (2026-12 redesign): plain text, facts only. */
        .ab { font-family: var(--font-body); color: var(--text); font-size: 18px; line-height: 1.6; max-width: 760px; margin: 0 auto; padding: 40px 24px 64px; }
        .ab h1, .ab h2 { font-family: var(--font-head); font-weight: 600; color: var(--green); line-height: 1.1; margin: 0; }
        .ab h1 { font-size: clamp(36px, 5vw, 52px); margin-bottom: 18px; }
        .ab h2 { font-size: 28px; margin: 40px 0 10px; }
        .ab p { margin: 0 0 14px; }
        .ab ul { margin: 0; padding-left: 22px; }
        .ab li { margin-bottom: 8px; }
        .ab a { color: var(--green); font-weight: 600; }
        .ab :focus-visible { outline: 3px solid var(--orange); outline-offset: 2px; }
    </style>
    <?php echo SEO::generateStructuredData(); ?>
</head>
<body>
    <?php include 'includes/navigation.php'; ?>

    <main class="ab">
        <h1>About Tennessee Golf Courses</h1>
        <p>Tennessee Golf Courses lists golf courses across Tennessee, public and private, with the facts you need to pick one: green fees, par, yardage, rating and slope, designer, the year it opened, address, phone, and photos where we have them. We also cover Tennessee golf news. The site is run by TGC LLC.</p>

        <h2>What's here</h2>
        <ul>
            <li><a href="/courses"><?php echo (int)$course_count; ?> courses</a> in West, Middle and East Tennessee, plus two just over the state line (Lookout Mountain, GA and Olive Branch, MS). A few closed or renamed courses stay listed with a note, for anyone looking them up.</li>
            <li><a href="/maps">A map</a> of every course, split into West, Middle and East Tennessee.</li>
            <li><a href="/news">News</a>: tournament recaps and Tennessee golf, from the Vols to the state amateur championships.</li>
            <li><a href="/reviews">Guides</a>: the best courses near Nashville, Memphis, Knoxville and Chattanooga, plus equipment picks.</li>
        </ul>

        <h2>Where the facts come from</h2>
        <p>We check each course against the club's own website and scorecard first, then scorecard sites like GolfPass and GolfNow when the club doesn't publish a number. When sources disagree and we can't settle it, we leave the number out (or show a dash) instead of guessing.</p>
        <p>Green fees change often, so call the course before you go.</p>

        <h2>Something wrong or missing?</h2>
        <p>Tell us on the <a href="/contact">contact page</a>. Course staff are welcome to send current fees, tees, scorecards and photos.</p>
    </main>

    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
