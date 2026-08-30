<?php
require_once __DIR__ . '/functions.php';

$cart = get_cart_details();
$user = get_logged_in_user();

// If cart is empty, redirect to shop
if (empty($cart['items'])) {
    header('Location: ' . base_url('shop.php'));
    exit;
}

$pageTitle = 'Checkout';
$bodyClass = 'pb-32 md:pb-12';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$deliveryLocation = $_SESSION['delivery_location'] ?? DEFAULT_LOCATION;
$deliveryAddress = $_SESSION['delivery_address'] ?? [
    'type' => 'Home',
    'address_line' => 'Flat 302, Sai Garden, ' . $deliveryLocation,
    'city' => 'Bengaluru',
    'state' => 'Karnataka',
    'pincode' => '560037'
];

// Handle order placement POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'place_order') {
    $custName = trim($_POST['customer_name'] ?? ($user['name'] ?? 'Babu Kishore'));
    $custPhone = trim($_POST['customer_phone'] ?? ($user['phone'] ?? '+91 9876543210'));
    $fullAddress = trim($_POST['delivery_address'] ?? ($deliveryAddress['address_line'] . ', ' . $deliveryAddress['city'] . ', ' . $deliveryAddress['state'] . ' ' . $deliveryAddress['pincode']));
    $paymentMethod = trim($_POST['payment_method'] ?? 'Online Payment (Test Mode)');
    
    $orderNumber = create_order(
        $user ? (int)$user['id'] : null,
        $custName,
        $custPhone,
        $fullAddress,
        $paymentMethod
    );

    if ($orderNumber) {
        set_flash('success', 'Order placed successfully!');
        header('Location: ' . base_url('track-order.php?order=' . urlencode($orderNumber)));
        exit;
    } else {
        set_flash('error', 'Unable to place order. Please try again.');
    }
}
?>

