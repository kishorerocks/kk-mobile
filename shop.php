<?php
/**
 * KK STORE - Shop All Products & Category Filter Catalog
 */
require_once __DIR__ . '/functions.php';

$categoryId = isset($_GET['cat']) ? (int)$_GET['cat'] : null;
$categorySlug = isset($_GET['category']) ? trim($_GET['category']) : null;
$filterOffers = isset($_GET['filter']) && $_GET['filter'] === 'offers';
$sort = $_GET['sort'] ?? 'default';

if ($categorySlug && !$categoryId) {
    $catBySlug = get_category_by_slug($categorySlug);
    if ($catBySlug) {
        $categoryId = (int)$catBySlug['id'];
    }
}

$categories = get_categories();
$currentCategory = $categoryId ? get_category_by_id($categoryId) : null;

if ($filterOffers) {
    $products = get_today_offers();
    $pageHeading = "Today's Special Offers & Discounts";
} else {
    $products = get_products($categoryId, null, null, null, $sort);
    $pageHeading = $currentCategory ? htmlspecialchars($currentCategory['name']) : 'Explore All Fresh Groceries';
}

$pageTitle = $filterOffers ? "Offers & Deals" : ($currentCategory ? $currentCategory['name'] : 'Shop All Products');

require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';
?>

