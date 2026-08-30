<?php
/**
 * KK STORE - User Login Page
 */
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
            $error = 'Invalid email or password. Please check your credentials.';
        }
    } else {
        $error = 'Please fill in all required fields.';
    }
}

$pageTitle = 'Sign In - KK Store';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';
?>

<main class="container-xl px-3 py-5" style="min-height: 80vh;">
    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mx-auto" style="max-width: 440px;">
        <div class="text-center mb-4">
            <div class="bg-success text-white rounded-3 mx-auto p-2.5 d-flex align-items-center justify-content-center mb-2" style="width: 52px; height: 52px; background-color: var(--color-primary) !important;">
                <span class="material-symbols-outlined fs-2">eco</span>
            </div>
            <h3 class="fw-black text-dark mb-1">Welcome Back</h3>
            <p class="text-muted small">Sign in to your KK Store account for fast checkout</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger small rounded-3 py-2 px-3 mb-3 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined fs-5">error</span>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= base_url('login.php' . ($redirect ? '?redirect=' . urlencode($redirect) : '')) ?>" class="d-flex flex-column gap-3">
            <div>
                <label class="form-label small fw-bold text-dark mb-1">Email Address</label>
                <input type="email" name="email" id="login-email" value="user@example.com" required class="form-control rounded-3 py-2">
            </div>

            <div>
                <label class="form-label small fw-bold text-dark mb-1">Password</label>
                <input type="password" name="password" id="login-password" value="user123" required class="form-control rounded-3 py-2">
            </div>

            <button type="submit" class="btn btn-success fw-bold py-2.5 rounded-pill shadow-sm mt-2 text-white" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                Sign In
            </button>
        </form>

        <div class="text-center mt-4 pt-3 border-top small text-muted">
            Don't have an account? 
            <a href="<?= base_url('register.php') ?>" class="text-success fw-bold text-decoration-none">Register now</a>
        </div>

        <div class="mt-4 p-3 bg-light rounded-3 small text-muted">
            <strong class="text-dark">Quick Test Account:</strong><br>
            Email: <code class="text-success fw-bold">user@example.com</code><br>
            Password: <code class="text-success fw-bold">user123</code>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
