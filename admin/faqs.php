<?php
$pageTitle = 'FAQs';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'save') {
        $data = [
            'category' => trim($_POST['category']),
            'question' => trim($_POST['question']),
            'answer' => trim($_POST['answer']),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];
        if (!empty($_POST['id'])) {
            db()->update('faqs', $data, 'id = ?', [(int)$_POST['id']]);
            $_SESSION['flash_success'] = 'FAQ updated!';
        } else {
            db()->insert('faqs', $data);
            $_SESSION['flash_success'] = 'FAQ created!';
        }
        header('Location: faqs.php');
        exit;
    }

    if ($postAction === 'delete' && !empty($_POST['id'])) {
        db()->delete('faqs', 'id = ?', [(int)$_POST['id']]);
        $_SESSION['flash_success'] = 'FAQ deleted!';
        header('Location: faqs.php');
        exit;
    }
}

if ($action === 'list'):
    $faqs = db()->fetchAll("SELECT * FROM faqs ORDER BY category, sort_order");
    $categories = array_unique(array_column($faqs, 'category'));
?>
    <div class="card">
        <div class="card-header">
            <h3>FAQs (<?= count($faqs) ?>)</h3>
            <a href="?action=add" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add FAQ</a>
        </div>
        <?php foreach ($categories as $cat): ?>
        <h4 style="margin: 1rem 0 0.5rem; color: var(--secondary); text-transform: capitalize;"><?= e($cat) ?></h4>
        <div class="table-wrap">
            <table>
                <thead><tr><th>#</th><th>Question</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($faqs as $faq): if ($faq['category'] !== $cat) continue; ?>
                <tr>
                    <td><?= $faq['sort_order'] ?></td>
                    <td><?= e(truncate($faq['question'], 80)) ?></td>
                    <td><span class="badge badge-<?= $faq['is_active'] ? 'success' : 'danger' ?>"><?= $faq['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                    <td class="actions">
                        <a href="?action=edit&id=<?= $faq['id'] ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
                        <form method="POST" style="display:inline;"><?= csrfField() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $faq['id'] ?>"><button type="submit" class="btn btn-sm btn-danger btn-delete"><i class="fas fa-trash"></i></button></form>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endforeach; ?>
    </div>

<?php elseif ($action === 'add' || $action === 'edit'):
    $faq = $action === 'edit' ? db()->fetchOne("SELECT * FROM faqs WHERE id = ?", [$id]) : null;
?>
    <form method="POST">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="save">
        <?php if ($faq): ?><input type="hidden" name="id" value="<?= $faq['id'] ?>"><?php endif; ?>
        <div class="card">
            <h3 style="margin-bottom: 1rem;"><?= $faq ? 'Edit' : 'Add' ?> FAQ</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Category</label>
                    <select name="category">
                        <option value="general" <?= ($faq && $faq['category'] === 'general') ? 'selected' : '' ?>>General</option>
                        <option value="repairs" <?= ($faq && $faq['category'] === 'repairs') ? 'selected' : '' ?>>Repairs</option>
                        <option value="pricing" <?= ($faq && $faq['category'] === 'pricing') ? 'selected' : '' ?>>Pricing</option>
                        <option value="broadband" <?= ($faq && $faq['category'] === 'broadband') ? 'selected' : '' ?>>Broadband & AI</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="<?= e($faq['sort_order'] ?? 0) ?>">
                </div>
            </div>
            <div class="form-group"><label>Question</label><input type="text" name="question" value="<?= e($faq['question'] ?? '') ?>" required></div>
            <div class="form-group"><label>Answer</label><textarea name="answer" style="min-height: 150px;"><?= e($faq['answer'] ?? '') ?></textarea></div>
            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;"><input type="checkbox" name="is_active" <?= (!$faq || $faq['is_active']) ? 'checked' : '' ?>> Active</label>
        </div>
        <div style="display: flex; gap: 1rem; margin-top: 1rem;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save FAQ</button>
            <a href="faqs.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
