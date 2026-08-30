<?php
/**
 * KK STORE - Product Detail Page
 */
require_once __DIR__ . '/functions.php';

$id = (int)($_GET['id'] ?? 0);
$slug = trim($_GET['slug'] ?? '');

$product = null;
if ($id > 0) {
    $product = get_product_by_id($id);
} elseif (!empty($slug)) {
    $product = get_product_by_slug($slug);
}

if (!$product) {
    header('Location: ' . base_url('shop.php'));
    exit;
}

$pageTitle = $product['name'] . ' - Fresh Grocery Online';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$qty = get_cart_item_qty((int)$product['id']);
$relatedProducts = get_products((int)$product['category_id'], null, 4);
$currentLocation = $_SESSION['delivery_location'] ?? DEFAULT_LOCATION;
$oldPrice = !empty($product['original_price']) ? (float)$product['original_price'] : ($product['price'] * 1.15);
$discountPercent = !empty($product['discount_percent']) ? (int)$product['discount_percent'] : round((($oldPrice - $product['price']) / $oldPrice) * 100);
?>

<main class="container-xl px-3 px-md-4 py-4" style="min-height: 80vh;">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('index.php') ?>" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('shop.php') ?>" class="text-decoration-none text-muted">Shop</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('category.php?slug=' . urlencode($product['category_slug'] ?? '')) ?>" class="text-decoration-none text-muted"><?= htmlspecialchars($product['category_name']) ?></a></li>
            <li class="breadcrumb-item active text-dark fw-bold" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>

    <!-- Product Details Main Section (Desktop 2-Column E-Commerce Layout) -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5 bg-white">
        <div class="card-body p-4 p-md-5">
            <div class="row g-4 g-lg-5 align-items-start">
                
                <!-- Left Column: Large Product Image Presentation -->
                <div class="col-12 col-md-5">
                    <div class="bg-light rounded-4 p-4 position-relative d-flex align-items-center justify-content-center border" style="min-height: 360px;">
                        <?php if (!empty($product['is_bestseller'])): ?>
                            <span class="position-absolute top-0 start-0 m-3 badge bg-success fw-black px-3 py-1.5 rounded-pill shadow-sm" style="background-color: var(--color-primary) !important;">BESTSELLER</span>
                        <?php elseif ($discountPercent > 0): ?>
                            <span class="position-absolute top-0 start-0 m-3 badge bg-danger fw-black px-3 py-1.5 rounded-pill shadow-sm"><?= $discountPercent ?>% OFF</span>
                        <?php endif; ?>

                        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid rounded-3" style="max-height: 300px; width: auto; object-fit: contain;" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=600&q=80';" />
                    </div>

                    <!-- Security & Freshness Guarantee Badges -->
                    <div class="row g-2 mt-2">
                        <div class="col-6">
                            <div class="p-2.5 bg-light rounded-3 d-flex align-items-center gap-2 small">
                                <span class="material-symbols-outlined text-success fs-5">verified</span>
                                <span class="fw-semibold" style="font-size: 0.75rem;">100% Quality Assured</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2.5 bg-light rounded-3 d-flex align-items-center gap-2 small">
                                <span class="material-symbols-outlined text-success fs-5">swap_horiz</span>
                                <span class="fw-semibold" style="font-size: 0.75rem;">Easy Doorstep Return</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Product Info & Actions -->
                <div class="col-12 col-md-7">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-success-subtle text-success fw-bold text-uppercase px-2.5 py-1 rounded-pill" style="font-size: 0.75rem;"><?= htmlspecialchars($product['category_name']) ?></span>
                        <?php if (!empty($product['offer_tag'])): ?>
                            <span class="badge bg-warning-subtle text-warning-emphasis fw-bold text-uppercase px-2.5 py-1 rounded-pill" style="font-size: 0.75rem;"><?= htmlspecialchars($product['offer_tag']) ?></span>
                        <?php endif; ?>
                    </div>

                    <h1 class="h2 fw-black text-dark mt-2 mb-1"><?= htmlspecialchars($product['name']) ?></h1>
                    
                    <!-- Rating & Reviews -->
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="d-flex align-items-center text-warning">
                            <span class="material-symbols-outlined fill-1 fs-5">star</span>
                            <span class="material-symbols-outlined fill-1 fs-5">star</span>
                            <span class="material-symbols-outlined fill-1 fs-5">star</span>
                            <span class="material-symbols-outlined fill-1 fs-5">star</span>
                            <span class="material-symbols-outlined fill-1 fs-5">star_half</span>
                        </div>
                        <span class="fw-bold text-dark small">4.8</span>
                        <span class="text-muted small">&bull; 142 Customer Reviews</span>
                    </div>

                    <div class="text-muted small fw-bold mb-3">Net Quantity: <span class="text-dark fs-6"><?= htmlspecialchars($product['unit']) ?></span></div>

                    <!-- Price & Discount Display -->
                    <div class="p-3 bg-light rounded-4 d-flex align-items-baseline gap-3 mb-4">
                        <span class="h1 fw-black text-dark mb-0"><?= format_currency($product['price']) ?></span>
                        <?php if ($oldPrice > $product['price']): ?>
                            <span class="text-muted text-decoration-line-through fs-5">MRP <?= format_currency($oldPrice) ?></span>
                            <span class="badge bg-danger-subtle text-danger fw-bold px-2.5 py-1" style="font-size: 0.8rem;">
                                <?= $discountPercent ?>% OFF (Save <?= format_currency($oldPrice - $product['price']) ?>)
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Instant Delivery Box -->
                    <div class="p-3 border rounded-3 mb-4 bg-white">
                        <div class="d-flex align-items-center gap-2 mb-2 text-dark small">
                            <span class="material-symbols-outlined text-success fs-5">electric_bolt</span>
                            <span>Delivering in <strong>10 minutes</strong> to <strong class="location-name-display"><?= htmlspecialchars($currentLocation) ?></strong></span>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-dark small">
                            <span class="material-symbols-outlined text-success fs-5">inventory_2</span>
                            <span><?= $product['stock'] > 0 ? '<strong class="text-success">In Stock</strong> (Ready for rapid dispatch)' : '<strong class="text-danger">Out of Stock</strong>' ?></span>
                        </div>
                    </div>

                    <!-- Action Stepper / ADD TO CART -->
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="flex-grow-1">
                            <?php if ($qty > 0): ?>
                                <div class="stepper-control w-100 py-2.5 justify-content-center rounded-pill" data-id="<?= $product['id'] ?>">
                                    <button type="button" class="stepper-btn btn-decrease" data-id="<?= $product['id'] ?>">
                                        <span class="material-symbols-outlined fs-5">remove</span>
                                    </button>
                                    <span class="stepper-count fs-5 px-4"><?= $qty ?></span>
                                    <button type="button" class="stepper-btn btn-increase" data-id="<?= $product['id'] ?>">
                                        <span class="material-symbols-outlined fs-5">add</span>
                                    </button>
                                </div>
                            <?php else: ?>
                                <button type="button" class="btn btn-success w-100 py-3 fw-bold rounded-pill shadow-sm btn-add-item fs-6" data-id="<?= $product['id'] ?>" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                                    <span class="material-symbols-outlined align-middle fs-5 me-1">shopping_bag</span> ADD TO CART
                                </button>
                            <?php endif; ?>
                        </div>
                        <a href="<?= base_url('cart.php') ?>" class="btn btn-outline-dark py-3 px-4 fw-bold rounded-pill d-flex align-items-center gap-1">
                            <span>Go to Cart</span>
                            <span class="material-symbols-outlined fs-5">arrow_forward</span>
                        </a>
                    </div>

                    <!-- Product Description -->
                    <div class="pt-3 border-top">
                        <h5 class="fw-bold text-dark mb-2">About this Item</h5>
                        <p class="text-muted small leading-relaxed mb-0" style="line-height: 1.7;">
                            <?= nl2br(htmlspecialchars($product['description'] ?: 'Pure, unadulterated, and fresh grocery item hand-selected to meet our stringent quality standards. Sourced directly from verified local suppliers.')) ?>
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Related Products in Category -->
    <?php if (!empty($relatedProducts)): ?>
        <section class="mb-5">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h4 class="h4 fw-black text-dark mb-0">Similar Items in <?= htmlspecialchars($product['category_name']) ?></h4>
                <a href="<?= base_url('category.php?slug=' . urlencode($product['category_slug'] ?? '')) ?>" class="btn btn-sm btn-outline-success rounded-pill fw-bold px-3">
                    View More &rarr;
                </a>
            </div>
            <div class="kk-product-grid">
                <?php foreach ($relatedProducts as $relProd): 
                    if ($relProd['id'] == $product['id']) continue;
                    $product = $relProd;
                ?>
                    <?php include __DIR__ . '/components/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