<main id="checkout-page-container" class="pt-20 px-4 max-w-4xl mx-auto space-y-6">
    <!-- Delivery ETA Banner -->
    <div class="bg-primary-container/20 rounded-2xl p-4 flex items-center gap-4 border border-primary-container/30">
        <div class="w-12 h-12 bg-primary-container rounded-full flex items-center justify-center text-primary flex-shrink-0">
            <span class="material-symbols-outlined text-3xl">moped</span>
        </div>
        <div>
            <h3 class="text-sm font-bold text-on-surface">Delivering to your location in <strong class="location-name-display"><?= htmlspecialchars($deliveryLocation) ?></strong></h3>
            <p class="text-xs text-on-surface-variant mt-0.5">Arriving in <?= DEFAULT_DELIVERY_TIME ?></p>
        </div>
    </div>

    <form method="POST" action="<?= base_url('checkout.php') ?>" id="checkout-form">
        <input type="hidden" name="action" value="place_order">
        <input type="hidden" name="delivery_tip" id="hidden-tip-input" value="<?= $cart['delivery_tip'] ?>">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column: Items & Tips -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Your Items -->
                <section class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container-highest p-4">
                    <h2 class="font-bold text-base text-on-surface mb-4">Your Items</h2>
                    <div class="space-y-4">
                        <?php foreach ($cart['items'] as $item): ?>
                        <div class="cart-item-row flex items-center gap-4 border-b border-surface-container-highest/60 pb-4 last:border-0 last:pb-0" data-id="<?= $item['product_id'] ?>">
                            <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="w-16 h-16 object-contain rounded-lg bg-surface-container-low p-1" />
                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold text-xs text-on-surface line-clamp-1"><?= htmlspecialchars($item['name']) ?></h4>
                                <p class="text-[11px] text-on-surface-variant"><?= htmlspecialchars($item['unit']) ?></p>
                                <p class="font-bold text-xs text-primary mt-1"><?= format_currency($item['price']) ?></p>
                            </div>
                            <div class="stepper-control" data-id="<?= $item['product_id'] ?>">
                                <button type="button" class="stepper-btn btn-decrease" data-id="<?= $item['product_id'] ?>"><span class="material-symbols-outlined text-[14px]">remove</span></button>
                                <span class="stepper-count"><?= $item['quantity'] ?></span>
                                <button type="button" class="stepper-btn btn-increase" data-id="<?= $item['product_id'] ?>"><span class="material-symbols-outlined text-[14px]">add</span></button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <a href="<?= base_url('shop.php') ?>" class="mt-4 inline-flex items-center text-primary font-bold text-xs gap-1.5 hover:underline">
                        <span class="material-symbols-outlined text-base">add_circle</span> Add more items
                    </a>
                </section>

                <!-- Tip your delivery partner -->
                <section class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container-highest p-4">
                    <h2 class="font-bold text-sm text-on-surface mb-0.5">Tip your delivery partner</h2>
                    <p class="text-[11px] text-on-surface-variant mb-4">100% of the tip goes to the partner.</p>
                    <div class="flex flex-wrap gap-2.5">
                        <button type="button" class="tip-btn border border-outline-variant text-on-surface rounded-xl px-4 py-2 text-xs font-bold hover:bg-surface-container-low transition-colors" data-amount="10">₹10</button>
                        <button type="button" class="tip-btn bg-primary text-on-primary rounded-xl px-4 py-2 text-xs font-bold shadow-sm flex items-center gap-1 active-tip" data-amount="20">
                            ₹20 <span class="material-symbols-outlined text-xs">favorite</span>
                        </button>
                        <button type="button" class="tip-btn border border-outline-variant text-on-surface rounded-xl px-4 py-2 text-xs font-bold hover:bg-surface-container-low transition-colors" data-amount="50">₹50</button>
                        <button type="button" class="tip-btn border border-outline-variant text-on-surface rounded-xl px-4 py-2 text-xs font-bold hover:bg-surface-container-low transition-colors" data-amount="custom">Custom</button>
                    </div>
                </section>
            </div>

            <!-- Right Column: Summary & Address -->
            <div class="space-y-6">
                <!-- Bill Summary -->
                <section class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container-highest p-4">
                    <h2 class="font-bold text-sm text-on-surface mb-4">Bill Summary</h2>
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
                            <span id="delivery-tip-display"><?= format_currency($cart['delivery_tip']) ?></span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-surface-container-highest flex justify-between font-bold text-base text-on-surface">
                        <span>Grand Total</span>
                        <span id="grand-total-display"><?= format_currency($cart['grand_total']) ?></span>
                    </div>
                </section>

                <!-- Delivering to -->
                <section class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container-highest p-4">
                    <h2 class="font-bold text-sm text-on-surface mb-3">Delivering to</h2>
                    <div class="flex gap-3 items-start border border-primary-container rounded-xl p-3 bg-primary-container/5">
                        <span class="material-symbols-outlined text-primary mt-0.5">home</span>
                        <div>
                            <h4 class="font-bold text-xs text-on-surface"><?= htmlspecialchars($deliveryAddress['type']) ?></h4>
                            <p class="text-xs text-on-surface-variant mt-0.5 leading-relaxed">
                                <?= htmlspecialchars($deliveryAddress['address_line']) ?><br/>
                                <?= htmlspecialchars($deliveryAddress['city']) ?>, <?= htmlspecialchars($deliveryAddress['state']) ?> <?= htmlspecialchars($deliveryAddress['pincode']) ?>
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Payment Method (Desktop view button) -->
                <section class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container-highest p-4 hidden md:block">
                    <h2 class="font-bold text-sm text-on-surface mb-3">Payment Method</h2>
                    <div class="flex gap-3 items-center border border-outline-variant rounded-xl p-3 mb-4">
                        <span class="material-symbols-outlined text-primary">credit_card</span>
                        <div class="flex-1">
                            <h4 class="font-bold text-xs text-on-surface">Online Payment (Instant & Secure)</h4>
                            <span class="text-[10px] text-secondary bg-secondary-container px-2 py-0.5 rounded mt-0.5 inline-block font-semibold">Recommended</span>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-primary hover:bg-surface-tint text-on-primary font-bold text-sm py-4 rounded-xl shadow-md transition-colors flex justify-between items-center px-6">
                        <span class="checkout-pay-btn-total"><?= format_currency($cart['grand_total']) ?></span>
                        <span class="flex items-center gap-1.5">Place Order <span class="material-symbols-outlined text-base">arrow_forward</span></span>
                    </button>
                </section>
            </div>
        </div>

        <!-- Mobile Sticky Checkout Footer -->
        <div class="md:hidden fixed bottom-0 left-0 w-full bg-surface-container-lowest shadow-[0_-4px_16px_rgba(0,0,0,0.1)] p-4 z-50 border-t border-surface-container-highest">
            <div class="flex justify-between items-center mb-2">
                <div>
                    <p class="text-[11px] text-on-surface-variant">Total Pay</p>
                    <p class="text-lg font-black text-on-surface checkout-pay-btn-total"><?= format_currency($cart['grand_total']) ?></p>
                </div>
                <span class="text-primary font-bold text-xs">View Detailed Bill</span>
            </div>
            <button type="submit" class="w-full bg-primary active:bg-surface-tint text-on-primary font-bold text-sm py-3.5 rounded-xl shadow-md transition-transform active:scale-95 flex justify-between items-center px-6">
                <span class="checkout-pay-btn-total"><?= format_currency($cart['grand_total']) ?></span>
                <span class="flex items-center gap-1.5">Place Order <span class="material-symbols-outlined text-base">arrow_forward</span></span>
            </button>
        </div>
    </form>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
