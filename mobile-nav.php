<?php
$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
$cartSummary = get_cart_summary();
?>
<!-- Mobile Bottom Navigation Bar matching Stitch Design -->
<nav class="kk-mobile-nav">
    <a href="<?= base_url('index.php') ?>" class="kk-mobile-nav-item <?= ($currentScript === 'index.php' || $currentScript === '') ? 'active' : '' ?>">
        <span class="material-symbols-outlined kk-mobile-nav-icon <?= ($currentScript === 'index.php' || $currentScript === '') ? 'filled' : '' ?>">home</span>
        <span>Home</span>
    </a>
    
    <a href="<?= base_url('shop.php') ?>" class="kk-mobile-nav-item <?= ($currentScript === 'shop.php' || $currentScript === 'category.php') ? 'active' : '' ?>">
        <span class="material-symbols-outlined kk-mobile-nav-icon">grid_view</span>
        <span>Categories</span>
    </a>
    
    <a href="<?= base_url('cart.php') ?>" class="kk-mobile-nav-item <?= ($currentScript === 'cart.php' || $currentScript === 'checkout.php') ? 'active' : '' ?>">
        <div class="position-relative">
            <span class="material-symbols-outlined kk-mobile-nav-icon">shopping_bag</span>
            <span class="cart-badge-count position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success <?= $cartSummary['count'] > 0 ? '' : 'd-none' ?>" style="font-size: 0.6rem;"><?= $cartSummary['count'] ?></span>
        </div>
        <span>Cart</span>
    </a>
    
    <a href="<?= base_url('orders.php') ?>" class="kk-mobile-nav-item <?= ($currentScript === 'orders.php' || $currentScript === 'track-order.php') ? 'active' : '' ?>">
        <span class="material-symbols-outlined kk-mobile-nav-icon">receipt_long</span>
        <span>Orders</span>
    </a>
    
    <a href="<?= is_logged_in() ? base_url('account.php') : base_url('login.php') ?>" class="kk-mobile-nav-item <?= ($currentScript === 'account.php' || $currentScript === 'login.php' || $currentScript === 'register.php') ? 'active' : '' ?>">
        <span class="material-symbols-outlined kk-mobile-nav-icon">person</span>
        <span>Account</span>
    </a>
</nav>
