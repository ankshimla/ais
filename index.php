<?php
/**
 * Gary's Tech Hub CMS - Main Entry Point
 * Routes all requests to the appropriate template
 */

// Check if install is needed
if (file_exists(__DIR__ . '/install.php')) {
    try {
        require_once __DIR__ . '/config/database.php';
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->query("SELECT 1 FROM settings LIMIT 1");
    } catch (Exception $e) {
        // Database not set up yet - redirect to installer
        header('Location: /install.php');
        exit;
    }
}

require_once __DIR__ . '/includes/router.php';
route();
