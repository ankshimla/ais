<?php
$pageTitle = 'Testimonials';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
    $postAction = $_POST['action'] ?? '';
    if ($postAction === 'save') {
        $data = [
            'name' => trim($_POST['name']),
            'text' => trim($_POST['text']),
            'rating' => (int)($_POST['rating'] ?? 5),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];
        if (!empty($_POST['id'])) {
            db()->update('testimonials', $data, 'id = ?', [(int)$_POST['id']]);
        } else {
            db()->insert('testimonials', $data);
        }
        $_SESSION['flash_success'] = 'Testimonial saved!';
        header('Location: testimonials.php');
        exit;
    }
    if ($postAction === 'delete' && !empty($_POST['id'])) {
        db()->delete('testimonials', 'id = ?', [(int)$_POST['id']]);
        $_SESSION['flash_success'] = 'Testimonial deleted!';
        header('Location: testimonials.php');
        exit;
    }
}

if ($action === 'list'):
    $items = db()->fetchAll("SELECT * FROM testimonials ORDER BY sort_order");
?>
    <div class="card">
        <div class="card-header"><h3>Testimonials</h3><a href="?action=add" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add</a></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Name</th><th>Rating</th><th>Text</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><strong><?= e($item['name']) ?></strong></td>
                    <td><?= str_repeat('★', $item['rating']) ?></td>
                    <td style="color: var(--muted); max-width: 300px;"><?= e(truncate($item['text'], 60)) ?></td>
                    <td><span class="badge badge-<?= $item['is_active'] ? 'success' : 'danger' ?>"><?= $item['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                    <td class="actions">
                        <a href="?action=edit&id=<?= $item['id'] ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
                        <form method="POST" style="display:inline;"><?= csrfField() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $item['id'] ?>"><button type="submit" class="btn btn-sm btn-danger btn-delete"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php elseif ($action === 'add' || $action === 'edit'):
    $item = $action === 'edit' ? db()->fetchOne("SELECT * FROM testimonials WHERE id = ?", [$id]) : null;
?>
    <form method="POST">
        <?= csrfField() ?><input type="hidden" name="action" value="save">
        <?php if ($item): ?><input type="hidden" name="id" value="<?= $item['id'] ?>"><?php endif; ?>
        <div class="card">
            <h3 style="margin-bottom: 1rem;"><?= $item ? 'Edit' : 'Add' ?> Testimonial</h3>
            <div class="form-row">
                <div class="form-group"><label>Customer Name</label><input type="text" name="name" value="<?= e($item['name'] ?? '') ?>" required></div>
                <div class="form-group"><label>Rating (1-5)</label><input type="number" name="rating" min="1" max="5" value="<?= e($item['rating'] ?? 5) ?>"></div>
            </div>
            <div class="form-group"><label>Testimonial Text</label><textarea name="text" style="min-height: 100px;"><?= e($item['text'] ?? '') ?></textarea></div>
            <div class="form-row">
                <div class="form-group"><label>Sort Order</label><input type="number" name="sort_order" value="<?= e($item['sort_order'] ?? 0) ?>"></div>
                <div class="form-group"><label>&nbsp;</label><label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;"><input type="checkbox" name="is_active" <?= (!$item || $item['is_active']) ? 'checked' : '' ?>> Active</label></div>
            </div>
        </div>
        <div style="display: flex; gap: 1rem;"><button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button><a href="testimonials.php" class="btn btn-secondary">Cancel</a></div>
    </form>
<?php endif; ?>
<?php require_once 'includes/footer.php'; ?>
