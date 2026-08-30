<?php
/**
 * KK STORE - Category Catalog Page
 */
require_once __DIR__ . '/functions.php';

$slug = trim($_GET['slug'] ?? '');
$sort = $_GET['sort'] ?? 'default';

$category = null;
if (!empty($slug)) {
    $category = get_category_by_slug($slug);
}

if (!$category) {
    header('Location: ' . base_url('shop.php'));
    exit;
}

$pageTitle = $category['name'] . ' - Fresh Online Grocery';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$products = get_products((int)$category['id'], null, null, null, $sort);
$allCategories = get_categories();
?>

<main class="container-xl px-3 px-md-4 py-4" style="min-height: 80vh;">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('index.php') ?>" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('shop.php') ?>" class="text-decoration-none text-muted">Categories</a></li>
            <li class="breadcrumb-item active text-dark fw-bold" aria-current="page"><?= htmlspecialchars($category['name']) ?></li>
        </ol>
    </nav>

    <!-- Category Banner Header -->
    <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5 mb-4 text-white overflow-hidden position-relative" style="background: linear-gradient(135deg, #005328 0%, #007038 50%, #15803d 100%);">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative z-1">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-warning text-dark fw-black px-2.5 py-1 rounded-pill" style="font-size: 0.7rem;">
                        10-MIN EXPRESS DISPATCH
                    </span>
                </div>
                <h1 class="display-6 fw-black mb-1 d-flex align-items-center gap-2 text-white">
                    <span class="material-symbols-outlined fs-2"><?= htmlspecialchars($category['icon']) ?></span>
                    <?= htmlspecialchars($category['name']) ?>
                </h1>
                <p class="text-white-50 small mb-0" style="max-width: 600px;">
                    <?= htmlspecialchars($category['description'] ?? 'Farm fresh, hygienic and quality groceries delivered directly to your doorstep in 10 minutes.') ?>
                </p>
            </div>
            <div>
                <span class="badge bg-white text-dark fw-bold px-3 py-2 rounded-pill fs-6 shadow-sm">
                    <?= count($products) ?> Fresh Items Available
                </span>
            </div>
        </div>
    </div>

    <!-- Category Filter Chips & Sort Controls -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-3 mb-4 border-bottom">
        <!-- Horizontal Category Pills -->
        <div class="d-flex gap-2 overflow-x-auto no-scrollbar py-1" style="max-width: 75%;">
            <a href="<?= base_url('shop.php') ?>" class="btn btn-sm btn-light border text-dark rounded-pill fw-bold text-nowrap px-3">
                All Products
            </a>
            <?php foreach ($allCategories as $cat): 
                $isCurrent = ($cat['id'] == $category['id']);
            ?>
                <a href="<?= base_url('category.php?slug=' . urlencode($cat['slug'])) ?>" class="btn btn-sm rounded-pill fw-bold text-nowrap px-3 <?= $isCurrent ? 'btn-success text-white' : 'btn-light text-dark border' ?>" style="<?= $isCurrent ? 'background-color: var(--color-primary); border-color: var(--color-primary);' : '' ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Sort Control -->
        <form method="GET" action="<?= base_url('category.php') ?>" class="d-flex align-items-center gap-2 flex-shrink-0">
            <input type="hidden" name="slug" value="<?= htmlspecialchars($slug) ?>">
            <label class="small text-muted fw-bold text-nowrap">Sort:</label>
            <select name="sort" onchange="this.form.submit()" class="form-select form-select-sm bg-white border rounded-pill shadow-none px-3" style="min-width: 150px;">
                <option value="default" <?= $sort === 'default' ? 'selected' : '' ?>>Recommended</option>
                <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name: A-Z</option>
            </select>
        </form>
    </div>

    <!-- Products Grid -->
    <?php if (empty($products)): ?>
        <div class="card border-0 shadow-sm rounded-4 text-center py-5 bg-white p-4">
            <span class="material-symbols-outlined text-muted display-4 mb-2">production_quantity_limits</span>
            <h4 class="fw-bold text-dark mb-1">No items found in <?= htmlspecialchars($category['name']) ?></h4>
            <p class="text-muted small mb-3">Check back shortly or explore other grocery categories.</p>
            <div>
                <a href="<?= base_url('shop.php') ?>" class="btn btn-success btn-sm rounded-pill px-4 py-2 fw-bold" style="background-color: var(--color-primary); border-color: var(--color-primary);">Browse All Groceries</a>
            </div>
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
