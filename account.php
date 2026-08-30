<?php
/**
 * KK STORE - User Account & Profile Settings
 */
require_once __DIR__ . '/functions.php';

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['user_id']);
    set_flash('success', 'Logged out successfully.');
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
        set_flash('success', 'Profile updated successfully!');
        $user = get_logged_in_user();
    } catch (PDOException $e) {
        set_flash('error', 'Error updating profile.');
    }
}

$pageTitle = 'My Account - KK Store';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$orders = get_user_orders((int)$user['id']);
?>

<main class="container-xl px-3 px-md-4 py-4" style="min-height: 80vh;">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('index.php') ?>" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item active text-dark fw-bold" aria-current="page">My Account</li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Left Column: User Summary & Shortcuts -->
        <div class="col-12 col-md-4">
            <!-- Profile Info Box -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white text-center mb-4">
                <div class="bg-success text-white rounded-circle mx-auto p-3 d-flex align-items-center justify-content-center mb-3 shadow" style="width: 72px; height: 72px; font-size: 1.75rem; background-color: var(--color-primary) !important;">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
                <h4 class="fw-black text-dark mb-1"><?= htmlspecialchars($user['name']) ?></h4>
                <p class="text-muted small mb-3"><?= htmlspecialchars($user['email']) ?></p>
                <div class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-bold small mb-4">
                    KK Store Verified Member
                </div>

                <div class="d-grid gap-2">
                    <a href="<?= base_url('orders.php') ?>" class="btn btn-light border text-dark fw-bold rounded-pill py-2 d-flex align-items-center justify-content-center gap-2">
                        <span class="material-symbols-outlined fs-5">receipt_long</span>
                        <span>My Orders (<?= count($orders) ?>)</span>
                    </a>
                    <a href="<?= base_url('admin/dashboard.php') ?>" class="btn btn-outline-warning text-dark fw-bold rounded-pill py-2 d-flex align-items-center justify-content-center gap-2">
                        <span class="material-symbols-outlined fs-5 text-warning-emphasis">admin_panel_settings</span>
                        <span>Store Admin Portal</span>
                    </a>
                    <a href="<?= base_url('account.php?action=logout') ?>" class="btn btn-outline-danger fw-bold rounded-pill py-2 d-flex align-items-center justify-content-center gap-2 mt-2">
                        <span class="material-symbols-outlined fs-5">logout</span>
                        <span>Sign Out</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Column: Profile Edit & Address Settings -->
        <div class="col-12 col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <h4 class="fw-black text-dark mb-1">Account & Delivery Settings</h4>
                <p class="text-muted small mb-4">Update your contact details and default doorstep delivery address.</p>

                <form method="POST" action="<?= base_url('account.php') ?>" class="row g-3">
                    <input type="hidden" name="action" value="update_profile">

                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold text-dark">Full Name</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required class="form-control rounded-3 py-2">
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold text-dark">Phone Number</label>
                        <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" class="form-control rounded-3 py-2" placeholder="+91 98765 43210">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold text-dark">Email Address (Read-Only)</label>
                        <input type="email" value="<?= htmlspecialchars($user['email']) ?>" readonly disabled class="form-control bg-light rounded-3 py-2 text-muted">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold text-dark">Default Delivery Address</label>
                        <textarea name="address" rows="3" class="form-control rounded-3 py-2" placeholder="House/Flat No, Apartment, Street, Landmark, Pincode"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-success fw-bold px-4 py-2.5 rounded-pill shadow-sm" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                            Save Profile Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
