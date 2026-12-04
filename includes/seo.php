<?php
/**
 * SEO Management System
 * Handles meta tags, structured data, sitemaps, and SEO optimization
 */

class SEO {
    private static $title = '';
    private static $description = '';
    private static $keywords = '';
    private static $canonicalUrl = '';
    private static $ogImage = '';
    private static $pageType = 'website';
    private static $breadcrumbs = [];
    private static $structuredData = [];
    
    // Default site settings
    const SITE_NAME = 'Tennessee Golf Courses';
    const SITE_DESCRIPTION = 'Green fees, par, yardage, rating and slope, designer and photos for golf courses across Tennessee, public and private. Plus Tennessee golf news.';
    const SITE_URL = 'https://tennesseegolfcourses.com';
    const DEFAULT_IMAGE = '/images/tennessee-golf-og.jpg';
    
    /**
     * Set page title
     */
    public static function setTitle($title, $includeSiteName = true) {
        if ($includeSiteName && !empty($title)) {
            self::$title = $title . ' | ' . self::SITE_NAME;
        } else {
            self::$title = $title ?: self::SITE_NAME;
        }
    }
    
    /**
     * Set meta description
     */
    public static function setDescription($description) {
        // Keep it under 160 characters, cut at a whole word (Google shows about 155).
        $description = trim(preg_replace('/\s+/', ' ', (string)$description));
        if (strlen($description) > 160) {
            $cut = substr($description, 0, 157);
            $space = strrpos($cut, ' ');
            $description = rtrim($space ? substr($cut, 0, $space) : $cut, " ,.;:-") . '...';
        }
        self::$description = $description;
    }

    /**
     * Number of open courses on the site (closed ones are listed but not counted).
     */
    public static function courseCount() {
        // Read the file as text: including it here would make the pages' own
        // require_once of courses-data.php skip it (that broke / and /courses).
        $src = (string)@file_get_contents(__DIR__ . '/courses-data.php');
        return substr_count($src, "'slug' =>") - substr_count($src, "'access' => 'closed'");
    }
    
    /**
     * Set meta keywords
     */
    public static function setKeywords($keywords) {
        if (is_array($keywords)) {
            self::$keywords = implode(', ', $keywords);
        } else {
            self::$keywords = $keywords;
        }
    }
    
    /**
     * Set canonical URL
     */
    public static function setCanonicalUrl($url) {
        self::$canonicalUrl = $url;
    }
    
    /**
     * Set Open Graph image
     */
    public static function setOgImage($image) {
        self::$ogImage = $image;
    }
    
    /**
     * Set page type
     */
    public static function setPageType($type) {
        self::$pageType = $type; // website, article, etc.
    }
    
    /**
     * Add breadcrumb
     */
    public static function addBreadcrumb($name, $url = null) {
        self::$breadcrumbs[] = [
            'name' => $name,
            'url' => $url
        ];
    }
    
    /**
     * Add structured data
     */
    public static function addStructuredData($data) {
        self::$structuredData[] = $data;
    }
    
