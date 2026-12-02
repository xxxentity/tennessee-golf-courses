<?php
require_once '../includes/performance.php';
require_once '../config/database.php';
require_once '../includes/seo.php';
Performance::start();
Performance::enableCompression();

$course_slug = 'forrest-crossing-golf-course';
$course_name = 'Franklin Bridge Golf Club';

$course_data = [
    'name' => 'Franklin Bridge Golf Club',
    'location' => 'Franklin, TN',
    'description' => 'Gary Roger Baird championship design in Franklin, TN. 18-hole public course with Harpeth River views and a signature island green on hole 9.',
    'image' => '/images/courses/forrest-crossing-golf-course/1.jpeg',
    'holes' => 18,
    'par' => 72,
    'designer' => 'Gary Roger Baird',
    'year_built' => 1970,
    'course_type' => 'Public'
];

SEO::setupCoursePage($course_data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php echo SEO::generateMetaTags(); ?>
    <?php
    $_canonical = 'https://tennesseegolfcourses.com' . strtok($_SERVER['REQUEST_URI'], '?');
    $_canonical = rtrim($_canonical, '/');
    ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($_canonical); ?>">
    <link rel="stylesheet" href="../styles.css?v=20261202">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&amp;family=Source+Sans+3:ital,wght@0,400;0,600;0,700;1,400&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <?php include '../includes/favicon.php'; ?>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-7VPNPCDTBP"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-7VPNPCDTBP');
    </script>

    <style>
        .course-hero {
            height: 60vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('../images/courses/forrest-crossing-golf-course/1.jpeg') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 20px;
        }
        .course-hero-content h1 { font-size: 3.5rem; margin-bottom: 1rem; font-weight: 700; }
        .course-hero-content p { font-size: 1.3rem; opacity: 0.9; }
        .photo-gallery { margin: 4rem 0; }
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
        }
        .gallery-item {
            height: 250px;
            border-radius: 15px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        .gallery-item:hover { transform: scale(1.05); }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; }
        .gallery-button { text-align: center; margin-top: 2rem; }
        .btn-gallery {
            background: #14624E; color: white; padding: 1rem 2rem;
            border: none; border-radius: 50px; font-weight: 600;
            cursor: pointer; transition: all 0.3s ease;
        }
        .btn-gallery:hover { background: #14624E; transform: translateY(-2px); }
        .modal {
            display: none; position: fixed; z-index: 9999;
            left: 0; top: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.9);
        }
        .modal.active { display: block; animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        .modal-content {
            margin: 2% auto; padding: 20px;
            width: 90%; max-width: 1200px; position: relative;
            animation: slideUp 0.3s ease;
        }
        .modal-header {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 2rem; color: white;
        }
        .modal-title { font-size: 2rem; margin: 0; }
        .close {
            color: white; font-size: 3rem; font-weight: bold;
            cursor: pointer; background: none; border: none;
        }
        .close:hover { color: #E3E5E2; }
        .full-gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem; max-height: 70vh; overflow-y: auto;
        }
        .full-gallery-item {
            aspect-ratio: 4/3;
            background-size: cover; background-position: center;
            border-radius: 10px; cursor: pointer; transition: transform 0.3s ease;
        }
        .full-gallery-item:hover { transform: scale(1.05); }
        @media (max-width: 768px) {
            .course-hero-content h1 { font-size: 2.5rem; }
        }
    </style>
    <script type="application/ld+json">
    <?php echo json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'GolfCourse',
        'name' => $course_data['name'] ?? '',
        'url' => 'https://tennesseegolfcourses.com/courses/' . ($course_slug ?? ''),
        'description' => $course_data['description'] ?? '',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => '750 Riverview Drive',
            'addressLocality' => 'Franklin',
            'addressRegion' => 'TN',
            'postalCode' => '37064',
            'addressCountry' => 'US'
        ],
        'telephone' => '+16157949400',
        'sport' => 'Golf',
        'numberOfHoles' => $course_data['holes'] ?? null,
    ]), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
    </script>
