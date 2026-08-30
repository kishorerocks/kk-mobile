<?php
require_once __DIR__ . '/../functions.php';
require_admin();

$users = get_all_users();
?>
<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers - KK Store Admin</title>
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
                        "surface": "#f7fafc",
                        "surface-container": "#ebeef0",
                        "surface-container-high": "#e5e9eb",
                        "surface-container-highest": "#e0e3e5",
                        "surface-container-lowest": "#ffffff",
                        "on-surface": "#181c1e",
                        "on-surface-variant": "#3d4a3e",
                        "outline-variant": "#bccabb"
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
            <a href="<?= base_url('admin/orders.php') ?>" class="text-on-surface-variant hover:bg-surface-container-high rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-xs transition-all">
                <span class="material-symbols-outlined text-xl">list_alt</span>
                <span>Orders</span>
            </a>
            <a href="<?= base_url('admin/users.php') ?>" class="bg-primary-container text-on-primary-container rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-xs transition-all shadow-sm">
                <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">group</span>
                <span>Customers</span>
            </a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
        <header class="h-16 px-6 lg:px-8 flex items-center justify-between bg-surface-container-lowest border-b border-surface-container-highest shrink-0 sticky top-0 z-20">
            <h1 class="text-lg font-bold text-on-surface">Registered Customers & Staff</h1>
        </header>

        <div class="p-6 lg:p-8">
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container-highest overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-surface-container-highest bg-surface text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">
                            <th class="px-6 py-3">User</th>
                            <th class="px-6 py-3">Contact</th>
                            <th class="px-6 py-3">Role</th>
                            <th class="px-6 py-3">Address</th>
                            <th class="px-6 py-3">Registered</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-highest text-xs">
                        <?php foreach ($users as $u): ?>
                        <tr class="hover:bg-surface-container-low">
                            <td class="px-6 py-4 flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary-container text-on-primary font-bold flex items-center justify-center text-xs">
                                    <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                </div>
                                <span class="font-bold text-on-surface"><?= htmlspecialchars($u['name']) ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-on-surface"><?= htmlspecialchars($u['email']) ?></p>
                                <p class="text-on-surface-variant text-[11px]"><?= htmlspecialchars($u['phone'] ?: '-') ?></p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase <?= $u['role'] === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' ?>">
                                    <?= htmlspecialchars($u['role']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-on-surface-variant text-[11px] max-w-[200px] truncate"><?= htmlspecialchars($u['address'] ?: '-') ?></td>
                            <td class="px-6 py-4 text-on-surface-variant"><?= date('d M Y', strtotime($u['created_at'] ?? 'now')) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
