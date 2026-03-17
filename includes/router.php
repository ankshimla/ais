<?php
/**
 * Simple Router
 * Handles SEO-friendly URLs
 */

require_once __DIR__ . '/functions.php';

function route() {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $uri = rtrim($uri, '/');
    if (empty($uri)) $uri = '/';

    // Static routes
    $routes = [
        '/' => 'templates/pages/home.php',
        '/about' => 'templates/pages/about.php',
        '/pricing' => 'templates/pages/pricing.php',
        '/contact' => 'templates/pages/contact.php',
        '/blog' => 'templates/pages/blog.php',
        '/faq' => 'templates/pages/faq.php',
        '/fixhub' => 'templates/pages/fixhub.php',
    ];

    // Check static routes
    if (isset($routes[$uri])) {
        require __DIR__ . '/../' . $routes[$uri];
        return;
    }

    // Blog post: /blog/{slug}
    if (preg_match('#^/blog/([a-z0-9-]+)$#', $uri, $matches)) {
        $_GET['slug'] = $matches[1];
        require __DIR__ . '/../templates/pages/blog-post.php';
        return;
    }

    // Service category: /services/{slug}
    if (preg_match('#^/services/([a-z0-9-]+)$#', $uri, $matches)) {
        $_GET['slug'] = $matches[1];
        require __DIR__ . '/../templates/pages/service.php';
        return;
    }

    // Location hub: /locations/{county}
    if (preg_match('#^/locations/([a-z0-9-]+)$#', $uri, $matches)) {
        $_GET['slug'] = $matches[1];
        require __DIR__ . '/../templates/pages/location.php';
        return;
    }

    // Location + Service: /{service}-{county} (e.g., /phone-repairs-dublin)
    if (preg_match('#^/([a-z0-9-]+)-(' . getCountySlugsPattern() . ')$#', $uri, $matches)) {
        $_GET['service_slug'] = $matches[1];
        $_GET['location_slug'] = $matches[2];
        require __DIR__ . '/../templates/pages/location-service.php';
        return;
    }

    // 404
    http_response_code(404);
    require __DIR__ . '/../templates/pages/404.php';
}

function getCountySlugsPattern() {
    static $pattern = null;
    if ($pattern === null) {
        try {
            $locations = db()->fetchAll("SELECT slug FROM locations WHERE is_active = 1");
            $slugs = array_column($locations, 'slug');
            $pattern = implode('|', $slugs);
        } catch (Exception $e) {
            $pattern = 'dublin|cork|galway|limerick|waterford|kerry|clare|meath|kildare|wicklow|wexford|kilkenny|louth|mayo|sligo|donegal|roscommon|leitrim|offaly|westmeath|longford|tipperary|carlow|laois|monaghan|cavan';
        }
    }
    return $pattern;
}
