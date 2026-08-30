<?php
/**
 * KK STORE - Universal Footer Component
 * Includes Desktop Multi-Column Footer + Mobile Bottom Bar + Modals & Global Scripts
 */
$cartSummary = get_cart_summary();
$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
$hideFloatingCart = in_array($currentScript, ['cart.php', 'checkout.php', 'track-order.php']);
$allCategories = get_categories();
?>

<!-- =========================================================================
     DESKTOP E-COMMERCE MULTI-COLUMN FOOTER
     ========================================================================= -->
<footer class="kk-main-footer bg-white border-top mt-5 pt-5 pb-4">
    <div class="container-xl">
        <!-- Value Propositions Grid -->
        <div class="row g-4 pb-4 mb-4 border-bottom">
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success-subtle text-success rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <span class="material-symbols-outlined fs-3">electric_bolt</span>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">10-Min Delivery</h6>
                        <span class="text-muted small">Superfast grocery dispatch</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success-subtle text-success rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <span class="material-symbols-outlined fs-3">verified</span>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Best Freshness</h6>
                        <span class="text-muted small">Direct from trusted farms</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success-subtle text-success rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <span class="material-symbols-outlined fs-3">savings</span>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Best Prices & Offers</h6>
                        <span class="text-muted small">Daily discounts & BOGO deals</span>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success-subtle text-success rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <span class="material-symbols-outlined fs-3">support_agent</span>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">24/7 Support</h6>
                        <span class="text-muted small">Dedicated grocery assistance</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Links Columns -->
        <div class="row g-4 mb-4">
            <!-- Col 1: Brand & Contact -->
            <div class="col-12 col-md-4">
                <a href="<?= base_url('index.php') ?>" class="d-flex align-items-center gap-2 text-decoration-none mb-3">
                    <div class="bg-success text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background-color: var(--color-primary) !important;">
                        <span class="material-symbols-outlined fs-4">eco</span>
                    </div>
                    <div>
                        <div class="fw-black text-dark lh-1" style="font-size: 1.25rem;">KK STORE</div>
                        <div class="text-success fw-bold lh-1 mt-0.5" style="font-size: 0.65rem;">10-MIN FRESH GROCERY</div>
                    </div>
                </a>
                <p class="text-muted small mb-3 pe-md-4" style="line-height: 1.6;">
                    Bengaluru's favorite neighborhood store for farm-fresh vegetables, organic fruits, morning dairy, daily staples, and snacks delivered in 10 minutes.
                </p>
                <div class="text-muted small d-flex flex-column gap-1">
                    <div><strong class="text-dark">Support Hotline:</strong> +91 80 4000 5000</div>
                    <div><strong class="text-dark">Email:</strong> support@kkstore.com</div>
                    <div><strong class="text-dark">Hub Location:</strong> Marathahalli, Outer Ring Rd, Bengaluru</div>
                </div>
            </div>

            <!-- Col 2: Categories -->
            <div class="col-6 col-md-3">
                <h6 class="fw-bold text-dark text-uppercase small mb-3" style="letter-spacing: 0.05em;">Categories</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                    <?php foreach (array_slice($allCategories, 0, 6) as $c): ?>
                        <li>
                            <a href="<?= base_url('category.php?slug=' . urlencode($c['slug'])) ?>" class="text-muted text-decoration-none hover-primary">
                                <?= htmlspecialchars($c['name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li>
                        <a href="<?= base_url('shop.php') ?>" class="text-success fw-bold text-decoration-none">
                            View All Categories &rarr;
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Col 3: Customer Links -->
            <div class="col-6 col-md-2">
                <h6 class="fw-bold text-dark text-uppercase small mb-3" style="letter-spacing: 0.05em;">Useful Links</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                    <li><a href="<?= base_url('index.php') ?>" class="text-muted text-decoration-none hover-primary">Home</a></li>
                    <li><a href="<?= base_url('shop.php') ?>" class="text-muted text-decoration-none hover-primary">Shop All</a></li>
                    <li><a href="<?= base_url('shop.php?filter=offers') ?>" class="text-muted text-decoration-none hover-primary">Today's Deals</a></li>
                    <li><a href="<?= base_url('orders.php') ?>" class="text-muted text-decoration-none hover-primary">My Orders</a></li>
                    <li><a href="<?= base_url('track-order.php') ?>" class="text-muted text-decoration-none hover-primary">Live Tracking</a></li>
                    <li><a href="<?= base_url('account.php') ?>" class="text-muted text-decoration-none hover-primary">My Account</a></li>
                    <li><a href="<?= base_url('admin/dashboard.php') ?>" class="text-muted text-decoration-none hover-primary">Admin Portal</a></li>
                </ul>
            </div>

            <!-- Col 4: Delivery Areas -->
            <div class="col-12 col-md-3">
                <h6 class="fw-bold text-dark text-uppercase small mb-3" style="letter-spacing: 0.05em;">Delivering In Bengaluru</h6>
                <div class="d-flex flex-wrap gap-1.5 mb-3">
                    <span class="badge bg-light text-dark border px-2 py-1 small">Marathahalli</span>
                    <span class="badge bg-light text-dark border px-2 py-1 small">Whitefield</span>
                    <span class="badge bg-light text-dark border px-2 py-1 small">Indiranagar</span>
                    <span class="badge bg-light text-dark border px-2 py-1 small">HSR Layout</span>
                    <span class="badge bg-light text-dark border px-2 py-1 small">Koramangala</span>
                    <span class="badge bg-light text-dark border px-2 py-1 small">Bellandur</span>
                    <span class="badge bg-light text-dark border px-2 py-1 small">Electronic City</span>
                </div>
                <div class="p-3 bg-light rounded-3">
                    <div class="d-flex align-items-center gap-2 text-dark small fw-bold mb-1">
                        <span class="material-symbols-outlined text-success fs-5">lock</span>
                        <span>100% Safe & Secure Checkout</span>
                    </div>
                    <p class="text-muted mb-0" style="font-size: 0.725rem;">
                        UPI, Debit/Credit Cards, Net Banking & Cash on Delivery accepted.
                    </p>
                </div>
            </div>
        </div>

        <!-- Bottom Copyright Row -->
        <div class="pt-3 border-top d-flex flex-column flex-md-row align-items-center justify-content-between text-muted small gap-2">
            <div>
                &copy; <?= date('Y') ?> <strong>KK STORE Private Limited</strong>. All rights reserved.
            </div>
            <div class="d-flex gap-3">
                <a href="#" class="text-muted text-decoration-none">Privacy Policy</a>
                <span>&bull;</span>
                <a href="#" class="text-muted text-decoration-none">Terms of Service</a>
                <span>&bull;</span>
                <a href="#" class="text-muted text-decoration-none">Refund Policy</a>
            </div>
        </div>
    </div>
</footer>

<!-- =========================================================================
     FLOATING CART BAR (MOBILE CONTEXTUAL)
     ========================================================================= -->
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

<!-- Global Modals -->
<?php 
require_once __DIR__ . '/components/location-modal.php';
require_once __DIR__ . '/components/quick-view-modal.php';
?>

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
