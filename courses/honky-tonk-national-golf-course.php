<?php
require_once '../includes/performance.php';
require_once '../config/database.php';
require_once '../includes/seo.php';
Performance::start();
Performance::enableCompression();

$course_slug = 'honky-tonk-national-golf-course';
$course_name = 'Honky Tonk National Golf Course';

$course_data = [
    'name' => 'Honky Tonk National Golf Course',
    'location' => 'Sparta, TN',
    'description' => 'Peter Jacobsen & Jim Hardy championship design in Sparta, Tennessee. 18 holes playing 6,900 yards with seven tee options overlooking Center Hill Lake.',
    'image' => '/images/courses/honky-tonk-national-golf-course/1.webp',
    'holes' => 18,
    'par' => 72,
    'designer' => 'Peter Jacobsen & Jim Hardy',
    'year_built' => 2023,
    'course_type' => 'Private'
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
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
        }
        .modal-content {
            margin: 2% auto;
            padding: 20px;
            width: 90%;
            max-width: 1200px;
            position: relative;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            color: white;
        }
        .modal-title { font-size: 2rem; margin: 0; }
        .close {
            color: white;
            font-size: 3rem;
            font-weight: bold;
            cursor: pointer;
            background: none;
            border: none;
        }
        .close:hover { color: #E3E5E2; }
        .full-gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            max-height: 70vh;
            overflow-y: auto;
        }
        .full-gallery-item {
            aspect-ratio: 4/3;
            background-size: cover;
            background-position: center;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.3s ease;
            overflow: hidden;
        }
        .full-gallery-item:hover { transform: scale(1.05); }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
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
            'streetAddress' => '235 Harbour Greens Place',
            'addressLocality' => 'Sparta',
            'addressRegion' => 'TN',
            'postalCode' => '38583',
            'addressCountry' => 'US'
        ],
        'telephone' => '+19317618124',
        'sport' => 'Golf',
        'numberOfHoles' => $course_data['holes'] ?? null,
    ]), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
    </script>
