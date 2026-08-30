<?php
require_once __DIR__ . '/functions.php';

$orderNumber = trim($_GET['order'] ?? 'KK100201');
$order = get_order_by_number($orderNumber);

// Fallback to sample order 1 if not found
if (!$order) {
    $order = get_order_by_id(1) ?: [
        'id' => 1,
        'order_number' => 'KK100201',
        'customer_name' => 'Babu Kishore',
        'customer_phone' => '+91 9876543210',
        'delivery_address' => 'Flat 302, Sai Garden, Marathahalli, Bengaluru 560037',
        'subtotal' => 365,
        'discount' => 32,
        'delivery_fee' => 0,
        'delivery_tip' => 20,
        'total_amount' => 353,
        'order_status' => 'out_for_delivery',
        'placed_at' => date('Y-m-d H:i:s'),
        'estimated_delivery' => '15 mins',
        'rider_name' => 'Ramesh Kumar',
        'rider_phone' => '+91 98765 43210',
        'items' => []
    ];
}

$pageTitle = 'Track Order ' . $order['order_number'];
$bodyClass = 'bg-surface-container-high/40 pb-28';
require_once __DIR__ . '/header.php';
?>

<div class="max-w-md mx-auto min-h-screen bg-surface flex flex-col relative shadow-xl border-x border-surface-container-highest">
    <!-- Header -->
    <header class="bg-surface-container-lowest px-4 py-3 flex items-center justify-between shadow-sm z-30 sticky top-0">
        <a href="<?= base_url('orders.php') ?>" class="text-on-surface-variant p-1.5 rounded-full hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-xl">arrow_back</span>
        </a>
        <h1 class="font-bold text-base text-on-surface flex-1 text-center pr-8">Track Order</h1>
    </header>

    <!-- Content -->
    <main class="flex-1 overflow-y-auto relative pb-28">
        <!-- Map Area with stylized Bangalore delivery route -->
        <div class="w-full h-64 bg-surface-container-high relative overflow-hidden">
            <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDNoelw2NKNfweGYT76ln7CFBaaQ_uMHDjLubAO6gVeyOZJAS69NK1WfT0bBqCcaivwNOFrQ5QTPZl5NHEyic-IP1fUOzzwWAWcZXuwNBCa3k9U3ZvE8nDNSqCNfBwd5jSjUdOLWDi6UEsZzJa1aNC7VMy5UAyahfil2xN-GwkhG-eMkMcMAVsRJ_pysaaM5NTmADox8atrIzr50hGkaCVcbIIxXGl8UibEDfZxdHeZjlB3jwKxWT8');"></div>
            
            <!-- Delivery Partner Marker -->
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-surface-container-lowest p-1 rounded-full shadow-lg z-10 animate-bounce">
                <img class="w-10 h-10 rounded-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBXcf_HvijN0G1kgMNYenkAKmTLcQUH2sJ6tzFxWfWnxFZ_m2LvhLOWHX1Vxfk9su-Tgzl83y9qwqe1iI4_hlRUmXC2E_i4lXnv7jAh67oqXtsUP2ep6EUck-jIysgyo3--7wyq5ST_vqFnEyq-1V-cP8jXOJIJEM2xlWHEs8banVD8Zi7QpIALMN6JWOMkywi4gplSHx8mHGD0pP8oPcvvGha5vgOv1AZwTg7FTbfSJJ5SWA7vv-0" alt="Rider" />
            </div>
        </div>

        <!-- ETA Floating Card -->
        <div class="px-4 -mt-8 relative z-20">
            <div class="bg-surface-container-lowest rounded-2xl shadow-lg p-5 flex items-center justify-between border border-surface-container-highest/60">
                <div>
                    <h2 class="font-extrabold text-base text-on-surface mb-0.5"><?= ($order['order_status'] === 'delivered') ? 'Delivered' : 'Arriving in ' . htmlspecialchars($order['estimated_delivery'] ?: '15 mins') ?></h2>
                    <p class="text-xs text-on-surface-variant"><?= htmlspecialchars($order['rider_name'] ?: 'Rider') ?> is on his way</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-primary-container text-on-primary flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-2xl">directions_bike</span>
                </div>
            </div>
        </div>

        <!-- Timeline Section -->
        <div class="px-4 py-6">
            <div class="bg-surface-container-lowest rounded-2xl p-5 shadow-sm border border-surface-container-highest/60">
                <?php
                $status = $order['order_status'];
                $isPlaced = in_array($status, ['placed', 'accepted', 'preparing', 'out_for_delivery', 'delivered']);
                $isAccepted = in_array($status, ['accepted', 'preparing', 'out_for_delivery', 'delivered']);
                $isPreparing = in_array($status, ['preparing', 'out_for_delivery', 'delivered']);
                $isOut = in_array($status, ['out_for_delivery', 'delivered']);
                ?>

                <!-- Step 1: Placed -->
                <div class="flex gap-4 mb-6 relative timeline-item timeline-line">
                    <div class="relative z-10 w-10 h-10 rounded-full <?= $isPlaced ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant' ?> flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-lg">check</span>
                    </div>
                    <div class="pt-1.5">
                        <h3 class="font-bold text-xs text-on-surface">Order Placed</h3>
                        <p class="text-[11px] text-on-surface-variant"><?= date('h:i A', strtotime($order['placed_at'] ?? 'now')) ?></p>
                    </div>
                </div>

                <!-- Step 2: Accepted -->
                <div class="flex gap-4 mb-6 relative timeline-item timeline-line">
                    <div class="relative z-10 w-10 h-10 rounded-full <?= $isAccepted ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant' ?> flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-lg">check</span>
                    </div>
                    <div class="pt-1.5">
                        <h3 class="font-bold text-xs text-on-surface">Order Accepted</h3>
                        <p class="text-[11px] text-on-surface-variant"><?= date('h:i A', strtotime('+1 minute', strtotime($order['placed_at'] ?? 'now'))) ?></p>
                    </div>
                </div>

                <!-- Step 3: Preparing -->
                <div class="flex gap-4 mb-6 relative timeline-item timeline-line">
                    <div class="relative z-10 w-10 h-10 rounded-full <?= $isPreparing ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant' ?> flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-lg">check</span>
                    </div>
                    <div class="pt-1.5">
                        <h3 class="font-bold text-xs text-on-surface">Preparing Order</h3>
                        <p class="text-[11px] text-on-surface-variant"><?= date('h:i A', strtotime('+5 minutes', strtotime($order['placed_at'] ?? 'now'))) ?></p>
                    </div>
                </div>

                <!-- Step 4: Out for Delivery -->
                <div class="flex gap-4 relative timeline-item">
                    <div class="relative z-10 w-10 h-10 rounded-full <?= $isOut ? 'bg-secondary-container text-primary ring-4 ring-surface-container-lowest' : 'bg-surface-container-high text-on-surface-variant' ?> flex items-center justify-center flex-shrink-0">
                        <span class="material-symbols-outlined text-lg" style="font-variation-settings: 'FILL' 1;">local_shipping</span>
                    </div>
                    <div class="pt-1.5">
                        <h3 class="font-bold text-xs text-primary"><?= $status === 'delivered' ? 'Delivered' : 'Out for Delivery' ?></h3>
                        <p class="text-[11px] text-primary-fixed-dim font-medium"><?= $status === 'delivered' ? 'Order delivered successfully' : 'Expected in 15 mins' ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order ID & Receipt Box -->
        <div class="px-4 pb-4">
            <div class="bg-surface-container-lowest rounded-2xl p-4 flex items-center justify-between shadow-sm border border-surface-container-highest">
                <div>
                    <p class="text-[10px] font-bold text-on-surface-variant uppercase tracking-wider mb-0.5">Order ID</p>
                    <p class="text-sm font-bold text-on-surface"><?= htmlspecialchars($order['order_number']) ?></p>
                </div>
                <button type="button" onclick="$('#receipt-modal').removeClass('hidden');" class="text-xs font-bold text-primary flex items-center gap-0.5 hover:underline">
                    View Receipt <span class="material-symbols-outlined text-sm">chevron_right</span>
                </button>
            </div>
        </div>
    </main>

    <!-- Bottom Action Bar -->
    <div class="fixed bottom-0 left-0 right-0 max-w-md mx-auto p-4 bg-surface-container-lowest border-t border-surface-container-highest shadow-lg flex gap-3 z-30">
        <a href="tel:<?= htmlspecialchars($order['rider_phone'] ?? '+919876543210') ?>" class="flex-1 py-3 px-4 rounded-xl bg-surface-container text-on-surface text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-surface-container-high transition-colors">
            <span class="material-symbols-outlined text-base">call</span> Call Partner
        </a>
        <a href="<?= base_url('account.php#help') ?>" class="flex-1 py-3 px-4 rounded-xl bg-primary text-on-primary text-xs font-bold flex items-center justify-center gap-1.5 hover:bg-surface-tint transition-colors shadow-sm">
            <span class="material-symbols-outlined text-base">help</span> Help Center
        </a>
    </div>
