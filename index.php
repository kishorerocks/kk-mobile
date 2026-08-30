<?php
/**
 * KK STORE - Complete E-Commerce Desktop & Mobile Homepage
 */
$pageTitle = 'Online Grocery Shopping & 10-Min Fast Delivery';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$categories = get_categories();
$offers = get_today_offers();
$bestsellers = get_bestsellers(8);
$freshProducts = get_fresh_products(8);
$popularProducts = get_popular_products(8);
?>

<main class="container-xl px-3 px-md-4 py-4" style="min-height: 80vh;">
    
    <!-- 5-Image Promotional Hero Carousel -->
    <?php require_once __DIR__ . '/components/home-carousel.php'; ?>

    <!-- Shop by Category Section -->
    <section class="mb-5">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h2 class="h4 fw-black text-dark mb-0">Shop by Category</h2>
                <p class="text-muted small mb-0">Explore fresh groceries, daily essentials & household items</p>
            </div>
            <a href="<?= base_url('shop.php') ?>" class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3">
                All Categories &rarr;
            </a>
        </div>
        
        <div class="kk-categories-grid">
            <?php foreach ($categories as $cat): ?>
                <?php include __DIR__ . '/components/category-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Today's Mega Offers & Deal Cards -->
    <section class="mb-5" id="today-offers">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-danger fs-3">local_fire_department</span>
                <div>
                    <h2 class="h4 fw-black text-dark mb-0">Today's Mega Offers</h2>
                    <p class="text-muted small mb-0">Grab super deals, flat discounts & BOGO specials</p>
                </div>
            </div>
            <a href="<?= base_url('shop.php?filter=offers') ?>" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-3">
                All Deals &rarr;
            </a>
        </div>
        
        <div class="row g-3">
            <!-- Offer 1 -->
            <div class="col-12 col-md-4">
                <a href="<?= base_url('category.php?slug=fruits-veg') ?>" class="card border-0 rounded-4 overflow-hidden shadow-sm text-decoration-none text-white position-relative p-4 d-flex flex-column justify-content-between" style="min-height: 180px; background: linear-gradient(135deg, #005328 0%, #008744 100%);">
                    <div>
                        <span class="badge bg-warning text-dark fw-black px-2.5 py-1 rounded-pill mb-2" style="font-size: 0.7rem;">FLAT 20% OFF</span>
                        <h3 class="h4 fw-black text-white mb-1">Farm Fresh Vegetables & Fruits</h3>
                        <p class="text-white-50 small mb-0">Organic, pesticide-free & handpicked</p>
                    </div>
                    <div class="d-flex align-items-center gap-1 text-warning fw-bold small mt-3">
                        <span>Shop Now</span>
                        <span class="material-symbols-outlined fs-6">arrow_forward</span>
                    </div>
                </a>
            </div>

            <!-- Offer 2 -->
            <div class="col-12 col-md-4">
                <a href="<?= base_url('category.php?slug=dairy') ?>" class="card border-0 rounded-4 overflow-hidden shadow-sm text-decoration-none text-white position-relative p-4 d-flex flex-column justify-content-between" style="min-height: 180px; background: linear-gradient(135deg, #0b3b60 0%, #1976d2 100%);">
                    <div>
                        <span class="badge bg-warning text-dark fw-black px-2.5 py-1 rounded-pill mb-2" style="font-size: 0.7rem;">BUY 1 GET 1 FREE</span>
                        <h3 class="h4 fw-black text-white mb-1">Pure Morning Dairy & Milk</h3>
                        <p class="text-white-50 small mb-0">100% pasteurized milk & fresh paneer</p>
                    </div>
                    <div class="d-flex align-items-center gap-1 text-warning fw-bold small mt-3">
                        <span>Claim Offer</span>
                        <span class="material-symbols-outlined fs-6">arrow_forward</span>
                    </div>
                </a>
            </div>

            <!-- Offer 3 -->
            <div class="col-12 col-md-4">
                <a href="<?= base_url('category.php?slug=snacks') ?>" class="card border-0 rounded-4 overflow-hidden shadow-sm text-decoration-none text-white position-relative p-4 d-flex flex-column justify-content-between" style="min-height: 180px; background: linear-gradient(135deg, #4a148c 0%, #8e24aa 100%);">
                    <div>
                        <span class="badge bg-warning text-dark fw-black px-2.5 py-1 rounded-pill mb-2" style="font-size: 0.7rem;">UP TO 30% OFF</span>
                        <h3 class="h4 fw-black text-white mb-1">Weekend Crunch & Cold Drinks</h3>
                        <p class="text-white-50 small mb-0">Chips, cookies, wafers & cold sodas</p>
                    </div>
                    <div class="d-flex align-items-center gap-1 text-warning fw-bold small mt-3">
                        <span>Explore Snacks</span>
                        <span class="material-symbols-outlined fs-6">arrow_forward</span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Best Sellers Section -->
    <section class="mb-5">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h2 class="h4 fw-black text-dark mb-0">Best Sellers</h2>
                <p class="text-muted small mb-0">Most loved grocery picks delivered straight from store shelves</p>
            </div>
            <a href="<?= base_url('shop.php?sort=bestsellers') ?>" class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3">
                View All (<?= count($bestsellers) ?>+) &rarr;
            </a>
        </div>

        <div class="kk-product-grid">
            <?php foreach ($bestsellers as $product): ?>
                <?php include __DIR__ . '/components/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Fresh Harvest Section -->
    <section class="mb-5">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h2 class="h4 fw-black text-dark mb-0">Fresh Fruits & Daily Vegetables</h2>
                <p class="text-muted small mb-0">Crisp greens, juicy fruits & roots hand-graded for quality</p>
            </div>
            <a href="<?= base_url('category.php?slug=fruits-veg') ?>" class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3">
                Shop Fruits & Veg &rarr;
            </a>
        </div>

        <div class="kk-product-grid">
            <?php foreach ($freshProducts as $product): ?>
                <?php include __DIR__ . '/components/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Popular Everyday Essentials -->
    <section class="mb-5">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h2 class="h4 fw-black text-dark mb-0">Popular Everyday Groceries</h2>
                <p class="text-muted small mb-0">Staples, dairy, breakfast items & quick kitchen needs</p>
            </div>
            <a href="<?= base_url('shop.php') ?>" class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3">
                Explore All Products &rarr;
            </a>
        </div>

        <div class="kk-product-grid">
            <?php foreach ($popularProducts as $product): ?>
                <?php include __DIR__ . '/components/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 10-Minute Fast Delivery Assurance Banner -->
    <section class="card border-0 rounded-4 shadow-sm p-4 p-md-5 bg-white text-dark mb-4">
        <div class="row align-items-center g-4">
            <div class="col-12 col-md-8">
                <div class="d-flex align-items-center gap-2 mb-2 text-success fw-bold">
                    <span class="material-symbols-outlined fs-4">electric_bolt</span>
                    <span>THE KK STORE PROMISE</span>
                </div>
                <h2 class="h3 fw-black text-dark mb-2">Lightning Fast 10-Minute Grocery Delivery</h2>
                <p class="text-muted small mb-4" style="max-width: 600px; line-height: 1.6;">
                    Our micro-fulfillment hubs across Bengaluru ensure that your orders are packed with care, hygienically sealed, and dispatched immediately by our trained delivery fleet.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-success">check_circle</span>
                        <span class="small fw-semibold">No Minimum Order</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-success">check_circle</span>
                        <span class="small fw-semibold">Free Delivery Above ₹500</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-success">check_circle</span>
                        <span class="small fw-semibold">Instant Returns at Doorstep</span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4 text-center">
                <a href="<?= base_url('shop.php') ?>" class="btn btn-success btn-lg fw-bold rounded-pill px-4 py-3 shadow-sm" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                    Start Shopping Now
                </a>
            </div>
        </div>
    </section>

</main>

<?php require_once __DIR__ . '/footer.php'; ?>
