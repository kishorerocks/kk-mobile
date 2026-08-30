<?php
/**
 * KK STORE - Comprehensive Checkout Page
 */
require_once __DIR__ . '/functions.php';

$cart = get_cart_details();
$user = get_logged_in_user();

if (empty($cart['items'])) {
    header('Location: ' . base_url('shop.php'));
    exit;
}

$pageTitle = 'Secure Checkout';
$deliveryLocation = $_SESSION['delivery_location'] ?? DEFAULT_LOCATION;

// Handle Order Placement POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'place_order') {
    $custName = trim($_POST['customer_name'] ?? ($user['name'] ?? 'Babu Kishore'));
    $custPhone = trim($_POST['customer_phone'] ?? ($user['phone'] ?? '+91 98765 43210'));
    $addressLine = trim($_POST['address_line'] ?? 'Flat 302, Sai Garden Apartment');
    $landmark = trim($_POST['landmark'] ?? 'Near Outer Ring Road');
    $pincode = trim($_POST['pincode'] ?? '560037');
    $paymentMethod = trim($_POST['payment_method'] ?? 'UPI / Online Payment');
    
    $fullAddress = "{$addressLine}, Landmark: {$landmark}, {$deliveryLocation}, Bengaluru, Karnataka - {$pincode}";

    $orderNumber = create_order(
        $user ? (int)$user['id'] : null,
        $custName,
        $custPhone,
        $fullAddress,
        $paymentMethod
    );

    if ($orderNumber) {
        set_flash('success', 'Order placed successfully! Dispatched in 10 minutes.');
        header('Location: ' . base_url('track-order.php?order=' . urlencode($orderNumber)));
        exit;
    } else {
        set_flash('error', 'Unable to place order. Please check details and try again.');
    }
}

require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';
?>

