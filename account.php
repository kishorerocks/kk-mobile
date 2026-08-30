<?php
require_once __DIR__ . '/functions.php';

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['user_id']);
    set_flash('success', 'Logged out successfully');
    header('Location: ' . base_url('login.php'));
    exit;
}

$user = get_logged_in_user();
if (!$user) {
    header('Location: ' . base_url('login.php'));
    exit;
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    try {
        $stmt = db()->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
        $stmt->execute([$name, $phone, $address, $user['id']]);
        set_flash('success', 'Profile updated successfully');
        $user = get_logged_in_user();
    } catch (PDOException $e) {
        set_flash('error', 'Error updating profile');
    }
}

$pageTitle = 'My Account';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$orders = get_user_orders((int)$user['id']);
?>

<main class="pt-20 px-4 max-w-2xl mx-auto mb-16 space-y-6">
    <!-- User Profile Card -->
    <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm border border-surface-container-highest flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-primary-container text-on-primary-container font-black text-xl flex items-center justify-center">
                <?= strtoupper(substr($user['name'], 0, 1)) ?>
            </div>
            <div>
                <h1 class="text-base font-bold text-on-surface"><?= htmlspecialchars($user['name']) ?></h1>
                <p class="text-xs text-on-surface-variant"><?= htmlspecialchars($user['email']) ?></p>
                <p class="text-xs text-on-surface-variant font-medium"><?= htmlspecialchars($user['phone'] ?: 'No phone added') ?></p>
            </div>
        </div>
        <a href="<?= base_url('account.php?action=logout') ?>" class="text-xs text-error font-bold border border-error/30 hover:bg-error-container px-3 py-1.5 rounded-lg transition-colors">
            Logout
        </a>
    </div>

    <!-- Quick Navigation Options -->
    <div class="grid grid-cols-2 gap-3">
        <a href="<?= base_url('orders.php') ?>" class="bg-surface-container-lowest rounded-2xl p-4 border border-surface-container-highest shadow-sm flex items-center gap-3 hover:bg-surface-container-low transition-colors">
            <div class="w-10 h-10 rounded-full bg-primary-container/20 text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-xl">receipt_long</span>
            </div>
            <div>
                <h3 class="font-bold text-xs text-on-surface">My Orders</h3>
                <p class="text-[11px] text-on-surface-variant"><?= count($orders) ?> Orders placed</p>
            </div>
        </a>

        <a href="<?= base_url('admin/login.php') ?>" class="bg-surface-container-lowest rounded-2xl p-4 border border-surface-container-highest shadow-sm flex items-center gap-3 hover:bg-surface-container-low transition-colors">
            <div class="w-10 h-10 rounded-full bg-secondary-container text-secondary flex items-center justify-center">
                <span class="material-symbols-outlined text-xl">admin_panel_settings</span>
            </div>
            <div>
                <h3 class="font-bold text-xs text-on-surface">Store Admin</h3>
                <p class="text-[11px] text-on-surface-variant">Dashboard & Orders</p>
            </div>
        </a>
    </div>

    <!-- Edit Profile Form -->
    <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm border border-surface-container-highest">
        <h2 class="font-bold text-sm text-on-surface mb-4">Edit Profile & Delivery Address</h2>
        <form method="POST" action="<?= base_url('account.php') ?>" class="space-y-4">
            <input type="hidden" name="action" value="update_profile">

            <div>
                <label class="block text-xs font-bold text-on-surface-variant mb-1">Full Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required class="w-full bg-surface rounded-xl border border-surface-container-highest px-3 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
            </div>

            <div>
                <label class="block text-xs font-bold text-on-surface-variant mb-1">Phone Number</label>
                <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" class="w-full bg-surface rounded-xl border border-surface-container-highest px-3 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
            </div>

            <div>
                <label class="block text-xs font-bold text-on-surface-variant mb-1">Default Delivery Address</label>
                <textarea name="address" rows="2" class="w-full bg-surface rounded-xl border border-surface-container-highest px-3 py-2 text-xs text-on-surface focus:outline-none focus:border-primary"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="w-full bg-primary text-on-primary font-bold text-xs py-3 rounded-xl hover:bg-surface-tint transition-colors">
                Save Changes
            </button>
        </form>
    </div>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
