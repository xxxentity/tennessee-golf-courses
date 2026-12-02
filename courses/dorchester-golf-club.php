<?php
require_once '../includes/performance.php';
require_once '../config/database.php';
require_once '../includes/seo.php';
Performance::start();
Performance::enableCompression();

$course_slug = 'dorchester-golf-club';
$course_name = 'Dorchester Golf Club';

$course_data = [
    'name' => 'Dorchester Golf Club',
    'location' => 'Fairfield Glade, TN',
    'description' => '18-hole semi-private championship course in Fairfield Glade, TN. Bentgrass greens, tree-lined fairways, water on 8 holes, and a history as co-host of the Tennessee State Open.',
    'image' => '/images/courses/dorchester-golf-club/1.webp',
    'holes' => 18,
    'par' => 72,
    'designer' => 'N/A',
    'year_built' => 'N/A',
    'course_type' => 'Semi-Private'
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
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
            animation: fadeIn 0.3s;
        }
        .modal-content {
            max-width: 1400px;
            width: 95%;
            margin: 2rem auto;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s;
        }
        .modal-header {
            background: #14624E;
            color: white;
            padding: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .modal-title { font-size: 1.8rem; font-weight: 700; margin: 0; }
        .close {
            font-size: 2rem;
            cursor: pointer;
            background: none;
            border: none;
            color: white;
            transition: transform 0.3s;
        }
        .close:hover { transform: scale(1.2); }
        .full-gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
            padding: 2rem;
        }
        .full-gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            aspect-ratio: 4/3;
        }
        .full-gallery-item img { width: 100%; height: 100%; object-fit: cover; }
        .full-gallery-item:hover { transform: scale(1.05); box-shadow: 0 8px 25px rgba(0,0,0,0.2); }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        @media (max-width: 768px) {
            .modal-content { width: 100%; margin: 0; border-radius: 0; max-height: 100vh; }
            .full-gallery-grid { grid-template-columns: 1fr; padding: 1rem; }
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
            'streetAddress' => '576 Westchester Dr',
            'addressLocality' => 'Fairfield Glade',
            'addressRegion' => 'TN',
            'postalCode' => '38558',
            'addressCountry' => 'US'
        ],
        'telephone' => '+19314562864',
        'email' => 'info@fairfieldglade.cc',
        'sport' => 'Golf',
        'numberOfHoles' => $course_data['holes'] ?? null,
    ]), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
    </script>
