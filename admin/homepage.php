<?php
$pageTitle = 'Homepage Editor';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
    $fields = ['hero_heading', 'hero_subheading', 'hero_button_text', 'homepage_intro', 'homepage_cta_heading', 'homepage_cta_text'];
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            updateSetting($field, $_POST[$field]);
        }
    }
    if (!empty($_FILES['hero_image']['name'])) {
        $path = uploadFile($_FILES['hero_image'], 'images');
        if ($path) updateSetting('hero_image', $path);
    }
    $_SESSION['flash_success'] = 'Homepage updated successfully!';
    header('Location: homepage.php');
    exit;
}
?>

<form method="POST" enctype="multipart/form-data">
    <?= csrfField() ?>

    <div class="card">
        <div class="card-header"><h3>Hero Section</h3></div>
        <div class="form-group">
            <label>Hero Heading</label>
            <input type="text" name="hero_heading" value="<?= e(getSetting('hero_heading')) ?>">
        </div>
        <div class="form-group">
            <label>Hero Subheading</label>
            <textarea name="hero_subheading"><?= e(getSetting('hero_subheading')) ?></textarea>
        </div>
        <div class="form-group">
            <label>Hero Button Text</label>
            <input type="text" name="hero_button_text" value="<?= e(getSetting('hero_button_text')) ?>">
        </div>
        <div class="form-group">
            <label>Hero Background Image</label>
            <?php if (getSetting('hero_image')): ?>
                <img src="<?= SITE_URL ?>/uploads/<?= e(getSetting('hero_image')) ?>" class="img-preview" id="hero-preview">
            <?php endif; ?>
            <input type="file" name="hero_image" accept="image/*" data-preview="hero-preview">
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3>Introduction Section</h3></div>
        <div class="form-group">
            <label>Intro Text</label>
            <textarea name="homepage_intro"><?= e(getSetting('homepage_intro')) ?></textarea>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3>Call-to-Action Section</h3></div>
        <div class="form-group">
            <label>CTA Heading</label>
            <input type="text" name="homepage_cta_heading" value="<?= e(getSetting('homepage_cta_heading')) ?>">
        </div>
        <div class="form-group">
            <label>CTA Text</label>
            <textarea name="homepage_cta_text"><?= e(getSetting('homepage_cta_text')) ?></textarea>
        </div>
    </div>

    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Homepage</button>
</form>

<?php require_once 'includes/footer.php'; ?>
