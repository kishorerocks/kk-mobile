<?php
require_once __DIR__ . '/../functions.php';
require_admin();

// Handle deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id) {
        $stmt = db()->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        set_flash('success', 'Product deleted successfully');
        header('Location: ' . base_url('admin/products.php'));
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
    <title>Products - KK Store Admin</title>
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
            <a href="<?= base_url('admin/products.php') ?>" class="bg-primary-container text-on-primary-container rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-xs transition-all shadow-sm">
                <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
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
        </nav>
    </aside>

    <main class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
        <header class="h-16 px-6 lg:px-8 flex items-center justify-between bg-surface-container-lowest border-b border-surface-container-highest shrink-0 sticky top-0 z-20">
            <h1 class="text-lg font-bold text-on-surface">Product Management</h1>
            <a href="<?= base_url('admin/product-add.php') ?>" class="bg-primary text-on-primary font-bold text-xs px-3.5 py-2 rounded-xl flex items-center gap-1 hover:bg-surface-tint transition-colors shadow-sm">
                <span class="material-symbols-outlined text-base">add</span> Add New Product
            </a>
        </header>

        <div class="p-6 lg:p-8">
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container-highest overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-surface-container-highest bg-surface text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">
                                <th class="px-6 py-3">Product</th>
                                <th class="px-6 py-3">Category</th>
                                <th class="px-6 py-3">Price</th>
                                <th class="px-6 py-3">Stock</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-container-highest text-xs">
                            <?php foreach ($products as $p): ?>
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-6 py-4 flex items-center gap-3">
                                    <img src="<?= htmlspecialchars($p['image_url']) ?>" class="w-10 h-10 object-contain rounded bg-surface-container-low p-1 flex-shrink-0" alt="<?= htmlspecialchars($p['name']) ?>" />
                                    <div>
                                        <p class="font-bold text-on-surface"><?= htmlspecialchars($p['name']) ?></p>
                                        <p class="text-[11px] text-on-surface-variant"><?= htmlspecialchars($p['unit']) ?></p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-on-surface-variant font-medium"><?= htmlspecialchars($p['category_name']) ?></td>
                                <td class="px-6 py-4 font-bold text-on-surface"><?= format_currency($p['price']) ?></td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex px-2 py-0.5 rounded text-[11px] font-semibold <?= $p['stock'] <= 10 ? 'bg-error-container text-on-error-container' : 'bg-surface-container-high text-on-surface' ?>">
                                        <?= $p['stock'] ?> units
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-primary font-bold text-xs">Active</span>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="<?= base_url('admin/product-edit.php?id=' . $p['id']) ?>" class="text-primary font-bold hover:underline">Edit</a>
                                    <a href="<?= base_url('admin/products.php?action=delete&id=' . $p['id']) ?>" onclick="return confirm('Are you sure you want to delete this product?');" class="text-error font-bold hover:underline">Delete</a>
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
