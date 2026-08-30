<?php
/**
 * Reusable Product Card Component
 * @var array $product
 */
if (isset($product)):
    $qty = get_cart_item_qty((int)$product['id']);
    $oldPrice = isset($product['old_price']) && $product['old_price'] > $product['price'] ? $product['old_price'] : ($product['price'] * 1.15);
    $discountPct = isset($product['discount']) && $product['discount'] > 0 ? $product['discount'] : round((($oldPrice - $product['price']) / $oldPrice) * 100);
?>
<div class="kk-product-card" data-id="<?= $product['id'] ?>">
    <?php if (!empty($product['is_bestseller'])): ?>
        <span class="kk-product-badge kk-badge-bestseller">BESTSELLER</span>
    <?php elseif ($discountPct > 0): ?>
        <span class="kk-product-badge kk-badge-discount"><?= $discountPct ?>% OFF</span>
    <?php endif; ?>

    <a href="<?= base_url('product.php?id=' . $product['id']) ?>" class="kk-product-img-box">
        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="kk-product-img" loading="lazy" />
    </a>

    <?php if (!empty($product['category_name'])): ?>
        <span class="kk-product-category-name"><?= htmlspecialchars($product['category_name']) ?></span>
    <?php endif; ?>

    <a href="<?= base_url('product.php?id=' . $product['id']) ?>" class="kk-product-title" title="<?= htmlspecialchars($product['name']) ?>">
        <?= htmlspecialchars($product['name']) ?>
    </a>

    <div class="kk-product-rating">
        <span class="material-symbols-outlined fill-1 text-warning" style="font-size: 14px;">star</span>
        <span><?= number_format($product['rating'] ?? 4.8, 1) ?></span>
        <span class="text-muted" style="font-size: 0.65rem;">(<?= $product['rating_count'] ?? 120 ?>)</span>
    </div>

    <span class="kk-product-unit"><?= htmlspecialchars($product['unit']) ?></span>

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