</head>
<body>
    <?php include '../includes/navigation.php'; ?>

    <!-- Hero -->
    <section style="height: 60vh; background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('../images/courses/honky-tonk-national-golf-course/1.webp') center/cover; display: flex; align-items: center; justify-content: center; text-align: center; color: white; margin-top: 20px;">
        <div>
            <h1 style="font-size: 3.5rem; margin-bottom: 1rem; font-weight: 700;">Honky Tonk National Golf Course</h1>
            <p style="font-size: 1.3rem; opacity: 0.9;">Private Club &bull; Sparta, Tennessee</p>
        </div>
    </section>

    <!-- Course Details -->
    <section style="padding: 4rem 0;">
        <div class="container">

            <!-- Three Boxes -->
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-bottom: 3rem;">

                <!-- Course Information -->
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;"><i class="fas fa-info-circle"></i> Course Information</h3>
                    <div style="display: flex; flex-direction: column; gap: 0;">
                        <div style="padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: #5C6560;">Holes</span>
                            <span style="font-weight: 700; color: #14624E;">18</span>
                        </div>
                        <div style="padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: #5C6560;">Par</span>
                            <span style="font-weight: 700; color: #14624E;">72</span>
                        </div>
                        <div style="padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: #5C6560;">Yardage</span>
                            <span style="font-weight: 700; color: #14624E;">6,900</span>
                        </div>
                        <div style="padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: #5C6560;">Designer</span>
                            <span style="font-weight: 700; color: #14624E;">Jacobsen &amp; Hardy</span>
                        </div>
                        <div style="padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: #5C6560;">Opened</span>
                            <span style="font-weight: 700; color: #14624E;">2023</span>
                        </div>
                        <div style="padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: #5C6560;">Tee Options</span>
                            <span style="font-weight: 700; color: #14624E;">Seven</span>
                        </div>
                        <div style="padding: 0.6rem 0; display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: #5C6560;">Type</span>
                            <span style="font-weight: 700; color: #14624E;">Private</span>
                        </div>
                    </div>
                </div>

                <!-- Membership -->
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;"><i class="fas fa-users"></i> Membership</h3>
                    <div style="background: #14624E; color: white; padding: 1.5rem; border-radius: 10px; text-align: center; margin: 1rem 0;">
                        <h4 style="margin-bottom: 0.5rem; font-size: 1.2rem;">Private Members Only</h4>
                        <p style="margin: 0; opacity: 0.9;">Membership required for play</p>
                    </div>
                    <p style="text-align: center; color: #5C6560; margin-top: 1rem; font-size: 0.95rem;">
                        Honky Tonk National operates as a private club overlooking Center Hill Lake. Contact the club directly for membership information and guest policies.
                    </p>
                    <p style="text-align: center; margin-top: 1rem;">
                        <a href="tel:+19317618124" style="color: #14624E; font-weight: 600;">(931) 761-8124</a>
                    </p>
                </div>

                <!-- Location & Contact -->
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;"><i class="fas fa-map-marker-alt"></i> Location &amp; Contact</h3>
                    <p><strong>Address:</strong><br>235 Harbour Greens Place<br>Sparta, TN 38583</p>
                    <p><strong>Phone:</strong><br><a href="tel:+19317618124" style="color: #14624E;">(931) 761-8124</a></p>
                    <p><strong>Website:</strong><br><a href="https://www.honkytonknationalgolf.com" target="_blank" rel="noopener noreferrer" style="color: #14624E;">honkytonknationalgolf.com</a></p>
                    <iframe
                        src="https://maps.google.com/maps?q=235+Harbour+Greens+Place+Sparta+TN+38583&t=&z=15&ie=UTF8&iwloc=&output=embed"
                        width="100%"
                        height="180"
                        style="border:0; border-radius: 8px; margin-top: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.1);"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Honky Tonk National Golf Course Location">
                    </iframe>
                    <div style="margin-top: 0.5rem; text-align: center;">
                        <a href="https://www.google.com/maps/dir/?api=1&destination=235+Harbour+Greens+Place+Sparta+TN+38583"
                           target="_blank"
                           rel="noopener noreferrer"
                           style="font-size: 0.85rem; color: #14624E; text-decoration: none; font-weight: 500;">
                            <i class="fas fa-directions"></i> Get Directions
                        </a>
                    </div>
                </div>
            </div>

            <!-- About + Amenities -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem; margin-bottom: 3rem;">

                <!-- About -->
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;"><i class="fas fa-golf-ball"></i> About Honky Tonk National Golf Course</h3>
                    <p>Honky Tonk National Golf Course is a championship private club perched above the waters of Center Hill Lake in Sparta, Tennessee. Designed by the team of PGA professional Peter Jacobsen and golf instructor Jim Hardy, the course opened in 2023 and plays 6,900 yards with a par of 72. Seven tee options — with slope ratings ranging from 109 to 130 and course ratings from 62.9 to 73.1 — make the course accessible to players of all skill levels while preserving genuine championship challenge from the back.</p>

                    <br>

                    <p>Jacobsen and Hardy's design philosophy emphasizes natural terrain over manufactured difficulty. The routing flows through rolling Middle Tennessee hillsides with dramatic elevation changes and panoramic vistas of Center Hill Lake visible from multiple holes. The variety of terrain ensures that no two holes feel alike, with the lake views adding a distinctive visual dimension to the round that's unusual for an inland Tennessee course.</p>

                    <br>

                    <p>The course follows USGA rules with thoughtful local modifications and includes a full practice facility, pro shop, bar and restaurant, and on-site lodging for extended stays. The lodging component makes Honky Tonk National a natural destination for golf trips and group outings, combining the privacy of a member club with the infrastructure for overnight guests.</p>

                    <br>

                    <p>As a relatively new course opened in 2023, Honky Tonk National represents a significant investment in the Sparta area's golf scene, drawing players from across Middle Tennessee and beyond. The Jacobsen-Hardy design pedigree and the dramatic lake setting give it a profile well beyond a typical rural Tennessee course. Contact the club directly for current membership opportunities and guest access information.</p>
                </div>

                <!-- Amenities -->
                <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;"><i class="fas fa-star"></i> Amenities</h3>
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        <div style="width: 100%; display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #F6F7F5; border-radius: 10px;">
                            <i class="fas fa-golf-ball" style="color: #14624E; font-size: 1.1rem;"></i>
                            <span>Championship Golf</span>
                        </div>
                        <div style="width: 100%; display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #F6F7F5; border-radius: 10px;">
                            <i class="fas fa-layer-group" style="color: #14624E; font-size: 1.1rem;"></i>
                            <span>Seven Tee Options</span>
                        </div>
                        <div style="width: 100%; display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #F6F7F5; border-radius: 10px;">
                            <i class="fas fa-shopping-cart" style="color: #14624E; font-size: 1.1rem;"></i>
                            <span>Pro Shop</span>
                        </div>
                        <div style="width: 100%; display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #F6F7F5; border-radius: 10px;">
                            <i class="fas fa-utensils" style="color: #14624E; font-size: 1.1rem;"></i>
                            <span>Bar &amp; Restaurant</span>
                        </div>
                        <div style="width: 100%; display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #F6F7F5; border-radius: 10px;">
                            <i class="fas fa-bed" style="color: #14624E; font-size: 1.1rem;"></i>
                            <span>On-Site Lodging</span>
                        </div>
                        <div style="width: 100%; display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #F6F7F5; border-radius: 10px;">
                            <i class="fas fa-water" style="color: #14624E; font-size: 1.1rem;"></i>
                            <span>Center Hill Lake Views</span>
                        </div>
                        <div style="width: 100%; display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #F6F7F5; border-radius: 10px;">
                            <i class="fas fa-mountain" style="color: #14624E; font-size: 1.1rem;"></i>
                            <span>Elevation Changes</span>
                        </div>
                        <div style="width: 100%; display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: #F6F7F5; border-radius: 10px;">
                            <i class="fas fa-calendar-alt" style="color: #14624E; font-size: 1.1rem;"></i>
                            <span>Group Events</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Photo Gallery -->
            <div style="margin-bottom: 3rem;">
                <div class="section-header">
                    <h2>Course Gallery</h2>
                    <p>Experience the beauty of Honky Tonk National Golf Course</p>
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem; margin-top: 1.5rem;">
                    <img src="../images/courses/honky-tonk-national-golf-course/1.webp" alt="Honky Tonk National Golf Course Sparta TN - panoramic view overlooking Center Hill Lake" style="height: 250px; width: 100%; object-fit: cover; border-radius: 15px; cursor: pointer; transition: transform 0.3s ease;" onclick="openGallery()" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    <img src="../images/courses/honky-tonk-national-golf-course/2.webp" alt="Honky Tonk National Golf Course Sparta TN - rolling fairway on Jacobsen & Hardy 2023 design" style="height: 250px; width: 100%; object-fit: cover; border-radius: 15px; cursor: pointer; transition: transform 0.3s ease;" onclick="openGallery()" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                    <img src="../images/courses/honky-tonk-national-golf-course/3.webp" alt="Honky Tonk National Golf Course Sparta TN - elevated tee box with lake view on 6,900-yard private course" style="height: 250px; width: 100%; object-fit: cover; border-radius: 15px; cursor: pointer; transition: transform 0.3s ease;" onclick="openGallery()" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                </div>
                <div style="text-align: center; margin-top: 2rem;">
                    <button onclick="openGallery()" style="background: #14624E; color: white; padding: 1rem 2rem; border: none; border-radius: 50px; font-weight: 600; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.background='#14624E'" onmouseout="this.style.background='#14624E'">View Full Gallery (25 Photos)</button>
                </div>
            </div>

            <!-- Share This Course -->
            <div style="background: white; padding: 2rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; margin-bottom: 3rem;">
                <h3 style="font-size: 1.3rem; color: #14624E; margin-bottom: 1rem;">Share This Course</h3>
                <div style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://tennesseegolfcourses.com/courses/honky-tonk-national-golf-course'); ?>" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; font-weight: 500; background: #1877f2; color: white;">
                        <i class="fab fa-facebook-f"></i> Share on Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode('Check out Honky Tonk National Golf Course in Sparta, Tennessee'); ?>&url=<?php echo urlencode('https://tennesseegolfcourses.com/courses/honky-tonk-national-golf-course'); ?>" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; font-weight: 500; background: #000000; color: white;">
                        <strong style="font-size: 1.1rem;">&#x1D54F;</strong> Share on X
                    </a>
                    <a href="mailto:?subject=<?php echo urlencode('Check out Honky Tonk National Golf Course'); ?>&body=<?php echo urlencode('I thought you might be interested in this golf course: https://tennesseegolfcourses.com/courses/honky-tonk-national-golf-course'); ?>" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; font-weight: 500; background: #5C6560; color: white;">
                        <i class="far fa-envelope"></i> Share via Email
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- Full Gallery Modal -->
    <div id="galleryModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Honky Tonk National Golf Course &mdash; Full Gallery</h2>
                <button class="close" onclick="closeGallery()">&times;</button>
            </div>
            <div class="full-gallery-grid" id="fullGalleryGrid"></div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script src="/script.js?v=5"></script>
    <script>
        const galleryImages = Array.from({length: 25}, (_, i) => ({
            src: `../images/courses/honky-tonk-national-golf-course/${i + 1}.webp`,
            alt: `Honky Tonk National Golf Course Sparta TN - photo ${i + 1}`
        }));

        function openGallery() {
            const modal = document.getElementById('galleryModal');
            const grid = document.getElementById('fullGalleryGrid');
            grid.innerHTML = '';
            galleryImages.forEach(img => {
                const item = document.createElement('div');
                item.className = 'full-gallery-item';
                item.innerHTML = `<img src="${img.src}" alt="${img.alt}" loading="lazy" style="width:100%;height:100%;object-fit:cover;">`;
                item.onclick = () => window.open(img.src, '_blank');
                grid.appendChild(item);
            });
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeGallery() {
            document.getElementById('galleryModal').style.display = 'none';
            document.body.style.overflow = 'auto';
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
