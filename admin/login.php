<?php
require_once __DIR__ . '/../functions.php';

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_id']);
    set_flash('success', 'Admin logged out successfully');
    header('Location: ' . base_url('admin/login.php'));
    exit;
}

if (is_admin_logged_in()) {
    header('Location: ' . base_url('admin/dashboard.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = db()->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        set_flash('success', 'Welcome, ' . $admin['name']);
        header('Location: ' . base_url('admin/dashboard.php'));
        exit;
    } else {
        $error = 'Invalid admin credentials';
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - KK Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#006d35",
                        "primary-container": "#27b461",
                        "on-primary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-highest": "#e0e3e5",
                        "on-surface": "#181c1e",
                        "on-surface-variant": "#3d4a3e"
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="<?= asset_url('css/style.css') ?>">
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-surface-container-lowest rounded-2xl p-8 shadow-xl border border-surface-container-highest max-w-sm w-full">
        <div class="text-center mb-6">
            <span class="material-symbols-outlined text-primary text-4xl mb-1">admin_panel_settings</span>
            <h1 class="text-xl font-black text-on-surface">Store Admin Portal</h1>
            <p class="text-xs text-on-surface-variant mt-1">KK Store Management Hub</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 text-red-700 text-xs p-3 rounded-xl mb-4 font-semibold">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= base_url('admin/login.php') ?>" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-on-surface-variant mb-1">Admin Email</label>
                <input type="email" name="email" value="admin@kkstore.com" required class="w-full bg-slate-50 rounded-xl border border-surface-container-highest px-3.5 py-2.5 text-xs text-on-surface focus:outline-none focus:border-primary">
            </div>

            <div>
                <label class="block text-xs font-bold text-on-surface-variant mb-1">Password</label>
                <input type="password" name="password" value="admin123" required class="w-full bg-slate-50 rounded-xl border border-surface-container-highest px-3.5 py-2.5 text-xs text-on-surface focus:outline-none focus:border-primary">
            </div>

            <button type="submit" class="w-full bg-primary hover:bg-emerald-800 text-on-primary font-bold text-xs py-3.5 rounded-xl transition-all shadow-md mt-2">
                Sign In to Dashboard
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-surface-container-highest text-center">
            <a href="<?= base_url('index.php') ?>" class="text-xs text-primary font-semibold hover:underline">&larr; Back to Store</a>
        </div>
    </div>
</body>
</html>