<main class="container-xl px-3 px-md-4 py-4" style="min-height: 80vh;">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('index.php') ?>" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('cart.php') ?>" class="text-decoration-none text-muted">Cart</a></li>
            <li class="breadcrumb-item active text-dark fw-bold" aria-current="page">Checkout</li>
        </ol>
    </nav>

    <!-- Top Dispatch Assurance Banner -->
    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white mb-4 border-start border-4 border-success">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-success text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: var(--color-primary) !important;">
                    <span class="material-symbols-outlined fs-4">moped</span>
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-0">Delivering to <?= htmlspecialchars($deliveryLocation) ?> in 10 Minutes</h5>
                    <p class="text-muted small mb-0">Dispatched from KK Store Micro-Hub &bull; Contactless Delivery Available</p>
                </div>
            </div>
            <span class="badge bg-success-subtle text-success fw-bold px-3 py-1.5 rounded-pill small">EXPRESS SPEED</span>
        </div>
    </div>

    <form method="POST" action="<?= base_url('checkout.php') ?>" id="checkout-form">
        <input type="hidden" name="action" value="place_order">

        <div class="row g-4">
            <!-- Left Column: Delivery Address & Payment Method -->
            <div class="col-12 col-lg-8">
                
                <!-- 1. Customer & Delivery Address Card -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <span class="material-symbols-outlined text-success fs-4">location_on</span>
                        <h5 class="fw-black text-dark mb-0">1. Delivery Address & Contact</h5>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold text-dark">Full Name *</label>
                            <input type="text" name="customer_name" class="form-control rounded-3 py-2" required value="<?= htmlspecialchars($user['name'] ?? 'Babu Kishore') ?>" placeholder="e.g. Rahul Sharma">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold text-dark">Phone Number (For Delivery Calls) *</label>
                            <input type="tel" name="customer_phone" class="form-control rounded-3 py-2" required value="<?= htmlspecialchars($user['phone'] ?? '+91 98765 43210') ?>" placeholder="+91 98765 43210">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold text-dark">House / Flat / Building / Street Address *</label>
                            <input type="text" name="address_line" class="form-control rounded-3 py-2" required value="Flat 302, Sai Garden Apartment, 4th Cross" placeholder="Flat number, building name, street">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold text-dark">Landmark (Optional)</label>
                            <input type="text" name="landmark" class="form-control rounded-3 py-2" value="Near Outer Ring Road Bridge" placeholder="Nearby famous spot">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold text-dark">Pincode *</label>
                            <input type="text" name="pincode" class="form-control rounded-3 py-2" required value="560037" placeholder="560037">
                        </div>
                    </div>
                </div>

                <!-- 2. Payment Method Selection -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <span class="material-symbols-outlined text-success fs-4">payment</span>
                        <h5 class="fw-black text-dark mb-0">2. Payment Method</h5>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        <!-- Option 1: UPI -->
                        <label class="form-check card p-3 rounded-3 border d-flex flex-row align-items-center gap-3 cursor-pointer mb-0">
                            <input class="form-check-input flex-shrink-0 mt-0" type="radio" name="payment_method" value="UPI (Google Pay / PhonePe / Paytm)" checked>
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span class="fw-bold text-dark">UPI (Google Pay, PhonePe, Paytm, BHIM)</span>
                                    <span class="badge bg-success-subtle text-success small">RECOMMENDED</span>
                                </div>
                                <span class="text-muted small">Instant payment verification via UPI app</span>
                            </div>
                        </label>

                        <!-- Option 2: Cards / NetBanking -->
                        <label class="form-check card p-3 rounded-3 border d-flex flex-row align-items-center gap-3 cursor-pointer mb-0">
                            <input class="form-check-input flex-shrink-0 mt-0" type="radio" name="payment_method" value="Credit / Debit Card / Net Banking">
                            <div class="flex-grow-1">
                                <span class="fw-bold text-dark d-block">Credit / Debit Card / Net Banking</span>
                                <span class="text-muted small">Visa, Mastercard, RuPay, Maestro & Top Banks</span>
                            </div>
                        </label>

                        <!-- Option 3: COD -->
                        <label class="form-check card p-3 rounded-3 border d-flex flex-row align-items-center gap-3 cursor-pointer mb-0">
                            <input class="form-check-input flex-shrink-0 mt-0" type="radio" name="payment_method" value="Cash on Delivery (COD)">
                            <div class="flex-grow-1">
                                <span class="fw-bold text-dark d-block">Cash on Delivery (COD)</span>
                                <span class="text-muted small">Pay cash or UPI QR at your doorstep on delivery</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- 3. Delivery Instructions -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h6 class="fw-bold text-dark mb-2">Delivery Instructions</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill fw-semibold">Leave with Security</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill fw-semibold">Don't Ring Bell</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill fw-semibold">Call Before Arrival</button>
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill fw-semibold">Contactless Drop</button>
                    </div>
                </div>

            </div>

            <!-- Right Column: Order Items Preview & Place Order Button -->
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white sticky-top" style="top: 90px;">
                    <h5 class="fw-black text-dark mb-3">Order Items (<?= $cart['total_count'] ?>)</h5>

                    <!-- Mini items list -->
                    <div class="d-flex flex-column gap-2 mb-3 pb-3 border-bottom overflow-y-auto" style="max-height: 220px;">
                        <?php foreach ($cart['items'] as $it): ?>
                            <div class="d-flex align-items-center justify-content-between small">
                                <div class="d-flex align-items-center gap-2 text-truncate pe-2">
                                    <span class="badge bg-light text-dark border"><?= $it['quantity'] ?>x</span>
                                    <span class="text-dark fw-semibold text-truncate"><?= htmlspecialchars($it['name']) ?></span>
                                </div>
                                <span class="fw-bold text-dark flex-shrink-0"><?= format_currency($it['subtotal']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Bill Breakdown -->
                    <div class="d-flex flex-column gap-2 small text-dark pb-3 border-bottom">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Item Subtotal</span>
                            <span class="fw-bold"><?= format_currency($cart['item_total']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Delivery Fee</span>
                            <span class="fw-bold text-success"><?= $cart['delivery_fee'] == 0 ? 'FREE' : format_currency($cart['delivery_fee']) ?></span>
                        </div>
                        <?php if ($cart['item_discount'] > 0): ?>
                            <div class="d-flex justify-content-between text-success fw-bold">
                                <span>Discount</span>
                                <span>- <?= format_currency($cart['item_discount']) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 mb-4">
                        <div>
                            <span class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem;">Final Amount</span>
                            <h3 class="fw-black text-dark mb-0"><?= format_currency($cart['grand_total']) ?></h3>
                        </div>
                        <span class="badge bg-success-subtle text-success px-2.5 py-1 fw-bold rounded-pill small">All Taxes Included</span>
                    </div>

                    <!-- Complete Order Button -->
                    <button type="submit" class="btn btn-success w-100 py-3 rounded-pill fw-black shadow text-white d-flex align-items-center justify-content-between px-4" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                        <span><?= format_currency($cart['grand_total']) ?></span>
                        <span class="d-flex align-items-center gap-1">
                            <span>Place 10-Min Order</span>
                            <span class="material-symbols-outlined fs-5">bolt</span>
                        </span>
                    </button>

                    <p class="text-muted small text-center mt-3 mb-0" style="font-size: 0.725rem;">
                        By placing your order, you agree to KK Store Terms & Delivery Conditions.
                    </p>
                </div>
            </div>
        </div>
    </form>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
