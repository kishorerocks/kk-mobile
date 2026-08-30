<?php
require_once __DIR__ . '/../functions.php';
require_admin();

$admin = get_logged_in_admin();
$stats = get_dashboard_stats();
$recentOrders = get_all_orders(null, 10);
?>
<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Manager - KK Store Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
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
                        "tertiary-container": "#df8a00",
                        "on-tertiary-container": "#4e2d00",
                        "surface": "#f7fafc",
                        "surface-bright": "#f7fafc",
                        "surface-container": "#ebeef0",
                        "surface-container-low": "#f1f4f6",
                        "surface-container-high": "#e5e9eb",
                        "surface-container-highest": "#e0e3e5",
                        "surface-container-lowest": "#ffffff",
                        "on-surface": "#181c1e",
                        "on-surface-variant": "#3d4a3e",
                        "outline-variant": "#bccabb",
                        "error-container": "#ffdad6",
                        "on-error-container": "#93000a"
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="<?= asset_url('css/style.css') ?>">
</head>
<body class="bg-surface text-on-background min-h-screen flex">

    <!-- Navigation Drawer (Sidebar) -->
    <aside class="hidden md:flex flex-col h-screen w-72 bg-surface-container border-r border-outline-variant shadow-md flex-shrink-0 sticky top-0">
        <!-- Header Profile -->
        <div class="p-6 border-b border-surface-container-highest flex items-center gap-4">
            <img class="w-12 h-12 rounded-full object-cover shadow-sm" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDCDNaJbd2iiFss7j1JoYeWOM28BPSMmO0Cu7pi3X3LL_biGdX3SB7Np5elTTyM6wM12pmJ9ujRcnQQkoxDBD8Z8jOouHrq5jXjVMyqxjYR04TuaSsb3DIBIJH_kcZtffZ9oj47-z-puecLVF9fOoj8p_6scgocqhu0uZCXlGbmZ3rCIffKL4P7KKUQmLWiyEzbuq7zJ5t_ck7JEtAJ7c8_OQzrDlM06xNx_TYuIU9nH6uC2oZkbZo" alt="Admin" />
            <div>
                <h2 class="text-sm font-bold text-primary"><?= htmlspecialchars($admin['name'] ?? 'Store Manager') ?></h2>
                <p class="text-xs text-on-surface-variant">KK Store Admin</p>
            </div>
        </div>

        <!-- Nav Links -->
        <nav class="flex-1 py-4 flex flex-col gap-1.5 overflow-y-auto px-2">
            <a href="<?= base_url('admin/dashboard.php') ?>" class="bg-primary-container text-on-primary-container rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-xs transition-all shadow-sm">
                <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">dashboard</span>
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

            <a href="<?= base_url('admin/orders.php') ?>" class="text-on-surface-variant hover:bg-surface-container-high rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-xs transition-all">
                <span class="material-symbols-outlined text-xl">list_alt</span>
                <span>Orders</span>
            </a>

            <a href="<?= base_url('admin/users.php') ?>" class="text-on-surface-variant hover:bg-surface-container-high rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-xs transition-all">
                <span class="material-symbols-outlined text-xl">group</span>
                <span>Customers</span>
            </a>

            <div class="mt-auto pt-4 border-t border-surface-container-highest flex flex-col gap-1">
                <a href="<?= base_url('index.php') ?>" target="_blank" class="text-on-surface-variant hover:bg-surface-container-high rounded-xl px-4 py-2.5 flex items-center gap-3 text-xs font-semibold">
                    <span class="material-symbols-outlined text-xl text-primary">storefront</span>
                    <span>View Store Front</span>
                </a>
                <a href="<?= base_url('admin/login.php?action=logout') ?>" class="text-error hover:bg-error-container/40 rounded-xl px-4 py-2.5 flex items-center gap-3 text-xs font-semibold">
                    <span class="material-symbols-outlined text-xl">logout</span>
                    <span>Logout</span>
                </a>
            </div>
        </nav>
    </aside>

    <!-- Main Content Canvas -->
    <main class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
        <!-- Admin Top Bar -->
        <header class="h-16 px-6 lg:px-8 flex items-center justify-between bg-surface-container-lowest border-b border-surface-container-highest shrink-0 sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <a href="<?= base_url('admin/dashboard.php') ?>" class="md:hidden text-primary font-black text-lg">KK STORE</a>
                <h1 class="text-lg font-bold text-on-surface">Overview</h1>
            </div>

            <div class="flex items-center gap-4">
                <a href="<?= base_url('admin/product-add.php') ?>" class="bg-primary text-on-primary font-bold text-xs px-3.5 py-2 rounded-xl flex items-center gap-1 hover:bg-surface-tint transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-base">add</span> Add Product
                </a>
            </div>
        </header>

        <!-- Dashboard Content -->
        <div class="p-6 lg:p-8 space-y-8">
            <!-- Section Title -->
            <div class="flex justify-between items-end">
                <div>
                    <h2 class="text-base font-bold text-on-surface">Today's Sales</h2>
                    <p class="text-xs text-on-surface-variant mt-0.5">Live store activity summary</p>
                </div>
            </div>

            <!-- Bento Grid for Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Stat Card 1: Total Sales -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-surface-container-highest flex flex-col justify-between h-36">
                    <div class="flex justify-between items-start">
                        <span class="text-xs font-semibold text-on-surface-variant">Total Sales</span>
                        <span class="material-symbols-outlined text-primary text-2xl">payments</span>
                    </div>
                    <div>
                        <p class="text-2xl font-black text-on-surface mb-1"><?= format_currency($stats['total_sales']) ?></p>
                        <div class="flex items-center gap-1 text-primary text-xs font-semibold">
                            <span class="material-symbols-outlined text-sm">trending_up</span>
                            <span>+14% from yesterday</span>
                        </div>
                    </div>
                </div>

                <!-- Stat Card 2: Total Orders -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-surface-container-highest flex flex-col justify-between h-36">
                    <div class="flex justify-between items-start">
                        <span class="text-xs font-semibold text-on-surface-variant">Total Orders</span>
                        <span class="material-symbols-outlined text-tertiary-container text-2xl">shopping_bag</span>
                    </div>
                    <div>
                        <p class="text-2xl font-black text-on-surface mb-1"><?= $stats['total_orders'] ?></p>
                        <div class="flex items-center gap-1 text-primary text-xs font-semibold">
                            <span class="material-symbols-outlined text-sm">trending_up</span>
                            <span>+8% from yesterday</span>
                        </div>
                    </div>
                </div>

                <!-- Stat Card 3: Active Deliveries -->
                <div class="bg-surface-container-lowest p-6 rounded-2xl shadow-sm border border-surface-container-highest flex flex-col justify-between h-36">
                    <div class="flex justify-between items-start">
                        <span class="text-xs font-semibold text-on-surface-variant">Active Deliveries</span>
                        <span class="material-symbols-outlined text-secondary text-2xl">local_shipping</span>
                    </div>
                    <div>
                        <p class="text-2xl font-black text-on-surface mb-1"><?= $stats['active_deliveries'] ?></p>
                        <div class="flex items-center gap-1 text-on-surface-variant text-xs font-medium">
                            <span>12 currently in transit</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders Table -->
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container-highest overflow-hidden">
                <div class="px-6 py-4 border-b border-surface-container-highest flex justify-between items-center">
                    <h3 class="font-bold text-sm text-on-surface">Recent Orders</h3>
                    <a href="<?= base_url('admin/orders.php') ?>" class="text-xs text-primary font-bold hover:underline">View All Orders &rarr;</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-surface-container-highest bg-surface text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">
                                <th class="px-6 py-3">Order ID</th>
                                <th class="px-6 py-3">Customer</th>
                                <th class="px-6 py-3">Time</th>
                                <th class="px-6 py-3">Amount</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-container-highest text-xs">
                            <?php foreach ($recentOrders as $ord): 
                                $statusBadges = [
                                    'out_for_delivery' => 'bg-secondary-container text-primary',
                                    'delivered' => 'bg-surface-container-highest text-on-surface-variant',
                                    'cancelled' => 'bg-error-container text-on-error-container',
                                    'placed' => 'bg-primary-container/20 text-primary',
                                    'accepted' => 'bg-primary-container/30 text-primary',
                                    'preparing' => 'bg-tertiary-container/30 text-tertiary',
                                ];
                                $badgeClass = $statusBadges[$ord['order_status']] ?? 'bg-surface-container text-on-surface';
                            ?>
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-6 py-4 font-bold text-on-surface"><?= htmlspecialchars($ord['order_number']) ?></td>
                                <td class="px-6 py-4 text-on-surface-variant"><?= htmlspecialchars($ord['customer_name']) ?></td>
                                <td class="px-6 py-4 text-on-surface-variant"><?= date('h:i A', strtotime($ord['placed_at'] ?? 'now')) ?></td>
                                <td class="px-6 py-4 font-bold text-on-surface"><?= format_currency($ord['total_amount']) ?></td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold tracking-wide uppercase <?= $badgeClass ?>">
                                        <?= str_replace('_', ' ', $ord['order_status']) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="<?= base_url('track-order.php?order=' . urlencode($ord['order_number'])) ?>" target="_blank" class="text-primary font-bold hover:underline inline-flex items-center gap-0.5">
                                        Track <span class="material-symbols-outlined text-sm">open_in_new</span>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
