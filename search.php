<?php
/**
 * KK STORE - Search Results Catalog
 */
require_once __DIR__ . '/functions.php';

$query = trim($_GET['q'] ?? '');
$products = $query ? get_products(null, null, null, $query) : [];

$pageTitle = $query ? 'Search: "' . htmlspecialchars($query) . '"' : 'Search Groceries';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$popularKeywords = ['Milk', 'Palak', 'Basmati Rice', 'Organic Apples', 'Paneer', 'Eggs', 'Potato Chips', 'Atta'];
?>

<main class="container-xl px-3 px-md-4 py-4" style="min-height: 80vh;">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('index.php') ?>" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item active text-dark fw-bold" aria-current="page">Search</li>
        </ol>
    </nav>

    <!-- Popular Search Pills -->
    <div class="d-flex align-items-center gap-2 overflow-x-auto no-scrollbar pb-3 mb-4">
        <span class="small fw-bold text-muted text-nowrap">Trending Searches:</span>
        <?php foreach ($popularKeywords as $kw): ?>
            <a href="<?= base_url('search.php?q=' . urlencode($kw)) ?>" class="btn btn-sm btn-light border rounded-pill text-nowrap px-3 small">
                <?= htmlspecialchars($kw) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Results Header -->
    <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
        <div>
            <h1 class="h4 fw-black text-dark mb-0">
                <?= $query ? 'Search Results for "' . htmlspecialchars($query) . '"' : 'Popular & Trending Grocery Picks' ?>
            </h1>
            <p class="text-muted small mb-0">
                <?= $query ? count($products) . ' matching items found with 10-min delivery' : 'Instant dispatch from nearest KK Store hub' ?>
            </p>
        </div>
        <?php if ($query): ?>
            <a href="<?= base_url('search.php') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">Clear Search</a>
        <?php endif; ?>
    </div>

    <?php if ($query && empty($products)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white my-4 mx-auto" style="max-width: 520px;">
            <div class="bg-light rounded-circle mx-auto p-4 d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                <span class="material-symbols-outlined text-muted fs-1">search_off</span>
            </div>
            <h4 class="fw-black text-dark mb-1">No products found for "<?= htmlspecialchars($query) ?>"</h4>
            <p class="text-muted small mb-4">Check for spelling errors or try searching for generic terms like "milk", "vegetables", or "rice".</p>
            <div>
                <a href="<?= base_url('shop.php') ?>" class="btn btn-success fw-bold px-4 py-2.5 rounded-pill shadow-sm" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                    Browse All Groceries
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="kk-product-grid">
            <?php 
            $displayItems = !empty($products) ? $products : get_bestsellers(8);
            foreach ($displayItems as $product): 
            ?>
                <?php include __DIR__ . '/components/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
