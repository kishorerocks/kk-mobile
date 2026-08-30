<?php
$pageTitle = 'My Orders';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$user = get_logged_in_user();
$orders = get_user_orders($user ? (int)$user['id'] : null);
?>

<main class="pt-20 px-4 max-w-2xl mx-auto mb-16">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold text-on-surface">Order History</h1>
        <a href="<?= base_url('shop.php') ?>" class="text-xs text-primary font-bold hover:underline">Shop More</a>
    </div>

    <?php if (empty($orders)): ?>
        <div class="bg-surface-container-lowest rounded-2xl p-10 text-center border border-surface-container-highest">
            <span class="material-symbols-outlined text-4xl text-on-surface-variant mb-2">receipt_long</span>
            <p class="text-sm font-bold text-on-surface">No orders placed yet</p>
            <p class="text-xs text-on-surface-variant mt-1 mb-4">Your fresh grocery deliveries will appear right here.</p>
            <a href="<?= base_url('shop.php') ?>" class="bg-primary text-on-primary font-bold text-xs px-5 py-2.5 rounded-full inline-block">
                Start Shopping
            </a>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($orders as $ord): 
                $statusColors = [
                    'out_for_delivery' => 'bg-secondary-container text-primary',
                    'delivered' => 'bg-surface-container-highest text-on-surface-variant',
                    'cancelled' => 'bg-error-container text-on-error-container',
                    'placed' => 'bg-primary-container/20 text-primary',
                    'accepted' => 'bg-primary-container/30 text-primary',
                    'preparing' => 'bg-tertiary-container/30 text-tertiary',
                ];
                $color = $statusColors[$ord['order_status']] ?? 'bg-surface-container text-on-surface';
            ?>
            <div class="bg-surface-container-lowest rounded-2xl p-4 shadow-sm border border-surface-container-highest">
                <div class="flex justify-between items-start pb-3 border-b border-surface-container-highest">
                    <div>
                        <span class="text-[10px] font-bold text-on-surface-variant uppercase tracking-wider">Order ID</span>
                        <p class="text-sm font-bold text-on-surface"><?= htmlspecialchars($ord['order_number']) ?></p>
                        <span class="text-[11px] text-on-surface-variant"><?= date('d M Y, h:i A', strtotime($ord['placed_at'] ?? 'now')) ?></span>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold tracking-wide uppercase <?= $color ?>">
                        <?= str_replace('_', ' ', $ord['order_status']) ?>
                    </span>
                </div>

                <div class="py-3 flex justify-between items-center text-xs">
                    <div>
                        <p class="text-on-surface-variant">Total Amount: <strong class="text-on-surface text-sm"><?= format_currency($ord['total_amount']) ?></strong></p>
                        <p class="text-[11px] text-on-surface-variant mt-0.5">Delivered to <?= htmlspecialchars(mb_strimwidth($ord['delivery_address'], 0, 35, '...')) ?></p>
                    </div>
                </div>

                <div class="pt-3 border-t border-surface-container-highest flex gap-3">
                    <a href="<?= base_url('track-order.php?order=' . urlencode($ord['order_number'])) ?>" class="flex-1 bg-primary text-on-primary text-xs font-bold py-2.5 rounded-xl text-center hover:bg-surface-tint transition-colors flex items-center justify-center gap-1">
                        <span class="material-symbols-outlined text-sm">local_shipping</span> Track Order
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>
