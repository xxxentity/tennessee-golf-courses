<?php
require_once '../includes/performance.php';
require_once '../config/database.php';
require_once '../includes/seo.php';
Performance::start();
Performance::enableCompression();

$course_slug = 'belle-meade-country-club';
$course_name = 'Belle Meade Country Club';

$course_data = [
    'name' => 'Belle Meade Country Club',
    'location' => 'Nashville, TN',
    'description' => 'Historic Donald Ross designed golf course in Nashville, TN. One of Tennessee\'s most prestigious private clubs since 1921.',
    'slug' => 'belle-meade-country-club',
    'image' => '/images/courses/belle-meade-country-club/1.jpeg',
    'holes' => 18,
    'par' => 72,
    'designer' => 'Donald Ross'
];

// Set up SEO for this course page
SEO::setupCoursePage($course_data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php echo SEO::generateMetaTags(); ?>
    <?php
    $_canonical = 'https://tennesseegolfcourses.com' . strtok($_SERVER['REQUEST_URI'], '?');
    $_canonical = rtrim($_canonical, '/');
    ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($_canonical); ?>">
    <?php echo SEO::generateNewsKeywords(['Belle Meade Country Club', 'Nashville golf', 'Donald Ross', 'private club', 'Tennessee golf', 'historic golf']); ?>
    <link rel="stylesheet" href="../styles.css?v=20261202">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&amp;family=Source+Sans+3:ital,wght@0,400;0,600;0,700;1,400&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/webp" href="/images/logos/tab-logo.webp?v=5">
    <link rel="shortcut icon" href="/images/logos/tab-logo.webp?v=5">
    
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-7VPNPCDTBP"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-7VPNPCDTBP');
    </script>
    
    <style>
        .photo-gallery {
            margin: 4rem 0;
        }
        
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
        }
        
        .gallery-item {
            height: 250px;
            width: 100%;
            object-fit: cover;
            border-radius: 15px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .gallery-item:hover {
            transform: scale(1.05);
        }
        
        .gallery-button {
            text-align: center;
            margin-top: 2rem;
        }
        
        .btn-gallery {
            background: #14624E;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-gallery:hover {
            background: #14624E;
            transform: translateY(-2px);
        }
        
        /* Modal Styles */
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
        
        .modal-title {
            font-size: 2rem;
            margin: 0;
        }
        
        .close {
            color: white;
            font-size: 3rem;
            font-weight: bold;
            cursor: pointer;
            background: none;
            border: none;
        }
        
        .close:hover {
            color: #E3E5E2;
        }
        
        .full-gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            max-height: 70vh;
            overflow-y: auto;
        }
        
        .full-gallery-item {
            height: 200px;
            background-size: cover;
            background-position: center;
            border-radius: 10px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .full-gallery-item:hover {
            transform: scale(1.05);
        }
    </style>
    
    <?php echo SEO::generateStructuredData(); ?>
    <script type="application/ld+json">
    <?php echo json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'GolfCourse',
        'name' => $course_data['name'] ?? '',
        'url' => 'https://tennesseegolfcourses.com/courses/' . ($course_slug ?? ''),
        'description' => $course_data['description'] ?? '',
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => explode(',', $course_data['location'] ?? 'Tennessee')[0],
            'addressRegion' => 'TN',
            'addressCountry' => 'US'
        ],
        'sport' => 'Golf',
        'numberOfHoles' => $course_data['holes'] ?? null,
    ]), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES); ?>
    </script>
