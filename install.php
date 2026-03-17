<?php
/**
 * Gary's Tech Hub CMS - Installation Script
 * Run this once to set up the database, then delete this file.
 */

require_once __DIR__ . '/config/database.php';

$errors = [];
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminUser = trim($_POST['admin_username'] ?? 'admin');
    $adminPass = $_POST['admin_password'] ?? '';
    $adminEmail = trim($_POST['admin_email'] ?? '');
    $adminName = trim($_POST['admin_name'] ?? 'Admin');

    if (empty($adminPass) || strlen($adminPass) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }

    if (empty($errors)) {
        try {
            // Connect without database first
            $pdo = new PDO("mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);

            // Create database
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `" . DB_NAME . "`");

            // Create tables
            $sql = file_get_contents(__DIR__ . '/config/schema.sql');
            $pdo->exec($sql);

            // Insert admin user
            $hash = password_hash($adminPass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, full_name, email, role) VALUES (?, ?, ?, ?, 'admin') ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)");
            $stmt->execute([$adminUser, $hash, $adminName, $adminEmail]);

            // Load seed data
            $seedFile = __DIR__ . '/config/seed.sql';
            if (file_exists($seedFile)) {
                $seed = file_get_contents($seedFile);
                $pdo->exec($seed);
            }

            $success = true;
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install - Gary's Tech Hub CMS</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #0a0e1a; color: #fff; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .container { max-width: 500px; width: 100%; padding: 2rem; }
        h1 { text-align: center; margin-bottom: 0.5rem; color: #00d4ff; font-size: 1.8rem; }
        .subtitle { text-align: center; color: #94a3b8; margin-bottom: 2rem; }
        .card { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 2rem; }
        label { display: block; margin-bottom: 0.3rem; color: #cbd5e1; font-size: 0.9rem; }
        input { width: 100%; padding: 0.7rem 1rem; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: rgba(255,255,255,0.05); color: #fff; margin-bottom: 1rem; font-size: 1rem; }
        input:focus { outline: none; border-color: #00d4ff; }
        button { width: 100%; padding: 0.8rem; background: linear-gradient(135deg, #0066cc, #00d4ff); border: none; border-radius: 8px; color: #fff; font-size: 1rem; font-weight: 600; cursor: pointer; }
        button:hover { opacity: 0.9; }
        .error { background: rgba(239,68,68,0.2); border: 1px solid rgba(239,68,68,0.5); padding: 0.8rem; border-radius: 8px; margin-bottom: 1rem; color: #fca5a5; }
        .success { background: rgba(34,197,94,0.2); border: 1px solid rgba(34,197,94,0.5); padding: 1.5rem; border-radius: 8px; text-align: center; }
        .success a { color: #00d4ff; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Gary's Tech Hub CMS</h1>
        <p class="subtitle">Installation</p>

        <div class="card">
            <?php if ($success): ?>
                <div class="success">
                    <p style="font-size: 1.2rem; margin-bottom: 0.5rem;">✓ Installation Complete!</p>
                    <p style="margin-bottom: 1rem; color: #94a3b8;">Database created and seed data loaded.</p>
                    <p><a href="<?= ADMIN_PATH ?>/">Go to Admin Panel →</a></p>
                    <p style="margin-top: 1rem; font-size: 0.85rem; color: #f87171;">⚠ Delete install.php for security!</p>
                </div>
            <?php else: ?>
                <?php foreach ($errors as $error): ?>
                    <div class="error"><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>

                <form method="POST">
                    <label>Admin Username</label>
                    <input type="text" name="admin_username" value="admin" required>

                    <label>Admin Password</label>
                    <input type="password" name="admin_password" required minlength="6" placeholder="Min 6 characters">

                    <label>Full Name</label>
                    <input type="text" name="admin_name" value="Gary" required>

                    <label>Email</label>
                    <input type="email" name="admin_email" value="info@garystechhub.ie" required>

                    <button type="submit">Install CMS</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