</head>
<body>
    <?php include '../includes/navigation.php'; ?>

    <section class="course-hero">
        <div class="course-hero-content">
            <h1>Franklin Bridge Golf Club</h1>
            <p>Gary Roger Baird Design &bull; Franklin, Tennessee</p>
        </div>
    </section>

    <section style="padding: 4rem 0;">
        <div class="container">

            <!-- Three-box row -->
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-bottom: 3rem;">

                <!-- Course Information -->
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;">
                        <i class="fas fa-info-circle"></i> Course Information
                    </h3>
                    <div style="display: flex; flex-direction: column; gap: 0;">
                        <div style="padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: #1F2421;">Holes:</span>
                            <span style="color: #5C6560;">18</span>
                        </div>
                        <div style="padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: #1F2421;">Par:</span>
                            <span style="color: #5C6560;">72</span>
                        </div>
                        <div style="padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: #1F2421;">Yardage:</span>
                            <span style="color: #5C6560;">6,968 yards</span>
                        </div>
                        <div style="padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: #1F2421;">Course Rating:</span>
                            <span style="color: #5C6560;">74.8</span>
                        </div>
                        <div style="padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: #1F2421;">Slope Rating:</span>
                            <span style="color: #5C6560;">135</span>
                        </div>
                        <div style="padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: #1F2421;">Designer:</span>
                            <span style="color: #5C6560;">Gary Roger Baird</span>
                        </div>
                        <div style="padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: #1F2421;">Opened:</span>
                            <span style="color: #5C6560;">1970</span>
                        </div>
                        <div style="padding: 0.6rem 0; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: #1F2421;">Type:</span>
                            <span style="color: #5C6560;">Public</span>
                        </div>
                    </div>
                </div>

                <!-- Green Fees -->
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;">
                        <i class="fas fa-dollar-sign"></i> Green Fees
                    </h3>
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.95rem;">
                        <thead>
                            <tr style="background: #F6F7F5;">
                                <th style="padding: 0.5rem; text-align: left; border-bottom: 2px solid #14624E;"></th>
                                <th style="padding: 0.5rem; text-align: center; border-bottom: 2px solid #14624E;">Weekday</th>
                                <th style="padding: 0.5rem; text-align: center; border-bottom: 2px solid #14624E;">Weekend</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="padding: 0.5rem; border-bottom: 1px solid #E3E5E2; font-weight: 600;">18 Holes</td>
                                <td style="padding: 0.5rem; text-align: center; border-bottom: 1px solid #E3E5E2;">~$65</td>
                                <td style="padding: 0.5rem; text-align: center; border-bottom: 1px solid #E3E5E2;">~$75</td>
                            </tr>
                            <tr>
                                <td style="padding: 0.5rem; font-weight: 600;">Twilight</td>
                                <td style="padding: 0.5rem; text-align: center;" colspan="2">Call for availability</td>
                            </tr>
                        </tbody>
                    </table>
                    <p style="font-size: 0.85rem; color: #5C6560; margin-top: 0.75rem;">Cart included. Rates approximate — call or visit website for current pricing.</p>
                </div>

                <!-- Location & Contact -->
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;">
                        <i class="fas fa-map-marker-alt"></i> Location &amp; Contact
                    </h3>
                    <p><strong>Address:</strong><br>750 Riverview Drive<br>Franklin, TN 37064</p>
                    <p><strong>Phone:</strong><br><a href="tel:+16157949400" style="color: #14624E;">(615) 794-9400</a></p>
                    <p><strong>Website:</strong><br><a href="https://franklinbridgegolf.com" target="_blank" rel="noopener" style="color: #14624E;">franklinbridgegolf.com</a></p>
                    <iframe
                        src="https://maps.google.com/maps?q=750+Riverview+Drive,+Franklin,+TN+37064&t=&z=15&ie=UTF8&iwloc=&output=embed"
                        width="100%" height="180" style="border:0; border-radius: 8px; margin-top: 0.75rem;" loading="lazy">
                    </iframe>
                    <p style="margin-top: 0.5rem;">
                        <a href="https://maps.google.com/maps?q=750+Riverview+Drive,+Franklin,+TN+37064" target="_blank" rel="noopener" style="color: #14624E;">
                            <i class="fas fa-directions"></i> Get Directions
                        </a>
                    </p>
                </div>
            </div>

            <!-- About + Amenities -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem;">
                <div>
                    <h2 style="color: #14624E; margin-bottom: 1.5rem;">About Franklin Bridge Golf Club</h2>
                    <p style="font-size: 1.05rem; line-height: 1.8; color: #1F2421; margin-bottom: 1.2rem;">
                        Franklin Bridge Golf Club is a public 18-hole championship course set along the banks of the Harpeth River in Franklin, Tennessee. Originally opened in 1970 as Forrest Crossing Golf Course, the layout was designed by Gary Roger Baird, ASGCA, and stretches to 6,968 yards from the tips with a slope rating of 135. The course underwent a name change to The Crossing in September 2022 before being rebranded as Franklin Bridge Golf Club under new ownership — though the layout and challenge remain as formidable as ever.
                    </p>
                    <p style="font-size: 1.05rem; line-height: 1.8; color: #1F2421; margin-bottom: 1.2rem;">
                        The Harpeth River is the defining feature of the course, weaving alongside nine of the eighteen holes and creating constant strategic demands from tee to green. Water comes into play throughout the round, rewarding precise ball-striking and punishing errant approaches. The signature moment arrives at the par-4 ninth hole, where an island green demands a bold, accurate approach shot — one of the most talked-about holes in Middle Tennessee golf.
                    </p>
                    <p style="font-size: 1.05rem; line-height: 1.8; color: #1F2421;">
                        Located just minutes from downtown Franklin in one of Tennessee's fastest-growing counties, Franklin Bridge Golf Club offers a rare blend of challenging championship golf and natural scenery within easy reach of the Nashville metro. Holes 16 and 18 have earned particular recognition for their difficulty and finishing drama, making Franklin Bridge a course that demands respect from the first tee to the final putt.
                    </p>
                </div>

                <div>
                    <h3 style="color: #14624E; margin-bottom: 1rem;">Amenities</h3>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                        <div style="width: 100%; padding: 0.5rem 0; border-bottom: 1px solid #E3E5E2; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-store" style="color: #14624E; width: 20px;"></i> Pro Shop
                        </div>
                        <div style="width: 100%; padding: 0.5rem 0; border-bottom: 1px solid #E3E5E2; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-golf-ball" style="color: #14624E; width: 20px;"></i> Driving Range
                        </div>
                        <div style="width: 100%; padding: 0.5rem 0; border-bottom: 1px solid #E3E5E2; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-circle" style="color: #14624E; width: 20px;"></i> Practice Putting Green
                        </div>
                        <div style="width: 100%; padding: 0.5rem 0; border-bottom: 1px solid #E3E5E2; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-car" style="color: #14624E; width: 20px;"></i> Golf Carts
                        </div>
                        <div style="width: 100%; padding: 0.5rem 0; border-bottom: 1px solid #E3E5E2; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-calendar-check" style="color: #14624E; width: 20px;"></i> Online Tee Times
                        </div>
                        <div style="width: 100%; padding: 0.5rem 0; border-bottom: 1px solid #E3E5E2; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-users" style="color: #14624E; width: 20px;"></i> Tournament Hosting
                        </div>
                        <div style="width: 100%; padding: 0.5rem 0; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-water" style="color: #14624E; width: 20px;"></i> Harpeth River Views
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Photo Gallery -->
    <section class="photo-gallery">
        <div class="container">
            <div class="section-header">
                <h2>Course Gallery</h2>
                <p>Experience the beauty of Franklin Bridge Golf Club</p>
            </div>
            <div class="gallery-grid">
                <div class="gallery-item" onclick="openGallery()">
                    <img src="../images/courses/forrest-crossing-golf-course/2.jpeg" alt="Franklin Bridge Golf Club fairway view" loading="lazy">
                </div>
                <div class="gallery-item" onclick="openGallery()">
                    <img src="../images/courses/forrest-crossing-golf-course/3.jpeg" alt="Franklin Bridge Golf Club Harpeth River hole" loading="lazy">
                </div>
                <div class="gallery-item" onclick="openGallery()">
                    <img src="../images/courses/forrest-crossing-golf-course/4.jpeg" alt="Franklin Bridge Golf Club course view" loading="lazy">
                </div>
            </div>
            <div class="gallery-button">
                <button class="btn-gallery" onclick="openGallery()">View Full Gallery</button>
            </div>
        </div>
    </section>

    <!-- Full Gallery Modal -->
    <div id="galleryModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Franklin Bridge Golf Club — Photo Gallery</h2>
                <button class="close" onclick="closeGallery()">&times;</button>
            </div>
            <div class="full-gallery-grid" id="fullGalleryGrid"></div>
        </div>
    </div>

    <!-- Share This Course -->
    <section style="padding: 3rem 0;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
            <div style="background: white; padding: 2rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center;">
                <h3 style="font-size: 1.3rem; color: #1F2421; margin-bottom: 1rem;">Share This Course</h3>
                <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://tennesseegolfcourses.com/courses/forrest-crossing-golf-course'); ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; font-weight: 500; background: #1877f2; color: white;">
                        <i class="fab fa-facebook-f"></i> Share on Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode('Check out Franklin Bridge Golf Club in Franklin, Tennessee'); ?>&url=<?php echo urlencode('https://tennesseegolfcourses.com/courses/forrest-crossing-golf-course'); ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; font-weight: 500; background: #000; color: white;">
                        <strong style="font-size: 1.1rem;">𝕏</strong> Share on X
                    </a>
                    <a href="mailto:?subject=<?php echo urlencode('Check out Franklin Bridge Golf Club'); ?>&body=<?php echo urlencode('I thought you might be interested in this golf course: https://tennesseegolfcourses.com/courses/forrest-crossing-golf-course'); ?>" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; font-weight: 500; background: #5C6560; color: white;">
                        <i class="far fa-envelope"></i> Share via Email
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php include '../includes/footer.php'; ?>

    <script src="/script.js?v=5"></script>
    <script>
        const galleryImages = [
            '../images/courses/forrest-crossing-golf-course/1.jpeg',
            '../images/courses/forrest-crossing-golf-course/2.jpeg',
            '../images/courses/forrest-crossing-golf-course/3.jpeg',
            '../images/courses/forrest-crossing-golf-course/4.jpeg',
        ];

        function openGallery() {
            const modal = document.getElementById('galleryModal');
            const grid = document.getElementById('fullGalleryGrid');
            grid.innerHTML = galleryImages.map(src =>
                `<div class="full-gallery-item" style="background-image: url('${src}');" onclick="window.open('${src}', '_blank')"></div>`
            ).join('');
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeGallery() {
            document.getElementById('galleryModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        document.getElementById('galleryModal').addEventListener('click', function(e) {
            if (e.target === this) closeGallery();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeGallery();
        });
    </script>
</body>
</html>