<main class="container-xl px-3 px-md-4 py-4" style="min-height: 80vh;">
    <!-- Breadcrumb Navigation -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('index.php') ?>" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('shop.php') ?>" class="text-decoration-none text-muted">Shop</a></li>
            <?php if ($filterOffers): ?>
                <li class="breadcrumb-item active text-danger fw-bold" aria-current="page">Offers & Deals</li>
            <?php elseif ($currentCategory): ?>
                <li class="breadcrumb-item active text-dark fw-bold" aria-current="page"><?= htmlspecialchars($currentCategory['name']) ?></li>
            <?php else: ?>
                <li class="breadcrumb-item active text-dark fw-bold" aria-current="page">All Groceries</li>
            <?php endif; ?>
        </ol>
    </nav>

    <!-- Header & Controls Bar -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-3 mb-4 border-bottom">
        <div>
            <h1 class="h3 fw-black text-dark mb-1"><?= $pageHeading ?></h1>
            <p class="text-muted small mb-0">Showing <strong><?= count($products) ?></strong> fresh grocery item<?= count($products) !== 1 ? 's' : '' ?> delivered in 10 minutes</p>
        </div>

        <!-- Sort Form -->
        <form method="GET" action="<?= base_url('shop.php') ?>" class="d-flex align-items-center gap-2">
            <?php if ($categoryId): ?>
                <input type="hidden" name="cat" value="<?= $categoryId ?>">
            <?php endif; ?>
            <?php if ($filterOffers): ?>
                <input type="hidden" name="filter" value="offers">
            <?php endif; ?>
            <label class="small text-muted fw-bold text-nowrap">Sort by:</label>
            <select name="sort" onchange="this.form.submit()" class="form-select form-select-sm bg-white border rounded-pill shadow-none px-3" style="min-width: 170px;">
                <option value="default" <?= $sort === 'default' ? 'selected' : '' ?>>Recommended</option>
                <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name: A-Z</option>
                <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>New Arrivals</option>
            </select>
        </form>
    </div>

    <!-- Desktop Layout: 2 Columns (Sidebar Filters + Products Grid) -->
    <div class="row g-4">
        <!-- Sidebar Filters (Desktop 1200px+) -->
        <div class="col-12 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white sticky-top" style="top: 100px; z-index: 10;">
                <h6 class="fw-bold text-dark text-uppercase small mb-3" style="letter-spacing: 0.05em;">Categories</h6>
                
                <div class="list-group list-group-flush mb-4">
                    <a href="<?= base_url('shop.php') ?>" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between px-2 py-2 rounded-3 border-0 <?= (!$categoryId && !$filterOffers) ? 'bg-success-subtle text-success fw-bold' : 'text-dark' ?>">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined fs-5">storefront</span>
                            <span>All Products</span>
                        </div>
                    </a>

                    <a href="<?= base_url('shop.php?filter=offers') ?>" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between px-2 py-2 rounded-3 border-0 <?= $filterOffers ? 'bg-danger-subtle text-danger fw-bold' : 'text-danger' ?>">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined fs-5">local_offer</span>
                            <span>Today's Offers</span>
                        </div>
                        <span class="badge bg-danger text-white rounded-pill px-2" style="font-size: 0.65rem;">DEALS</span>
                    </a>

                    <?php foreach ($categories as $cat): 
                        $isActive = ($categoryId === (int)$cat['id']);
                    ?>
                        <a href="<?= base_url('shop.php?cat=' . $cat['id']) ?>" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between px-2 py-2 rounded-3 border-0 <?= $isActive ? 'bg-success-subtle text-success fw-bold' : 'text-dark' ?>">
                            <div class="d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined fs-5 <?= $isActive ? 'text-success' : 'text-muted' ?>"><?= htmlspecialchars($cat['icon']) ?></span>
                                <span><?= htmlspecialchars($cat['name']) ?></span>
                            </div>
                            <span class="material-symbols-outlined fs-6 text-muted">chevron_right</span>
                        </a>
                    <?php endforeach; ?>
                </div>

                <!-- Delivery Notice Box -->
                <div class="p-3 bg-light rounded-3 text-center">
                    <span class="material-symbols-outlined text-success fs-3 mb-1">electric_bolt</span>
                    <h6 class="fw-bold small text-dark mb-1">10-Minute Fast Delivery</h6>
                    <p class="text-muted small mb-0" style="font-size: 0.725rem;">Guaranteed dispatch from neighborhood store hubs.</p>
                </div>
            </div>
        </div>

        <!-- Main Product Grid Area -->
        <div class="col-12 col-lg-9">
            <!-- Mobile Horizontal Category Pills (Visible on < lg) -->
            <div class="d-lg-none d-flex gap-2 overflow-x-auto no-scrollbar pb-3 mb-3">
                <a href="<?= base_url('shop.php') ?>" class="btn btn-sm rounded-pill fw-bold text-nowrap px-3 <?= (!$categoryId && !$filterOffers) ? 'btn-success text-white' : 'btn-light text-dark border' ?>" style="<?= (!$categoryId && !$filterOffers) ? 'background-color: var(--color-primary); border-color: var(--color-primary);' : '' ?>">
                    All Products
                </a>
                <a href="<?= base_url('shop.php?filter=offers') ?>" class="btn btn-sm rounded-pill fw-bold text-nowrap px-3 <?= $filterOffers ? 'btn-danger text-white' : 'btn-light text-danger border' ?>">
                    Deals & Offers
                </a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= base_url('shop.php?cat=' . $cat['id']) ?>" class="btn btn-sm rounded-pill fw-bold text-nowrap px-3 <?= ($categoryId === (int)$cat['id']) ? 'btn-success text-white' : 'btn-light text-dark border' ?>" style="<?= ($categoryId === (int)$cat['id']) ? 'background-color: var(--color-primary); border-color: var(--color-primary);' : '' ?>">
                        <?= htmlspecialchars($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Product Cards Grid -->
            <?php if (empty($products)): ?>
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white my-3">
                    <span class="material-symbols-outlined text-muted display-4 mb-2">production_quantity_limits</span>
                    <h4 class="fw-bold text-dark mb-1">No products found</h4>
                    <p class="text-muted small mb-4">We couldn't find items matching your criteria. Try choosing another category.</p>
                    <div>
                        <a href="<?= base_url('shop.php') ?>" class="btn btn-success fw-bold px-4 py-2 rounded-pill" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                            View All Groceries
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="kk-product-grid">
                    <?php foreach ($products as $product): ?>
                        <?php include __DIR__ . '/components/product-card.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
