<?php
/**
 * HTML Head - included in all pages
 * Variables: $pageTitle, $pageDescription, $pageCanonical, $ogTitle, $ogDescription
 */
$siteName = getSetting('site_name', "Gary's Tech Hub");
$seoTitle = $pageTitle ?? $siteName;
$seoDesc = $pageDescription ?? getSetting('hero_subheading', '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($seoTitle) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= SITE_URL ?>/favicon.svg">
    <link rel="icon" type="image/x-icon" href="<?= SITE_URL ?>/favicon.ico">
    <meta name="description" content="<?= e($seoDesc) ?>">
    <?php if (!empty($pageCanonical)): ?>
    <link rel="canonical" href="<?= e($pageCanonical) ?>">
    <?php endif; ?>
    <meta property="og:title" content="<?= e($ogTitle ?? $seoTitle) ?>">
    <meta property="og:description" content="<?= e($ogDescription ?? $seoDesc) ?>">
    <meta property="og:url" content="<?= e($pageCanonical ?? SITE_URL . $_SERVER['REQUEST_URI']) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_IE">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <?php if (!empty($ogImage)): ?>
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <?php endif; ?>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@garystechhub">
    <meta name="twitter:title" content="<?= e($ogTitle ?? $seoTitle) ?>">
    <meta name="twitter:description" content="<?= e($ogDescription ?? $seoDesc) ?>">
    <meta name="geo.region" content="IE-D">
    <meta name="geo.placename" content="<?= e(getSetting('city', 'Killiney')) ?>, <?= e(getSetting('county', 'Dublin')) ?>">
    <link href="<?= SITE_URL ?>/assets/fontawesome/css/all.min.css" rel="stylesheet">
    <script>
    // Font Awesome fallback: if local FA fails to load, use CDN
    document.addEventListener('DOMContentLoaded', function() {
        var testIcon = document.createElement('i');
        testIcon.className = 'fas fa-check';
        testIcon.style.cssText = 'position:absolute;left:-9999px;';
        document.body.appendChild(testIcon);
        var computed = window.getComputedStyle(testIcon, ':before').content;
        if (!computed || computed === 'none' || computed === 'normal' || computed === '""') {
            var link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css';
            document.head.appendChild(link);
        }
        document.body.removeChild(testIcon);
    });
    </script>
    <link href="<?= SITE_URL ?>/assets/css/styles.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Orbitron:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php $customCss = getSetting('custom_css', ''); if (!empty($customCss)): ?>
    <style id="custom-css"><?= $customCss ?></style>
    <?php endif; ?>
    <?= renderSchema() ?>
</head>
<body class="bg-brand-dark text-white font-sans overflow-x-hidden circuit-bg">
