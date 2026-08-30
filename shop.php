<?php
$pageTitle = 'Shop All Groceries';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$categoryId = isset($_GET['cat']) ? (int)$_GET['cat'] : null;
$sort = $_GET['sort'] ?? 'default';
$categories = get_categories();
$products = get_products($categoryId, null, null, null, $sort);
$currentCategory = $categoryId ? get_category_by_id($categoryId) : null;
?>

<main class="container px-3 px-md-4 mx-auto" style="max-width: 1000px; padding-top: 80px; padding-bottom: 90px;">
    <!-- Breadcrumb & Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-1">
                    <li class="breadcrumb-item"><a href="<?= base_url('index.php') ?>" class="text-decoration-none text-muted">Home</a></li>
                    <li class="breadcrumb-item active text-dark fw-bold" aria-current="page"><?= $currentCategory ? htmlspecialchars($currentCategory['name']) : 'All Groceries' ?></li>
                </ol>
            </nav>
            <h1 class="h4 fw-bold text-dark mb-0"><?= $currentCategory ? htmlspecialchars($currentCategory['name']) : 'Explore All Groceries' ?></h1>
        </div>

        <!-- Sort Form -->
        <form method="GET" action="<?= base_url('shop.php') ?>" class="d-flex align-items-center gap-2">
            <?php if ($categoryId): ?>
                <input type="hidden" name="cat" value="<?= $categoryId ?>">
            <?php endif; ?>
            <label class="small text-muted fw-bold text-nowrap">Sort by:</label>
            <select name="sort" onchange="this.form.submit()" class="form-select form-select-sm bg-white border rounded-pill shadow-none" style="min-width: 160px;">
                <option value="default" <?= $sort === 'default' ? 'selected' : '' ?>>Recommended</option>
                <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name: A-Z</option>
            </select>
        </form>
    </div>

    <!-- Category Filter Chips -->
    <div class="d-flex gap-2 overflow-x-auto no-scrollbar pb-3 mb-4">
        <a href="<?= base_url('shop.php') ?>" class="btn btn-sm rounded-pill fw-bold text-nowrap px-3 <?= !$categoryId ? 'btn-success text-white' : 'btn-light text-dark border' ?>" style="<?= !$categoryId ? 'background-color: var(--color-primary); border-color: var(--color-primary);' : '' ?>">
            All Groceries
        </a>
        <?php foreach ($categories as $cat): ?>
        <a href="<?= base_url('shop.php?cat=' . $cat['id']) ?>" class="btn btn-sm rounded-pill fw-bold text-nowrap px-3 <?= ($categoryId === (int)$cat['id']) ? 'btn-success text-white' : 'btn-light text-dark border' ?>" style="<?= ($categoryId === (int)$cat['id']) ? 'background-color: var(--color-primary); border-color: var(--color-primary);' : '' ?>">
            <?= htmlspecialchars($cat['name']) ?>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- Product Grid -->
    <?php if (empty($products)): ?>
        <div class="text-center py-5 bg-white rounded-4 border p-4 my-4">
            <span class="material-symbols-outlined text-muted" style="font-size: 48px;">production_quantity_limits</span>
            <h5 class="fw-bold text-dark mt-2">No products found in this category</h5>
            <p class="text-muted small">Try selecting another category or clear your filters.</p>
            <a href="<?= base_url('shop.php') ?>" class="btn btn-success rounded-pill btn-sm px-4 fw-bold mt-2" style="background-color: var(--color-primary); border-color: var(--color-primary);">View All Items</a>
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
