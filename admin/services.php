<?php
$pageTitle = 'Services';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'save') {
        $data = [
            'title' => trim($_POST['title']),
            'slug' => generateSlug($_POST['slug'] ?: $_POST['title']),
            'parent_id' => !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null,
            'short_description' => trim($_POST['short_description'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'content' => $_POST['content'] ?? '',
            'price' => trim($_POST['price'] ?? ''),
            'price_from' => !empty($_POST['price_from']) ? (float)$_POST['price_from'] : null,
            'icon' => trim($_POST['icon'] ?? ''),
            'seo_title' => trim($_POST['seo_title'] ?? ''),
            'seo_description' => trim($_POST['seo_description'] ?? ''),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if (!empty($_FILES['image']['name'])) {
            $path = uploadFile($_FILES['image'], 'services');
            if ($path) $data['image'] = $path;
        }

        if (!empty($_POST['id'])) {
            db()->update('services', $data, 'id = ?', [(int)$_POST['id']]);
            $_SESSION['flash_success'] = 'Service updated!';
        } else {
            $newId = db()->insert('services', $data);
            $_SESSION['flash_success'] = 'Service created!';
        }

        // Save FAQs
        if (!empty($_POST['id'])) {
            $serviceId = (int)$_POST['id'];
        } else {
            $serviceId = $newId ?? 0;
        }
        if ($serviceId && isset($_POST['faq_question'])) {
            db()->delete('service_faqs', 'service_id = ?', [$serviceId]);
            foreach ($_POST['faq_question'] as $i => $q) {
                if (!empty(trim($q))) {
                    db()->insert('service_faqs', [
                        'service_id' => $serviceId,
                        'question' => trim($q),
                        'answer' => trim($_POST['faq_answer'][$i] ?? ''),
                        'sort_order' => $i
                    ]);
                }
            }
        }

        header('Location: services.php');
        exit;
    }

    if ($postAction === 'delete' && !empty($_POST['id'])) {
        db()->delete('services', 'id = ?', [(int)$_POST['id']]);
        $_SESSION['flash_success'] = 'Service deleted!';
        header('Location: services.php');
        exit;
    }
}

// List view
if ($action === 'list'):
    $parentServices = db()->fetchAll("SELECT * FROM services WHERE parent_id IS NULL ORDER BY sort_order");
?>
    <div class="card">
        <div class="card-header">
            <h3>All Services</h3>
            <a href="?action=add" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Service</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Icon</th><th>Title</th><th>Slug</th><th>Price</th><th>Sub-services</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($parentServices as $svc): ?>
                    <?php $subCount = db()->fetchColumn("SELECT COUNT(*) FROM services WHERE parent_id = ?", [$svc['id']]); ?>
                    <tr>
                        <td><i class="fas <?= e($svc['icon']) ?>" style="color: var(--secondary); font-size: 1.2rem;"></i></td>
                        <td><strong><?= e($svc['title']) ?></strong></td>
                        <td style="color: var(--muted);">/services/<?= e($svc['slug']) ?></td>
                        <td><?= e($svc['price'] ?: '—') ?></td>
                        <td><span class="badge badge-info"><?= $subCount ?></span></td>
                        <td><span class="badge badge-<?= $svc['is_active'] ? 'success' : 'danger' ?>"><?= $svc['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                        <td class="actions">
                            <a href="?action=edit&id=<?= $svc['id'] ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
                            <form method="POST" style="display:inline;">
                                <?= csrfField() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $svc['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger btn-delete"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php
                    $subServices = db()->fetchAll("SELECT * FROM services WHERE parent_id = ? ORDER BY sort_order", [$svc['id']]);
                    foreach ($subServices as $sub):
                    ?>
                    <tr style="background: rgba(0,212,255,0.03);">
                        <td style="padding-left: 2rem;"><i class="fas <?= e($sub['icon']) ?>" style="color: var(--muted);"></i></td>
                        <td style="padding-left: 2rem;">↳ <?= e($sub['title']) ?></td>
                        <td style="color: var(--muted);">/services/<?= e($sub['slug']) ?></td>
                        <td><?= e($sub['price'] ?: '—') ?></td>
                        <td>—</td>
                        <td><span class="badge badge-<?= $sub['is_active'] ? 'success' : 'danger' ?>"><?= $sub['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                        <td class="actions">
                            <a href="?action=edit&id=<?= $sub['id'] ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
                            <form method="POST" style="display:inline;">
                                <?= csrfField() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $sub['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger btn-delete"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php
// Add/Edit view
elseif ($action === 'add' || $action === 'edit'):
    $service = $action === 'edit' ? getServiceById($id) : null;
    $parentCategories = db()->fetchAll("SELECT id, title FROM services WHERE parent_id IS NULL ORDER BY title");
    $faqs = $service ? db()->fetchAll("SELECT * FROM service_faqs WHERE service_id = ? ORDER BY sort_order", [$service['id']]) : [];
?>
    <form method="POST" enctype="multipart/form-data">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="save">
        <?php if ($service): ?>
            <input type="hidden" name="id" value="<?= $service['id'] ?>">
        <?php endif; ?>

        <div class="card">
            <h3 style="margin-bottom: 1rem;"><?= $service ? 'Edit' : 'Add' ?> Service</h3>

            <div class="form-group">
                <label>Parent Category (leave empty for top-level)</label>
                <select name="parent_id">
                    <option value="">— Top Level Category —</option>
                    <?php foreach ($parentCategories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($service && $service['parent_id'] == $cat['id']) ? 'selected' : '' ?>><?= e($cat['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" value="<?= e($service['title'] ?? '') ?>" required data-slug-source="[name='slug']">
                </div>
                <div class="form-group">
                    <label>URL Slug</label>
                    <input type="text" name="slug" value="<?= e($service['slug'] ?? '') ?>" data-slug-target>
                </div>
            </div>

            <div class="form-group">
                <label>Short Description</label>
                <input type="text" name="short_description" value="<?= e($service['short_description'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Full Description</label>
                <textarea name="description" style="min-height: 120px;"><?= e($service['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Page Content (HTML)</label>
                <textarea name="content" style="min-height: 200px;"><?= e($service['content'] ?? '') ?></textarea>
            </div>

            <div class="form-row-3">
                <div class="form-group">
                    <label>Price Text</label>
                    <input type="text" name="price" value="<?= e($service['price'] ?? '') ?>" placeholder="e.g., From €49">
                </div>
                <div class="form-group">
                    <label>Price From (number)</label>
                    <input type="number" step="0.01" name="price_from" value="<?= e($service['price_from'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label>Icon Class</label>
                    <input type="text" name="icon" value="<?= e($service['icon'] ?? '') ?>" placeholder="e.g., fa-mobile-screen">
                    <small>Font Awesome class without 'fas'</small>
                </div>
            </div>

            <div class="form-group">
                <label>Image</label>
                <?php if (!empty($service['image'])): ?>
                    <img src="<?= SITE_URL ?>/uploads/<?= e($service['image']) ?>" class="img-preview" id="svc-img-preview">
                <?php endif; ?>
                <input type="file" name="image" accept="image/*" data-preview="svc-img-preview">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="<?= e($service['sort_order'] ?? 0) ?>">
                </div>
                <div class="form-group">
                    <label style="visibility: hidden;">Active</label>
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="is_active" <?= (!$service || $service['is_active']) ? 'checked' : '' ?>>
                        Active
                    </label>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>SEO</h3></div>
            <div class="form-group">
                <label>SEO Title</label>
                <input type="text" name="seo_title" value="<?= e($service['seo_title'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>SEO Description</label>
                <textarea name="seo_description" style="min-height: 60px;"><?= e($service['seo_description'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>FAQs</h3>
                <button type="button" class="btn btn-sm btn-secondary" onclick="addFAQ()"><i class="fas fa-plus"></i> Add FAQ</button>
            </div>
            <div id="faqs-container">
                <?php foreach ($faqs as $i => $faq): ?>
                <div class="faq-item" style="border: 1px solid var(--border); border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
                    <div class="form-group">
                        <label>Question</label>
                        <input type="text" name="faq_question[]" value="<?= e($faq['question']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Answer</label>
                        <textarea name="faq_answer[]"><?= e($faq['answer']) ?></textarea>
                    </div>
                    <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.faq-item').remove()"><i class="fas fa-trash"></i> Remove</button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Service</button>
            <a href="services.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>

    <script>
    function addFAQ() {
        const html = `<div class="faq-item" style="border: 1px solid var(--border); border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
            <div class="form-group"><label>Question</label><input type="text" name="faq_question[]"></div>
            <div class="form-group"><label>Answer</label><textarea name="faq_answer[]"></textarea></div>
            <button type="button" class="btn btn-sm btn-danger" onclick="this.closest('.faq-item').remove()"><i class="fas fa-trash"></i> Remove</button>
        </div>`;
        document.getElementById('faqs-container').insertAdjacentHTML('beforeend', html);
    }
    </script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
