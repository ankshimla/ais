<?php
$pageTitle = 'Media Library';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
    if (!empty($_FILES['upload']['name'])) {
        $subfolder = $_POST['subfolder'] ?? 'images';
        $path = uploadFile($_FILES['upload'], $subfolder);
        if ($path) {
            $_SESSION['flash_success'] = 'File uploaded: ' . $path;
        } else {
            $_SESSION['flash_error'] = 'Upload failed. Check file type and size.';
        }
        header('Location: media.php');
        exit;
    }
    if ($_POST['action'] === 'delete' && !empty($_POST['file'])) {
        $file = basename($_POST['file']);
        $dir = basename(dirname($_POST['file']));
        $fullPath = UPLOAD_PATH . $dir . '/' . $file;
        if (file_exists($fullPath) && strpos(realpath($fullPath), realpath(UPLOAD_PATH)) === 0) {
            unlink($fullPath);
            $_SESSION['flash_success'] = 'File deleted.';
        }
        header('Location: media.php');
        exit;
    }
}

// Scan upload directories
$files = [];
$dirs = ['images', 'blog', 'services'];
foreach ($dirs as $dir) {
    $path = UPLOAD_PATH . $dir;
    if (is_dir($path)) {
        foreach (scandir($path) as $file) {
            if ($file === '.' || $file === '..') continue;
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, ALLOWED_EXTENSIONS)) {
                $files[] = ['name' => $file, 'dir' => $dir, 'path' => $dir . '/' . $file, 'size' => filesize($path . '/' . $file)];
            }
        }
    }
}
?>

<div class="card">
    <div class="card-header"><h3>Upload New File</h3></div>
    <form method="POST" enctype="multipart/form-data" style="display: flex; gap: 1rem; align-items: end; flex-wrap: wrap;">
        <?= csrfField() ?>
        <div class="form-group" style="margin-bottom: 0;">
            <label>Folder</label>
            <select name="subfolder">
                <option value="images">images</option>
                <option value="blog">blog</option>
                <option value="services">services</option>
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0; flex: 1;">
            <label>File (max 5MB: jpg, png, gif, webp, svg)</label>
            <input type="file" name="upload" accept="image/*" required>
        </div>
        <button type="submit" class="btn btn-primary" style="margin-bottom: 0.25rem;"><i class="fas fa-upload"></i> Upload</button>
    </form>
</div>

<div class="card">
    <div class="card-header"><h3>Files (<?= count($files) ?>)</h3></div>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem;">
        <?php foreach ($files as $f): ?>
        <div style="border: 1px solid var(--border); border-radius: 8px; overflow: hidden;">
            <img src="<?= SITE_URL ?>/uploads/<?= e($f['path']) ?>" style="width: 100%; height: 120px; object-fit: cover;">
            <div style="padding: 0.5rem;">
                <div style="font-size: 0.75rem; color: var(--muted); word-break: break-all;"><?= e($f['name']) ?></div>
                <div style="font-size: 0.7rem; color: var(--muted);"><?= round($f['size'] / 1024) ?>KB — <?= e($f['dir']) ?></div>
                <div style="display: flex; gap: 0.3rem; margin-top: 0.3rem;">
                    <button onclick="navigator.clipboard.writeText('/uploads/<?= e($f['path']) ?>')" class="btn btn-sm btn-secondary" title="Copy path"><i class="fas fa-copy"></i></button>
                    <form method="POST" style="display:inline;"><?= csrfField() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="file" value="<?= e($f['path']) ?>"><button type="submit" class="btn btn-sm btn-danger btn-delete" title="Delete"><i class="fas fa-trash"></i></button></form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($files)): ?>
        <p style="color: var(--muted); grid-column: 1/-1; text-align: center; padding: 2rem;">No files uploaded yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
