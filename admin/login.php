<?php
require_once __DIR__ . '/../includes/functions.php';
startSecureSession();

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST[CSRF_TOKEN_NAME] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        if (loginUser($_POST['username'] ?? '', $_POST['password'] ?? '')) {
            header('Location: index.php');
            exit;
        }
        $error = 'Invalid username or password.';
    }
}
$csrf = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gary's Tech Hub CMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #060912; color: #fff; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { max-width: 420px; width: 100%; padding: 2rem; }
        .login-card h1 { text-align: center; color: #00d4ff; font-size: 1.5rem; margin-bottom: 0.3rem; }
        .login-card .sub { text-align: center; color: #94a3b8; margin-bottom: 2rem; font-size: 0.9rem; }
        .card { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 2rem; }
        label { display: block; margin-bottom: 0.3rem; color: #cbd5e1; font-size: 0.9rem; }
        input { width: 100%; padding: 0.7rem 1rem; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: rgba(255,255,255,0.05); color: #fff; margin-bottom: 1rem; font-size: 1rem; }
        input:focus { outline: none; border-color: #00d4ff; }
        button { width: 100%; padding: 0.8rem; background: linear-gradient(135deg, #0066cc, #00d4ff); border: none; border-radius: 8px; color: #fff; font-size: 1rem; font-weight: 600; cursor: pointer; }
        button:hover { opacity: 0.9; }
        .error { background: rgba(239,68,68,0.2); border: 1px solid rgba(239,68,68,0.5); padding: 0.8rem; border-radius: 8px; margin-bottom: 1rem; color: #fca5a5; text-align: center; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="login-card">
        <h1><i class="fas fa-microchip"></i> Gary's Tech Hub</h1>
        <p class="sub">Admin Login</p>
        <div class="card">
            <?php if ($error): ?>
                <div class="error"><?= e($error) ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= e($csrf) ?>">
                <label>Username</label>
                <input type="text" name="username" required autofocus>
                <label>Password</label>
                <input type="password" name="password" required>
                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
