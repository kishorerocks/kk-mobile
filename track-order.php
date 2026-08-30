<?php
/**
 * KK STORE - Live Order Tracking & Dispatch Status
 */
require_once __DIR__ . '/functions.php';

$orderNumber = trim($_GET['order'] ?? '');
$order = null;

if (!empty($orderNumber)) {
    $order = get_order_by_number($orderNumber);
}

// Fallback to latest order or sample if none provided
if (!$order) {
    $recentOrders = get_orders(1);
    if (!empty($recentOrders)) {
        $order = get_order_by_id((int)$recentOrders[0]['id']);
    } else {
        $order = [
            'id' => 1,
            'order_number' => 'KK100201',
            'customer_name' => 'Babu Kishore',
            'customer_phone' => '+91 98765 43210',
            'delivery_address' => 'Flat 302, Sai Garden, Marathahalli, Bengaluru - 560037',
            'subtotal' => 365,
            'discount' => 32,
            'delivery_fee' => 0,
            'delivery_tip' => 20,
            'total_amount' => 353,
            'order_status' => 'out_for_delivery',
            'placed_at' => date('Y-m-d H:i:s', strtotime('-8 minutes')),
            'estimated_delivery' => '7 mins',
            'rider_name' => 'Ramesh Kumar',
            'rider_phone' => '+91 98765 43210',
            'items' => [
                ['name' => 'Fresh Farm Spinach / Palak', 'quantity' => 2, 'unit_price' => 30, 'subtotal' => 60, 'image_url' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?auto=format&fit=crop&w=200&q=80', 'unit' => '250 g'],
                ['name' => 'Amul Taaza Fresh Toned Milk', 'quantity' => 2, 'unit_price' => 27, 'subtotal' => 54, 'image_url' => 'https://images.unsplash.com/photo-1550583724-b2692b85b150?auto=format&fit=crop&w=200&q=80', 'unit' => '500 ml'],
                ['name' => 'Farm Fresh White Eggs', 'quantity' => 1, 'unit_price' => 75, 'subtotal' => 75, 'image_url' => 'https://images.unsplash.com/photo-1516467508483-a7212febe31a?auto=format&fit=crop&w=200&q=80', 'unit' => '6 pcs']
            ]
        ];
    }
}

$pageTitle = 'Track Order #' . $order['order_number'];
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$status = $order['order_status'] ?? 'placed';
$steps = [
    'placed' => ['title' => 'Order Placed', 'desc' => 'Your grocery order is received by KK Store.', 'icon' => 'receipt'],
    'confirmed' => ['title' => 'Packed at Micro-Hub', 'desc' => 'Hygienically verified and packed.', 'icon' => 'inventory'],
    'out_for_delivery' => ['title' => 'Out for 10-Min Delivery', 'desc' => 'Rider is on the way to your door.', 'icon' => 'moped'],
    'delivered' => ['title' => 'Delivered', 'desc' => 'Handed over at doorstep.', 'icon' => 'check_circle']
];

$statusOrder = ['placed' => 1, 'confirmed' => 2, 'out_for_delivery' => 3, 'delivered' => 4];
$currentStepNum = $statusOrder[$status] ?? 1;
?>

<main class="container-xl px-3 px-md-4 py-4" style="min-height: 80vh;">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('index.php') ?>" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('orders.php') ?>" class="text-decoration-none text-muted">Orders</a></li>
            <li class="breadcrumb-item active text-dark fw-bold" aria-current="page">Track #<?= htmlspecialchars($order['order_number']) ?></li>
        </ol>
    </nav>

    <!-- Header & Search Order Tracker Form -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success fw-bold px-3 py-1 rounded-pill small">LIVE DISPATCH</span>
                <span class="text-muted small">Order ID: <strong class="text-dark"><?= htmlspecialchars($order['order_number']) ?></strong></span>
            </div>
            <h1 class="h3 fw-black text-dark mt-1 mb-0">
                <?= $status === 'delivered' ? 'Order Successfully Delivered!' : 'Arriving in 10 Minutes' ?>
            </h1>
        </div>

        <!-- Quick Track Another Order Input -->
        <form method="GET" action="<?= base_url('track-order.php') ?>" class="d-flex align-items-center gap-2">
            <div class="input-group input-group-sm rounded-pill border overflow-hidden bg-white">
                <input type="text" name="order" class="form-control border-0 shadow-none px-3" placeholder="Enter Order # (e.g. KK100201)" value="<?= htmlspecialchars($order['order_number']) ?>">
                <button type="submit" class="btn btn-success px-3 fw-bold" style="background-color: var(--color-primary);">Track</button>
            </div>
        </form>
    </div>

    <div class="row g-4">
        <!-- Left Column: Map Route & Live Timeline -->
        <div class="col-12 col-lg-8">
            
            <!-- Map Simulation Visual -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 position-relative bg-light" style="height: 280px;">
                <div class="position-absolute inset-0 w-100 h-100 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?auto=format&fit=crop&w=1200&q=80'); opacity: 0.85;"></div>
                <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-25"></div>
                
                <!-- Floating ETA Overlay -->
                <div class="position-absolute bottom-0 start-0 end-0 m-3 p-3 bg-white rounded-4 shadow-lg d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: var(--color-primary) !important;">
                            <span class="material-symbols-outlined fs-3">moped</span>
                        </div>
                        <div>
                            <div class="text-uppercase text-muted fw-bold" style="font-size: 0.65rem; letter-spacing: 0.05em;">ESTIMATED ARRIVAL</div>
                            <h4 class="fw-black text-dark mb-0"><?= $status === 'delivered' ? 'Completed' : 'Within 7-10 Mins' ?></h4>
                        </div>
                    </div>
                    <span class="badge bg-success fw-bold px-3 py-2 rounded-pill small d-none d-sm-inline-block">LIVE GPS TRACKING</span>
                </div>
            </div>

            <!-- 4-Step Interactive Timeline -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                <h5 class="fw-black text-dark mb-4">Delivery Status Timeline</h5>
                
                <div class="row g-3 text-center position-relative">
                    <?php 
                    $i = 1;
                    foreach ($steps as $key => $s): 
                        $isCompleted = ($currentStepNum >= $i);
                        $isCurrent = ($currentStepNum === $i);
                    ?>
                        <div class="col-6 col-md-3">
                            <div class="d-flex flex-column align-items-center">
                                <div class="rounded-circle p-3 d-flex align-items-center justify-content-center mb-2 <?= $isCompleted ? 'bg-success text-white shadow-sm' : 'bg-light text-muted border' ?>" style="width: 54px; height: 54px; <?= $isCompleted ? 'background-color: var(--color-primary) !important;' : '' ?>">
                                    <span class="material-symbols-outlined fs-4"><?= $s['icon'] ?></span>
                                </div>
                                <h6 class="fw-bold text-dark small mb-1 <?= $isCurrent ? 'text-success' : '' ?>"><?= $s['title'] ?></h6>
                                <p class="text-muted mb-0" style="font-size: 0.725rem; line-height: 1.4;"><?= $s['desc'] ?></p>
                            </div>
                        </div>
                    <?php 
                        $i++;
                    endforeach; 
                    ?>
                </div>
            </div>

            <!-- Assigned Delivery Partner Card -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <h6 class="fw-bold text-dark mb-3">Delivery Partner Details</h6>
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-light rounded-circle p-2 text-center" style="width: 52px; height: 52px;">
                            <span class="material-symbols-outlined text-success fs-1">person</span>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0"><?= htmlspecialchars($order['rider_name'] ?: 'Ramesh Kumar (Fleet Driver)') ?></h5>
                            <div class="text-muted small">Electric Delivery Scooter &bull; Vaccinated &bull; ⭐ 4.9 Rating</div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="tel:<?= htmlspecialchars($order['rider_phone'] ?: '+919876543210') ?>" class="btn btn-outline-success rounded-pill fw-bold px-3 d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-5">call</span>
                            <span>Call Rider</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Right Column: Order Details & Receipt -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white sticky-top" style="top: 90px;">
                <h5 class="fw-black text-dark mb-3">Order Receipt</h5>

                <div class="mb-3 pb-3 border-bottom text-dark small">
                    <div class="text-muted">Delivery Address:</div>
                    <div class="fw-semibold mt-0.5"><?= htmlspecialchars($order['delivery_address']) ?></div>
                    <div class="text-muted mt-2">Customer Name:</div>
                    <div class="fw-semibold"><?= htmlspecialchars($order['customer_name']) ?> (<?= htmlspecialchars($order['customer_phone']) ?>)</div>
                </div>

                <!-- Items List -->
                <div class="d-flex flex-column gap-2 mb-3 pb-3 border-bottom overflow-y-auto" style="max-height: 220px;">
                    <?php if (!empty($order['items'])): ?>
                        <?php foreach ($order['items'] as $it): ?>
                            <div class="d-flex align-items-center justify-content-between small">
                                <div class="text-truncate pe-2">
                                    <span class="badge bg-light text-dark border"><?= $it['quantity'] ?>x</span>
                                    <span class="fw-semibold"><?= htmlspecialchars($it['name']) ?></span>
                                </div>
                                <span class="fw-bold"><?= format_currency($it['subtotal'] ?? ($it['unit_price'] * $it['quantity'])) ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Bill Totals -->
                <div class="d-flex flex-column gap-2 small text-dark pb-3 border-bottom">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Item Total</span>
                        <span class="fw-bold"><?= format_currency($order['subtotal'] ?? $order['total_amount']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Delivery Fee</span>
                        <span class="fw-bold text-success"><?= ($order['delivery_fee'] ?? 0) == 0 ? 'FREE' : format_currency($order['delivery_fee']) ?></span>
                    </div>
                    <?php if (($order['discount'] ?? 0) > 0): ?>
                        <div class="d-flex justify-content-between text-success fw-bold">
                            <span>Discount</span>
                            <span>- <?= format_currency($order['discount']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3">
                    <div>
                        <span class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem;">Paid Total</span>
                        <h4 class="fw-black text-dark mb-0"><?= format_currency($order['total_amount']) ?></h4>
                    </div>
                    <span class="badge bg-success text-white px-2.5 py-1 fw-bold rounded-pill small">PAID</span>
                </div>

                <div class="mt-4">
                    <a href="<?= base_url('shop.php') ?>" class="btn btn-outline-success w-100 py-2.5 rounded-pill fw-bold">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
