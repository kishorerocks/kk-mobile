<?php
$currentLocation = $_SESSION['delivery_location'] ?? DEFAULT_LOCATION;
$cartSummary = get_cart_summary();
$user = get_logged_in_user();
?>
<!-- Top Navigation Header matching Stitch specs -->
<header class="kk-header">
    <div class="kk-header-inner">
        <!-- LEFT: Delivering to Location -->
        <button type="button" class="kk-location-btn" data-bs-toggle="modal" data-bs-target="#locationModal" title="Change delivery location">
            <span class="material-symbols-outlined kk-location-icon">location_on</span>
            <div class="kk-location-info">
                <span class="kk-location-label">DELIVERING TO</span>
                <span class="kk-location-value">
                    <span id="current-location-text"><?= htmlspecialchars($currentLocation) ?></span>
                    <span class="material-symbols-outlined kk-arrow-down">keyboard_arrow_down</span>
                </span>
            </div>
        </button>

        <!-- CENTER: Brand Logo -->
        <a href="<?= base_url('index.php') ?>" class="kk-brand-logo">
            <span class="kk-brand-title">
                <span class="material-symbols-outlined kk-brand-leaf">eco</span> KK STORE
            </span>
            <span class="kk-delivery-tag">10-MIN DELIVERY</span>
        </a>

        <!-- RIGHT: Admin, Profile & Cart -->
        <div class="kk-nav-actions">
            <!-- Admin link -->
            <a href="<?= base_url('admin/dashboard.php') ?>" class="kk-admin-link d-none d-sm-inline-flex align-items-center gap-1">
                <span class="material-symbols-outlined" style="font-size: 16px;">admin_panel_settings</span>
                <span>Admin</span>
            </a>

            <!-- User profile -->
            <a href="<?= is_logged_in() ? base_url('account.php') : base_url('login.php') ?>" class="kk-user-btn" title="My Account">
                <?php if (is_logged_in() && !empty($user['name'])): ?>
                    <span class="kk-user-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></span>
                    <span class="d-none d-md-inline"><?= htmlspecialchars(explode(' ', $user['name'])[0]) ?></span>
                <?php else: ?>
                    <span class="material-symbols-outlined" style="font-size: 24px;">person</span>
                    <span class="d-none d-md-inline">Account</span>
                <?php endif; ?>
            </a>

            <!-- Cart button with live count -->
            <a href="<?= base_url('cart.php') ?>" class="kk-cart-btn">
                <span class="material-symbols-outlined" style="font-size: 20px;">shopping_bag</span>
                <span class="d-none d-sm-inline">Cart</span>
                <span class="kk-cart-badge cart-badge-count <?= $cartSummary['count'] > 0 ? '' : 'd-none' ?>"><?= $cartSummary['count'] ?></span>
            </a>
        </div>
    </div>
</header>
