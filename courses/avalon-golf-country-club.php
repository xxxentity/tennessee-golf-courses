<?php
require_once '../includes/performance.php';
require_once '../config/database.php';
require_once '../includes/seo.php';
Performance::start();
Performance::enableCompression();

$course_slug = 'avalon-golf-country-club';
$course_name = 'Avalon Golf & Country Club';

$course_data = [
    'name' => 'Avalon Golf & Country Club',
    'location' => 'Lenoir City, TN',
    'description' => 'Joseph L. Lee designed semi-private golf course in Lenoir City, TN. Experience championship golf with Primo Zoysia greens and breathtaking natural beauty.',
    'image' => '/images/courses/avalon-golf-country-club/1.jpeg',
    'holes' => 18,
    'par' => 72,
    'designer' => 'Joseph L. Lee',
    'year_built' => 1997,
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
    <?php echo $debug_info; ?>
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
        /* Enhanced Star Rating Styles */
        .star-rating {
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        
        .star-rating label {
            padding: 5px;
            -webkit-text-stroke: 1px #E3E5E2;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .star-rating label:hover {
            filter: brightness(1.2);
        }
        
        /* Mobile-friendly tap targets */
        @media (max-width: 768px) {
            .star-rating label {
                font-size: 2.5rem !important;
                padding: 8px;
            }
            
            .star-rating {
                gap: 12px !important;
            }
            
            .rating-text {
                display: block;
                margin-top: 10px !important;
                margin-left: 0 !important;
            }
        }
        
        /* Reply system styles */
        .reply-button {
            background: transparent;
            color: #14624E;
            border: 1px solid #14624E;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }
        
        .reply-button:hover {
            background: #14624E;
            color: white;
        }
        
        .reply-form {
            margin-top: 1rem;
            padding-left: 2rem;
            border-left: 3px solid #E3E5E2;
        }
        
        .replies-container {
            margin-top: 1rem;
            padding-left: 2rem;
            border-left: 3px solid #F6F7F5;
        }
        
        .reply-item {
            background: #F6F7F5;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 0.8rem;
        }
        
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
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('../images/courses/avalon-golf-country-club/1.jpeg'); 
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
            <h1 style="font-size: 3.5rem; margin-bottom: 1rem; font-weight: 700;">Avalon Golf & Country Club</h1>
            <p style="font-size: 1.3rem; margin-bottom: 2rem; opacity: 0.9;">Joseph L. Lee Design • Lenoir City, Tennessee</p>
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
            <div class="course-info-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-bottom: 4rem;">

                <!-- Box 1: Course Information -->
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
                            <span class="spec-value" style="font-weight: 700; color: #14624E;">6,764</span>
                        </div>
                        <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span class="spec-label" style="font-weight: 600; color: #5C6560;">Designer:</span>
                            <span class="spec-value" style="font-weight: 700; color: #14624E;">Joseph L. Lee</span>
                        </div>
                        <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span class="spec-label" style="font-weight: 600; color: #5C6560;">Opened:</span>
                            <span class="spec-value" style="font-weight: 700; color: #14624E;">1997</span>
                        </div>
                        <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span class="spec-label" style="font-weight: 600; color: #5C6560;">Type:</span>
                            <span class="spec-value" style="font-weight: 700; color: #14624E;">Semi-Private</span>
                        </div>
                        <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px solid #E3E5E2;">
                            <span class="spec-label" style="font-weight: 600; color: #5C6560;">Rating:</span>
                            <span class="spec-value" style="font-weight: 700; color: #14624E;">72.0</span>
                        </div>
                        <div class="spec-item" style="display: flex; justify-content: space-between; padding: 0.6rem 0;">
                            <span class="spec-label" style="font-weight: 600; color: #5C6560;">Slope:</span>
                            <span class="spec-value" style="font-weight: 700; color: #14624E;">128</span>
                        </div>
                    </div>
                </div>

                <!-- Box 2: Green Fees -->
                <div class="course-info-card" style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;"><i class="fas fa-dollar-sign"></i> Green Fees</h3>
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
                        <thead>
                            <tr style="border-bottom: 2px solid #14624E;">
                                <th style="text-align: left; padding: 0.5rem 0; color: #14624E;"></th>
                                <th style="text-align: right; padding: 0.5rem 0.25rem; color: #14624E;">Mon/Tue</th>
                                <th style="text-align: right; padding: 0.5rem 0.25rem; color: #14624E;">Wed/Thu</th>
                                <th style="text-align: right; padding: 0.5rem 0.25rem; color: #14624E;">Fri–Sun</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom: 1px solid #E3E5E2;">
                                <td style="padding: 0.5rem 0; color: #5C6560;">18 Holes w/ Cart</td>
                                <td style="text-align: right; padding: 0.5rem 0.25rem; font-weight: 700; color: #14624E;">$55</td>
                                <td style="text-align: right; padding: 0.5rem 0.25rem; font-weight: 700; color: #14624E;">$68</td>
                                <td style="text-align: right; padding: 0.5rem 0.25rem; font-weight: 700; color: #14624E;">$85</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #E3E5E2;">
                                <td style="padding: 0.5rem 0; color: #5C6560;">9 Holes w/ Cart</td>
                                <td style="text-align: right; padding: 0.5rem 0.25rem; font-weight: 700; color: #14624E;">$35</td>
                                <td style="text-align: right; padding: 0.5rem 0.25rem; font-weight: 700; color: #14624E;">$40</td>
                                <td style="text-align: right; padding: 0.5rem 0.25rem; font-weight: 700; color: #14624E;">$45</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #E3E5E2;">
                                <td style="padding: 0.5rem 0; color: #5C6560;">Senior / Junior 18</td>
                                <td style="text-align: right; padding: 0.5rem 0.25rem; font-weight: 700; color: #14624E;">$50</td>
                                <td style="text-align: right; padding: 0.5rem 0.25rem; font-weight: 700; color: #14624E;">$50</td>
                                <td style="text-align: right; padding: 0.5rem 0.25rem; color: #5C6560;">—</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #E3E5E2;">
                                <td style="padding: 0.5rem 0; color: #5C6560;">Twilight (after 4pm)</td>
                                <td style="text-align: right; padding: 0.5rem 0.25rem; color: #5C6560;">—</td>
                                <td style="text-align: right; padding: 0.5rem 0.25rem; font-weight: 700; color: #14624E;">$50</td>
                                <td style="text-align: right; padding: 0.5rem 0.25rem; font-weight: 700; color: #14624E;">$60</td>
                            </tr>
                            <tr>
                                <td style="padding: 0.5rem 0; color: #5C6560;">Military / First Resp.</td>
                                <td colspan="3" style="text-align: right; padding: 0.5rem 0.25rem; font-weight: 700; color: #14624E;">$50 all days</td>
                            </tr>
                        </tbody>
                    </table>
                    <p style="font-size: 0.8rem; color: #5C6560; margin-top: 1rem; font-style: italic;">Cart required except twilight &bull; Soft spikes only &bull; Rates subject to change</p>
                </div>

                <!-- Box 3: Location & Contact -->
                <div class="course-info-card" style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;"><i class="fas fa-map-marker-alt"></i> Location &amp; Contact</h3>
                    <p style="margin-bottom: 1rem;"><strong>Address:</strong><br>
                    700 Turnberry Cir<br>
                    Lenoir City, TN 37772</p>
                    <p style="margin-bottom: 1rem;"><strong>Phone:</strong><br>
                    <a href="tel:8659864653" style="color: #14624E;">(865) 986-4653</a></p>
                    <p style="margin-bottom: 1.5rem;"><strong>Website:</strong><br>
                    <a href="https://www.avalongolf.com" target="_blank" rel="noopener noreferrer" style="color: #14624E;">avalongolf.com</a></p>
                    <div class="course-map">
                        <iframe
                            src="https://maps.google.com/maps?q=700+Turnberry+Cir,+Lenoir+City,+TN+37772&t=&z=15&ie=UTF8&iwloc=&output=embed"
                            width="100%"
                            height="200"
                            style="border:0; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Avalon Golf &amp; Country Club Location">
                        </iframe>
                        <div style="margin-top: 0.5rem; text-align: center;">
                            <a href="https://www.google.com/maps/dir/?api=1&destination=700+Turnberry+Cir,+Lenoir+City,+TN+37772"
                               target="_blank"
                               rel="noopener noreferrer"
                               style="font-size: 0.85rem; color: #14624E; text-decoration: none; font-weight: 500;">
                                <i class="fas fa-directions"></i> Get Directions
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Description -->
            <div class="course-info-card" style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;"><i class="fas fa-golf-ball"></i> About Avalon Golf &amp; Country Club</h3>
                <p>Avalon Golf &amp; Country Club opened in 1997 on 166 acres of some of the most breathtaking countryside in East Tennessee, situated at the foot of the Smoky Mountains in Lenoir City. The location is hard to beat for convenience — seconds from I-40, just 20 minutes from downtown Knoxville, 7 minutes from Turkey Creek, and 20 minutes from McGhee Tyson Airport — making it one of the most accessible upscale golf experiences in the region.</p>

                <br>

                <p>The 18-hole, par-72 layout was designed by Joseph L. Lee and plays to 6,764 yards from the championship tees with a course rating of 72.0 and slope of 128. Lee's design takes full advantage of the property's natural terrain, routing holes across various elevations and slopes so that virtually every hole presents a different look and a different challenge. The result is a course that rewards thoughtful course management as much as raw distance.</p>

                <br>

                <p>Avalon holds the distinction of being the only golf course in Tennessee with Primo Zoysia grass greens — a premium surface that delivers exceptional consistency and smoothness year-round. That commitment to playing conditions earned Avalon a 4-Star rating from Golf Digest and recognition as one of Golf Digest's Top 25 Most Improved Golf Courses in 2015.</p>

                <br>

                <p>As a semi-private club, Avalon welcomes both members and daily-fee players. Golf and social memberships are available for those looking to take full advantage of everything the club has to offer, including two on-site restaurants, a pool, live music events, and a full calendar of tournaments and private events.</p>
            </div>

            <!-- Amenities -->
            <div class="course-info-card" style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 4rem;">
                <h3 style="color: #14624E; margin-bottom: 1rem; font-size: 1.5rem;"><i class="fas fa-star"></i> Club Amenities</h3>
                <div class="amenities-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; justify-items: center;">
                    <div class="amenity-item" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px;">
                        <i class="fas fa-bullseye" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>Driving Range</span>
                    </div>
                    <div class="amenity-item" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px;">
                        <i class="fas fa-circle" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>Practice Putting Green</span>
                    </div>
                    <div class="amenity-item" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px;">
                        <i class="fas fa-shopping-bag" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>Pro Shop</span>
                    </div>
                    <div class="amenity-item" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px;">
                        <i class="fas fa-graduation-cap" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>Golf Instruction</span>
                    </div>
                    <div class="amenity-item" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px;">
                        <i class="fas fa-utensils" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>Avalon Grille</span>
                    </div>
                    <div class="amenity-item" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px;">
                        <i class="fas fa-utensils" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>T-Prime Steak &amp; Seafood</span>
                    </div>
                    <div class="amenity-item" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px;">
                        <i class="fas fa-swimming-pool" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>Pool</span>
                    </div>
                    <div class="amenity-item" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px;">
                        <i class="fas fa-music" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>Live Music Events</span>
                    </div>
                    <div class="amenity-item" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px;">
                        <i class="fas fa-calendar-alt" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>Event &amp; Wedding Venue</span>
                    </div>
                    <div class="amenity-item" style="display: flex; align-items: center; gap: 0.75rem; padding: 1rem; background: #F6F7F5; border-radius: 10px;">
                        <i class="fas fa-id-card" style="color: #14624E; font-size: 1.2rem;"></i>
                        <span>Golf &amp; Social Memberships</span>
                    </div>
                </div>
            </div>

            
    </section>
    <!-- Photo Gallery -->
    <section class="photo-gallery">
        <div class="container">
            <div class="section-header">
                <h2>Course Gallery</h2>
                <p>Experience the beauty of Avalon Golf & Country Club</p>
            </div>
            <div class="gallery-grid">
                <img src="../images/courses/avalon-golf-country-club/2.jpeg" alt="Avalon Golf & Country Club Lenoir City, TN - Championship 18-hole golf course fairway with manicured Bermuda grass designed by Joseph L. Lee, Tennessee semi-private golf course" class="gallery-item">
                <img src="../images/courses/avalon-golf-country-club/3.jpeg" alt="Avalon Golf & Country Club Lenoir City, TN - Pristine putting green with strategic bunkers and mature landscaping, Semi-Private 18-hole Tennessee golf course" class="gallery-item">
                <img src="../images/courses/avalon-golf-country-club/4.jpeg" alt="Avalon Golf & Country Club Lenoir City, TN - Scenic golf course view featuring Joseph L. Lee architectural design, premium Tennessee semi-private golf course" class="gallery-item">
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
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://tennesseegolfcourses.com/courses/avalon-golf-country-club'); ?>" target="_blank" class="share-button facebook" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; transition: all 0.3s ease; font-weight: 500; background: #1877f2; color: white;">
                        <i class="fab fa-facebook-f"></i> Share on Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode('Check out Avalon Golf & Country Club in Lenoir City, Tennessee'); ?>&url=<?php echo urlencode('https://tennesseegolfcourses.com/courses/avalon-golf-country-club'); ?>" target="_blank" class="share-button twitter" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; transition: all 0.3s ease; font-weight: 500; background: #000000; color: white;">
                        <strong style="font-size: 1.1rem;">𝕏</strong> Share on X
                    </a>
                    <a href="mailto:?subject=<?php echo urlencode('Check out Avalon Golf & Country Club'); ?>&body=<?php echo urlencode('I thought you might be interested in this golf course: https://tennesseegolfcourses.com/courses/avalon-golf-country-club'); ?>" class="share-button email" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; transition: all 0.3s ease; font-weight: 500; background: #5C6560; color: white;">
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
                <h2 class="modal-title">Avalon Golf & Country Club - Complete Photo Gallery</h2>
                <button class="close" onclick="closeGallery()">&times;</button>
            </div>
            <div class="full-gallery-grid" id="fullGalleryGrid">
                <!-- Photos will be loaded dynamically -->
            </div>
        </div>
    </div>

    <!-- Dynamic Footer -->
    <?php include '../includes/footer.php'; ?>
    
    <script>
        // Enhanced star rating with half-star support
        const stars = document.querySelectorAll('.star');
        const ratingInput = document.getElementById('rating-input');
        const ratingText = document.querySelector('.rating-text');
        let currentRating = 0;
        
        // Rating labels for different values
        const getRatingLabel = (rating) => {
            if (rating <= 1) return 'Poor';
            if (rating <= 2) return 'Fair';
            if (rating <= 3) return 'Good';
            if (rating <= 4) return 'Very Good';
            return 'Excellent';
        };
        
        // Update star display with half-star support
        function updateStarDisplay(rating) {
            stars.forEach((star, index) => {
                const starValue = index + 1;
                const starFull = star.querySelector('.star-full');
                
                if (rating >= starValue) {
                    // Full star
                    starFull.style.width = '100%';
                } else if (rating >= starValue - 0.5) {
                    // Half star
                    starFull.style.width = '50%';
                } else {
                    // Empty star
                    starFull.style.width = '0%';
                }
            });
            
            // Update rating text
            if (ratingText && rating > 0) {
                const displayRating = rating % 1 === 0 ? rating : rating.toFixed(1);
                ratingText.textContent = `${displayRating} star${rating > 1 ? 's' : ''} - ${getRatingLabel(rating)}`;
                ratingText.style.color = '#14624E';
                ratingText.style.fontWeight = '600';
            } else if (ratingText) {
                ratingText.textContent = 'Click to rate';
                ratingText.style.color = '#5C6560';
                ratingText.style.fontWeight = 'normal';
            }
        }
        
        // Handle star clicks with half-star detection
        stars.forEach((star) => {
            star.addEventListener('click', function(e) {
                const rect = star.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const width = rect.width;
                const starValue = parseFloat(star.dataset.value);
                
                // Determine if it's a half or full star click
                if (x < width / 2) {
                    // Click on left half - half star
                    currentRating = starValue - 0.5;
                } else {
                    // Click on right half - full star
                    currentRating = starValue;
                }
                
                ratingInput.value = currentRating;
                updateStarDisplay(currentRating);
            });
            
            // Handle hover with half-star preview
            star.addEventListener('mousemove', function(e) {
                if (currentRating > 0) return; // Don't show hover if already rated
                
                const rect = star.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const width = rect.width;
                const starValue = parseFloat(star.dataset.value);
                
                let hoverRating;
                if (x < width / 2) {
                    hoverRating = starValue - 0.5;
                } else {
                    hoverRating = starValue;
                }
                
                updateStarDisplay(hoverRating);
            });
        });
        
        // Reset display on mouse leave
        document.querySelector('.star-display').addEventListener('mouseleave', function() {
            updateStarDisplay(currentRating);
        });
        
        // Reply form toggle
        function toggleReplyForm(commentId) {
            const replyForm = document.getElementById('reply-form-' + commentId);
            if (replyForm) {
                replyForm.style.display = replyForm.style.display === 'none' ? 'block' : 'none';
            }
        }
        
        // Gallery Modal Functions
        function openGallery() {
            const modal = document.getElementById('galleryModal');
            const galleryGrid = document.getElementById('fullGalleryGrid');
            
            // Clear existing content
            galleryGrid.innerHTML = '';
            
            // Generate all 25 images
            
            // Alt text patterns for different image types
            function getAltText(imageIndex) {
                const courseName = 'Avalon Golf & Country Club';
                const location = 'Lenoir City, TN';
                const locationShort = 'Lenoir City TN';
                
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
                galleryItem.innerHTML = `<img src="../images/courses/avalon-golf-country-club/${i}.jpeg" alt="${getAltText(i)}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; cursor: pointer;">`;
                galleryItem.onclick = () => window.open(`../images/courses/avalon-golf-country-club/${i}.jpeg`, '_blank');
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
        
        // Load More Reviews functionality - define globally for Cloudflare compatibility
        // Reset on page load to ensure correct starting point
        window.currentReviewOffset = 5; // We start by showing 5 reviews
        
        // Bypass rocket-loader by defining immediately
        window.loadMoreReviews = function() {
            const button = document.getElementById('load-more-reviews');
            button.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 0.5rem;"></i>Loading...';
            button.disabled = true;
            
            console.log('Loading more reviews with offset:', window.currentReviewOffset);
            
            fetch('/courses/load-more-reviews?t=' + Date.now(), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Cache-Control': 'no-cache'
                },
                body: 'course_slug=avalon-golf-country-club&offset=' + window.currentReviewOffset
            })
            .then(response => response.text())
            .then(html => {
                console.log('Response HTML length:', html.length);
                console.log('Response content:', html.substring(0, 200) + '...');
                
                if (html.trim() && html.trim() !== '<!-- Not a POST request -->') {
                    // Insert new reviews before the Load More button
                    const loadMoreDiv = button.parentElement;
                    loadMoreDiv.insertAdjacentHTML('beforebegin', html);
                    window.currentReviewOffset += 5;
                    
                    console.log('Updated offset to:', window.currentReviewOffset);
                    
                    button.innerHTML = '<i class="fas fa-plus-circle" style="margin-right: 0.5rem;"></i>Load More Reviews';
                    button.disabled = false;
                } else {
                    // No more reviews
                    console.log('No more reviews found');
                    button.innerHTML = 'No more reviews';
                    button.disabled = true;
                    button.style.opacity = '0.5';
                }
            })
            .catch(error => {
                console.error('Error loading reviews:', error);
                button.innerHTML = '<i class="fas fa-plus-circle" style="margin-right: 0.5rem;"></i>Load More Reviews';
                button.disabled = false;
            });
        };
        
        // Load More Replies functionality  
        window.loadMoreReplies = function(commentId) {
            const button = document.getElementById('load-more-replies-' + commentId);
            button.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right: 0.5rem;"></i>Loading...';
            button.disabled = true;
            
            fetch('/courses/load-more-replies?t=' + Date.now(), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Cache-Control': 'no-cache'
                },
                body: 'comment_id=' + commentId
            })
            .then(response => response.text())
            .then(html => {
                if (html.trim()) {
                    // Insert new replies before the Load More button
                    button.parentElement.insertAdjacentHTML('beforebegin', html);
                    button.remove(); // Remove the button since we loaded all replies
                } else {
                    button.innerHTML = 'No more replies';
                    button.disabled = true;
                }
            })
            .catch(error => {
                console.error('Error loading replies:', error);
                button.innerHTML = '<i class="fas fa-comments" style="margin-right: 0.5rem;"></i>Try Again';
                button.disabled = false;
            });
        };
        
        // Also define toggleReplyForm globally for Cloudflare compatibility
        window.toggleReplyForm = function(commentId) {
            const replyForm = document.getElementById('reply-form-' + commentId);
            if (replyForm) {
                replyForm.style.display = replyForm.style.display === 'none' ? 'block' : 'none';
            }
        };
    </script>
</body>
</html>