    /**
     * Generate all meta tags
     */
    public static function generateMetaTags() {
        $currentUrl = self::getCurrentUrl();
        $canonicalUrl = self::$canonicalUrl ?: $currentUrl;
        $ogImage = self::$ogImage ?: self::DEFAULT_IMAGE;
        
        // Make sure image URL is absolute
        if (strpos($ogImage, 'http') !== 0) {
            $ogImage = self::SITE_URL . $ogImage;
        }
        
        $html = "\n<!-- SEO Meta Tags -->\n";
        
        // Basic meta tags
        if (self::$title) {
            $html .= "<title>" . htmlspecialchars(self::$title) . "</title>\n";
        }
        
        if (self::$description) {
            $html .= '<meta name="description" content="' . htmlspecialchars(self::$description) . '">' . "\n";
        }
        
        // Canonical URL
        $html .= '<link rel="canonical" href="' . htmlspecialchars($canonicalUrl) . '">' . "\n";
        
        // Open Graph tags
        $html .= '<meta property="og:type" content="' . htmlspecialchars(self::$pageType) . '">' . "\n";
        $html .= '<meta property="og:title" content="' . htmlspecialchars(self::$title) . '">' . "\n";
        $html .= '<meta property="og:description" content="' . htmlspecialchars(self::$description) . '">' . "\n";
        $html .= '<meta property="og:url" content="' . htmlspecialchars($canonicalUrl) . '">' . "\n";
        $html .= '<meta property="og:image" content="' . htmlspecialchars($ogImage) . '">' . "\n";
        $html .= '<meta property="og:site_name" content="' . htmlspecialchars(self::SITE_NAME) . '">' . "\n";
        
        // Twitter Card tags
        $html .= '<meta name="twitter:card" content="summary_large_image">' . "\n";
        $html .= '<meta name="twitter:title" content="' . htmlspecialchars(self::$title) . '">' . "\n";
        $html .= '<meta name="twitter:description" content="' . htmlspecialchars(self::$description) . '">' . "\n";
        $html .= '<meta name="twitter:image" content="' . htmlspecialchars($ogImage) . '">' . "\n";
        
        // Additional SEO tags
        $html .= '<meta name="robots" content="index, follow">' . "\n";
        $html .= '<meta name="author" content="' . htmlspecialchars(self::SITE_NAME) . '">' . "\n";
        $html .= '<meta name="viewport" content="width=device-width, initial-scale=1.0">' . "\n";
        
        // AdSense-friendly meta tags
        $html .= '<meta name="category" content="Sports">' . "\n";
        $html .= '<meta name="coverage" content="Local">' . "\n";
        $html .= '<meta name="distribution" content="Global">' . "\n";
        $html .= '<meta name="rating" content="General">' . "\n";
        $html .= '<meta name="language" content="English">' . "\n";
        
        // Content freshness and relevance
        $html .= '<meta name="revised" content="' . date('Y-m-d') . '">' . "\n";
        $html .= '<meta name="topic" content="Golf Courses Tennessee">' . "\n";
        
        return $html;
    }
    
    /**
     * Generate news keywords meta tag for AdSense optimization
     */
    public static function generateNewsKeywords($keywords = null) {
        return ''; // Keyword tags removed 2026-12-04: search engines ignore them.
        if ($keywords === null) {
            // Default news keywords based on content type
            $keywords = ['golf', 'Tennessee', 'sports', 'courses', 'reviews'];
        }
        
        if (is_array($keywords)) {
            $keywords = implode(', ', $keywords);
        }
        
        return '<meta name="news_keywords" content="' . htmlspecialchars($keywords) . '">' . "\n";
    }
    
    /**
     * Generate structured data JSON-LD
     */
    public static function generateStructuredData() {
        if (empty(self::$structuredData)) {
            return '';
        }
        
        $html = "\n<!-- Structured Data -->\n";
        foreach (self::$structuredData as $data) {
            $html .= '<script type="application/ld+json">' . "\n";
            $html .= json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";
            $html .= '</script>' . "\n";
        }
        
        return $html;
    }
    
