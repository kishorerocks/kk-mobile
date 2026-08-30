<?php
/**
 * KK STORE - User Registration Page
 */
require_once __DIR__ . '/functions.php';

if (is_logged_in()) {
    header('Location: ' . base_url('account.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($name && $email && $password) {
        $stmt = db()->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $insert = db()->prepare("INSERT INTO users (name, email, password, phone, address, role) VALUES (?, ?, ?, ?, ?, 'customer')");
            if ($insert->execute([$name, $email, $hashed, $phone, $address])) {
                $_SESSION['user_id'] = db()->lastInsertId();
                set_flash('success', 'Welcome to KK Store, ' . $name . '!');
                header('Location: ' . base_url('account.php'));
                exit;
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    } else {
        $error = 'Please fill in all required fields.';
    }
}

$pageTitle = 'Register - KK Store';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';
?>

<main class="container-xl px-3 py-5" style="min-height: 80vh;">
    <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white mx-auto" style="max-width: 480px;">
        <div class="text-center mb-4">
            <div class="bg-success text-white rounded-3 mx-auto p-2.5 d-flex align-items-center justify-content-center mb-2" style="width: 52px; height: 52px; background-color: var(--color-primary) !important;">
                <span class="material-symbols-outlined fs-2">eco</span>
            </div>
            <h3 class="fw-black text-dark mb-1">Create Account</h3>
            <p class="text-muted small">Join KK Store for 10-minute fresh grocery delivery</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger small rounded-3 py-2 px-3 mb-3 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined fs-5">error</span>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= base_url('register.php') ?>" class="d-flex flex-column gap-3">
            <div>
                <label class="form-label small fw-bold text-dark mb-1">Full Name *</label>
                <input type="text" name="name" required class="form-control rounded-3 py-2" placeholder="e.g. Ramesh Reddy">
            </div>

            <div>
                <label class="form-label small fw-bold text-dark mb-1">Email Address *</label>
                <input type="email" name="email" required class="form-control rounded-3 py-2" placeholder="name@example.com">
            </div>

            <div>
                <label class="form-label small fw-bold text-dark mb-1">Phone Number</label>
                <input type="tel" name="phone" class="form-control rounded-3 py-2" placeholder="+91 98765 43210">
            </div>

            <div>
                <label class="form-label small fw-bold text-dark mb-1">Password *</label>
                <input type="password" name="password" required class="form-control rounded-3 py-2" placeholder="Choose a secure password">
            </div>

            <div>
                <label class="form-label small fw-bold text-dark mb-1">Default Delivery Address</label>
                <textarea name="address" rows="2" class="form-control rounded-3 py-2" placeholder="Flat/House No, Building, Street, Area, Pincode"></textarea>
            </div>

            <button type="submit" class="btn btn-success fw-bold py-2.5 rounded-pill shadow-sm mt-2 text-white" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                Create Account & Start Shopping
            </button>
        </form>

        <div class="text-center mt-4 pt-3 border-top small text-muted">
            Already have an account? 
            <a href="<?= base_url('login.php') ?>" class="text-success fw-bold text-decoration-none">Sign in here</a>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