</div>

<!-- Receipt Modal -->
<div id="receipt-modal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-surface-container-lowest rounded-2xl max-w-sm w-full p-5 shadow-2xl border border-surface-container-highest animate-in fade-in">
        <div class="flex justify-between items-center pb-3 border-b border-surface-container-highest mb-3">
            <h3 class="font-bold text-sm text-on-surface">Order Receipt #<?= htmlspecialchars($order['order_number']) ?></h3>
            <button type="button" onclick="$('#receipt-modal').addClass('hidden');" class="text-on-surface-variant hover:text-on-surface">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <div class="space-y-2 text-xs mb-4">
            <div class="flex justify-between text-on-surface-variant">
                <span>Customer</span>
                <span class="text-on-surface font-semibold"><?= htmlspecialchars($order['customer_name']) ?></span>
            </div>
            <div class="flex justify-between text-on-surface-variant">
                <span>Delivery Address</span>
                <span class="text-on-surface font-semibold text-right max-w-[180px] truncate"><?= htmlspecialchars($order['delivery_address']) ?></span>
            </div>
            <div class="flex justify-between text-on-surface-variant">
                <span>Subtotal</span>
                <span><?= format_currency($order['subtotal']) ?></span>
            </div>
            <div class="flex justify-between text-on-surface-variant">
                <span>Delivery Fee</span>
                <span><?= format_currency($order['delivery_fee']) ?></span>
            </div>
            <div class="flex justify-between text-on-surface-variant">
                <span>Delivery Tip</span>
                <span><?= format_currency($order['delivery_tip']) ?></span>
            </div>
            <div class="flex justify-between font-bold text-sm text-on-surface pt-2 border-t border-surface-container-highest">
                <span>Total Paid</span>
                <span class="text-primary"><?= format_currency($order['total_amount']) ?></span>
            </div>
        </div>

        <button type="button" onclick="$('#receipt-modal').addClass('hidden');" class="w-full bg-primary text-on-primary font-bold text-xs py-2.5 rounded-xl">
            Close
        </button>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
