<?php
require_once __DIR__ . '/functions.php';

$id = (int)($_GET['id'] ?? 0);
$product = get_product_by_id($id);

if (!$product) {
    header('Location: ' . base_url('shop.php'));
    exit;
}

$pageTitle = $product['name'];
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$qty = get_cart_item_qty((int)$product['id']);
$relatedProducts = get_products((int)$product['category_id'], null, 4);
$currentLocation = $_SESSION['delivery_location'] ?? DEFAULT_LOCATION;
$oldPrice = isset($product['old_price']) && $product['old_price'] > $product['price'] ? $product['old_price'] : ($product['price'] * 1.15);
?>

<main class="container px-3 px-md-4 mx-auto" style="max-width: 900px; padding-top: 80px; padding-bottom: 90px;">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('index.php') ?>" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('category.php?slug=' . urlencode($product['category_slug'] ?? '')) ?>" class="text-decoration-none text-muted"><?= htmlspecialchars($product['category_name']) ?></a></li>
            <li class="breadcrumb-item active text-dark fw-bold" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </nav>

    <!-- Product Details Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
        <div class="card-body p-4 p-md-5">
            <div class="row g-4 align-items-center">
                <!-- Left: Image Gallery Area -->
                <div class="col-12 col-md-5 text-center">
                    <div class="bg-light rounded-4 p-4 position-relative d-flex align-items-center justify-content-center" style="min-height: 280px;">
                        <?php if (!empty($product['is_bestseller'])): ?>
                            <span class="position-absolute top-0 start-0 m-3 badge bg-success fw-bold px-2 py-1" style="background-color: var(--color-primary) !important;">BESTSELLER</span>
                        <?php endif; ?>
                        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid rounded-3" style="max-height: 220px; object-fit: contain;" />
                    </div>
                </div>

                <!-- Right: Product Info & Actions -->
                <div class="col-12 col-md-7">
                    <span class="text-uppercase fw-bold text-success" style="font-size: 0.75rem; letter-spacing: 0.05em;"><?= htmlspecialchars($product['category_name']) ?></span>
                    <h1 class="h3 fw-black text-dark mt-1 mb-1"><?= htmlspecialchars($product['name']) ?></h1>
                    <div class="text-muted small fw-bold mb-3"><?= htmlspecialchars($product['unit']) ?></div>

                    <!-- Price & Discount -->
                    <div class="d-flex align-items-baseline gap-3 mb-4">
                        <span class="h2 fw-black text-dark mb-0"><?= format_currency($product['price']) ?></span>
                        <?php if ($oldPrice > $product['price']): ?>
                            <span class="text-muted text-decoration-line-through fs-5"><?= format_currency($oldPrice) ?></span>
                            <span class="badge bg-danger-subtle text-danger fw-bold px-2 py-1" style="font-size: 0.75rem;">
                                <?= round((($oldPrice - $product['price']) / $oldPrice) * 100) ?>% OFF
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Delivery & Quality Badges -->
                    <div class="bg-light rounded-3 p-3 mb-4">
                        <div class="d-flex align-items-center gap-2 mb-2 text-dark small">
                            <span class="material-symbols-outlined text-success fs-5">electric_bolt</span>
                            <span>Delivering in <strong>10 minutes</strong> to <strong class="location-name-display"><?= htmlspecialchars($currentLocation) ?></strong></span>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2 text-dark small">
                            <span class="material-symbols-outlined text-success fs-5">verified</span>
                            <span>100% Quality & Freshness Guarantee</span>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-dark small">
                            <span class="material-symbols-outlined text-success fs-5">inventory_2</span>
                            <span><?= $product['stock'] > 0 ? 'In Stock (Ready to dispatch)' : '<span class="text-danger fw-bold">Out of Stock</span>' ?></span>
                        </div>
                    </div>

                    <!-- Action Stepper / ADD -->
                    <div class="d-flex align-items-center gap-3">
                        <div class="flex-grow-1">
                            <?php if ($qty > 0): ?>
                                <div class="stepper-control w-100 py-2 justify-content-center" data-id="<?= $product['id'] ?>">
                                    <button type="button" class="stepper-btn btn-decrease" data-id="<?= $product['id'] ?>">
                                        <span class="material-symbols-outlined fs-5">remove</span>
                                    </button>
                                    <span class="stepper-count fs-5 px-4"><?= $qty ?></span>
                                    <button type="button" class="stepper-btn btn-increase" data-id="<?= $product['id'] ?>">
                                        <span class="material-symbols-outlined fs-5">add</span>
                                    </button>
                                </div>
                            <?php else: ?>
                                <button type="button" class="btn btn-success w-100 py-2.5 fw-bold rounded-pill shadow-sm btn-add-item" data-id="<?= $product['id'] ?>" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                                    ADD TO CART
                                </button>
                            <?php endif; ?>
                        </div>
                        <a href="<?= base_url('cart.php') ?>" class="btn btn-outline-dark py-2.5 px-4 fw-bold rounded-pill d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-5">shopping_bag</span>
                            <span>Cart</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Product Description Tab -->
            <div class="mt-4 pt-4 border-top">
                <h5 class="fw-bold text-dark mb-2">Product Description</h5>
                <p class="text-muted small leading-relaxed mb-0">
                    <?= nl2br(htmlspecialchars($product['description'] ?: 'Carefully selected, hygienic, and fresh grocery product from certified farms and trusted brands.')) ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
        <section class="mb-4">
            <h4 class="fw-bold text-dark mb-3">Similar Products in <?= htmlspecialchars($product['category_name']) ?></h4>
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
