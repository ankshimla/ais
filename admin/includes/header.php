<?php
require_once __DIR__ . '/../../includes/functions.php';
startSecureSession();
if (basename($_SERVER['PHP_SELF']) !== 'login.php') {
    requireLogin();
}
$csrf = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin') ?> - Gary's Tech Hub CMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary: #0066cc;
            --secondary: #00d4ff;
            --dark: #0a0e1a;
            --darker: #060912;
            --card: rgba(255,255,255,0.05);
            --border: rgba(255,255,255,0.1);
            --text: #e2e8f0;
            --muted: #94a3b8;
            --success: #22c55e;
            --danger: #ef4444;
            --warning: #f59e0b;
        }
        body { font-family: 'Inter', sans-serif; background: var(--darker); color: var(--text); min-height: 100vh; display: flex; }

        /* Sidebar */
        .sidebar { width: 260px; background: var(--dark); border-right: 1px solid var(--border); min-height: 100vh; position: fixed; top: 0; left: 0; z-index: 100; overflow-y: auto; }
        .sidebar-header { padding: 1.5rem; border-bottom: 1px solid var(--border); text-align: center; }
        .sidebar-header h2 { color: var(--secondary); font-size: 1.1rem; }
        .sidebar-header small { color: var(--muted); font-size: 0.75rem; }
        .sidebar-nav { padding: 1rem 0; }
        .sidebar-nav a { display: flex; align-items: center; gap: 0.75rem; padding: 0.7rem 1.5rem; color: var(--muted); text-decoration: none; font-size: 0.9rem; transition: all 0.2s; }
        .sidebar-nav a:hover, .sidebar-nav a.active { color: #fff; background: rgba(0,212,255,0.1); border-right: 3px solid var(--secondary); }
        .sidebar-nav a i { width: 20px; text-align: center; }
        .sidebar-nav .divider { height: 1px; background: var(--border); margin: 0.5rem 1.5rem; }
        .sidebar-nav .label { padding: 0.5rem 1.5rem; color: var(--muted); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; }

        /* Main Content */
        .main { margin-left: 260px; flex: 1; min-height: 100vh; }
        .topbar { background: var(--dark); border-bottom: 1px solid var(--border); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 50; }
        .topbar h1 { font-size: 1.3rem; font-weight: 600; }
        .topbar-actions { display: flex; align-items: center; gap: 1rem; }
        .topbar-actions a { color: var(--muted); text-decoration: none; font-size: 0.85rem; }
        .topbar-actions a:hover { color: #fff; }
        .content { padding: 2rem; }

        /* Cards */
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 1.5rem; margin-bottom: 1.5rem; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--border); }
        .card-header h3 { font-size: 1.1rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 1.5rem; }
        .stat-card .number { font-size: 2rem; font-weight: 700; color: var(--secondary); }
        .stat-card .label { color: var(--muted); font-size: 0.85rem; margin-top: 0.25rem; }

        /* Forms */
        .form-group { margin-bottom: 1.25rem; }
        .form-group label { display: block; margin-bottom: 0.4rem; color: var(--text); font-size: 0.9rem; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 0.65rem 1rem; border: 1px solid var(--border); border-radius: 8px;
            background: rgba(255,255,255,0.05); color: #fff; font-size: 0.9rem; font-family: inherit;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: var(--secondary); }
        .form-group textarea { min-height: 100px; resize: vertical; }
        .form-group small { color: var(--muted); font-size: 0.8rem; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; }

        /* Buttons */
        .btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.2rem; border: none; border-radius: 8px; font-size: 0.9rem; font-weight: 500; cursor: pointer; text-decoration: none; transition: all 0.2s; }
        .btn-primary { background: linear-gradient(135deg, var(--primary), var(--secondary)); color: #fff; }
        .btn-primary:hover { opacity: 0.9; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { opacity: 0.8; }
        .btn-secondary { background: rgba(255,255,255,0.1); color: var(--text); border: 1px solid var(--border); }
        .btn-secondary:hover { background: rgba(255,255,255,0.15); }
        .btn-success { background: var(--success); color: #fff; }
        .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.8rem; }

        /* Table */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        table th, table td { padding: 0.75rem 1rem; text-align: left; border-bottom: 1px solid var(--border); font-size: 0.9rem; }
        table th { color: var(--muted); font-weight: 500; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; }
        table tr:hover { background: rgba(255,255,255,0.02); }
        table .actions { display: flex; gap: 0.5rem; }

        /* Alerts */
        .alert { padding: 0.8rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.9rem; }
        .alert-success { background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.3); color: #86efac; }
        .alert-error { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3); color: #fca5a5; }
        .alert-info { background: rgba(0,212,255,0.15); border: 1px solid rgba(0,212,255,0.3); color: #67e8f9; }

        /* Badge */
        .badge { display: inline-block; padding: 0.2rem 0.6rem; border-radius: 20px; font-size: 0.75rem; font-weight: 500; }
        .badge-success { background: rgba(34,197,94,0.2); color: #86efac; }
        .badge-warning { background: rgba(245,158,11,0.2); color: #fcd34d; }
        .badge-danger { background: rgba(239,68,68,0.2); color: #fca5a5; }
        .badge-info { background: rgba(0,212,255,0.2); color: #67e8f9; }

        /* Tabs */
        .tabs { display: flex; gap: 0; border-bottom: 1px solid var(--border); margin-bottom: 1.5rem; }
        .tab { padding: 0.75rem 1.5rem; color: var(--muted); cursor: pointer; border-bottom: 2px solid transparent; font-size: 0.9rem; text-decoration: none; }
        .tab:hover { color: #fff; }
        .tab.active { color: var(--secondary); border-bottom-color: var(--secondary); }
        .tab-content { display: none; }
        .tab-content.active { display: block; }

        /* Image preview */
        .img-preview { max-width: 200px; max-height: 100px; border-radius: 8px; margin-top: 0.5rem; }
        .file-input-wrap { position: relative; }
        .file-input-wrap input[type="file"] { padding: 0.5rem; }

        /* Modal */
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 200; align-items: center; justify-content: center; }
        .modal-overlay.active { display: flex; }
        .modal { background: var(--dark); border: 1px solid var(--border); border-radius: 12px; padding: 2rem; max-width: 500px; width: 90%; }
        .modal h3 { margin-bottom: 1rem; }

        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; min-height: auto; }
            .main { margin-left: 0; }
            .form-row, .form-row-3 { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-microchip"></i> Gary's Tech Hub</h2>
            <small>CMS Admin Panel</small>
        </div>
        <nav class="sidebar-nav">
            <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="settings.php" class="<?= basename($_SERVER['PHP_SELF']) === 'settings.php' ? 'active' : '' ?>"><i class="fas fa-cog"></i> Settings</a>
            <a href="homepage.php" class="<?= basename($_SERVER['PHP_SELF']) === 'homepage.php' ? 'active' : '' ?>"><i class="fas fa-home"></i> Homepage</a>
            <div class="divider"></div>
            <div class="label">Content</div>
            <a href="services.php" class="<?= basename($_SERVER['PHP_SELF']) === 'services.php' ? 'active' : '' ?>"><i class="fas fa-wrench"></i> Services</a>
            <a href="locations.php" class="<?= basename($_SERVER['PHP_SELF']) === 'locations.php' ? 'active' : '' ?>"><i class="fas fa-map-marker-alt"></i> Locations</a>
            <a href="blog.php" class="<?= basename($_SERVER['PHP_SELF']) === 'blog.php' ? 'active' : '' ?>"><i class="fas fa-newspaper"></i> Blog</a>
            <a href="faqs.php" class="<?= basename($_SERVER['PHP_SELF']) === 'faqs.php' ? 'active' : '' ?>"><i class="fas fa-question-circle"></i> FAQs</a>
            <a href="testimonials.php" class="<?= basename($_SERVER['PHP_SELF']) === 'testimonials.php' ? 'active' : '' ?>"><i class="fas fa-star"></i> Testimonials</a>
            <a href="pages.php" class="<?= basename($_SERVER['PHP_SELF']) === 'pages.php' ? 'active' : '' ?>"><i class="fas fa-file"></i> Pages</a>
            <div class="divider"></div>
            <div class="label">Media</div>
            <a href="media.php" class="<?= basename($_SERVER['PHP_SELF']) === 'media.php' ? 'active' : '' ?>"><i class="fas fa-images"></i> Media Library</a>
            <div class="divider"></div>
            <a href="<?= SITE_URL ?>" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <div class="main">
        <div class="topbar">
            <h1><?= e($pageTitle ?? 'Dashboard') ?></h1>
            <div class="topbar-actions">
                <span><i class="fas fa-user"></i> <?= e($_SESSION['admin_name'] ?? 'Admin') ?></span>
                <a href="<?= SITE_URL ?>" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a>
            </div>
        </div>
        <div class="content">
            <?php if (isset($_SESSION['flash_success'])): ?>
                <div class="alert alert-success"><?= e($_SESSION['flash_success']) ?></div>
                <?php unset($_SESSION['flash_success']); ?>
            <?php endif; ?>
            <?php if (isset($_SESSION['flash_error'])): ?>
                <div class="alert alert-error"><?= e($_SESSION['flash_error']) ?></div>
                <?php unset($_SESSION['flash_error']); ?>
            <?php endif; ?>
