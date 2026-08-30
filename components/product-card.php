<?php
/**
 * Reusable Product Card Component
 * @var array $product
 */
if (isset($product)):
    $qty = get_cart_item_qty((int)$product['id']);
    $oldPrice = isset($product['original_price']) && $product['original_price'] > $product['price'] 
        ? (float)$product['original_price'] 
        : (isset($product['old_price']) && $product['old_price'] > $product['price'] ? (float)$product['old_price'] : ($product['price'] * 1.15));
    $discountPct = isset($product['discount_percent']) && $product['discount_percent'] > 0 
        ? (int)$product['discount_percent'] 
        : round((($oldPrice - $product['price']) / $oldPrice) * 100);
?>
<div class="kk-product-card position-relative" data-id="<?= $product['id'] ?>">
    <!-- Badge -->
    <?php if (!empty($product['is_bestseller'])): ?>
        <span class="kk-product-badge kk-badge-bestseller">BESTSELLER</span>
    <?php elseif ($discountPct > 0): ?>
        <span class="kk-product-badge kk-badge-discount"><?= $discountPct ?>% OFF</span>
    <?php endif; ?>

    <!-- Image & Quick View Trigger -->
    <div class="kk-product-img-box position-relative">
        <a href="<?= base_url('product.php?id=' . $product['id']) ?>" class="d-block w-100 h-100 text-center">
            <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="kk-product-img" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=400&q=80';" />
        </a>
        <button type="button" class="btn-quick-view position-absolute bottom-0 start-50 translate-middle-x mb-2 btn btn-sm btn-light shadow-sm rounded-pill px-3 py-1 fw-bold text-dark d-none d-md-flex align-items-center gap-1" data-id="<?= $product['id'] ?>" title="Quick preview">
            <span class="material-symbols-outlined fs-6">visibility</span>
            <span style="font-size: 0.7rem;">Quick View</span>
        </button>
    </div>

    <!-- Category -->
    <?php if (!empty($product['category_name'])): ?>
        <span class="kk-product-category-name"><?= htmlspecialchars($product['category_name']) ?></span>
    <?php endif; ?>

    <!-- Title -->
    <a href="<?= base_url('product.php?id=' . $product['id']) ?>" class="kk-product-title" title="<?= htmlspecialchars($product['name']) ?>">
        <?= htmlspecialchars($product['name']) ?>
    </a>

    <!-- Rating -->
    <div class="kk-product-rating">
        <span class="material-symbols-outlined fill-1 text-warning" style="font-size: 14px;">star</span>
        <span><?= number_format($product['rating'] ?? 4.8, 1) ?></span>
        <span class="text-muted" style="font-size: 0.65rem;">(<?= $product['rating_count'] ?? 142 ?>)</span>
    </div>

    <!-- Unit -->
    <span class="kk-product-unit"><?= htmlspecialchars($product['unit']) ?></span>

    <!-- Footer: Price & Add to Cart -->
    <div class="kk-product-footer">
        <div class="kk-product-pricing">
            <span class="kk-price-current"><?= format_currency($product['price']) ?></span>
            <?php if ($oldPrice > $product['price']): ?>
                <span class="kk-price-original"><?= format_currency($oldPrice) ?></span>
            <?php endif; ?>
        </div>

        <?php if ($qty > 0): ?>
            <div class="stepper-control" data-id="<?= $product['id'] ?>">
                <button type="button" class="stepper-btn btn-decrease" data-id="<?= $product['id'] ?>" title="Decrease quantity">
                    <span class="material-symbols-outlined" style="font-size: 15px;">remove</span>
                </button>
                <span class="stepper-count"><?= $qty ?></span>
                <button type="button" class="stepper-btn btn-increase" data-id="<?= $product['id'] ?>" title="Increase quantity">
                    <span class="material-symbols-outlined" style="font-size: 15px;">add</span>
                </button>
            </div>
        <?php else: ?>
            <button type="button" class="btn-add-item" data-id="<?= $product['id'] ?>">ADD</button>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
