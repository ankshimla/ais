<?php
/**
 * Core Helper Functions
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

// Get a setting value
function getSetting($key, $default = '') {
    static $cache = [];
    if (empty($cache)) {
        $rows = db()->fetchAll("SELECT setting_key, setting_value FROM settings");
        foreach ($rows as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    }
    return $cache[$key] ?? $default;
}

// Update a setting
function updateSetting($key, $value) {
    $exists = db()->fetchColumn("SELECT COUNT(*) FROM settings WHERE setting_key = ?", [$key]);
    if ($exists) {
        db()->update('settings', ['setting_value' => $value], 'setting_key = ?', [$key]);
    } else {
        db()->insert('settings', ['setting_key' => $key, 'setting_value' => $value]);
    }
}

// Get all services
function getServices($parentId = null) {
    if ($parentId === null) {
        return db()->fetchAll("SELECT * FROM services WHERE parent_id IS NULL AND is_active = 1 ORDER BY sort_order");
    }
    return db()->fetchAll("SELECT * FROM services WHERE parent_id = ? AND is_active = 1 ORDER BY sort_order", [$parentId]);
}

// Get service by slug
function getServiceBySlug($slug) {
    return db()->fetchOne("SELECT * FROM services WHERE slug = ? AND is_active = 1", [$slug]);
}

// Get service by ID
function getServiceById($id) {
    return db()->fetchOne("SELECT * FROM services WHERE id = ?", [$id]);
}

// Get all locations
function getLocations() {
    return db()->fetchAll("SELECT * FROM locations WHERE is_active = 1 ORDER BY name");
}

// Get location by slug
function getLocationBySlug($slug) {
    return db()->fetchOne("SELECT * FROM locations WHERE slug = ? AND is_active = 1", [$slug]);
}

// Get blog posts
function getBlogPosts($limit = 10, $offset = 0) {
    return db()->fetchAll(
        "SELECT p.*, c.name as category_name, c.slug as category_slug
         FROM blog_posts p
         LEFT JOIN blog_categories c ON p.category_id = c.id
         WHERE p.status = 'published'
         ORDER BY p.published_at DESC
         LIMIT ? OFFSET ?",
        [$limit, $offset]
    );
}

// Get blog post by slug
function getBlogPostBySlug($slug) {
    return db()->fetchOne(
        "SELECT p.*, c.name as category_name, c.slug as category_slug
         FROM blog_posts p
         LEFT JOIN blog_categories c ON p.category_id = c.id
         WHERE p.slug = ? AND p.status = 'published'",
        [$slug]
    );
}

// Get FAQs by category
function getFAQsByCategory($category = null) {
    if ($category) {
        return db()->fetchAll("SELECT * FROM faqs WHERE category = ? AND is_active = 1 ORDER BY sort_order", [$category]);
    }
    return db()->fetchAll("SELECT * FROM faqs WHERE is_active = 1 ORDER BY category, sort_order");
}

// Get page blocks
function getPageBlocks($pageId) {
    return db()->fetchAll("SELECT * FROM page_blocks WHERE page_id = ? ORDER BY sort_order", [$pageId]);
}

// Generate slug
function generateSlug($text) {
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return trim($slug, '-');
}

// Upload file securely
function uploadFile($file, $subfolder = '') {
    if ($file['error'] !== UPLOAD_ERR_OK) return false;
    if ($file['size'] > MAX_UPLOAD_SIZE) return false;

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_EXTENSIONS)) return false;

    // Verify it's a real image
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
    if (!in_array($mime, $allowedMimes)) return false;

    $filename = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file['name']);
    $uploadDir = UPLOAD_PATH . ($subfolder ? $subfolder . '/' : '');

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $path = $uploadDir . $filename;
    if (move_uploaded_file($file['tmp_name'], $path)) {
        return ($subfolder ? $subfolder . '/' : '') . $filename;
    }
    return false;
}

// Escape output
function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// Truncate text
function truncate($text, $length = 150) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

// Get current URL path
function currentPath() {
    return parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
}

// Check if current page
function isCurrentPage($path) {
    return currentPath() === $path;
}

// Format price
function formatPrice($price) {
    if (empty($price) || $price == 0) return 'Free';
    return '€' . number_format($price, 2);
}

// Get page meta
function getPageMeta($type, $slug = '') {
    if ($slug) {
        return db()->fetchOne("SELECT * FROM page_meta WHERE page_type = ? AND page_slug = ?", [$type, $slug]);
    }
    return db()->fetchOne("SELECT * FROM page_meta WHERE page_type = ?", [$type]);
}

// Render Schema.org JSON-LD
function renderSchema($type = 'LocalBusiness', $extra = []) {
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => $type,
        'name' => getSetting('site_name', "Gary's Tech Hub"),
        'telephone' => getSetting('phone', '+353 87 645 8519'),
        'email' => getSetting('email', 'info@garystechhub.ie'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => getSetting('address', 'Killiney Shopping Centre'),
            'addressLocality' => getSetting('city', 'Killiney'),
            'addressRegion' => getSetting('county', 'Dublin'),
            'addressCountry' => 'IE'
        ],
        'url' => SITE_URL,
        'image' => SITE_URL . '/uploads/' . getSetting('logo', 'images/Garystechhub.jpg.png')
    ];
    $schema = array_merge($schema, $extra);
    return '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . '</script>';
}

// Pagination helper
function paginate($total, $perPage, $currentPage) {
    $totalPages = ceil($total / $perPage);
    $currentPage = max(1, min($currentPage, $totalPages));
    return [
        'total' => $total,
        'per_page' => $perPage,
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'offset' => ($currentPage - 1) * $perPage
    ];
}
