<?php
$pageTitle = 'Pages & Blocks';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'save_page') {
        $data = [
            'title' => trim($_POST['title']),
            'slug' => generateSlug($_POST['slug'] ?: $_POST['title']),
            'template' => $_POST['template'] ?? 'default',
            'seo_title' => trim($_POST['seo_title'] ?? ''),
            'seo_description' => trim($_POST['seo_description'] ?? ''),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];
        if (!empty($_POST['id'])) {
            db()->update('pages', $data, 'id = ?', [(int)$_POST['id']]);
            $_SESSION['flash_success'] = 'Page updated!';
        } else {
            db()->insert('pages', $data);
            $_SESSION['flash_success'] = 'Page created!';
        }
        header('Location: pages.php');
        exit;
    }

    if ($postAction === 'save_blocks' && !empty($_POST['page_id'])) {
        $pageId = (int)$_POST['page_id'];
        db()->delete('page_blocks', 'page_id = ?', [$pageId]);
        if (isset($_POST['block_type'])) {
            foreach ($_POST['block_type'] as $i => $type) {
                db()->insert('page_blocks', [
                    'page_id' => $pageId,
                    'block_type' => $type,
                    'title' => trim($_POST['block_title'][$i] ?? ''),
                    'content' => $_POST['block_content'][$i] ?? '',
                    'image' => $_POST['block_image'][$i] ?? '',
                    'sort_order' => $i
                ]);
            }
        }
        $_SESSION['flash_success'] = 'Blocks saved!';
        header("Location: pages.php?action=blocks&id=$pageId");
        exit;
    }

    if ($postAction === 'delete' && !empty($_POST['id'])) {
        db()->delete('pages', 'id = ?', [(int)$_POST['id']]);
        $_SESSION['flash_success'] = 'Page deleted!';
        header('Location: pages.php');
        exit;
    }
}

if ($action === 'list'):
    $pages = db()->fetchAll("SELECT p.*, (SELECT COUNT(*) FROM page_blocks WHERE page_id = p.id) as block_count FROM pages p ORDER BY p.title");
