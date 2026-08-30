<?php
/**
 * KK STORE - User Orders & Delivery History
 */
require_once __DIR__ . '/functions.php';

$pageTitle = 'My Orders - KK Store';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$user = get_logged_in_user();
$orders = get_user_orders($user ? (int)$user['id'] : null);
?>

<main class="container-xl px-3 px-md-4 py-4" style="min-height: 80vh;">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('index.php') ?>" class="text-decoration-none text-muted">Home</a></li>
            <li class="breadcrumb-item active text-dark fw-bold" aria-current="page">My Orders</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h1 class="h3 fw-black text-dark mb-1">Your Order History</h1>
            <p class="text-muted small mb-0">Track live orders, inspect receipts and reorder in 1 click</p>
        </div>
        <a href="<?= base_url('shop.php') ?>" class="btn btn-success btn-sm rounded-pill fw-bold px-4 py-2" style="background-color: var(--color-primary); border-color: var(--color-primary);">
            + Shop More Groceries
        </a>
    </div>

    <?php if (empty($orders)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white my-4 mx-auto" style="max-width: 500px;">
            <div class="bg-light rounded-circle mx-auto p-4 d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                <span class="material-symbols-outlined text-muted fs-1">receipt_long</span>
            </div>
            <h3 class="h4 fw-black text-dark mb-1">No orders placed yet</h3>
            <p class="text-muted small mb-4">When you purchase groceries with 10-minute delivery, your order receipts will appear here.</p>
            <div>
                <a href="<?= base_url('shop.php') ?>" class="btn btn-success fw-bold px-4 py-2.5 rounded-pill shadow-sm" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                    Start Shopping Now
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($orders as $ord): 
                $statusBadges = [
                    'out_for_delivery' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                    'delivered' => 'bg-success-subtle text-success-emphasis border border-success-subtle',
                    'cancelled' => 'bg-danger-subtle text-danger border border-danger-subtle',
                    'placed' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
                    'confirmed' => 'bg-primary-subtle text-primary border border-primary-subtle',
                ];
                $badgeClass = $statusBadges[$ord['order_status']] ?? 'bg-secondary-subtle text-secondary';
                $isLive = in_array($ord['order_status'], ['placed', 'confirmed', 'out_for_delivery']);
            ?>
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <!-- Header -->
                            <div class="d-flex justify-content-between align-items-start pb-3 border-bottom mb-3">
                                <div>
                                    <span class="text-uppercase text-muted fw-bold" style="font-size: 0.65rem; letter-spacing: 0.05em;">ORDER ID</span>
                                    <h5 class="fw-black text-dark mb-0">#<?= htmlspecialchars($ord['order_number']) ?></h5>
                                    <span class="text-muted small"><?= date('d M Y, h:i A', strtotime($ord['placed_at'] ?? 'now')) ?></span>
                                </div>
                                <span class="badge rounded-pill fw-bold text-uppercase px-3 py-1.5 <?= $badgeClass ?>" style="font-size: 0.75rem;">
                                    <?= str_replace('_', ' ', $ord['order_status']) ?>
                                </span>
                            </div>

                            <!-- Details -->
                            <div class="mb-3 text-dark small">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Total Paid:</span>
                                    <strong class="text-dark fs-6"><?= format_currency($ord['total_amount']) ?></strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Payment:</span>
                                    <span class="fw-semibold"><?= htmlspecialchars($ord['payment_method'] ?? 'Online UPI') ?></span>
                                </div>
                                <div class="text-muted mt-2">
                                    <div class="d-flex align-items-start gap-1">
                                        <span class="material-symbols-outlined text-success fs-5">location_on</span>
                                        <span class="text-truncate" style="max-width: 90%;"><?= htmlspecialchars($ord['delivery_address']) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="pt-3 border-top d-flex gap-2">
                            <a href="<?= base_url('track-order.php?order=' . urlencode($ord['order_number'])) ?>" class="btn btn-success flex-grow-1 fw-bold py-2 rounded-pill d-flex align-items-center justify-content-center gap-1 shadow-sm text-white" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                                <span class="material-symbols-outlined fs-5"><?= $isLive ? 'near_me' : 'receipt' ?></span>
                                <span><?= $isLive ? 'Live Track (10-Min)' : 'View Receipt' ?></span>
                            </a>
                            <a href="<?= base_url('shop.php') ?>" class="btn btn-outline-dark fw-bold px-3 py-2 rounded-pill">
                                Reorder
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