    /**
     * Generate breadcrumb structured data
     */
    public static function generateBreadcrumbStructuredData() {
        if (empty(self::$breadcrumbs)) {
            return '';
        }
        
        $items = [];
        foreach (self::$breadcrumbs as $index => $breadcrumb) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $breadcrumb['name'],
                'item' => $breadcrumb['url'] ? self::SITE_URL . $breadcrumb['url'] : null
            ];
        }
        
        $breadcrumbData = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items
        ];
        
        self::addStructuredData($breadcrumbData);
    }
    
    /**
     * Generate golf course structured data
     */
    public static function generateGolfCourseStructuredData($course) {
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'GolfCourse',
            'name' => $course['name'],
            'description' => $course['description'],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $course['location'],
                'addressRegion' => 'TN',
                'addressCountry' => 'US'
            ],
            'url' => self::SITE_URL . '/courses/' . $course['slug'],
            'telephone' => $course['phone'] ?? null,
            'geo' => isset($course['latitude'], $course['longitude']) ? [
                '@type' => 'GeoCoordinates',
                'latitude' => $course['latitude'],
                'longitude' => $course['longitude']
            ] : null
        ];
        
        // Add rating if available
        if (isset($course['rating']) && $course['rating'] > 0) {
            $structuredData['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => $course['rating'],
                'bestRating' => 5,
                'worstRating' => 1
            ];
        }
        
        // Add images
        if (isset($course['image'])) {
            $structuredData['image'] = self::SITE_URL . $course['image'];
        }
        
        self::addStructuredData($structuredData);
    }
    
    /**
     * Generate website structured data
     */
    public static function generateWebsiteStructuredData() {
        $websiteData = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => self::SITE_NAME,
            'description' => self::SITE_DESCRIPTION,
            'url' => self::SITE_URL,
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => self::SITE_URL . '/courses?search={search_term_string}'
                ],
                'query-input' => 'required name=search_term_string'
            ]
        ];
        
        self::addStructuredData($websiteData);
    }
    
    /**
     * Generate organization structured data
     */
    public static function generateOrganizationStructuredData() {
        $organizationData = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => self::SITE_NAME,
            'description' => self::SITE_DESCRIPTION,
            'url' => self::SITE_URL,
            'logo' => self::SITE_URL . '/images/logo.png',
            'sameAs' => [
                // Add social media URLs here if available
            ]
        ];
        
        self::addStructuredData($organizationData);
    }
    
    /**
     * Get current URL
     */
    private static function getCurrentUrl() {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'tennesseegolfcourses.com';
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        
        return $protocol . '://' . $host . $uri;
    }
    
    /**
     * Set up SEO for homepage
     */
    public static function setupHomepage() {
        self::setTitle('Tennessee Golf Courses: Fees, Ratings and Maps for ' . self::courseCount() . ' Courses', false);
        self::setDescription('Green fees, par, yardage, rating and slope, designer and photos for ' . self::courseCount() . ' golf courses across Tennessee, public and private. Plus Tennessee golf news.');
        self::setCanonicalUrl(self::SITE_URL);
        self::setOgImage('/images/tennessee-golf-og.jpg');
        
        self::generateWebsiteStructuredData();
        self::generateOrganizationStructuredData();
    }
    
    /**
     * Set up SEO for about page
     */
    public static function setupAboutPage() {
        self::setTitle('About');
        self::setDescription('A small, independent site listing golf courses across Tennessee, with green fees, tee ratings, maps and photos.');
        self::setCanonicalUrl(self::SITE_URL . '/about');
        self::setOgImage('/images/tennessee-golf-og.jpg');
        
        self::addBreadcrumb('Home', '/');
        self::addBreadcrumb('About Us');
        self::generateBreadcrumbStructuredData();
        
        // Add organization structured data for About page
        self::generateOrganizationStructuredData();
    }
    
    /**
     * Set up SEO for contact page
     */
    public static function setupContactPage() {
        self::setTitle('Contact');
        self::setDescription('Send a correction, suggest a course we\'re missing, or ask a question. Course owners can send current fees, tees and photos.');
        self::setCanonicalUrl(self::SITE_URL . '/contact');
        self::setOgImage('/images/tennessee-golf-og.jpg');
        
        self::addBreadcrumb('Home', '/');
        self::addBreadcrumb('Contact Us');
        self::generateBreadcrumbStructuredData();
    }
    
    /**
     * Set up SEO for community page
     */
    public static function setupCommunityPage() {
        self::setTitle('Community - Tennessee Golf Courses');
        self::setDescription('Join the Tennessee Golf Courses community - connect with fellow golfers, share experiences, and discover new courses across the Volunteer State.');
        self::setKeywords([
            'Tennessee golf community',
            'golf community Tennessee',
            'Tennessee golfers network',
            'volunteer state golf community',
            'golf course discussions Tennessee',
            'Tennessee golf events',
            'golf club community',
            'Tennessee golf experiences'
        ]);
        self::setCanonicalUrl(self::SITE_URL . '/community');
        self::setOgImage('/images/tennessee-golf-og.jpg');
        
        self::addBreadcrumb('Home', '/');
        self::addBreadcrumb('Community');
        self::generateBreadcrumbStructuredData();
    }
    
    /**
     * Set up SEO for events page
     */
    public static function setupEventsPage() {
        self::setTitle('2026 Golf Tournament Schedule');
        self::setDescription('The 2026 tournament schedule month by month: LIV Golf, PGA Tour and Tennessee events.');
        self::setCanonicalUrl(self::SITE_URL . '/events');
        self::setOgImage('/images/tennessee-golf-og.jpg');
        
        self::addBreadcrumb('Home', '/');
        self::addBreadcrumb('Tournaments & Events');
        self::generateBreadcrumbStructuredData();
    }
    
    /**
     * Set up SEO for handicap page
     */
    public static function setupHandicapPage() {
        self::setTitle('Golf Handicap Calculator & Guide - Tennessee Golf Courses');
        self::setDescription('Learn about golf handicaps and calculate your handicap index. Complete guide to the USGA handicap system with interactive calculator for Tennessee golfers.');
        self::setKeywords([
            'golf handicap calculator',
            'USGA handicap system',
            'Tennessee golf handicap',
            'golf handicap index calculator',
            'how to calculate golf handicap',
            'golf scoring Tennessee',
            'handicap index guide',
            'USGA rules handicap'
        ]);
        self::setCanonicalUrl(self::SITE_URL . '/handicap');
        self::setOgImage('/images/tennessee-golf-og.jpg');
        
        self::addBreadcrumb('Home', '/');
        self::addBreadcrumb('Handicap Calculator');
        self::generateBreadcrumbStructuredData();
    }
    
    /**
     * Set up SEO for maps page
     */
    public static function setupMapsPage() {
        self::setTitle('Map of Tennessee Golf Courses');
        self::setDescription('A map of ' . self::courseCount() . ' golf courses across Tennessee. Tap West, Middle or East Tennessee to zoom in, then pick a course for its fees, phone and address.');
        self::setCanonicalUrl(self::SITE_URL . '/maps');
        self::setOgImage('/images/tennessee-golf-og.jpg');
        
        self::addBreadcrumb('Home', '/');
        self::addBreadcrumb('Course Maps');
        self::generateBreadcrumbStructuredData();
    }
    
    /**
     * Set up SEO for media page
     */
    public static function setupMediaPage() {
        self::setTitle('Media - Tennessee Golf Courses');
        self::setDescription('Tennessee Golf Courses Media Hub - Your source for golf news, course reviews, and media content covering golf across the Volunteer State.');
        self::setKeywords([
            'Tennessee golf media',
            'golf news Tennessee',
            'Tennessee golf coverage',
            'volunteer state golf news',
            'golf media hub Tennessee',
            'Tennessee golf reviews',
            'golf content Tennessee',
            'Tennessee golf journalism'
        ]);
        self::setCanonicalUrl(self::SITE_URL . '/media');
        self::setOgImage('/images/tennessee-golf-og.jpg');
        
        self::addBreadcrumb('Home', '/');
        self::addBreadcrumb('Media');
        self::generateBreadcrumbStructuredData();
    }
    
    /**
     * Set up SEO for news listing page
     */
    public static function setupNewsPage() {
        self::setTitle('Golf News');
        self::setDescription('PGA Tour and LIV Golf recaps, plus Tennessee golf: the Vols, the FedEx St. Jude in Memphis, and state amateur championships.');
        self::setCanonicalUrl(self::SITE_URL . '/news');
        self::setOgImage('/images/tennessee-golf-og.jpg');
        
        self::addBreadcrumb('Home', '/');
        self::addBreadcrumb('Golf News');
        self::generateBreadcrumbStructuredData();
    }
    
    /**
     * Set up SEO for reviews listing page
     */
    public static function setupReviewsPage() {
        self::setTitle('Course Guides and Equipment Reviews');
        self::setDescription('Best courses near Nashville, Memphis, Knoxville and Chattanooga, Nashville courses under $50, and picks for drivers, putters and golf balls.');
        self::setCanonicalUrl(self::SITE_URL . '/reviews');
        self::setOgImage('/images/tennessee-golf-og.jpg');
        
        self::addBreadcrumb('Home', '/');
        self::addBreadcrumb('Equipment Reviews');
        self::generateBreadcrumbStructuredData();
    }
    
    /**
     * Set up SEO for courses listing page
     */
    public static function setupCoursesPage() {
        self::setTitle('All ' . self::courseCount() . ' Golf Courses in Tennessee');
        self::setDescription('Every course in one table. Filter by West, Middle or East Tennessee, public or private, and holes. Sort by slope, yardage or year opened.');
        self::setCanonicalUrl(self::SITE_URL . '/courses');
        self::setOgImage('/images/tennessee-golf-og.jpg');
        
        self::addBreadcrumb('Home', '/');
        self::addBreadcrumb('Golf Courses');
        self::generateBreadcrumbStructuredData();
    }
    
    /**
     * Set up SEO for individual course page
     */
    public static function setupCoursePage($course) {
        $title = $course['name'] . ' Golf Course - ' . $course['location'];
        $description = $course['description'] . ' Located in ' . $course['location'] . '. ' . 
                      ($course['holes'] ?? 18) . ' holes, Par ' . ($course['par'] ?? 72) . '.';
        
        self::setTitle($title);
        self::setDescription($description);
        self::setKeywords([
            $course['name'], 
            $course['location'] . ' golf', 
            'Tennessee golf course',
            $course['designer'] ?? 'golf course design'
        ]);
        self::setCanonicalUrl(self::SITE_URL . '/courses/' . $course['slug']);
        self::setOgImage($course['image'] ?? self::DEFAULT_IMAGE);
        self::setPageType('article');
        
        self::addBreadcrumb('Home', '/');
        self::addBreadcrumb('Golf Courses', '/courses');
        self::addBreadcrumb($course['name']);
        self::generateBreadcrumbStructuredData();
        
        self::generateGolfCourseStructuredData($course);
    }
    
    /**
     * Set up SEO for individual article page (news/reviews)
     */
    public static function setupArticlePage($article) {
        self::setTitle($article['title']);
        self::setDescription($article['description']);
        
        // Set keywords based on category
        $keywords = ['golf', 'Tennessee golf'];
        if (isset($article['category'])) {
            switch (strtolower($article['category'])) {
                case 'tournament news':
                    $keywords = array_merge($keywords, ['golf tournament', 'professional golf', 'PGA Tour', 'tournament coverage']);
                    break;
                case 'major championships':
                    $keywords = array_merge($keywords, ['major championships', 'golf majors', 'professional golf']);
                    break;
                case 'amateur golf':
                    $keywords = array_merge($keywords, ['amateur golf', 'Tennessee amateur', 'golf championship']);
                    break;
                case 'tennessee news':
                    $keywords = array_merge($keywords, ['Tennessee golf news', 'local golf']);
                    break;
                case 'course reviews':
                    $keywords = array_merge($keywords, ['golf course review', 'course ratings', 'Tennessee golf courses']);
                    break;
                case 'equipment reviews':
                    $keywords = array_merge($keywords, ['golf equipment', 'golf gear', 'equipment review']);
                    break;
                default:
                    $keywords = array_merge($keywords, ['golf news']);
            }
        }
        self::setKeywords($keywords);
        
        // Determine if this is a news or review article for URL structure
        $urlPrefix = '/news/';
        if (isset($article['category']) && strpos(strtolower($article['category']), 'review') !== false) {
            $urlPrefix = '/reviews/';
        }
        
        self::setCanonicalUrl(self::SITE_URL . $urlPrefix . basename($_SERVER['PHP_SELF'], '.php'));
        self::setOgImage($article['image'] ?? self::DEFAULT_IMAGE);
        self::setPageType('article');
        
        // Add breadcrumbs
        self::addBreadcrumb('Home', '/');
        if ($urlPrefix === '/reviews/') {
            self::addBreadcrumb('Reviews', '/reviews');
        } else {
            self::addBreadcrumb('Golf News', '/news');
        }
        self::addBreadcrumb($article['title']);
        self::generateBreadcrumbStructuredData();
        
        // Add article structured data
        $articleData = [
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => $article['title'],
            'description' => $article['description'],
            'image' => [
                '@type' => 'ImageObject',
                'url' => self::SITE_URL . $article['image'],
                'width' => 1200,
                'height' => 630
            ],
            'datePublished' => $article['date'] . 'T00:00:00Z',
            'dateModified' => $article['date'] . 'T00:00:00Z',
            'author' => [
                '@type' => 'Person',
                'name' => $article['author'] ?? 'Tennessee Golf Courses'
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => self::SITE_NAME,
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => self::SITE_URL . '/images/logos/tab-logo.webp'
                ]
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => self::SITE_URL . $urlPrefix . basename($_SERVER['PHP_SELF'], '.php')
            ]
        ];
        
        self::addStructuredData($articleData);
    }
}
?>