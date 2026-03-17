<?php
$pageTitle = 'Locations';
require_once 'includes/header.php';

$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
    $postAction = $_POST['action'] ?? '';

    if ($postAction === 'save') {
        $data = [
            'name' => trim($_POST['name']),
            'slug' => generateSlug($_POST['slug'] ?: $_POST['name']),
            'county' => trim($_POST['county'] ?? ''),
            'intro_text' => trim($_POST['intro_text'] ?? ''),
            'seo_text' => trim($_POST['seo_text'] ?? ''),
            'seo_title' => trim($_POST['seo_title'] ?? ''),
            'seo_description' => trim($_POST['seo_description'] ?? ''),
            'map_embed' => $_POST['map_embed'] ?? '',
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];

        if (!empty($_POST['id'])) {
            db()->update('locations', $data, 'id = ?', [(int)$_POST['id']]);
            // Update service availability
            if (isset($_POST['services'])) {
                db()->delete('location_services', 'location_id = ?', [(int)$_POST['id']]);
                foreach ($_POST['services'] as $svcId) {
                    db()->insert('location_services', [
                        'location_id' => (int)$_POST['id'],
                        'service_id' => (int)$svcId,
                        'is_available' => 1
                    ]);
                }
            }
            $_SESSION['flash_success'] = 'Location updated!';
        } else {
            $newId = db()->insert('locations', $data);
            // Link all parent services by default
            $parentServices = db()->fetchAll("SELECT id FROM services WHERE parent_id IS NULL");
            foreach ($parentServices as $svc) {
                db()->insert('location_services', ['location_id' => $newId, 'service_id' => $svc['id'], 'is_available' => 1]);
            }
            $_SESSION['flash_success'] = 'Location created!';
        }
        header('Location: locations.php');
        exit;
    }

    if ($postAction === 'delete' && !empty($_POST['id'])) {
        db()->delete('locations', 'id = ?', [(int)$_POST['id']]);
        $_SESSION['flash_success'] = 'Location deleted!';
        header('Location: locations.php');
        exit;
    }
}

if ($action === 'list'):
    $locations = db()->fetchAll("SELECT * FROM locations ORDER BY name");
?>
    <div class="card">
        <div class="card-header">
            <h3>Ireland Locations (<?= count($locations) ?> counties)</h3>
            <a href="?action=add" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Location</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>County</th><th>Slug</th><th>SEO Title</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php foreach ($locations as $loc): ?>
                <tr>
                    <td><strong><?= e($loc['name']) ?></strong></td>
                    <td style="color: var(--muted);">/locations/<?= e($loc['slug']) ?></td>
                    <td style="color: var(--muted); font-size: 0.85rem;"><?= e(truncate($loc['seo_title'] ?? '', 50)) ?></td>
                    <td><span class="badge badge-<?= $loc['is_active'] ? 'success' : 'danger' ?>"><?= $loc['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                    <td class="actions">
                        <a href="?action=edit&id=<?= $loc['id'] ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
                        <form method="POST" style="display:inline;">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $loc['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger btn-delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($action === 'add' || $action === 'edit'):
    $location = $action === 'edit' ? db()->fetchOne("SELECT * FROM locations WHERE id = ?", [$id]) : null;
    $parentServices = db()->fetchAll("SELECT * FROM services WHERE parent_id IS NULL ORDER BY title");
    $linkedServices = $location ? array_column(db()->fetchAll("SELECT service_id FROM location_services WHERE location_id = ?", [$location['id']]), 'service_id') : [];
?>
    <form method="POST">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="save">
        <?php if ($location): ?><input type="hidden" name="id" value="<?= $location['id'] ?>"><?php endif; ?>

        <div class="card">
            <h3 style="margin-bottom: 1rem;"><?= $location ? 'Edit' : 'Add' ?> Location</h3>
            <div class="form-row-3">
                <div class="form-group"><label>County Name</label><input type="text" name="name" value="<?= e($location['name'] ?? '') ?>" required data-slug-source="[name='slug']"></div>
                <div class="form-group"><label>URL Slug</label><input type="text" name="slug" value="<?= e($location['slug'] ?? '') ?>" data-slug-target></div>
                <div class="form-group"><label>County</label><input type="text" name="county" value="<?= e($location['county'] ?? '') ?>"></div>
            </div>
            <div class="form-group">
                <label>Introduction Text</label>
                <textarea name="intro_text"><?= e($location['intro_text'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label>Local SEO Text</label>
                <textarea name="seo_text" style="min-height: 150px;"><?= e($location['seo_text'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>Service Availability</h3></div>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 0.5rem;">
                <?php foreach ($parentServices as $svc): ?>
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; padding: 0.5rem; border: 1px solid var(--border); border-radius: 8px;">
                    <input type="checkbox" name="services[]" value="<?= $svc['id'] ?>" <?= in_array($svc['id'], $linkedServices) ? 'checked' : '' ?>>
                    <i class="fas <?= e($svc['icon']) ?>"></i> <?= e($svc['title']) ?>
                </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>Contact Details</h3></div>
            <div class="form-row-3">
                <div class="form-group"><label>Phone</label><input type="text" name="phone" value="<?= e($location['phone'] ?? '') ?>" placeholder="Uses main number if empty"></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" value="<?= e($location['email'] ?? '') ?>"></div>
                <div class="form-group"><label>Address</label><input type="text" name="address" value="<?= e($location['address'] ?? '') ?>"></div>
            </div>
            <div class="form-group">
                <label>Google Maps Embed</label>
                <textarea name="map_embed" style="min-height: 60px;"><?= e($location['map_embed'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>SEO</h3></div>
            <div class="form-group"><label>SEO Title</label><input type="text" name="seo_title" value="<?= e($location['seo_title'] ?? '') ?>"></div>
            <div class="form-group"><label>SEO Description</label><textarea name="seo_description" style="min-height: 60px;"><?= e($location['seo_description'] ?? '') ?></textarea></div>
            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_active" <?= (!$location || $location['is_active']) ? 'checked' : '' ?>> Active
                </label>
            </div>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Location</button>
            <a href="locations.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
