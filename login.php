<?php
require_once __DIR__ . '/functions.php';

if (is_logged_in()) {
    header('Location: ' . base_url('account.php'));
    exit;
}

$error = '';
$redirect = $_GET['redirect'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email && $password) {
        $stmt = db()->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            set_flash('success', 'Welcome back, ' . $user['name'] . '!');
            $target = $redirect ?: base_url('account.php');
            header('Location: ' . $target);
            exit;
        } else {
            $error = 'Invalid email or password';
        }
    } else {
        $error = 'Please fill in all fields';
    }
}

$pageTitle = 'Login';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';
?>

<main class="pt-24 px-4 max-w-sm mx-auto mb-16">
    <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-surface-container-highest">
        <div class="text-center mb-6">
            <span class="material-symbols-outlined text-primary text-4xl mb-1 font-bold">eco</span>
            <h1 class="text-xl font-black text-on-surface">Welcome Back</h1>
            <p class="text-xs text-on-surface-variant mt-1">Sign in to your KK Store account</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-error-container text-on-error-container text-xs p-3 rounded-xl mb-4 font-semibold flex items-center gap-2">
                <span class="material-symbols-outlined text-base">error</span>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= base_url('login.php' . ($redirect ? '?redirect=' . urlencode($redirect) : '')) ?>" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-on-surface-variant mb-1">Email Address</label>
                <input type="email" name="email" id="login-email" value="user@example.com" required class="w-full bg-surface rounded-xl border border-surface-container-highest px-3.5 py-2.5 text-xs text-on-surface focus:outline-none focus:border-primary">
            </div>

            <div>
                <label class="block text-xs font-bold text-on-surface-variant mb-1">Password</label>
                <input type="password" name="password" id="login-password" value="user123" required class="w-full bg-surface rounded-xl border border-surface-container-highest px-3.5 py-2.5 text-xs text-on-surface focus:outline-none focus:border-primary">
            </div>

            <button type="submit" class="w-full bg-primary hover:bg-surface-tint text-on-primary font-bold text-xs py-3.5 rounded-xl transition-all shadow-md mt-2">
                Sign In
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-surface-container-highest text-center text-xs text-on-surface-variant">
            Don't have an account? 
            <a href="<?= base_url('register.php') ?>" class="text-primary font-bold hover:underline">Register now</a>
        </div>

        <div class="mt-4 p-3 bg-secondary-container/40 rounded-xl text-[11px] text-on-surface-variant">
            <span class="font-bold text-on-surface">Quick Test User:</span><br>
            Email: <code class="text-primary font-semibold">user@example.com</code><br>
            Password: <code class="text-primary font-semibold">user123</code>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
