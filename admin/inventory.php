<?php
require_once __DIR__ . '/../functions.php';
require_admin();

// Handle quick stock update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_stock') {
    $prodId = (int)($_POST['product_id'] ?? 0);
    $newStock = (int)($_POST['stock'] ?? 0);
    if ($prodId) {
        $stmt = db()->prepare("UPDATE products SET stock = ? WHERE id = ?");
        $stmt->execute([$newStock, $prodId]);
        set_flash('success', 'Stock updated');
        header('Location: ' . base_url('admin/inventory.php'));
        exit;
    }
}

$products = get_products();
?>
<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory - KK Store Admin</title>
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
            <a href="<?= base_url('admin/inventory.php') ?>" class="bg-primary-container text-on-primary-container rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-xs transition-all shadow-sm">
                <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">warehouse</span>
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
        </nav>
    </aside>

    <main class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
        <header class="h-16 px-6 lg:px-8 flex items-center justify-between bg-surface-container-lowest border-b border-surface-container-highest shrink-0 sticky top-0 z-20">
            <h1 class="text-lg font-bold text-on-surface">Warehouse Inventory</h1>
        </header>

        <div class="p-6 lg:p-8">
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container-highest overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-surface-container-highest bg-surface text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">
                            <th class="px-6 py-3">Item</th>
                            <th class="px-6 py-3">Category</th>
                            <th class="px-6 py-3">Current Stock</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Update Stock</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-highest text-xs">
                        <?php foreach ($products as $p): ?>
                        <tr class="hover:bg-surface-container-low">
                            <td class="px-6 py-4 flex items-center gap-3">
                                <img src="<?= htmlspecialchars($p['image_url']) ?>" class="w-9 h-9 object-contain rounded bg-slate-50 p-1" alt="<?= htmlspecialchars($p['name']) ?>" />
                                <div>
                                    <p class="font-bold text-on-surface"><?= htmlspecialchars($p['name']) ?></p>
                                    <p class="text-[11px] text-on-surface-variant"><?= htmlspecialchars($p['unit']) ?></p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-on-surface-variant"><?= htmlspecialchars($p['category_name']) ?></td>
                            <td class="px-6 py-4 font-bold text-on-surface"><?= $p['stock'] ?> units</td>
                            <td class="px-6 py-4">
                                <?php if ($p['stock'] <= 5): ?>
                                    <span class="bg-red-100 text-red-800 font-bold px-2 py-0.5 rounded text-[10px]">CRITICAL LOW</span>
                                <?php elseif ($p['stock'] <= 15): ?>
                                    <span class="bg-amber-100 text-amber-800 font-bold px-2 py-0.5 rounded text-[10px]">LOW STOCK</span>
                                <?php else: ?>
                                    <span class="bg-emerald-100 text-emerald-800 font-bold px-2 py-0.5 rounded text-[10px]">HEALTHY</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <form method="POST" action="<?= base_url('admin/inventory.php') ?>" class="inline-flex items-center gap-2">
                                    <input type="hidden" name="action" value="update_stock">
                                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                    <input type="number" name="stock" value="<?= $p['stock'] ?>" class="w-16 bg-slate-50 border border-slate-300 rounded px-2 py-1 text-xs text-center font-bold">
                                    <button type="submit" class="bg-primary text-on-primary font-bold text-[11px] px-3 py-1 rounded hover:bg-surface-tint">Save</button>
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
