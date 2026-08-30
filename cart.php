<?php
$pageTitle = 'Your Cart';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$cart = get_cart_details();
?>

<main id="cart-page-container" class="pt-20 px-4 max-w-4xl mx-auto mb-16">
    <div class="flex items-center gap-2 mb-6">
        <a href="<?= base_url('shop.php') ?>" class="p-1 rounded-full text-on-surface-variant hover:bg-surface-container-low">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <h1 class="text-xl font-bold text-on-surface">Your Cart (<?= $cart['total_count'] ?> items)</h1>
    </div>

    <?php if (empty($cart['items'])): ?>
        <div class="bg-surface-container-lowest rounded-2xl p-12 text-center border border-surface-container-highest max-w-md mx-auto">
            <span class="material-symbols-outlined text-5xl text-on-surface-variant mb-3">shopping_cart_off</span>
            <h2 class="text-lg font-bold text-on-surface mb-1">Your cart is empty</h2>
            <p class="text-xs text-on-surface-variant mb-6">Explore our fresh groceries and delicious items to add.</p>
            <a href="<?= base_url('shop.php') ?>" class="bg-primary text-on-primary font-bold text-xs px-6 py-3 rounded-full inline-block">
                Start Shopping
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Items Column -->
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container-highest p-4">
                    <h2 class="font-bold text-sm text-on-surface mb-3 pb-2 border-b border-surface-container-highest">Cart Items</h2>
                    
                    <div class="space-y-4">
                        <?php foreach ($cart['items'] as $item): ?>
                        <div class="cart-item-row flex items-center gap-4 pb-4 border-b border-surface-container-highest/60 last:border-0 last:pb-0" data-id="<?= $item['product_id'] ?>">
                            <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="w-16 h-16 object-contain rounded-lg bg-surface-container-low p-1 flex-shrink-0" />
                            
                            <div class="flex-1 min-w-0">
                                <a href="<?= base_url('product.php?id=' . $item['product_id']) ?>" class="font-semibold text-xs text-on-surface hover:text-primary line-clamp-1">
                                    <?= htmlspecialchars($item['name']) ?>
                                </a>
                                <p class="text-[11px] text-on-surface-variant"><?= htmlspecialchars($item['unit']) ?></p>
                                <p class="font-bold text-xs text-primary mt-1"><?= format_currency($item['price']) ?></p>
                            </div>

                            <!-- Stepper & Actions -->
                            <div class="flex items-center gap-3">
                                <div class="stepper-control" data-id="<?= $item['product_id'] ?>">
                                    <button type="button" class="stepper-btn btn-decrease" data-id="<?= $item['product_id'] ?>">
                                        <span class="material-symbols-outlined text-[14px]">remove</span>
                                    </button>
                                    <span class="stepper-count"><?= $item['quantity'] ?></span>
                                    <button type="button" class="stepper-btn btn-increase" data-id="<?= $item['product_id'] ?>">
                                        <span class="material-symbols-outlined text-[14px]">add</span>
                                    </button>
                                </div>
                                <button type="button" class="btn-remove-item text-on-surface-variant hover:text-error p-1" data-id="<?= $item['product_id'] ?>" title="Remove item">
                                    <span class="material-symbols-outlined text-lg">delete</span>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-4 pt-3 border-t border-surface-container-highest">
                        <a href="<?= base_url('shop.php') ?>" class="text-xs text-primary font-bold flex items-center gap-1 hover:underline">
                            <span class="material-symbols-outlined text-base">add_circle</span> Add more items
                        </a>
                    </div>
                </div>
            </div>

            <!-- Summary Column -->
            <div class="space-y-4">
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container-highest p-4">
                    <h2 class="font-bold text-sm text-on-surface mb-3">Bill Summary</h2>
                    <div class="space-y-2.5 text-xs text-on-surface">
                        <div class="flex justify-between">
                            <span>Item Total (<span id="cart-total-count-display"><?= $cart['total_count'] ?> items</span>)</span>
                            <span id="bill-item-total"><?= format_currency($cart['item_total']) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Delivery Fee</span>
                            <span id="bill-delivery-fee"><?= format_currency($cart['delivery_fee']) ?></span>
                        </div>
                        <?php if ($cart['item_discount'] > 0): ?>
                        <div class="flex justify-between text-primary font-semibold">
                            <span>Item Discount</span>
                            <span id="bill-item-discount">- <?= format_currency($cart['item_discount']) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="flex justify-between">
                            <span>Delivery Tip</span>
                            <span><?= format_currency($cart['delivery_tip']) ?></span>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-surface-container-highest flex justify-between font-bold text-sm text-on-surface">
                        <span>To Pay</span>
                        <span id="grand-total-display"><?= format_currency($cart['grand_total']) ?></span>
                    </div>

                    <a href="<?= base_url('checkout.php') ?>" class="mt-6 w-full bg-primary hover:bg-surface-tint text-on-primary font-bold text-xs py-3.5 px-4 rounded-xl shadow-md transition-all flex items-center justify-between">
                        <span class="checkout-pay-btn-total"><?= format_currency($cart['grand_total']) ?></span>
                        <span class="flex items-center gap-1">Proceed to Checkout <span class="material-symbols-outlined text-sm">arrow_forward</span></span>
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
