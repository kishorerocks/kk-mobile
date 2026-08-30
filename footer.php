<?php
$cartSummary = get_cart_summary();
$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
$hideFloatingCart = in_array($currentScript, ['cart.php', 'checkout.php', 'track-order.php']);
?>

<!-- Floating Cart Bar (Contextual Floating Action Bar) -->
<div id="floating-cart-bar" class="floating-cart-bar <?= (!$hideFloatingCart && $cartSummary['count'] > 0) ? '' : 'd-none' ?>">
    <div class="floating-cart-inner">
        <div class="floating-cart-info">
            <span class="floating-cart-count" id="floating-cart-items-count"><?= $cartSummary['count'] ?> item<?= $cartSummary['count'] !== 1 ? 's' : '' ?> in cart</span>
            <span class="floating-cart-price" id="floating-cart-total-price"><?= $cartSummary['grand_total_formatted'] ?></span>
        </div>
        <a href="<?= base_url('cart.php') ?>" class="floating-cart-cta">
            <span>VIEW CART</span>
            <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
        </a>
    </div>
</div>

<!-- Include Mobile Bottom Navigation -->
<?php require_once __DIR__ . '/mobile-nav.php'; ?>

<!-- Ensure Location Modal is available on all pages -->
<?php if (!file_exists(__DIR__ . '/components/location-modal.php')) {
    // handled
} else {
    require_once __DIR__ . '/components/location-modal.php';
} ?>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset_url('js/app.js') ?>"></script>
<script src="<?= asset_url('js/cart.js') ?>"></script>
<script src="<?= asset_url('js/search.js') ?>"></script>

<?php if ($flash = get_flash()): ?>
<script>
    $(document).ready(function() {
        if (window.KK && window.KK.toast) {
            window.KK.toast("<?= addslashes($flash['message']) ?>", "<?= $flash['type'] ?>");
        }
    });
</script>
<?php endif; ?>

</body>
</html>
