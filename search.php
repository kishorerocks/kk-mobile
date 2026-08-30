<?php
$pageTitle = 'Search Products';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$query = trim($_GET['q'] ?? '');
$products = $query ? get_products(null, null, null, $query) : [];
?>

<main class="pt-20 px-4 max-w-4xl mx-auto mb-16">
    <!-- Search Bar Form -->
    <div class="mb-6">
        <form action="<?= base_url('search.php') ?>" method="GET" class="relative">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-xl">search</span>
            <input 
                name="q" 
                type="text" 
                value="<?= htmlspecialchars($query) ?>"
                placeholder="Search fruits, dairy, snacks, vegetables..." 
                class="w-full bg-surface-container-lowest border border-surface-container-highest rounded-xl py-3 pl-10 pr-4 text-sm text-on-surface focus:outline-none focus:border-primary shadow-sm"
                autofocus
            />
        </form>
    </div>

    <!-- Results Header -->
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-base font-bold text-on-surface">
            <?= $query ? 'Search Results for "' . htmlspecialchars($query) . '" (' . count($products) . ')' : 'Popular Searches' ?>
        </h1>
        <?php if ($query): ?>
            <a href="<?= base_url('search.php') ?>" class="text-xs text-primary font-bold hover:underline">Clear</a>
        <?php endif; ?>
    </div>

    <?php if ($query && empty($products)): ?>
        <div class="text-center py-16 bg-surface-container-lowest rounded-2xl border border-surface-container-highest p-8">
            <span class="material-symbols-outlined text-4xl text-on-surface-variant mb-2">search_off</span>
            <p class="text-sm font-bold text-on-surface">No products matching "<?= htmlspecialchars($query) ?>"</p>
            <p class="text-xs text-on-surface-variant mt-1 mb-4">Try checking for typos or search with broader keywords.</p>
            <a href="<?= base_url('shop.php') ?>" class="bg-primary text-on-primary text-xs font-bold px-4 py-2 rounded-full inline-block">Browse All Products</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
            <?php 
            $displayItems = !empty($products) ? $products : get_bestsellers(8);
            foreach ($displayItems as $prod): 
                $qty = get_cart_item_qty((int)$prod['id']);
            ?>
            <div class="product-card">
                <a href="<?= base_url('product.php?id=' . $prod['id']) ?>" class="product-img-container">
                    <img src="<?= htmlspecialchars($prod['image_url']) ?>" alt="<?= htmlspecialchars($prod['name']) ?>" loading="lazy" />
                </a>
                <a href="<?= base_url('product.php?id=' . $prod['id']) ?>" class="font-semibold text-xs text-on-surface line-clamp-2 leading-tight mb-1 hover:text-primary">
                    <?= htmlspecialchars($prod['name']) ?>
                </a>
                <span class="text-[11px] text-on-surface-variant mb-3"><?= htmlspecialchars($prod['unit']) ?></span>
                
                <div class="mt-auto flex justify-between items-center">
                    <span class="font-bold text-sm text-on-surface"><?= format_currency($prod['price']) ?></span>
                    
                    <?php if ($qty > 0): ?>
                        <div class="stepper-control" data-id="<?= $prod['id'] ?>">
                            <button type="button" class="stepper-btn btn-decrease" data-id="<?= $prod['id'] ?>"><span class="material-symbols-outlined text-[14px]">remove</span></button>
                            <span class="stepper-count"><?= $qty ?></span>
                            <button type="button" class="stepper-btn btn-increase" data-id="<?= $prod['id'] ?>"><span class="material-symbols-outlined text-[14px]">add</span></button>
                        </div>
                    <?php else: ?>
                        <button type="button" class="btn-add-item" data-id="<?= $prod['id'] ?>">ADD</button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