</head>
<body>
    <?php include '../includes/navigation.php'; ?>

    <!-- Course Hero Section -->
    <section class="course-hero" style="
        height: 60vh;
        background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('../images/courses/dorchester-golf-club/1.webp');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        margin-top: 20px;
    ">
        <div class="course-hero-content" style="max-width: 800px; padding: 2rem;">
            <h1 style="font-size: 3.5rem; margin-bottom: 1rem; font-weight: 700;">Dorchester Golf Club</h1>
            <p style="font-size: 1.3rem; margin-bottom: 2rem; opacity: 0.9;">Semi-Private Championship Course • Fairfield Glade, Tennessee</p>
        </div>
    </section>

    <!-- Course Details -->
    <section class="course-details" style="padding: 4rem 0; background: white;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">

            <!-- Three-box row -->
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-bottom: 3rem;">

                <!-- Course Information -->
                <div style="background: #F6F7F5; border-radius: 15px; padding: 2rem; border-left: 4px solid #14624E;">
                    <h3 style="color: #14624E; margin-bottom: 1.5rem; font-size: 1.3rem;">Course Information</h3>
                    <div style="display: flex; flex-direction: column; gap: 0;">
                        <div style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span style="color: #5C6560; font-weight: 500;">Holes</span>
                            <span style="font-weight: 600; color: #14624E;">18</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span style="color: #5C6560; font-weight: 500;">Par</span>
                            <span style="font-weight: 600; color: #14624E;">72</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span style="color: #5C6560; font-weight: 500;">Yardage</span>
                            <span style="font-weight: 600; color: #14624E;">6,400</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span style="color: #5C6560; font-weight: 500;">Course Rating</span>
                            <span style="font-weight: 600; color: #14624E;">70.7</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span style="color: #5C6560; font-weight: 500;">Slope</span>
                            <span style="font-weight: 600; color: #14624E;">134</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span style="color: #5C6560; font-weight: 500;">Type</span>
                            <span style="font-weight: 600; color: #14624E;">Semi-Private</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 0.6rem 0;">
                            <span style="color: #5C6560; font-weight: 500;">Greens</span>
                            <span style="font-weight: 600; color: #14624E;">Bentgrass</span>
                        </div>
                    </div>
                </div>

                <!-- Green Fees -->
                <div style="background: #F6F7F5; border-radius: 15px; padding: 2rem; border-left: 4px solid #14624E;">
                    <h3 style="color: #14624E; margin-bottom: 1.2rem; font-size: 1.3rem;">Green Fees</h3>
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
                        <thead>
                            <tr style="background: #14624E; color: white;">
                                <th style="padding: 0.5rem 0.7rem; text-align: left;">Rate</th>
                                <th style="padding: 0.5rem 0.7rem; text-align: center;">9 Holes</th>
                                <th style="padding: 0.5rem 0.7rem; text-align: center;">18 Holes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom: 1px solid #E3E5E2;">
                                <td style="padding: 0.5rem 0.7rem; font-weight: 500;">Guest w/ Member</td>
                                <td style="padding: 0.5rem 0.7rem; text-align: center; color: #14624E; font-weight: 600;">$42</td>
                                <td style="padding: 0.5rem 0.7rem; text-align: center; color: #14624E; font-weight: 600;">$80</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #E3E5E2;">
                                <td style="padding: 0.5rem 0.7rem; font-weight: 500;">Unaccompanied</td>
                                <td style="padding: 0.5rem 0.7rem; text-align: center; color: #14624E; font-weight: 600;">$47</td>
                                <td style="padding: 0.5rem 0.7rem; text-align: center; color: #14624E; font-weight: 600;">$90</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #E3E5E2;">
                                <td style="padding: 0.5rem 0.7rem; font-weight: 500;">After 2:00 pm (18)</td>
                                <td style="padding: 0.5rem 0.7rem; text-align: center; color: #5C6560;">—</td>
                                <td style="padding: 0.5rem 0.7rem; text-align: center; color: #14624E; font-weight: 600;">$51</td>
                            </tr>
                            <tr>
                                <td style="padding: 0.5rem 0.7rem; font-weight: 500;">After 4:00 pm (9)</td>
                                <td style="padding: 0.5rem 0.7rem; text-align: center; color: #14624E; font-weight: 600;">$28</td>
                                <td style="padding: 0.5rem 0.7rem; text-align: center; color: #5C6560;">—</td>
                            </tr>
                        </tbody>
                    </table>
                    <p style="font-size: 0.82rem; color: #5C6560; margin-top: 1rem;">Cart included. Rates subject to change — contact pro shop for current pricing.</p>
                </div>

                <!-- Location & Contact -->
                <div style="background: #F6F7F5; border-radius: 15px; padding: 2rem; border-left: 4px solid #14624E;">
                    <h3 style="color: #14624E; margin-bottom: 1.5rem; font-size: 1.3rem;">Location & Contact</h3>
                    <p style="color: #5C6560; line-height: 1.7; margin-bottom: 1rem;">
                        <strong>Address:</strong><br>
                        576 Westchester Dr<br>
                        Fairfield Glade, TN 38558
                    </p>
                    <p style="color: #5C6560; margin-bottom: 0.6rem;">
                        <strong>Phone:</strong><br>
                        <a href="tel:9314562864" style="color: #14624E; font-weight: 600; text-decoration: none;">(931) 456-2864</a>
                    </p>
                    <p style="color: #5C6560; margin-bottom: 1.2rem;">
                        <strong>Email:</strong><br>
                        <a href="mailto:info@fairfieldglade.cc" style="color: #14624E; font-weight: 600;">info@fairfieldglade.cc</a>
                    </p>
                    <iframe
                        src="https://maps.google.com/maps?q=576+Westchester+Dr,+Fairfield+Glade,+TN+38558&output=embed"
                        width="100%"
                        height="150"
                        style="border: 0; border-radius: 8px; margin-bottom: 1rem;"
                        allowfullscreen=""
                        loading="lazy">
                    </iframe>
                    <a href="https://maps.google.com/maps?q=576+Westchester+Dr,+Fairfield+Glade,+TN+38558"
                       target="_blank"
                       style="display: inline-block; background: #14624E; color: white; padding: 0.6rem 1.2rem; border-radius: 25px; text-decoration: none; font-size: 0.9rem; font-weight: 500;">
                        <i class="fas fa-directions" style="margin-right: 0.4rem;"></i> Get Directions
                    </a>
                </div>

            </div>

            <!-- About & Amenities -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem; margin-bottom: 4rem;">
                <div>
                    <h2 style="color: #14624E; margin-bottom: 1.5rem;">About Dorchester Golf Club</h2>
                    <p style="font-size: 1.1rem; line-height: 1.8; color: #5C6560; margin-bottom: 1.5rem;">
                        Dorchester Golf Club occupies a well-earned place in Tennessee golf history. Situated within the Fairfield Glade resort community in the Cumberland Mountains, this 18-hole semi-private layout played host to the Tennessee State Open during the 1980s and 1990s — sharing those duties with nearby Stonehenge Golf Club — a distinction that speaks to the caliber of the course and the conditioning standards it has maintained over the decades. The tournament pedigree gives Dorchester a quiet prestige that you feel as soon as the round begins.
                    </p>
                    <p style="font-size: 1.1rem; line-height: 1.8; color: #5C6560; margin-bottom: 1.5rem;">
                        Playing to a par of 72 from 6,400 yards off the blue tees, the course carries a rating of 70.7 and a slope of 134 — numbers that accurately convey a fair but demanding test. The fairways are narrow and framed by mature Tennessee hardwoods, which means accuracy off the tee matters more than length. Water comes into play on eight of the eighteen holes, most notably on the back nine where a creek threads through three consecutive holes and demands clean, controlled golf. The bentgrass greens are the course's signature feature, providing smooth, consistent putting surfaces that reward players who hit them in the right portion.
                    </p>
                    <p style="font-size: 1.1rem; line-height: 1.8; color: #5C6560;">
                        The opening hole sets the tone immediately — water flanking both the tee box and the green makes it clear that power is secondary to precision at Dorchester. Golfers who manage the course thoughtfully, respect the water, and work the ball through the treelined corridors are rewarded with a round that feels both accomplished and scenic. Set against the backdrop of the Cumberland Plateau, Dorchester delivers the kind of golf experience that keeps players from the region coming back season after season.
                    </p>
                </div>

                <!-- Amenities -->
                <div>
                    <h3 style="color: #14624E; margin-bottom: 1.5rem;">Amenities</h3>
                    <div style="display: flex; flex-direction: column; gap: 0.6rem;">
                        <div style="display: flex; align-items: center; gap: 0.8rem; padding: 0.7rem 1rem; background: #F6F7F5; border-radius: 8px; width: 100%;">
                            <i class="fas fa-golf-ball" style="color: #14624E; width: 20px;"></i>
                            <span>Driving Range</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.8rem; padding: 0.7rem 1rem; background: #F6F7F5; border-radius: 8px; width: 100%;">
                            <i class="fas fa-flag" style="color: #14624E; width: 20px;"></i>
                            <span>Practice Putting Green</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.8rem; padding: 0.7rem 1rem; background: #F6F7F5; border-radius: 8px; width: 100%;">
                            <i class="fas fa-store" style="color: #14624E; width: 20px;"></i>
                            <span>Pro Shop</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.8rem; padding: 0.7rem 1rem; background: #F6F7F5; border-radius: 8px; width: 100%;">
                            <i class="fas fa-user-tie" style="color: #14624E; width: 20px;"></i>
                            <span>Golf Lessons</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.8rem; padding: 0.7rem 1rem; background: #F6F7F5; border-radius: 8px; width: 100%;">
                            <i class="fas fa-shopping-cart" style="color: #14624E; width: 20px;"></i>
                            <span>Club Rentals</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.8rem; padding: 0.7rem 1rem; background: #F6F7F5; border-radius: 8px; width: 100%;">
                            <i class="fas fa-utensils" style="color: #14624E; width: 20px;"></i>
                            <span>Snack Bar</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.8rem; padding: 0.7rem 1rem; background: #F6F7F5; border-radius: 8px; width: 100%;">
                            <i class="fas fa-leaf" style="color: #14624E; width: 20px;"></i>
                            <span>Bentgrass Greens</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.8rem; padding: 0.7rem 1rem; background: #F6F7F5; border-radius: 8px; width: 100%;">
                            <i class="fas fa-trophy" style="color: #14624E; width: 20px;"></i>
                            <span>Tournament History</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Photo Gallery Section -->
    <section class="photo-gallery" style="padding: 4rem 0; background: #F6F7F5;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
            <h2 style="text-align: center; margin-bottom: 3rem; color: #14624E;">Course Gallery</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
                <div class="gallery-item" style="position: relative; overflow: hidden; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); cursor: pointer;">
                    <img src="../images/courses/dorchester-golf-club/2.webp" alt="Dorchester Golf Club - Fairway" style="width: 100%; height: 250px; object-fit: cover;">
                </div>
                <div class="gallery-item" style="position: relative; overflow: hidden; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); cursor: pointer;">
                    <img src="../images/courses/dorchester-golf-club/3.webp" alt="Dorchester Golf Club - Bentgrass Green" style="width: 100%; height: 250px; object-fit: cover;">
                </div>
                <div class="gallery-item" style="position: relative; overflow: hidden; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); cursor: pointer;">
                    <img src="../images/courses/dorchester-golf-club/4.webp" alt="Dorchester Golf Club - Course View" style="width: 100%; height: 250px; object-fit: cover;">
                </div>
            </div>
            <div style="text-align: center;">
                <button onclick="openGallery()" style="background: #14624E; color: white; padding: 1rem 2rem; border: none; border-radius: 50px; font-size: 1.1rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                    <i class="fas fa-images" style="margin-right: 0.5rem;"></i> View Full Gallery (25 Photos)
                </button>
            </div>
        </div>
    </section>

    <!-- Share Section -->
    <section class="share-section" style="padding: 3rem 0; background: white;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
            <div style="text-align: center;">
                <h3 style="color: #14624E; margin-bottom: 1.5rem;">Share This Course</h3>
                <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=https://tennesseegolfcourses.com/courses/dorchester-golf-club" target="_blank" class="share-button facebook" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; font-weight: 500; background: #1877f2; color: white;">
                        <i class="fab fa-facebook-f"></i> Share on Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=Check%20out%20Dorchester%20Golf%20Club&url=https://tennesseegolfcourses.com/courses/dorchester-golf-club" target="_blank" class="share-button twitter" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; font-weight: 500; background: #000000; color: white;">
                        <strong style="font-size: 1.1rem;">𝕏</strong> Share on X
                    </a>
                    <a href="mailto:?subject=<?php echo urlencode('Check out Dorchester Golf Club'); ?>&body=<?php echo urlencode('I thought you might be interested in this golf course: https://tennesseegolfcourses.com/courses/dorchester-golf-club'); ?>" class="share-button email" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; font-weight: 500; background: #5C6560; color: white;">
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
                <h2 class="modal-title">Dorchester Golf Club - Complete Photo Gallery</h2>
                <button class="close" onclick="closeGallery()">&times;</button>
            </div>
            <div class="full-gallery-grid" id="fullGalleryGrid"></div>
        </div>
    </div>

    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>

    <script>
        function openGallery() {
            const modal = document.getElementById('galleryModal');
            const galleryGrid = document.getElementById('fullGalleryGrid');
            galleryGrid.innerHTML = '';
            for (let i = 1; i <= 25; i++) {
                const item = document.createElement('div');
                item.className = 'full-gallery-item';
                const img = document.createElement('img');
                img.src = `../images/courses/dorchester-golf-club/${i}.webp`;
                img.alt = `Dorchester Golf Club - Photo ${i}`;
                img.loading = 'lazy';
                item.appendChild(img);
                galleryGrid.appendChild(item);
            }
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeGallery() {
            document.getElementById('galleryModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('galleryModal');
            if (event.target == modal) closeGallery();
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') closeGallery();
        });
    </script>

    <script src="/script.js?v=5"></script>
</body>
</html>
