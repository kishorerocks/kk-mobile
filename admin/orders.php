<?php
require_once __DIR__ . '/../functions.php';
require_admin();

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_order_status') {
    $orderId = (int)($_POST['order_id'] ?? 0);
    $newStatus = trim($_POST['status'] ?? '');
    if ($orderId && $newStatus) {
        $stmt = db()->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
        $stmt->execute([$newStatus, $orderId]);
        set_flash('success', 'Order status updated');
        header('Location: ' . base_url('admin/orders.php'));
        exit;
    }
}

$statusFilter = $_GET['status'] ?? null;
$orders = get_all_orders($statusFilter);
?>
<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - KK Store Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#006d35",
                        "primary-container": "#27b461",
                        "on-primary": "#ffffff",
                        "on-primary-container": "#003e1c",
                        "secondary": "#555f71",
                        "secondary-container": "#d6e0f6",
                        "surface": "#f7fafc",
                        "surface-container": "#ebeef0",
                        "surface-container-high": "#e5e9eb",
                        "surface-container-highest": "#e0e3e5",
                        "surface-container-lowest": "#ffffff",
                        "on-surface": "#181c1e",
                        "on-surface-variant": "#3d4a3e",
                        "outline-variant": "#bccabb",
                        "error-container": "#ffdad6",
                        "on-error-container": "#93000a"
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="<?= asset_url('css/style.css') ?>">
</head>
<body class="bg-surface text-on-background min-h-screen flex">
    <!-- Sidebar Navigation -->
    <aside class="hidden md:flex flex-col h-screen w-72 bg-surface-container border-r border-outline-variant shadow-md flex-shrink-0 sticky top-0">
        <div class="p-6 border-b border-surface-container-highest flex items-center gap-4">
            <h2 class="text-sm font-bold text-primary">KK Store Admin</h2>
        </div>
        <nav class="flex-1 py-4 flex flex-col gap-1.5 px-2">
            <a href="<?= base_url('admin/dashboard.php') ?>" class="text-on-surface-variant hover:bg-surface-container-high rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-xs transition-all">
                <span class="material-symbols-outlined text-xl">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a href="<?= base_url('admin/products.php') ?>" class="text-on-surface-variant hover:bg-surface-container-high rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-xs transition-all">
                <span class="material-symbols-outlined text-xl">inventory_2</span>
                <span>Products</span>
            </a>
            <a href="<?= base_url('admin/categories.php') ?>" class="text-on-surface-variant hover:bg-surface-container-high rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-xs transition-all">
                <span class="material-symbols-outlined text-xl">category</span>
                <span>Categories</span>
            </a>
            <a href="<?= base_url('admin/inventory.php') ?>" class="text-on-surface-variant hover:bg-surface-container-high rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-xs transition-all">
                <span class="material-symbols-outlined text-xl">warehouse</span>
                <span>Inventory</span>
            </a>
            <a href="<?= base_url('admin/orders.php') ?>" class="bg-primary-container text-on-primary-container rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-xs transition-all shadow-sm">
                <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">list_alt</span>
                <span>Orders</span>
            </a>
            <a href="<?= base_url('admin/users.php') ?>" class="text-on-surface-variant hover:bg-surface-container-high rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-xs transition-all">
                <span class="material-symbols-outlined text-xl">group</span>
                <span>Customers</span>
            </a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
        <header class="h-16 px-6 lg:px-8 flex items-center justify-between bg-surface-container-lowest border-b border-surface-container-highest shrink-0 sticky top-0 z-20">
            <h1 class="text-lg font-bold text-on-surface">Order Management</h1>
            
            <div class="flex items-center gap-2">
                <a href="<?= base_url('admin/orders.php') ?>" class="px-3 py-1.5 rounded-lg text-xs font-bold <?= !$statusFilter ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface' ?>">All</a>
                <a href="<?= base_url('admin/orders.php?status=out_for_delivery') ?>" class="px-3 py-1.5 rounded-lg text-xs font-bold <?= $statusFilter === 'out_for_delivery' ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface' ?>">In Transit</a>
                <a href="<?= base_url('admin/orders.php?status=delivered') ?>" class="px-3 py-1.5 rounded-lg text-xs font-bold <?= $statusFilter === 'delivered' ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface' ?>">Delivered</a>
            </div>
        </header>

        <div class="p-6 lg:p-8">
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container-highest overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-surface-container-highest bg-surface text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">
                            <th class="px-6 py-3">Order Number</th>
                            <th class="px-6 py-3">Customer Info</th>
                            <th class="px-6 py-3">Total</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Update Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-highest text-xs">
                        <?php foreach ($orders as $ord): 
                            $statusColors = [
                                'out_for_delivery' => 'bg-secondary-container text-primary',
                                'delivered' => 'bg-surface-container-highest text-on-surface-variant',
                                'cancelled' => 'bg-error-container text-on-error-container',
                                'placed' => 'bg-primary-container/20 text-primary',
                                'accepted' => 'bg-primary-container/30 text-primary',
                                'preparing' => 'bg-tertiary-container/30 text-tertiary',
                            ];
                            $badge = $statusColors[$ord['order_status']] ?? 'bg-surface-container text-on-surface';
                        ?>
                        <tr class="hover:bg-surface-container-low">
                            <td class="px-6 py-4">
                                <a href="<?= base_url('track-order.php?order=' . urlencode($ord['order_number'])) ?>" target="_blank" class="font-bold text-primary hover:underline">
                                    <?= htmlspecialchars($ord['order_number']) ?>
                                </a>
                                <p class="text-[11px] text-on-surface-variant"><?= date('d M, h:i A', strtotime($ord['placed_at'] ?? 'now')) ?></p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-on-surface"><?= htmlspecialchars($ord['customer_name']) ?></p>
                                <p class="text-[11px] text-on-surface-variant"><?= htmlspecialchars($ord['customer_phone']) ?></p>
                                <p class="text-[11px] text-on-surface-variant truncate max-w-[200px]"><?= htmlspecialchars($ord['delivery_address']) ?></p>
                            </td>
                            <td class="px-6 py-4 font-bold text-on-surface"><?= format_currency($ord['total_amount']) ?></td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold uppercase <?= $badge ?>">
                                    <?= str_replace('_', ' ', $ord['order_status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form method="POST" action="<?= base_url('admin/orders.php') ?>" class="inline-flex items-center gap-2">
                                    <input type="hidden" name="action" value="update_order_status">
                                    <input type="hidden" name="order_id" value="<?= $ord['id'] ?>">
                                    <select name="status" class="bg-slate-50 border border-slate-300 rounded px-2 py-1 text-xs">
                                        <option value="placed" <?= $ord['order_status'] === 'placed' ? 'selected' : '' ?>>Placed</option>
                                        <option value="accepted" <?= $ord['order_status'] === 'accepted' ? 'selected' : '' ?>>Accepted</option>
                                        <option value="preparing" <?= $ord['order_status'] === 'preparing' ? 'selected' : '' ?>>Preparing</option>
                                        <option value="out_for_delivery" <?= $ord['order_status'] === 'out_for_delivery' ? 'selected' : '' ?>>Out for Delivery</option>
                                        <option value="delivered" <?= $ord['order_status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                        <option value="cancelled" <?= $ord['order_status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" class="bg-primary text-on-primary font-bold text-[11px] px-3 py-1 rounded hover:bg-surface-tint">Update</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
