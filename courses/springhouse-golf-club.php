<?php
require_once '../includes/performance.php';
require_once '../config/database.php';
require_once '../includes/seo.php';
Performance::start();
Performance::enableCompression();

$course_slug = 'springhouse-golf-club';
$course_name = 'Springhouse Golf Club';

$course_data = [
    'name' => 'Springhouse Golf Club',
    'location' => 'Nashville, TN',
    'description' => 'Nashville golf course permanently closed. Information preserved for historical reference and those searching for this former Tennessee golf course.',
    'image' => '/images/courses/springhouse-golf-club/1.jpeg',
    'holes' => 18,
    'par' => 72,
    'designer' => 'Unknown',
    'year_built' => null,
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
        /* Course Closure Modal Styles */
        .course-modal {
            display: flex;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background-color: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 90%;
            text-align: center;
            position: relative;
            animation: modalSlideIn 0.3s ease-out;
        }
        
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .modal-header {
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .modal-header h2 {
            margin: 0;
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .modal-body p {
            color: var(--text-gray);
            line-height: 1.6;
            margin: 1rem 0 2rem 0;
            font-size: 1.1rem;
        }
        
        .modal-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .modal-btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-size: 1rem;
        }
        
        .btn-stay {
            background: var(--bg-light);
            color: var(--text-dark);
            border: 2px solid var(--primary-color);
        }
        
        .btn-stay:hover {
            background: var(--primary-color);
            color: white;
        }
        
        .btn-new-course {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }
        
        .btn-new-course:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(20,98,78, 0.3);
        }

        .course-hero {
            height: 60vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('../images/courses/springhouse-golf-club/1.jpeg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 20px;
            position: relative;
        }
        
        .course-hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }
        
        .course-hero-content p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
        }
        
        .hero-stats {
            display: flex;
            gap: 30px;
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .hero-stat {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1.1rem;
        }
        
        .closure-notice {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #dc3545;
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }
        
        .closure-notice i {
            margin-right: 8px;
        }
        
        .course-info-section {
            padding: 4rem 0;
            background: #F6F7F5;
        }
        
        .closure-alert {
            background: #f8d7da;
            border: 2px solid #dc3545;
            color: #721c24;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .closure-alert h3 {
            color: #dc3545;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }
        
        .closure-alert p {
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }
        
        .course-info-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 4rem;
        }
        
        .course-info-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .course-info-card h3 {
            color: #14624E;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.3rem;
        }
        
        .course-info-card h3 i {
            color: #14624E;
        }
        
        .course-specs {
            display: grid;
            gap: 1rem;
        }
        
        .spec-item {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid #E3E5E2;
        }
        
        .spec-item:last-child {
            border-bottom: none;
        }
        
        .spec-label {
            font-weight: 600;
            color: #14624E;
        }
        
        .spec-value {
            color: #5C6560;
            font-weight: 500;
        }
        
        .location-info {
            text-align: left;
        }
        
        .location-details p {
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .location-details i {
            color: #14624E;
            width: 16px;
        }
        
        .location-details a {
            color: #14624E;
            text-decoration: none;
        }
        
        .location-details a:hover {
            text-decoration: underline;
        }
        
        .course-description {
            padding: 4rem 0;
            background: white;
        }
        
        .description-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }
        
        .description-content h2 {
            color: #14624E;
            margin-bottom: 2rem;
            font-size: 2.5rem;
        }
        
        .description-content p {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 2rem;
            color: #5C6560;
        }
        
        .reviews-section {
            background: #F6F7F5;
            padding: 4rem 0;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .section-header h2 {
            color: #14624E;
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .section-header p {
            color: #5C6560;
            font-size: 1.1rem;
        }
        
        
        
        .comment-form-container h3 {
            color: #14624E;
            margin-bottom: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #14624E;
        }
        
        .star-rating {
            display: flex;
            gap: 5px;
            margin-bottom: 1rem;
        }
        
        .star-rating input[type="radio"] {
            display: none;
        }
        
        .star-rating label {
            cursor: pointer;
            font-size: 1.5rem;
            color: #5C6560;
            transition: color 0.3s ease;
        }
        
        .star-rating label:hover,
        .star-rating label.active {
            color: #FF8200;
        }
        
        .form-group textarea {
            width: 100%;
            padding: 1rem;
            border: 1px solid #E3E5E2;
            border-radius: 8px;
            font-family: inherit;
            resize: vertical;
            min-height: 120px;
        }
        
        .btn-submit {
            background: #14624E;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .btn-submit:hover {
            background: #14624E;
        }
        
        
        
        
        
        .comment-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .comment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .comment-author {
            font-weight: 600;
            color: #14624E;
        }
        
        .comment-rating {
            color: #FF8200;
        }
        
        .comment-date {
            color: #5C6560;
            font-size: 0.9rem;
        }
        
        .comment-text {
            color: #5C6560;
            line-height: 1.6;
        }
        
        
        
        
        
        
        
        .photo-gallery {
            padding: 4rem 0;
            background: white;
        }
        
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .gallery-item {
            height: 250px;
            background-size: cover;
            background-position: center;
            border-radius: 15px;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .gallery-button {
            text-align: center;
        }
        
        .btn-gallery {
            background: #14624E;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-gallery:hover {
            background: #14624E;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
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
            padding: 0;
            line-height: 1;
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
        
        @media (max-width: 768px) {
            .course-hero-content h1 {
                font-size: 2.5rem;
            }
            
            .course-info-cards {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .hero-stats {
                gap: 15px;
            }
            
            .hero-stat {
                font-size: 1rem;
            }
            
            .closure-notice {
                position: static;
                margin-bottom: 2rem;
                font-size: 1rem;
            }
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
    <!-- Course Closure Modal -->
    <div id="closureModal" class="course-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-info-circle"></i> Course Update</h2>
            </div>
            <div class="modal-body">
                <p><strong>Springhouse Golf Club</strong> is permanently closed, but it has reopened under a new name and management.</p>
                <p>The course is now operating as <strong>Gaylord Springs Golf Links</strong> with updated facilities and amenities.</p>
            </div>
            <div class="modal-buttons">
                <button class="modal-btn btn-stay" onclick="closeModal()">
                    <i class="fas fa-eye"></i> View Historical Info
                </button>
                <a href="/courses/gaylord-springs-golf-links" class="modal-btn btn-new-course">
                    <i class="fas fa-golf-ball"></i> Visit New Course Page
                </a>
            </div>
        </div>
    </div>

    <!-- Dynamic Navigation -->
    <?php include '../includes/navigation.php'; ?>

    <!-- Course Hero Section -->
    <section class="course-hero">
        <div class="closure-notice">
            <i class="fas fa-times-circle"></i> PERMANENTLY CLOSED
        </div>
        <div class="course-hero-content">
            <h1>Springhouse Golf Club</h1>
            <p>Nashville Golf Course (Closed)</p>
            <div class="hero-stats">
                <?php if ($avg_rating): ?>
                    <div class="hero-stat">
                        <i class="fas fa-star" style="color: #FF8200;"></i>
                        <span><?php echo $avg_rating; ?> (<?php echo $total_reviews; ?> reviews)</span>
                    </div>
                <?php endif; ?>
                <div class="hero-stat">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Nashville, TN</span>
                </div>
                <div class="hero-stat">
                    <i class="fas fa-times-circle" style="color: #dc3545;"></i>
                    <span>Closed</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Course Information Cards -->
    <section class="course-info-section">
        <div class="container">
            <!-- Closure Notice -->
            <div class="closure-alert">
                <h3><i class="fas fa-exclamation-triangle"></i> Course Permanently Closed</h3>
                <p><strong>Springhouse Golf Club is permanently closed.</strong> This page is maintained for historical reference and for those searching for information about this former Nashville golf course.</p>
                <p>The information below reflects what was known about the course during its operational years.</p>
            </div>
            
            <div class="course-info-cards">
                <div class="course-info-card">
                    <h3><i class="fas fa-info-circle"></i> Course Information</h3>
                    <div class="course-specs">
                        <div class="spec-item">
                            <span class="spec-label">Holes:</span>
                            <span class="spec-value">18</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Type:</span>
                            <span class="spec-value">Public</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Status:</span>
                            <span class="spec-value" style="color: #dc3545; font-weight: bold;">CLOSED</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Year Opened:</span>
                            <span class="spec-value">Unknown</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Designer:</span>
                            <span class="spec-value">Unknown</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Par:</span>
                            <span class="spec-value">Unknown</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Yardage:</span>
                            <span class="spec-value">Unknown</span>
                        </div>
                    </div>
                </div>

                <div class="course-info-card">
                    <h3><i class="fas fa-user-tie"></i> Course Operations</h3>
                    <div class="course-specs">
                        <div class="spec-item">
                            <span class="spec-label">Status:</span>
                            <span class="spec-value" style="color: #dc3545; font-weight: bold;">CLOSED</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Course Type:</span>
                            <span class="spec-value">Was Public</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Green Fees:</span>
                            <span class="spec-value">N/A - Closed</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Cart Rental:</span>
                            <span class="spec-value">N/A - Closed</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Tee Times:</span>
                            <span class="spec-value">N/A - Closed</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Last Phone:</span>
                            <span class="spec-value">(615) 452-1730</span>
                        </div>
                    </div>
                </div>

                <div class="course-info-card">
                    <h3><i class="fas fa-map-marker-alt"></i> Former Location</h3>
                    <div class="location-info">
                        <div class="location-details">
                            <p><i class="fas fa-map-marker-alt"></i> 18 Springhouse Ln, Nashville, TN 37214</p>
                            <p><i class="fas fa-phone-slash" style="color: #dc3545;"></i> (615) 452-1730 (Disconnected)</p>
                            <p><i class="fas fa-directions"></i> <a href="https://maps.google.com/maps?q=18+Springhouse+Ln+Nashville+TN+37214" target="_blank">View Former Location</a></p>
                        </div>
                        <iframe src="https://maps.google.com/maps?q=18+Springhouse+Ln+Nashville+TN+37214&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                                width="100%" height="200" style="border:0; border-radius: 8px; margin-top: 1rem;">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Course Description -->
    <section class="course-description">
        <div class="container">
            <div class="description-content">
                <h2>Historical Information</h2>
                <p>Springhouse Golf Club served the Nashville golf community until its permanent closure. Located at 18 Springhouse Lane in Nashville, Tennessee 37214, this public golf course was once a destination for local golfers seeking an accessible round of golf.</p>
                
                <p>While detailed information about the course's history, design, and specific features is limited, Springhouse Golf Club was part of Nashville's public golf landscape, providing recreational opportunities for the community during its operational years.</p>
                
                <p>The course's phone number (615) 452-1730 is no longer in service, and the facility has been permanently closed. The exact date of closure and reasons for the closure are not well documented in available records.</p>
                
                <p><strong>This page serves as a historical record for those who played Springhouse Golf Club or are researching Nashville's golf course history.</strong> If you have memories or additional information about this course, we encourage you to share them in the reviews section below.</p>
            </div>
        </div>
    </section>

    <!-- Photo Gallery -->
    <section class="photo-gallery">
        <div class="container">
            <div class="section-header">
                <h2>Course Gallery</h2>
                <p>Historical photos of Springhouse Golf Club</p>
            </div>
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="../images/courses/springhouse-golf-club/2.jpeg" alt="Springhouse Golf Club Nashville TN - Panoramic fairway view hole 12 with strategic bunkers and mature trees" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; cursor: pointer;">
                </div>
                <div class="gallery-item">
                    <img src="../images/courses/springhouse-golf-club/3.jpeg" alt="Springhouse Golf Club Tennessee - Championship golf course layout showing championship layout and natural terrain" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; cursor: pointer;">
                </div>
                <div class="gallery-item">
                    <img src="../images/courses/springhouse-golf-club/4.jpeg" alt="Springhouse Golf Club Nashville TN - Championship golf course entrance with professional landscaping and signage" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; cursor: pointer;">
                </div>
            </div>
            <div class="gallery-button">
                <button class="btn-gallery" onclick="openGallery()">View Full Gallery (25 Photos)</button>
            </div>
        </div>    <!-- Share This Course Section -->
    <section class="share-course-section" style="padding: 3rem 0;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
            <div class="share-section" style="background: var(--bg-white); padding: 2rem; border-radius: 20px; box-shadow: var(--shadow-medium); text-align: center;">
                <h3 class="share-title" style="font-size: 1.3rem; color: var(--text-black); margin-bottom: 1rem;">Share This Course</h3>
                <div class="share-buttons" style="display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap;">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://tennesseegolfcourses.com/courses/springhouse-golf-club'); ?>" target="_blank" class="share-button facebook" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; transition: all 0.3s ease; font-weight: 500; background: #1877f2; color: white;">
                        <i class="fab fa-facebook-f"></i> Share on Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode('Check out Springhouse Golf Club in Tennessee'); ?>&url=<?php echo urlencode('https://tennesseegolfcourses.com/courses/springhouse-golf-club'); ?>" target="_blank" class="share-button twitter" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; transition: all 0.3s ease; font-weight: 500; background: #000000; color: white;">
                        <strong style="font-size: 1.1rem;">𝕏</strong> Share on X
                    </a>
                    <a href="mailto:?subject=<?php echo urlencode('Check out Springhouse Golf Club'); ?>&body=<?php echo urlencode('I thought you might be interested in this golf course: https://tennesseegolfcourses.com/courses/springhouse-golf-club'); ?>" class="share-button email" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; transition: all 0.3s ease; font-weight: 500; background: #5C6560; color: white;">
                        <i class="far fa-envelope"></i> Share via Email
                    </a>
                </div>
            </div>
        </div>
    </section>


    </section>

    <!-- Full Gallery Modal -->
    <div id="galleryModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Springhouse Golf Club Gallery</h2>
                <span class="close" onclick="closeGallery()">&times;</span>
            </div>
            <div class="full-gallery-grid">
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/1.jpeg');" alt="Springhouse Golf Club Nashville TN - Signature hole with scenic water features and championship golf course design"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/2.jpeg');" alt="Springhouse Golf Club Nashville TN - Panoramic fairway view with strategic bunkers and mature trees"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/3.jpeg');" alt="Springhouse Golf Club Nashville TN - Championship golf course layout showing natural terrain"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/4.jpeg');" alt="Springhouse Golf Club Nashville TN - Golf course entrance with professional landscaping and signage"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/5.jpeg');" alt="Springhouse Golf Club Nashville TN - Challenging par 3 hole with water hazard and elevated green"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/6.jpeg');" alt="Springhouse Golf Club Nashville TN - Scenic tee box view overlooking rolling fairway and forest"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/7.jpeg');" alt="Springhouse Golf Club Nashville TN - Well-maintained putting green with flag and surrounding bunkers"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/8.jpeg');" alt="Springhouse Golf Club Nashville TN - Dramatic dogleg hole with creek running alongside fairway"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/9.jpeg');" alt="Springhouse Golf Club Nashville TN - Elevated tee shot over valley to distant green"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/10.jpeg');" alt="Springhouse Golf Club Nashville TN - Pristine fairway bunkers and sand traps with raked patterns"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/11.jpeg');" alt="Springhouse Golf Club Nashville TN - Golf course clubhouse exterior with architectural details and landscaping"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/12.jpeg');" alt="Springhouse Golf Club Nashville TN - Multiple tee boxes showing course setup and yardage options"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/13.jpeg');" alt="Springhouse Golf Club Nashville TN - Water feature and fountain near clubhouse entrance"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/14.jpeg');" alt="Springhouse Golf Club Nashville TN - Long par 4 hole with tree-lined fairway and strategic bunkering"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/15.jpeg');" alt="Springhouse Golf Club Nashville TN - Golf cart path winding through natural Tennessee landscape"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/16.jpeg');" alt="Springhouse Golf Club Nashville TN - Practice facility with driving range and target greens"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/17.jpeg');" alt="Springhouse Golf Club Nashville TN - Scenic bridge crossing over water hazard on golf course"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/18.jpeg');" alt="Springhouse Golf Club Nashville TN - Championship finishing hole with gallery and spectator areas"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/19.jpeg');" alt="Springhouse Golf Club Nashville TN - Golf course maintenance equipment and perfectly manicured grounds"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/20.jpeg');" alt="Springhouse Golf Club Nashville TN - Early morning mist over fairway creating dramatic golf course atmosphere"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/21.jpeg');" alt="Springhouse Golf Club Nashville TN - Golf course pro shop interior with merchandise and equipment displays"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/22.jpeg');" alt="Springhouse Golf Club Nashville TN - Tournament setup with grandstands and professional golf event atmosphere"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/23.jpeg');" alt="Springhouse Golf Club Nashville TN - Sunset view over golf course with golden hour lighting on greens"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/24.jpeg');" alt="Springhouse Golf Club Nashville TN - Wildlife and natural habitat preserved throughout the golf course grounds"></div>
                <div class="full-gallery-item" style="background-image: url('../images/courses/springhouse-golf-club/25.jpeg');" alt="Springhouse Golf Club Nashville TN - Award ceremony and trophy presentation at championship golf tournament"></div>
            </div>
        </div>
    </div>

    <script>
        // Gallery modal functionality
        function openGallery() {
            document.getElementById('galleryModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeGallery() {
            document.getElementById('galleryModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            var modal = document.getElementById('galleryModal');
            if (event.target == modal) {
                closeGallery();
            }
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeGallery();
            }
        });

        // Star rating functionality for comment form
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('.star-rating input[type="radio"]');
            const labels = document.querySelectorAll('.star-rating label');
            
            function updateStars(rating) {
                labels.forEach((label, index) => {
                    if (index < rating) {
                        label.classList.add('active');
                    } else {
                        label.classList.remove('active');
                    }
                });
            }
            
            labels.forEach((label, index) => {
                label.addEventListener('mouseover', () => updateStars(index + 1));
                label.addEventListener('click', () => {
                    stars[index].checked = true;
                    updateStars(index + 1);
                });
            });
            
            document.querySelector('.star-rating').addEventListener('mouseleave', () => {
                const checkedStar = document.querySelector('.star-rating input[type="radio"]:checked');
                if (checkedStar) {
                    const rating = Array.from(stars).indexOf(checkedStar) + 1;
                    updateStars(rating);
                } else {
                    updateStars(0);
                }
            });
        });
    </script>

    <?php include '../includes/footer.php'; ?>