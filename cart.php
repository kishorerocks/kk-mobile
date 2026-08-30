<?php
/**
 * KK STORE - Full E-Commerce Cart & Bill Breakdown
 */
require_once __DIR__ . '/functions.php';

$pageTitle = 'Your Shopping Cart';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$cart = get_cart_details();
?>

<main class="container-xl px-3 px-md-4 py-4" style="min-height: 80vh;">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('index.php') ?>" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('shop.php') ?>" class="text-decoration-none text-muted">Shop</a></li>
            <li class="breadcrumb-item active text-dark fw-bold" aria-current="page">Cart</li>
        </ol>
    </nav>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 fw-black text-dark mb-1">Shopping Cart</h1>
            <p class="text-muted small mb-0">Review items, delivery speed & instant checkout</p>
        </div>
        <a href="<?= base_url('shop.php') ?>" class="btn btn-outline-success btn-sm rounded-pill fw-bold px-3">
            + Add More Items
        </a>
    </div>

    <?php if (empty($cart['items'])): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white my-4 mx-auto" style="max-width: 540px;">
            <div class="bg-light rounded-circle mx-auto p-4 d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                <span class="material-symbols-outlined text-muted fs-1">shopping_cart_off</span>
            </div>
            <h3 class="h4 fw-black text-dark mb-1">Your cart is empty</h3>
            <p class="text-muted small mb-4">You haven't added any fresh groceries or snacks yet.</p>
            <div>
                <a href="<?= base_url('shop.php') ?>" class="btn btn-success fw-bold px-4 py-2.5 rounded-pill shadow-sm" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                    Start 10-Min Shopping
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <!-- Left Column: Items List -->
            <div class="col-12 col-lg-8">
                <!-- Delivery Banner -->
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-success-subtle border-start border-4 border-success mb-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-success fs-4">bolt</span>
                            <div>
                                <div class="fw-bold text-dark small">Delivering in 10 minutes</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Fastest grocery delivery dispatched from nearest store</div>
                            </div>
                        </div>
                        <span class="badge bg-success text-white rounded-pill px-2.5 py-1 small">FREE DISPATCH</span>
                    </div>
                </div>

                <!-- Cart Items Table Card -->
                <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white mb-4">
                    <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">Cart Items (<?= $cart['total_count'] ?>)</h5>
                    
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($cart['items'] as $item): ?>
                            <div class="cart-item-row d-flex align-items-center justify-content-between gap-3 pb-3 border-bottom" data-id="<?= $item['product_id'] ?>">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light rounded-3 p-2 text-center flex-shrink-0" style="width: 64px; height: 64px;">
                                        <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="img-fluid h-100 object-fit-contain" onerror="this.src='https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=200&q=80';" />
                                    </div>
                                    <div>
                                        <a href="<?= base_url('product.php?id=' . $item['product_id']) ?>" class="fw-bold text-dark text-decoration-none small d-block line-clamp-1 hover-primary">
                                            <?= htmlspecialchars($item['name']) ?>
                                        </a>
                                        <span class="text-muted" style="font-size: 0.75rem;"><?= htmlspecialchars($item['unit']) ?></span>
                                        <div class="fw-black text-success mt-1" style="font-size: 0.85rem;"><?= format_currency($item['price']) ?></div>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <!-- Stepper -->
                                    <div class="stepper-control" data-id="<?= $item['product_id'] ?>">
                                        <button type="button" class="stepper-btn btn-decrease" data-id="<?= $item['product_id'] ?>">
                                            <span class="material-symbols-outlined fs-6">remove</span>
                                        </button>
                                        <span class="stepper-count"><?= $item['quantity'] ?></span>
                                        <button type="button" class="stepper-btn btn-increase" data-id="<?= $item['product_id'] ?>">
                                            <span class="material-symbols-outlined fs-6">add</span>
                                        </button>
                                    </div>

                                    <!-- Delete Item Button -->
                                    <button type="button" class="btn btn-light btn-sm text-danger rounded-circle p-1.5 border-0 btn-remove-item" data-id="<?= $item['product_id'] ?>" title="Remove item">
                                        <span class="material-symbols-outlined fs-5">delete</span>
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="pt-3 d-flex justify-content-between align-items-center">
                        <a href="<?= base_url('shop.php') ?>" class="text-success text-decoration-none fw-bold small d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-5">add_shopping_cart</span>
                            <span>Add more fresh groceries</span>
                        </a>
                        <span class="text-muted small">Free cancellations before dispatch</span>
                    </div>
                </div>

                <!-- Savings Banner -->
                <?php if ($cart['item_discount'] > 0): ?>
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-light text-dark mb-4 d-flex flex-row align-items-center gap-2">
                        <span class="material-symbols-outlined text-success fs-3">savings</span>
                        <div class="small">
                            <strong class="text-success">Yay! You are saving <?= format_currency($cart['item_discount']) ?></strong> on this grocery order.
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Column: Order Summary & Checkout -->
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white sticky-top" style="top: 90px;">
                    <h5 class="fw-black text-dark mb-3">Order Summary</h5>
                    
                    <div class="d-flex flex-column gap-2.5 small text-dark pb-3 border-bottom">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Item Total (<span id="cart-total-count-display"><?= $cart['total_count'] ?> items</span>)</span>
                            <span class="fw-bold" id="bill-item-total"><?= format_currency($cart['item_total']) ?></span>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Delivery Charge</span>
                            <span class="fw-bold text-success" id="bill-delivery-fee">
                                <?= $cart['delivery_fee'] == 0 ? 'FREE' : format_currency($cart['delivery_fee']) ?>
                            </span>
                        </div>

                        <?php if ($cart['item_discount'] > 0): ?>
                            <div class="d-flex justify-content-between text-success fw-bold">
                                <span>Discount Slashed</span>
                                <span id="bill-item-discount">- <?= format_currency($cart['item_discount']) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Handling & Packaging</span>
                            <span class="fw-bold text-success">FREE</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 mb-4">
                        <div>
                            <span class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 0.05em;">Total Amount to Pay</span>
                            <h3 class="fw-black text-dark mb-0" id="grand-total-display"><?= format_currency($cart['grand_total']) ?></h3>
                        </div>
                        <span class="badge bg-success-subtle text-success px-2.5 py-1 fw-bold rounded-pill small">Inclusive of all taxes</span>
                    </div>

                    <a href="<?= base_url('checkout.php') ?>" class="btn btn-success w-100 py-3 rounded-pill fw-black shadow d-flex align-items-center justify-content-between px-4 text-white" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                        <span class="checkout-pay-btn-total"><?= format_currency($cart['grand_total']) ?></span>
                        <span class="d-flex align-items-center gap-1">
                            <span>Proceed to Checkout</span>
                            <span class="material-symbols-outlined fs-5">arrow_forward</span>
                        </span>
                    </a>

                    <!-- Guarantees -->
                    <div class="pt-4 mt-2 text-center text-muted small">
                        <div class="d-flex align-items-center justify-content-center gap-1 mb-1 text-dark fw-semibold">
                            <span class="material-symbols-outlined text-success fs-5">lock</span>
                            <span>100% Safe & Secure Payments</span>
                        </div>
                        <div style="font-size: 0.725rem;">UPI &bull; Credit/Debit Cards &bull; Net Banking &bull; Cash on Delivery</div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
