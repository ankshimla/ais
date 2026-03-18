<?php
$pageTitle = 'Site Settings';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
    $fields = [
        'site_name', 'header_text', 'footer_text', 'phone', 'email', 'address', 'city', 'county',
        'whatsapp', 'business_hours', 'google_maps',
        'primary_color', 'secondary_color', 'accent_color',
        'facebook', 'instagram', 'tiktok', 'youtube', 'linkedin', 'twitter',
        'logo_height', 'logo_width', 'custom_css'
    ];
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            updateSetting($field, $_POST[$field]);
        }
    }
    // Logo upload
    if (!empty($_FILES['logo']['name'])) {
        $path = uploadFile($_FILES['logo'], 'images');
        if ($path) updateSetting('logo', $path);
    }
    $_SESSION['flash_success'] = 'Settings saved successfully!';
    header('Location: settings.php');
    exit;
}
?>

<form method="POST" enctype="multipart/form-data">
    <?= csrfField() ?>

    <div class="tabs">
        <a class="tab active" data-tab="tab-general">General</a>
        <a class="tab" data-tab="tab-contact">Contact</a>
        <a class="tab" data-tab="tab-branding">Branding</a>
        <a class="tab" data-tab="tab-social">Social Media</a>
        <a class="tab" data-tab="tab-css">Custom CSS</a>
    </div>

    <div id="tab-general" class="tab-content active">
        <div class="card">
            <h3 style="margin-bottom: 1rem;">General Settings</h3>
            <div class="form-group">
                <label>Site Name</label>
                <input type="text" name="site_name" value="<?= e(getSetting('site_name')) ?>">
            </div>
            <div class="form-group">
                <label>Logo</label>
                <?php if (getSetting('logo')): ?>
                    <img src="<?= SITE_URL ?>/uploads/<?= e(getSetting('logo')) ?>" class="img-preview" id="logo-preview">
                <?php endif; ?>
                <input type="file" name="logo" accept="image/*" data-preview="logo-preview">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Logo Height (px)</label>
                    <input type="text" name="logo_height" value="<?= e(getSetting('logo_height', '50')) ?>">
                </div>
                <div class="form-group">
                    <label>Logo Width</label>
                    <input type="text" name="logo_width" value="<?= e(getSetting('logo_width', 'auto')) ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Header Text</label>
                <input type="text" name="header_text" value="<?= e(getSetting('header_text')) ?>">
            </div>
            <div class="form-group">
                <label>Footer Text</label>
                <input type="text" name="footer_text" value="<?= e(getSetting('footer_text')) ?>">
            </div>
        </div>
    </div>

    <div id="tab-contact" class="tab-content">
        <div class="card">
            <h3 style="margin-bottom: 1rem;">Contact Information</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="<?= e(getSetting('phone')) ?>">
                </div>
                <div class="form-group">
                    <label>WhatsApp Number</label>
                    <input type="text" name="whatsapp" value="<?= e(getSetting('whatsapp')) ?>">
                    <small>Numbers only, with country code (e.g., 353876458519)</small>
                </div>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= e(getSetting('email')) ?>">
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" value="<?= e(getSetting('address')) ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city" value="<?= e(getSetting('city')) ?>">
                </div>
                <div class="form-group">
                    <label>County</label>
                    <input type="text" name="county" value="<?= e(getSetting('county')) ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Business Hours</label>
                <textarea name="business_hours"><?= e(getSetting('business_hours')) ?></textarea>
            </div>
            <div class="form-group">
                <label>Google Maps Embed Code</label>
                <textarea name="google_maps" style="min-height: 80px;"><?= e(getSetting('google_maps')) ?></textarea>
            </div>
        </div>
    </div>

    <div id="tab-branding" class="tab-content">
        <div class="card">
            <h3 style="margin-bottom: 1rem;">Brand Colors</h3>
            <div class="form-row-3">
                <div class="form-group">
                    <label>Primary Color</label>
                    <input type="color" name="primary_color" value="<?= e(getSetting('primary_color', '#0066cc')) ?>" style="height: 45px;">
                </div>
                <div class="form-group">
                    <label>Secondary Color</label>
                    <input type="color" name="secondary_color" value="<?= e(getSetting('secondary_color', '#00d4ff')) ?>" style="height: 45px;">
                </div>
                <div class="form-group">
                    <label>Accent Color</label>
                    <input type="color" name="accent_color" value="<?= e(getSetting('accent_color', '#f59e0b')) ?>" style="height: 45px;">
                </div>
            </div>
        </div>
    </div>

    <div id="tab-social" class="tab-content">
        <div class="card">
            <h3 style="margin-bottom: 1rem;">Social Media Links</h3>
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fab fa-facebook"></i> Facebook</label>
                    <input type="url" name="facebook" value="<?= e(getSetting('facebook')) ?>">
                </div>
                <div class="form-group">
                    <label><i class="fab fa-instagram"></i> Instagram</label>
                    <input type="url" name="instagram" value="<?= e(getSetting('instagram')) ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fab fa-tiktok"></i> TikTok</label>
                    <input type="url" name="tiktok" value="<?= e(getSetting('tiktok')) ?>">
                </div>
                <div class="form-group">
                    <label><i class="fab fa-youtube"></i> YouTube</label>
                    <input type="url" name="youtube" value="<?= e(getSetting('youtube')) ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fab fa-linkedin"></i> LinkedIn</label>
                    <input type="url" name="linkedin" value="<?= e(getSetting('linkedin')) ?>">
                </div>
                <div class="form-group">
                    <label><i class="fab fa-x-twitter"></i> X (Twitter)</label>
                    <input type="url" name="twitter" value="<?= e(getSetting('twitter')) ?>">
                </div>
            </div>
        </div>
    </div>

    <div id="tab-css" class="tab-content">
        <div class="card">
            <h3 style="margin-bottom: 1rem;">Custom CSS</h3>
            <p style="color: var(--muted); font-size: 0.85rem; margin-bottom: 1rem;">Add custom CSS rules here. These will be loaded <strong>after</strong> the main stylesheet, so they will override default styles.</p>
            <div class="form-group">
                <label>CSS Code</label>
                <textarea name="custom_css" style="min-height: 300px; font-family: 'Courier New', monospace; font-size: 13px; white-space: pre; tab-size: 2; background: #1a1a2e; color: #00d4ff; border: 1px solid #333; border-radius: 8px; padding: 1rem;"><?= e(getSetting('custom_css', '')) ?></textarea>
            </div>
        </div>
    </div>

    <div style="margin-top: 1rem;">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Settings</button>
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>
