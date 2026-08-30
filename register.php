<?php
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
            $error = 'An account with this email already exists';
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
        $error = 'Please fill in all required fields';
    }
}

$pageTitle = 'Create Account';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';
?>

<main class="pt-24 px-4 max-w-sm mx-auto mb-16">
    <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-surface-container-highest">
        <div class="text-center mb-6">
            <span class="material-symbols-outlined text-primary text-4xl mb-1 font-bold">eco</span>
            <h1 class="text-xl font-black text-on-surface">Join KK Store</h1>
            <p class="text-xs text-on-surface-variant mt-1">Get groceries delivered in minutes</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-error-container text-on-error-container text-xs p-3 rounded-xl mb-4 font-semibold flex items-center gap-2">
                <span class="material-symbols-outlined text-base">error</span>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= base_url('register.php') ?>" class="space-y-3.5">
            <div>
                <label class="block text-xs font-bold text-on-surface-variant mb-1">Full Name *</label>
                <input type="text" name="name" required class="w-full bg-surface rounded-xl border border-surface-container-highest px-3.5 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
            </div>

            <div>
                <label class="block text-xs font-bold text-on-surface-variant mb-1">Email Address *</label>
                <input type="email" name="email" required class="w-full bg-surface rounded-xl border border-surface-container-highest px-3.5 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
            </div>

            <div>
                <label class="block text-xs font-bold text-on-surface-variant mb-1">Phone Number</label>
                <input type="tel" name="phone" placeholder="+91 9876543210" class="w-full bg-surface rounded-xl border border-surface-container-highest px-3.5 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
            </div>

            <div>
                <label class="block text-xs font-bold text-on-surface-variant mb-1">Password *</label>
                <input type="password" name="password" required class="w-full bg-surface rounded-xl border border-surface-container-highest px-3.5 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
            </div>

            <div>
                <label class="block text-xs font-bold text-on-surface-variant mb-1">Delivery Address</label>
                <textarea name="address" rows="2" placeholder="House/Flat number, Street, Area" class="w-full bg-surface rounded-xl border border-surface-container-highest px-3.5 py-2 text-xs text-on-surface focus:outline-none focus:border-primary"></textarea>
            </div>

            <button type="submit" class="w-full bg-primary hover:bg-surface-tint text-on-primary font-bold text-xs py-3.5 rounded-xl transition-all shadow-md mt-2">
                Create Account
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-surface-container-highest text-center text-xs text-on-surface-variant">
            Already have an account? 
            <a href="<?= base_url('login.php') ?>" class="text-primary font-bold hover:underline">Sign in</a>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
