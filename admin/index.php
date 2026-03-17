<?php
$pageTitle = 'Dashboard';
require_once 'includes/header.php';

$totalServices = db()->fetchColumn("SELECT COUNT(*) FROM services WHERE is_active = 1");
$totalLocations = db()->fetchColumn("SELECT COUNT(*) FROM locations WHERE is_active = 1");
$totalPosts = db()->fetchColumn("SELECT COUNT(*) FROM blog_posts WHERE status = 'published'");
$totalFaqs = db()->fetchColumn("SELECT COUNT(*) FROM faqs WHERE is_active = 1");
$recentPosts = db()->fetchAll("SELECT * FROM blog_posts ORDER BY created_at DESC LIMIT 5");
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="number"><?= $totalServices ?></div>
        <div class="label">Active Services</div>
    </div>
    <div class="stat-card">
        <div class="number"><?= $totalLocations ?></div>
        <div class="label">Locations</div>
    </div>
    <div class="stat-card">
        <div class="number"><?= $totalPosts ?></div>
        <div class="label">Blog Posts</div>
    </div>
    <div class="stat-card">
        <div class="number"><?= $totalFaqs ?></div>
        <div class="label">FAQs</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Quick Actions</h3>
    </div>
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="settings.php" class="btn btn-secondary"><i class="fas fa-cog"></i> Site Settings</a>
        <a href="homepage.php" class="btn btn-secondary"><i class="fas fa-home"></i> Edit Homepage</a>
        <a href="services.php?action=add" class="btn btn-secondary"><i class="fas fa-plus"></i> Add Service</a>
        <a href="blog.php?action=add" class="btn btn-secondary"><i class="fas fa-plus"></i> New Blog Post</a>
        <a href="locations.php" class="btn btn-secondary"><i class="fas fa-map-marker-alt"></i> Manage Locations</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Recent Blog Posts</h3>
        <a href="blog.php?action=add" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> New Post</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Title</th><th>Status</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($recentPosts as $post): ?>
                <tr>
                    <td><?= e($post['title']) ?></td>
                    <td><span class="badge badge-<?= $post['status'] === 'published' ? 'success' : 'warning' ?>"><?= e($post['status']) ?></span></td>
                    <td><?= date('M j, Y', strtotime($post['created_at'])) ?></td>
                    <td class="actions">
                        <a href="blog.php?action=edit&id=<?= $post['id'] ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($recentPosts)): ?>
                <tr><td colspan="4" style="color: var(--muted); text-align: center;">No blog posts yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