</head>
<body>
    <!-- Dynamic Navigation -->
    <?php include '../includes/navigation.php'; ?>

    <!-- Course Hero Section -->
    <section class="course-hero" style="
        height: 60vh; 
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('../images/courses/belle-meade-country-club/1.jpeg'); 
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
            <h1 style="font-size: 3.5rem; margin-bottom: 1rem; font-weight: 700;">Belle Meade Country Club</h1>
            <p style="font-size: 1.3rem; margin-bottom: 2rem; opacity: 0.9;">Donald Ross Design • Nashville, Tennessee</p>
            <div class="course-rating" style="display: flex; align-items: center; justify-content: center; gap: 1rem; margin-bottom: 2rem;">
                <?php if ($avg_rating !== null && $total_reviews > 0): ?>
                    <div class="rating-stars" style="color: #FF8200; font-size: 1.5rem;">
                        <?php 
                        $full_stars = floor($avg_rating);
                        $half_star = ($avg_rating - $full_stars) >= 0.5;
                        
                        for ($i = 1; $i <= 5; $i++) {
                            if ($i <= $full_stars) {
                                echo '<i class="fas fa-star"></i>';
                            } elseif ($i == $full_stars + 1 && $half_star) {
                                echo '<i class="fas fa-star-half-alt"></i>';
                            } else {
                                echo '<i class="far fa-star"></i>';
                            }
                        }
                        ?>
                    </div>
                    <span class="rating-text" style="font-size: 1.2rem; font-weight: 600;"><?php echo $avg_rating; ?> / 5.0 (<?php echo $total_reviews; ?> review<?php echo $total_reviews !== 1 ? 's' : ''; ?>)</span>
                <?php else: ?>
                    <div class="no-rating">
                        <i class="fas fa-star-o" style="color: #5C6560; margin-right: 8px;"></i>
                        <span class="rating-text" style="color: #5C6560;">No ratings yet - Be the first to review!</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Course Details -->
    <section class="course-details" style="padding: 4rem 0;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
            <div class="course-info-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 3rem; margin-bottom: 4rem;">
                <div class="course-info-card" style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;"><i class="fas fa-info-circle"></i> Course Information</h3>
                    <div class="course-specs single-column" style="display: grid; grid-template-columns: 1fr; gap: 0;">
                        <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span class="spec-label" style="font-weight: 600; color: #5C6560;">Holes:</span>
                            <span class="spec-value" style="font-weight: 700; color: #14624E;">18</span>
                        </div>
                        <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span class="spec-label" style="font-weight: 600; color: #5C6560;">Par:</span>
                            <span class="spec-value" style="font-weight: 700; color: #14624E;">72</span>
                        </div>
                        <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span class="spec-label" style="font-weight: 600; color: #5C6560;">Yardage:</span>
                            <span class="spec-value" style="font-weight: 700; color: #14624E;">6,964 (Black Tees)</span>
                        </div>
                        <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span class="spec-label" style="font-weight: 600; color: #5C6560;">Designer:</span>
                            <span class="spec-value" style="font-weight: 700; color: #14624E;">Donald Ross</span>
                        </div>
                        <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span class="spec-label" style="font-weight: 600; color: #5C6560;">Opened:</span>
                            <span class="spec-value" style="font-weight: 700; color: #14624E;">1921</span>
                        </div>
                        <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span class="spec-label" style="font-weight: 600; color: #5C6560;">Type:</span>
                            <span class="spec-value" style="font-weight: 700; color: #14624E;">Private</span>
                        </div>
                        <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span class="spec-label" style="font-weight: 600; color: #5C6560;">Rating:</span>
                            <span class="spec-value" style="font-weight: 700; color: #14624E;">74.5</span>
                        </div>
                        <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.6rem 0;">
                            <span class="spec-label" style="font-weight: 600; color: #5C6560;">Slope:</span>
                            <span class="spec-value" style="font-weight: 700; color: #14624E;">140</span>
                        </div>
                    </div>
                </div>

                <div class="course-info-card" style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;"><i class="fas fa-dollar-sign"></i> Green Fees</h3>
                    <div style="background: #14624E; color: white; padding: 1.5rem; border-radius: 10px; text-align: center; margin: 1rem 0;">
                        <h4 style="margin-bottom: 0.5rem; font-size: 1.2rem;">Private Members Only</h4>
                        <p style="margin: 0; opacity: 0.9;">Exclusive club membership required</p>
                    </div>
                    <p style="text-align: center; color: #5C6560; margin-top: 1rem;">
                        Belle Meade Country Club operates as an exclusive private club serving Nashville families since 1921.
                        Contact the club directly for membership information and guest policies.
                    </p>
                </div>

                <div class="course-info-card" style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;"><i class="fas fa-map-marker-alt"></i> Location &amp; Contact</h3>
                    <p style="margin-bottom: 1rem;"><strong>Address:</strong><br>
                    815 Belle Meade Blvd<br>
                    Nashville, TN 37205</p>
                    <p style="margin-bottom: 1rem;"><strong>Phone:</strong><br>
                    <a href="tel:6153850150" style="color: #14624E;">(615) 385-0150</a></p>
                    <p style="margin-bottom: 1.5rem;"><strong>Website:</strong><br>
                    <a href="https://bellemeadecc.org" target="_blank" rel="noopener noreferrer" style="color: #14624E;">bellemeadecc.org</a></p>
                    <div class="course-map">
                        <iframe
                            src="https://maps.google.com/maps?q=815+Belle+Meade+Blvd,+Nashville,+TN+37205&t=&z=15&ie=UTF8&iwloc=&output=embed"
                            width="100%"
                            height="200"
                            style="border:0; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Belle Meade Country Club Location">
                        </iframe>
                        <div style="margin-top: 0.5rem; text-align: center;">
                            <a href="https://www.google.com/maps/dir/?api=1&destination=815+Belle+Meade+Blvd,+Nashville,+TN+37205"
                               target="_blank"
                               rel="noopener noreferrer"
                               style="font-size: 0.85rem; color: #14624E; text-decoration: none; font-weight: 500;">
                                <i class="fas fa-directions"></i> Get Directions
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tee Box Details -->
            <div class="course-info-card" style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;"><i class="fas fa-flag"></i> Tee Box Details</h3>
                <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
                    <thead>
                        <tr style="border-bottom: 2px solid #14624E;">
                            <th style="text-align: left; padding: 0.6rem 0.5rem; color: #14624E;">Tee</th>
                            <th style="text-align: right; padding: 0.6rem 0.5rem; color: #14624E;">Yardage</th>
                            <th style="text-align: right; padding: 0.6rem 0.5rem; color: #14624E;">Rating</th>
                            <th style="text-align: right; padding: 0.6rem 0.5rem; color: #14624E;">Slope</th>
                            <th style="text-align: right; padding: 0.6rem 0.5rem; color: #14624E;">Par</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid #E3E5E2;">
                            <td style="padding: 0.6rem 0.5rem; font-weight: 600; color: #1F2421;">Black</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">6,964</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">74.5</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">140</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">72</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #E3E5E2;">
                            <td style="padding: 0.6rem 0.5rem; font-weight: 600; color: #1a56db;">Blue</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">6,574</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">72.7</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">133</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">72</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #E3E5E2;">
                            <td style="padding: 0.6rem 0.5rem; font-weight: 600; color: #5C6560;">White</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">6,229</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">71.1</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">131</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">72</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #E3E5E2;">
                            <td style="padding: 0.6rem 0.5rem; font-weight: 600; color: #14624E;">Brown</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">5,775</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">68.8 / 74.9&thinsp;W</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">127 / 138&thinsp;W</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">72</td>
                        </tr>
                        <tr>
                            <td style="padding: 0.6rem 0.5rem; font-weight: 600; color: #14624E;">Green</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">5,091</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">65.4 / 70.5&thinsp;W</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">121 / 127&thinsp;W</td>
                            <td style="text-align: right; padding: 0.6rem 0.5rem; color: #1F2421;">72</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Course Description -->
            <div class="course-info-card" style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 4rem;">
                <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;"><i class="fas fa-golf-ball"></i> About Belle Meade Country Club</h3>
                <p>Belle Meade Country Club stands as Nashville's most historic and prestigious golf destination, representing over 120 years of tradition and excellence. Founded in 1901 as Nashville Golf and Country Club, the club relocated to its current Belle Meade location in 1916 and was renamed in 1921, establishing itself in one of America's most affluent neighborhoods.</p>

                <br>

                <p>The course showcases the timeless genius of Donald Ross, who completed Herbert H. Barker's original design between 1917-1921. Ross's naturalistic approach created a challenging yet fair layout that stretches 6,964 yards from the Black tees with a par of 72. The championship tees carry a course rating of 74.5 and slope of 140—among the most demanding layouts in Tennessee. Five sets of tees ranging from 5,091 to 6,964 yards accommodate players at every level.</p>
                
                <br>
                
                <p>Belle Meade has hosted numerous prestigious tournaments, including the inaugural U.S. Senior Amateur Championship in 1955, and will host both the U.S. Senior Women's Amateur (2028) and U.S. Senior Amateur (2036). The course has undergone careful renovations by Robert Trent Jones Sr., Gary Roger Baird, and Rees Jones, all designed to preserve Ross's architectural legacy while maintaining modern playability.</p>
                
                <br>
                
                <p>Located in Belle Meade, where per capita income ranks among the highest in the nation, the club embodies Southern hospitality and golf tradition. The course features signature holes like the peninsula green at the par-3 16th hole, where Richland Creek creates one of Tennessee's most dramatic and memorable golf shots, demanding both precision and courage from every golfer.</p>
            </div>

            <!-- Amenities -->
            <div class="course-info-card" style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 4rem;">
                <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;"><i class="fas fa-star"></i> Club Amenities</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin: 2rem 0; justify-items: center;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px; width: 100%;">
                        <i class="fas fa-golf-ball" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>Championship Golf</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px; width: 100%;">
                        <i class="fas fa-utensils" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>Fine Dining</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px; width: 100%;">
                        <i class="fas fa-table-tennis-paddle-ball" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>Tennis Courts</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px; width: 100%;">
                        <i class="fas fa-person-swimming" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>Swimming Pool</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px; width: 100%;">
                        <i class="fas fa-dumbbell" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>Fitness Center</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px; width: 100%;">
                        <i class="fas fa-building" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>Historic Clubhouse</span>
                    </div>
                </div>
            </div>

            
    </section>
    <!-- Photo Gallery -->
    <section class="photo-gallery">
        <div class="container">
            <div class="section-header">
                <h2>Course Gallery</h2>
                <p>Experience the beauty of Belle Meade Country Club</p>
            </div>
            <div class="gallery-grid">
                <img src="../images/courses/belle-meade-country-club/2.jpeg" alt="Belle Meade Country Club Nashville Tennessee - Historic Donald Ross designed fairway with mature oak trees, private 18-hole championship golf course established 1921" class="gallery-item">
                <img src="../images/courses/belle-meade-country-club/3.jpeg" alt="Belle Meade Country Club Nashville Tennessee - Pristine Bermuda grass putting green with strategic bunkers, exclusive private country club golf course" class="gallery-item">
                <img src="../images/courses/belle-meade-country-club/4.jpeg" alt="Belle Meade Country Club Nashville Tennessee - Championship golf course layout featuring Donald Ross architectural design, Tennessee's most prestigious private golf club" class="gallery-item">
            </div>
            <div class="gallery-button">
                <button class="btn-gallery" onclick="openGallery()">View Full Gallery (25 Photos)</button>
            </div>
        </div>
    </section>

    <!-- Share This Course Section -->
    <section class="share-course-section" style="padding: 3rem 0;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
            <div class="share-section" style="background: var(--bg-white); padding: 2rem; border-radius: 20px; box-shadow: var(--shadow-medium); text-align: center;">
                <h3 class="share-title" style="font-size: 1.3rem; color: var(--text-black); margin-bottom: 1rem;">Share This Course</h3>
                <div class="share-buttons" style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://tennesseegolfcourses.com/courses/belle-meade-country-club'); ?>" target="_blank" class="share-button facebook" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; transition: all 0.3s ease; font-weight: 500; background: #1877f2; color: white;">
                        <i class="fab fa-facebook-f"></i> Share on Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode('Check out Belle Meade Country Club'); ?>&url=<?php echo urlencode('https://tennesseegolfcourses.com/courses/belle-meade-country-club'); ?>" target="_blank" class="share-button twitter" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; transition: all 0.3s ease; font-weight: 500; background: #000000; color: white;">
                        <strong style="font-size: 1.1rem;">𝕏</strong> Share on X
                    </a>
                    <a href="mailto:?subject=<?php echo urlencode('Check out Belle Meade Country Club'); ?>&body=<?php echo urlencode('I thought you might be interested in this golf course: https://tennesseegolfcourses.com/courses/belle-meade-country-club'); ?>" class="share-button email" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; transition: all 0.3s ease; font-weight: 500; background: #5C6560; color: white;">
                        <i class="far fa-envelope"></i> Share via Email
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- Dynamic Footer -->
    <?php include '../includes/footer.php'; ?>
    
    <script>
        // Gallery Modal Functions
        function openGallery() {
            const modal = document.getElementById('galleryModal');
            const galleryGrid = document.getElementById('fullGalleryGrid');
            
            // Clear existing content
            galleryGrid.innerHTML = '';
            
            // Generate all 25 images
            
            // Alt text patterns for different image types
            function getAltText(imageIndex) {
                const courseName = 'Belle Meade Country Club';
                const location = 'Nashville, TN';
                const locationShort = 'Nashville TN';
                
                if (imageIndex <= 5) {
                    // Course overview shots
                    const overviewTexts = [
                        `${courseName} ${location} - Aerial view of championship 18-hole golf course showing signature holes and clubhouse facilities`,
                        `${courseName} ${locationShort} - Panoramic fairway view hole 7 with strategic bunkers and mature trees`,
                        `${courseName} Tennessee - Championship golf course layout showing undulating fairways and natural terrain`,
                        `${courseName} ${locationShort} - Championship golf course entrance with professional landscaping and signage`,
                        `${courseName} ${location} - Golf course overview showing scenic terrain and championship facilities`
                    ];
                    return overviewTexts[imageIndex - 1];
                } else if (imageIndex <= 10) {
                    // Signature holes
                    const holes = [6, 8, 12, 15, 18];
                    const holeIndex = imageIndex - 6;
                    const holeNum = holes[holeIndex];
                    const signatures = [
                        `${courseName} Tennessee golf course - Signature par 3 hole ${holeNum} with water hazard and bentgrass green`,
                        `${courseName} ${locationShort} - Challenging par 4 hole ${holeNum} with scenic views and strategic bunkering`,
                        `${courseName} Tennessee - Par 5 hole ${holeNum} with risk-reward layout and elevated green complex`,
                        `${courseName} ${location} - Signature hole ${holeNum} featuring championship design and natural beauty`,
                        `${courseName} Tennessee - Finishing hole ${holeNum} with dramatic approach shot and clubhouse backdrop`
                    ];
                    return signatures[holeIndex];
                } else if (imageIndex <= 15) {
                    // Greens and approaches
                    return `${courseName} ${locationShort} - Undulating putting green with championship pin positions and bentgrass surface - Image ${imageIndex}`;
                } else if (imageIndex <= 20) {
                    // Course features
                    const features = [
                        'Practice facility driving range and putting green area',
                        'Golf cart fleet and maintenance facilities',
                        'Professional golf instruction area and practice tees',
                        'Course landscaping with native Tennessee flora and water features',
                        'Golf course pro shop and equipment rental facilities'
                    ];
                    return `${courseName} Tennessee - ${features[(imageIndex - 16) % features.length]}`;
                } else {
                    // Clubhouse and amenities
                    const amenities = [
                        'Golf course clubhouse pro shop and restaurant facilities',
                        'Clubhouse dining room with scenic Tennessee views',
                        'Golf course event space and meeting facilities',
                        'Professional locker room and amenities',
                        'Golf course entrance and parking facilities'
                    ];
                    return `${courseName} ${location} - ${amenities[(imageIndex - 21) % amenities.length]}`;
                }
            }
            
            // Generate all 25 images
            for (let i = 1; i <= 25; i++) {
                const galleryItem = document.createElement('div');
                galleryItem.className = 'full-gallery-item';
                galleryItem.innerHTML = `<img src="../images/courses/belle-meade-country-club/${i}.jpeg" alt="${getAltText(i)}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; cursor: pointer;">`;
                galleryItem.onclick = () => window.open(`../images/courses/belle-meade-country-club/${i}.jpeg`, '_blank');
                galleryGrid.appendChild(galleryItem);
            }
            
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevent background scrolling
        }
        
        function closeGallery() {
            const modal = document.getElementById('galleryModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto'; // Restore scrolling
        }
        
        // Close modal when clicking outside of it
        document.getElementById('galleryModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeGallery();
            }
        });
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeGallery();
            }
        });
    </script>
</body>
</html>
