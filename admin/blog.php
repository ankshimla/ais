<?php
$pageTitle = 'Blog';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'save') {
        $data = [
            'title' => trim($_POST['title']),
            'slug' => generateSlug($_POST['slug'] ?: $_POST['title']),
            'excerpt' => trim($_POST['excerpt'] ?? ''),
            'content' => $_POST['content'] ?? '',
            'category_id' => !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null,
            'seo_title' => trim($_POST['seo_title'] ?? ''),
            'seo_description' => trim($_POST['seo_description'] ?? ''),
            'status' => $_POST['status'] ?? 'draft',
            'author' => trim($_POST['author'] ?? 'Gary'),
            'read_time' => trim($_POST['read_time'] ?? ''),
        ];
        if ($data['status'] === 'published' && empty($_POST['id'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }
        if (!empty($_FILES['featured_image']['name'])) {
            $path = uploadFile($_FILES['featured_image'], 'blog');
            if ($path) $data['featured_image'] = $path;
        }

        if (!empty($_POST['id'])) {
            db()->update('blog_posts', $data, 'id = ?', [(int)$_POST['id']]);
            $_SESSION['flash_success'] = 'Post updated!';
        } else {
            db()->insert('blog_posts', $data);
            $_SESSION['flash_success'] = 'Post created!';
        }
        header('Location: blog.php');
        exit;
    }

    if ($postAction === 'delete' && !empty($_POST['id'])) {
        db()->delete('blog_posts', 'id = ?', [(int)$_POST['id']]);
        $_SESSION['flash_success'] = 'Post deleted!';
        header('Location: blog.php');
        exit;
    }

    // Category management
    if ($postAction === 'save_category') {
        $catData = [
            'name' => trim($_POST['cat_name']),
            'slug' => generateSlug($_POST['cat_slug'] ?: $_POST['cat_name']),
            'description' => trim($_POST['cat_description'] ?? '')
        ];
        if (!empty($_POST['cat_id'])) {
            db()->update('blog_categories', $catData, 'id = ?', [(int)$_POST['cat_id']]);
        } else {
            db()->insert('blog_categories', $catData);
        }
        $_SESSION['flash_success'] = 'Category saved!';
        header('Location: blog.php?action=categories');
        exit;
    }
}

if ($action === 'list'):
    $posts = db()->fetchAll("SELECT p.*, c.name as category_name FROM blog_posts p LEFT JOIN blog_categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
?>
    <div class="card">
        <div class="card-header">
            <h3>Blog Posts</h3>
            <div style="display: flex; gap: 0.5rem;">
                <a href="?action=categories" class="btn btn-secondary btn-sm"><i class="fas fa-tags"></i> Categories</a>
                <a href="?action=add" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> New Post</a>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Title</th><th>Category</th><th>Author</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($posts as $post): ?>
                <tr>
                    <td><strong><?= e($post['title']) ?></strong></td>
                    <td><span class="badge badge-info"><?= e($post['category_name'] ?? 'Uncategorized') ?></span></td>
                    <td><?= e($post['author']) ?></td>
                    <td><span class="badge badge-<?= $post['status'] === 'published' ? 'success' : 'warning' ?>"><?= e($post['status']) ?></span></td>
                    <td><?= date('M j, Y', strtotime($post['created_at'])) ?></td>
                    <td class="actions">
                        <a href="?action=edit&id=<?= $post['id'] ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
                        <form method="POST" style="display:inline;">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $post['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger btn-delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($posts)): ?>
                <tr><td colspan="6" style="text-align: center; color: var(--muted);">No posts yet.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($action === 'categories'):
    $categories = db()->fetchAll("SELECT c.*, (SELECT COUNT(*) FROM blog_posts WHERE category_id = c.id) as post_count FROM blog_categories c ORDER BY c.name");
?>
    <div class="card">
        <div class="card-header">
            <h3>Blog Categories</h3>
            <a href="?action=list" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back to Posts</a>
        </div>
        <form method="POST" style="margin-bottom: 1.5rem; padding: 1rem; border: 1px solid var(--border); border-radius: 8px;">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="save_category">
            <div class="form-row-3">
                <div class="form-group"><label>Name</label><input type="text" name="cat_name" required></div>
                <div class="form-group"><label>Slug</label><input type="text" name="cat_slug"></div>
                <div class="form-group"><label>Description</label><input type="text" name="cat_description"></div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Category</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Slug</th><th>Posts</th></tr></thead>
                <tbody>
                <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?= e($cat['name']) ?></td>
                    <td style="color: var(--muted);"><?= e($cat['slug']) ?></td>
                    <td><span class="badge badge-info"><?= $cat['post_count'] ?></span></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($action === 'add' || $action === 'edit'):
    $post = $action === 'edit' ? db()->fetchOne("SELECT * FROM blog_posts WHERE id = ?", [$id]) : null;
    $categories = db()->fetchAll("SELECT * FROM blog_categories ORDER BY name");
?>
    <form method="POST" enctype="multipart/form-data">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="save">
        <?php if ($post): ?><input type="hidden" name="id" value="<?= $post['id'] ?>"><?php endif; ?>

        <div class="card">
            <h3 style="margin-bottom: 1rem;"><?= $post ? 'Edit' : 'New' ?> Blog Post</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" value="<?= e($post['title'] ?? '') ?>" required data-slug-source="[name='slug']">
                </div>
                <div class="form-group">
                    <label>URL Slug</label>
                    <input type="text" name="slug" value="<?= e($post['slug'] ?? '') ?>" data-slug-target>
                </div>
            </div>
            <div class="form-group">
                <label>Excerpt</label>
                <textarea name="excerpt" style="min-height: 60px;"><?= e($post['excerpt'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Content (HTML)</label>
                <textarea name="content" style="min-height: 300px;"><?= e($post['content'] ?? '') ?></textarea>
            </div>
            <div class="form-row-3">
                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id">
                        <option value="">— Select —</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($post && $post['category_id'] == $cat['id']) ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Author</label>
                    <input type="text" name="author" value="<?= e($post['author'] ?? 'Gary') ?>">
                </div>
                <div class="form-group">
                    <label>Read Time</label>
                    <input type="text" name="read_time" value="<?= e($post['read_time'] ?? '') ?>" placeholder="e.g., 5 min read">
                </div>
            </div>
            <div class="form-group">
                <label>Featured Image</label>
                <?php if (!empty($post['featured_image'])): ?>
                    <img src="<?= SITE_URL ?>/uploads/<?= e($post['featured_image']) ?>" class="img-preview">
                <?php endif; ?>
                <input type="file" name="featured_image" accept="image/*">
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="draft" <?= ($post && $post['status'] === 'draft') ? 'selected' : '' ?>>Draft</option>
                    <option value="published" <?= ($post && $post['status'] === 'published') ? 'selected' : '' ?>>Published</option>
                </select>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>SEO</h3></div>
            <div class="form-group"><label>SEO Title</label><input type="text" name="seo_title" value="<?= e($post['seo_title'] ?? '') ?>"></div>
            <div class="form-group"><label>SEO Description</label><textarea name="seo_description" style="min-height: 60px;"><?= e($post['seo_description'] ?? '') ?></textarea></div>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Post</button>
            <a href="blog.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