?>
    <div class="card">
        <div class="card-header"><h3>Pages</h3><a href="?action=add" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Page</a></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Title</th><th>Slug</th><th>Blocks</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($pages as $page): ?>
                <tr>
                    <td><strong><?= e($page['title']) ?></strong></td>
                    <td style="color: var(--muted);">/<?= e($page['slug']) ?></td>
                    <td><span class="badge badge-info"><?= $page['block_count'] ?></span></td>
                    <td><span class="badge badge-<?= $page['is_active'] ? 'success' : 'danger' ?>"><?= $page['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                    <td class="actions">
                        <a href="?action=blocks&id=<?= $page['id'] ?>" class="btn btn-sm btn-primary" title="Edit Blocks"><i class="fas fa-th-large"></i></a>
                        <a href="?action=edit&id=<?= $page['id'] ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
                        <form method="POST" style="display:inline;"><?= csrfField() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $page['id'] ?>"><button type="submit" class="btn btn-sm btn-danger btn-delete"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($action === 'add' || $action === 'edit'):
    $page = $action === 'edit' ? db()->fetchOne("SELECT * FROM pages WHERE id = ?", [$id]) : null;
?>
    <form method="POST">
        <?= csrfField() ?><input type="hidden" name="action" value="save_page">
        <?php if ($page): ?><input type="hidden" name="id" value="<?= $page['id'] ?>"><?php endif; ?>
        <div class="card">
            <h3 style="margin-bottom: 1rem;"><?= $page ? 'Edit' : 'Add' ?> Page</h3>
            <div class="form-row">
                <div class="form-group"><label>Title</label><input type="text" name="title" value="<?= e($page['title'] ?? '') ?>" required data-slug-source="[name='slug']"></div>
                <div class="form-group"><label>Slug</label><input type="text" name="slug" value="<?= e($page['slug'] ?? '') ?>" data-slug-target></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>SEO Title</label><input type="text" name="seo_title" value="<?= e($page['seo_title'] ?? '') ?>"></div>
                <div class="form-group"><label>Template</label>
                    <select name="template">
                        <option value="default">Default</option>
                        <option value="full-width" <?= ($page && $page['template'] === 'full-width') ? 'selected' : '' ?>>Full Width</option>
                    </select>
                </div>
            </div>
            <div class="form-group"><label>SEO Description</label><textarea name="seo_description" style="min-height: 60px;"><?= e($page['seo_description'] ?? '') ?></textarea></div>
            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;"><input type="checkbox" name="is_active" <?= (!$page || $page['is_active']) ? 'checked' : '' ?>> Active</label>
        </div>
        <div style="display: flex; gap: 1rem;"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button><a href="pages.php" class="btn btn-secondary">Cancel</a></div>
    </form>

<?php elseif ($action === 'blocks'):
    $page = db()->fetchOne("SELECT * FROM pages WHERE id = ?", [$id]);
    $blocks = getPageBlocks($id);
    if (!$page) { echo '<div class="alert alert-error">Page not found.</div>'; require_once 'includes/footer.php'; exit; }
?>
    <div style="margin-bottom: 1rem;">
        <a href="pages.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back to Pages</a>
        <span style="margin-left: 1rem; color: var(--muted);">Editing blocks for: <strong style="color: #fff;"><?= e($page['title']) ?></strong></span>
    </div>

    <form method="POST">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="save_blocks">
        <input type="hidden" name="page_id" value="<?= $page['id'] ?>">

        <div id="blocks-container">
            <?php foreach ($blocks as $i => $block): ?>
            <div class="card block-item" style="border-left: 3px solid var(--secondary);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <h4><i class="fas fa-grip-vertical" style="color: var(--muted); cursor: grab;"></i> Block #<?= $i + 1 ?></h4>
                    <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.block-item').remove()"><i class="fas fa-trash"></i></button>
                </div>
                <div class="form-row-3">
                    <div class="form-group"><label>Type</label>
                        <select name="block_type[]">
                            <option value="text" <?= $block['block_type'] === 'text' ? 'selected' : '' ?>>Text Block</option>
                            <option value="image" <?= $block['block_type'] === 'image' ? 'selected' : '' ?>>Image Block</option>
                            <option value="services_grid" <?= $block['block_type'] === 'services_grid' ? 'selected' : '' ?>>Services Grid</option>
                            <option value="cta" <?= $block['block_type'] === 'cta' ? 'selected' : '' ?>>CTA Block</option>
                            <option value="faq" <?= $block['block_type'] === 'faq' ? 'selected' : '' ?>>FAQ Block</option>
                            <option value="hero" <?= $block['block_type'] === 'hero' ? 'selected' : '' ?>>Hero Block</option>
                            <option value="testimonials" <?= $block['block_type'] === 'testimonials' ? 'selected' : '' ?>>Testimonials</option>
                        </select>
                    </div>
                    <div class="form-group"><label>Title</label><input type="text" name="block_title[]" value="<?= e($block['title']) ?>"></div>
                    <div class="form-group"><label>Image Path</label><input type="text" name="block_image[]" value="<?= e($block['image']) ?>"></div>
                </div>
                <div class="form-group"><label>Content (HTML)</label><textarea name="block_content[]" style="min-height: 120px;"><?= e($block['content']) ?></textarea></div>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 1rem;">
            <button type="button" class="btn btn-secondary" onclick="addBlock()"><i class="fas fa-plus"></i> Add Block</button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Blocks</button>
        </div>
    </form>

    <script>
    let blockCount = <?= count($blocks) ?>;
    function addBlock() {
        blockCount++;
        const html = `<div class="card block-item" style="border-left: 3px solid var(--secondary);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h4><i class="fas fa-grip-vertical" style="color: var(--muted);"></i> Block #${blockCount}</h4>
                <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.block-item').remove()"><i class="fas fa-trash"></i></button>
            </div>
            <div class="form-row-3">
                <div class="form-group"><label>Type</label><select name="block_type[]"><option value="text">Text Block</option><option value="image">Image Block</option><option value="services_grid">Services Grid</option><option value="cta">CTA Block</option><option value="faq">FAQ Block</option><option value="hero">Hero Block</option><option value="testimonials">Testimonials</option></select></div>
                <div class="form-group"><label>Title</label><input type="text" name="block_title[]"></div>
                <div class="form-group"><label>Image Path</label><input type="text" name="block_image[]"></div>
            </div>
            <div class="form-group"><label>Content (HTML)</label><textarea name="block_content[]" style="min-height: 120px;"></textarea></div>
        </div>`;
        document.getElementById('blocks-container').insertAdjacentHTML('beforeend', html);
    }
    </script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
