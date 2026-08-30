<?php
require_once __DIR__ . '/functions.php';

$slug = trim($_GET['slug'] ?? '');
$category = get_category_by_slug($slug);

if (!$category) {
    header('Location: ' . base_url('shop.php'));
    exit;
}

$pageTitle = $category['name'];
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$products = get_products((int)$category['id']);
$allCategories = get_categories();
?>

<main class="container px-3 px-md-4 mx-auto" style="max-width: 1000px; padding-top: 80px; padding-bottom: 90px;">
    <!-- Category Hero Header Banner -->
    <div class="rounded-4 p-4 mb-4 d-flex align-items-center justify-content-between border" style="background-color: var(--color-secondary-container);">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-1">
                    <li class="breadcrumb-item"><a href="<?= base_url('index.php') ?>" class="text-decoration-none text-muted">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('shop.php') ?>" class="text-decoration-none text-muted">Categories</a></li>
                    <li class="breadcrumb-item active text-dark fw-bold" aria-current="page"><?= htmlspecialchars($category['name']) ?></li>
                </ol>
            </nav>
            <h1 class="h4 fw-bold text-dark d-flex align-items-center gap-2 mb-1">
                <span class="material-symbols-outlined text-success fs-3"><?= htmlspecialchars($category['icon']) ?></span>
                <?= htmlspecialchars($category['name']) ?>
            </h1>
            <p class="text-muted small mb-0"><?= htmlspecialchars($category['description'] ?? 'Fresh grocery selection delivered to your doorstep in 10 minutes.') ?></p>
        </div>
    </div>

    <!-- Category Chips Carousel -->
    <div class="d-flex gap-2 overflow-x-auto no-scrollbar pb-3 mb-4">
        <a href="<?= base_url('shop.php') ?>" class="btn btn-sm btn-light border text-dark rounded-pill fw-bold text-nowrap px-3">
            All
        </a>
        <?php foreach ($allCategories as $cat): ?>
        <a href="<?= base_url('category.php?slug=' . urlencode($cat['slug'])) ?>" class="btn btn-sm rounded-pill fw-bold text-nowrap px-3 <?= ($cat['id'] == $category['id']) ? 'btn-success text-white' : 'btn-light text-dark border' ?>" style="<?= ($cat['id'] == $category['id']) ? 'background-color: var(--color-primary); border-color: var(--color-primary);' : '' ?>">
            <?= htmlspecialchars($cat['name']) ?>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- Products Grid -->
    <?php if (empty($products)): ?>
        <div class="text-center py-5 bg-white rounded-4 border p-4">
            <span class="material-symbols-outlined text-muted" style="font-size: 48px;">production_quantity_limits</span>
            <p class="fw-bold text-dark mt-2">No items found in this category.</p>
            <a href="<?= base_url('shop.php') ?>" class="btn btn-success btn-sm rounded-pill px-4 fw-bold" style="background-color: var(--color-primary); border-color: var(--color-primary);">Browse All Products</a>
        </div>
    <?php else: ?>
        <div class="kk-product-grid">
            <?php foreach ($products as $product): ?>
                <?php include __DIR__ . '/components/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
