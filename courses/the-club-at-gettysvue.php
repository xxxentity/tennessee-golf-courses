<?php
require_once '../includes/performance.php';
require_once '../config/database.php';
require_once '../includes/seo.php';
Performance::start();
Performance::enableCompression();

$course_slug = 'the-club-at-gettysvue';
$course_name = 'The Club at Gettysvue';

$course_data = [
    'name' => 'The Club at Gettysvue',
    'location' => 'Knoxville, TN',
    'description' => 'Premier private golf club in the foothills of the Great Smoky Mountains. Bland Pittman championship design with comprehensive amenities in Knoxville, TN.',
    'image' => '/images/courses/the-club-at-gettysvue/1.webp',
    'holes' => 18,
    'par' => 72,
    'designer' => 'Bland Pittman',
    'year_built' => 1992,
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
        .course-hero {
            height: 60vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('../images/courses/the-club-at-gettysvue/1.jpeg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 20px;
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
        
        .course-info-section {
            padding: 4rem 0;
            background: #F6F7F5;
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
        
        .amenities-section {
            padding: 4rem 0;
            background: #F6F7F5;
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
        
        .amenities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .amenity-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .amenity-card i {
            font-size: 3rem;
            color: #14624E;
            margin-bottom: 1rem;
        }
        
        .amenity-card h4 {
            color: #14624E;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }
        
        .amenity-card p {
            color: #5C6560;
            line-height: 1.6;
        }
        
        .tee-info-section {
            padding: 4rem 0;
            background: white;
        }
        
        .tee-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }
        
        .tee-card {
            background: #F6F7F5;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .tee-card h3 {
            color: #14624E;
            margin-bottom: 1.5rem;
            font-size: 1.4rem;
        }
        
        .tee-card.black h3 { border-left: 4px solid #000; padding-left: 1rem; }
        .tee-card.players h3 { border-left: 4px solid #007bff; padding-left: 1rem; }
        .tee-card.blue h3 { border-left: 4px solid #0056b3; padding-left: 1rem; }
        .tee-card.white h3 { border-left: 4px solid #5C6560; padding-left: 1rem; }
        .tee-card.gold h3 { border-left: 4px solid #FF8200; padding-left: 1rem; }
        
        .tee-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .tee-stat {
            text-align: center;
        }
        
        .tee-stat-label {
            font-size: 0.85rem;
            color: #5C6560;
            margin-bottom: 0.25rem;
        }
        
        .tee-stat-value {
            font-size: 1.2rem;
            font-weight: bold;
            color: #14624E;
        }
        
        .photo-gallery {
            padding: 4rem 0;
            background: #F6F7F5;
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
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .btn-gallery:hover {
            background: #14624E;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .reviews-section {
            background: white;
            padding: 4rem 0;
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
            background: #F6F7F5;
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
            
            .amenities-grid {
                grid-template-columns: 1fr;
            }
            
            .tee-cards {
                grid-template-columns: 1fr;
            }
            
            .hero-stats {
                gap: 15px;
            }
            
            .hero-stat {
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
    <!-- Dynamic Navigation -->
    <?php include '../includes/navigation.php'; ?>

    <!-- Course Hero Section -->
    <section class="course-hero">
        <div class="course-hero-content">
            <h1>The Club at Gettysvue</h1>
            <p>Bland Pittman Design • Great Smoky Mountain Foothills</p>
            <div class="hero-stats">
                <?php if ($avg_rating): ?>
                    <div class="hero-stat">
                        <i class="fas fa-star" style="color: #FF8200;"></i>
                        <span><?php echo $avg_rating; ?> (<?php echo $total_reviews; ?> reviews)</span>
                    </div>
                <?php endif; ?>
                <div class="hero-stat">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Knoxville, TN</span>
                </div>
                <div class="hero-stat">
                    <i class="fas fa-ruler"></i>
                    <span>6,540 yards</span>
                </div>
                <div class="hero-stat">
                    <i class="fas fa-mountain"></i>
                    <span>Smoky Mountain Views</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Course Information Cards -->
    <section class="course-info-section">
        <div class="container">
            <div class="course-info-cards">
                <div class="course-info-card">
                    <h3><i class="fas fa-info-circle"></i> Course Information</h3>
                    <div class="course-specs">
                        <div class="spec-item">
                            <span class="spec-label">Designer:</span>
                            <span class="spec-value">Bland Pittman</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Holes:</span>
                            <span class="spec-value">18</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Par:</span>
                            <span class="spec-value">72</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Length:</span>
                            <span class="spec-value">6,540 yards</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Type:</span>
                            <span class="spec-value">Private Club</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Fairways:</span>
                            <span class="spec-value">Zoysia Grass</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Setting:</span>
                            <span class="spec-value">Smoky Mountain Foothills</span>
                        </div>
                    </div>
                </div>

                <div class="course-info-card">
                    <h3><i class="fas fa-users"></i> Membership & Access</h3>
                    <div class="course-specs">
                        <div class="spec-item">
                            <span class="spec-label">Club Type:</span>
                            <span class="spec-value">Private Country Club</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Access:</span>
                            <span class="spec-value">Members & Guests Only</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Membership:</span>
                            <span class="spec-value">Multiple Categories</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Management:</span>
                            <span class="spec-value">Heritage Golf Group</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Family Focus:</span>
                            <span class="spec-value">Yes</span>
                        </div>
                        <div class="spec-item">
                            <span class="spec-label">Instruction:</span>
                            <span class="spec-value">PGA Professionals</span>
                        </div>
                    </div>
                </div>

                <div class="course-info-card">
                    <h3><i class="fas fa-map-marker-alt"></i> Location & Contact</h3>
                    <div class="location-info">
                        <div class="location-details">
                            <p><i class="fas fa-map-marker-alt"></i> 9317 Linksvue Drive, Knoxville, TN 37922</p>
                            <p><i class="fas fa-phone"></i> (865) 522-4653</p>
                            <p><i class="fas fa-globe"></i> <a href="https://www.gettysvuecc.com" target="_blank">gettysvuecc.com</a></p>
                            <p><i class="fas fa-directions"></i> <a href="https://maps.google.com/maps?q=9317+Linksvue+Drive+Knoxville+TN+37922" target="_blank">Get Directions</a></p>
                        </div>
                        <iframe src="https://maps.google.com/maps?q=9317+Linksvue+Drive+Knoxville+TN+37922&t=&z=15&ie=UTF8&iwloc=&output=embed" 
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
                <h2>Championship Golf in the Smoky Mountains</h2>
                <p>The Club at Gettysvue offers a premier golf experience sculpted from the rolling foothills of the Great Smoky Mountains. Designed by Bland Pittman, this championship course was meticulously crafted to blend seamlessly with its beautiful natural surroundings, creating a harmonious balance between challenging golf and scenic beauty.</p>
                
                <p>The 18-hole, par-72 layout spans 6,540 yards of pristine Zoysia fairways, featuring notable elevation changes that showcase the dramatic topography of East Tennessee. Each hole presents unique strategic challenges while offering breathtaking views of the surrounding mountain landscape, making every round a memorable experience.</p>
                
                <p>As part of Heritage Golf Group's portfolio, The Club at Gettysvue maintains the highest standards of course conditioning and member services. The club's commitment to excellence extends beyond golf, offering a complete lifestyle experience centered around family-friendly amenities and world-class facilities.</p>
                
                <p>With slope ratings ranging from 113 to 134 across multiple tee options, the course accommodates golfers of all skill levels while providing a genuine championship test from the back tees. The combination of strategic design, mountain setting, and premium conditioning makes The Club at Gettysvue a standout destination in Tennessee golf.</p>
            </div>
        </div>
    </section>

    <!-- Amenities Section -->
    <section class="amenities-section">
        <div class="container">
            <div class="section-header">
                <h2>World-Class Amenities</h2>
                <p>Complete lifestyle experience beyond championship golf</p>
            </div>
            <div class="amenities-grid">
                <div class="amenity-card">
                    <i class="fas fa-golf-ball"></i>
                    <h4>Practice Facilities</h4>
                    <p>Two-tiered driving range with 6 target greens, full short game area, and Trackman Golf Simulator for year-round improvement.</p>
                </div>
                
                <div class="amenity-card">
                    <i class="fas fa-building"></i>
                    <h4>English-Style Clubhouse</h4>
                    <p>24,000 sq ft clubhouse featuring 3 private dining rooms, casual bar and grill, and elegant common areas.</p>
                </div>
                
                <div class="amenity-card">
                    <i class="fas fa-swimmer"></i>
                    <h4>Aquatic Center</h4>
                    <p>Junior Olympic-size swimming pool providing family recreation and competitive swimming opportunities.</p>
                </div>
                
                <div class="amenity-card">
                    <i class="fas fa-table-tennis"></i>
                    <h4>Racquet Sports</h4>
                    <p>5 tennis courts and 3 pickleball courts offering diverse options for racquet sport enthusiasts.</p>
                </div>
                
                <div class="amenity-card">
                    <i class="fas fa-dumbbell"></i>
                    <h4>24-Hour Fitness Center</h4>
                    <p>State-of-the-art fitness facility available around the clock for member convenience and wellness.</p>
                </div>
                
                <div class="amenity-card">
                    <i class="fas fa-shopping-bag"></i>
                    <h4>Full-Service Golf Shop</h4>
                    <p>Complete pro shop with latest equipment, apparel, and accessories, plus men's and women's locker rooms.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tee Information Section -->
    <section class="tee-info-section">
        <div class="container">
            <div class="section-header">
                <h2>Tee Information</h2>
                <p>Five sets of tees for every skill level</p>
            </div>
            <div class="tee-cards">
                <div class="tee-card black">
                    <h3>Black Tees (Championship)</h3>
                    <div class="tee-stats">
                        <div class="tee-stat">
                            <div class="tee-stat-label">Yardage</div>
                            <div class="tee-stat-value">6,537</div>
                        </div>
                        <div class="tee-stat">
                            <div class="tee-stat-label">Course Rating</div>
                            <div class="tee-stat-value">71.7</div>
                        </div>
                        <div class="tee-stat">
                            <div class="tee-stat-label">Slope Rating</div>
                            <div class="tee-stat-value">134</div>
                        </div>
                        <div class="tee-stat">
                            <div class="tee-stat-label">Par</div>
                            <div class="tee-stat-value">72</div>
                        </div>
                    </div>
                </div>
                
                <div class="tee-card players">
                    <h3>Players Tees</h3>
                    <div class="tee-stats">
                        <div class="tee-stat">
                            <div class="tee-stat-label">Yardage</div>
                            <div class="tee-stat-value">6,262</div>
                        </div>
                        <div class="tee-stat">
                            <div class="tee-stat-label">Course Rating</div>
                            <div class="tee-stat-value">70.3</div>
                        </div>
                        <div class="tee-stat">
                            <div class="tee-stat-label">Slope Rating</div>
                            <div class="tee-stat-value">133</div>
                        </div>
                        <div class="tee-stat">
                            <div class="tee-stat-label">Par</div>
                            <div class="tee-stat-value">72</div>
                        </div>
                    </div>
                </div>
                
                <div class="tee-card blue">
                    <h3>Blue Tees (Regular)</h3>
                    <div class="tee-stats">
                        <div class="tee-stat">
                            <div class="tee-stat-label">Yardage</div>
                            <div class="tee-stat-value">6,040</div>
                        </div>
                        <div class="tee-stat">
                            <div class="tee-stat-label">Course Rating</div>
                            <div class="tee-stat-value">69.5</div>
                        </div>
                        <div class="tee-stat">
                            <div class="tee-stat-label">Slope Rating</div>
                            <div class="tee-stat-value">132</div>
                        </div>
                        <div class="tee-stat">
                            <div class="tee-stat-label">Par</div>
                            <div class="tee-stat-value">72</div>
                        </div>
                    </div>
                </div>
                
                <div class="tee-card white">
                    <h3>White Tees (Women's)</h3>
                    <div class="tee-stats">
                        <div class="tee-stat">
                            <div class="tee-stat-label">Yardage</div>
                            <div class="tee-stat-value">5,404</div>
                        </div>
                        <div class="tee-stat">
                            <div class="tee-stat-label">Course Rating</div>
                            <div class="tee-stat-value">71.6</div>
                        </div>
                        <div class="tee-stat">
                            <div class="tee-stat-label">Slope Rating</div>
                            <div class="tee-stat-value">126</div>
                        </div>
                        <div class="tee-stat">
                            <div class="tee-stat-label">Par</div>
                            <div class="tee-stat-value">72</div>
                        </div>
                    </div>
                </div>
                
                <div class="tee-card gold">
                    <h3>Gold Tees (Forward)</h3>
                    <div class="tee-stats">
                        <div class="tee-stat">
                            <div class="tee-stat-label">Yardage</div>
                            <div class="tee-stat-value">4,544</div>
                        </div>
                        <div class="tee-stat">
                            <div class="tee-stat-label">Course Rating</div>
                            <div class="tee-stat-value">67.2</div>
                        </div>
                        <div class="tee-stat">
                            <div class="tee-stat-label">Slope Rating</div>
                            <div class="tee-stat-value">113</div>
                        </div>
                        <div class="tee-stat">
                            <div class="tee-stat-label">Par</div>
                            <div class="tee-stat-value">71</div>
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
                <p>Experience the mountain beauty of The Club at Gettysvue</p>
            </div>
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="../images/courses/the-club-at-gettysvue/2.jpeg" alt="The Club at Gettysvue Knoxville TN - Panoramic fairway view hole 12 with strategic bunkers and mature trees" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; cursor: pointer;">
                </div>
                <div class="gallery-item">
                    <img src="../images/courses/the-club-at-gettysvue/3.jpeg" alt="The Club at Gettysvue Tennessee - Championship golf course layout showing championship layout and natural terrain" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; cursor: pointer;">
                </div>
                <div class="gallery-item">
                    <img src="../images/courses/the-club-at-gettysvue/4.jpeg" alt="The Club at Gettysvue Knoxville TN - Championship golf course entrance with professional landscaping and signage" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; cursor: pointer;">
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
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://tennesseegolfcourses.com/courses/the-club-at-gettysvue'); ?>" target="_blank" class="share-button facebook" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; transition: all 0.3s ease; font-weight: 500; background: #1877f2; color: white;">
                        <i class="fab fa-facebook-f"></i> Share on Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode('Check out The Club At Gettysvue in Knoxville, Tennessee'); ?>&url=<?php echo urlencode('https://tennesseegolfcourses.com/courses/the-club-at-gettysvue'); ?>" target="_blank" class="share-button twitter" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; transition: all 0.3s ease; font-weight: 500; background: #000000; color: white;">
                        <strong style="font-size: 1.1rem;">𝕏</strong> Share on X
                    </a>
                    <a href="mailto:?subject=<?php echo urlencode('Check out The Club At Gettysvue'); ?>&body=<?php echo urlencode('I thought you might be interested in this golf course: https://tennesseegolfcourses.com/courses/the-club-at-gettysvue'); ?>" class="share-button email" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.8rem 1.5rem; border-radius: 50px; text-decoration: none; transition: all 0.3s ease; font-weight: 500; background: #5C6560; color: white;">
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
                <h2 class="modal-title">The Club at Gettysvue Gallery</h2>
                <span class="close" onclick="closeGallery()">&times;</span>
            </div>
            <div class="full-gallery-grid" id="fullGalleryGrid">
                <!-- Images will be dynamically loaded by JavaScript -->
            </div>
        </div>
    </div>

    <script>
        function openGallery() {
            const modal = document.getElementById('galleryModal');
            const galleryGrid = document.getElementById('fullGalleryGrid');
            
            // Clear existing content
            galleryGrid.innerHTML = '';
            
            // Alt text patterns for different image types
            function getAltText(imageIndex) {
                const courseName = 'The Club at Gettysvue';
                const location = 'Knoxville, TN';
                const locationShort = 'Knoxville TN';
                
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
                galleryItem.innerHTML = `<img src="../images/courses/the-club-at-gettysvue/${i}.jpeg" alt="${getAltText(i)}" loading="lazy" style="width: 100%; height: 100%; object-fit: cover; cursor: pointer;">`;
                galleryItem.onclick = () => window.open(`../images/courses/the-club-at-gettysvue/${i}.jpeg`, '_blank');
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