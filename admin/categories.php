<?php
require_once __DIR__ . '/../functions.php';
require_admin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_category') {
    $name = trim($_POST['name'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $icon = trim($_POST['icon'] ?? 'category');
    $description = trim($_POST['description'] ?? '');

    if ($name && $slug) {
        try {
            $stmt = db()->prepare("INSERT INTO categories (name, slug, icon, description) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $slug, $icon, $description]);
            set_flash('success', 'Category added');
            header('Location: ' . base_url('admin/categories.php'));
            exit;
        } catch (PDOException $e) {
            $error = 'Error adding category';
        }
    }
}

$categories = get_categories();
?>
<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - KK Store Admin</title>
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
            <a href="<?= base_url('admin/categories.php') ?>" class="bg-primary-container text-on-primary-container rounded-xl px-4 py-3 flex items-center gap-3 font-semibold text-xs transition-all shadow-sm">
                <span class="material-symbols-outlined text-xl" style="font-variation-settings: 'FILL' 1;">category</span>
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
            <h1 class="text-lg font-bold text-on-surface">Categories</h1>
        </header>

        <div class="p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Add Form -->
            <div class="bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-surface-container-highest h-fit">
                <h3 class="font-bold text-sm text-on-surface mb-4">Add New Category</h3>
                <form method="POST" action="<?= base_url('admin/categories.php') ?>" class="space-y-4">
                    <input type="hidden" name="action" value="add_category">
                    <div>
                        <label class="block text-xs font-bold text-on-surface-variant mb-1">Name</label>
                        <input type="text" name="name" required class="w-full bg-slate-50 rounded-xl border border-surface-container-highest px-3 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-on-surface-variant mb-1">Slug (URL)</label>
                        <input type="text" name="slug" required placeholder="e.g. fresh-fruits" class="w-full bg-slate-50 rounded-xl border border-surface-container-highest px-3 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-on-surface-variant mb-1">Material Icon Name</label>
                        <input type="text" name="icon" value="shopping_basket" required class="w-full bg-slate-50 rounded-xl border border-surface-container-highest px-3 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-on-surface-variant mb-1">Description</label>
                        <textarea name="description" rows="2" class="w-full bg-slate-50 rounded-xl border border-surface-container-highest px-3 py-2 text-xs text-on-surface focus:outline-none focus:border-primary"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-primary text-on-primary font-bold text-xs py-2.5 rounded-xl hover:bg-surface-tint shadow-sm">Add Category</button>
                </form>
            </div>

            <!-- List -->
            <div class="lg:col-span-2 bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container-highest overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-surface-container-highest bg-surface text-[11px] font-bold text-on-surface-variant uppercase tracking-wider">
                            <th class="px-6 py-3">Icon</th>
                            <th class="px-6 py-3">Category Name</th>
                            <th class="px-6 py-3">Slug</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container-highest text-xs">
                        <?php foreach ($categories as $c): ?>
                        <tr class="hover:bg-surface-container-low">
                            <td class="px-6 py-4">
                                <span class="material-symbols-outlined text-primary text-xl"><?= htmlspecialchars($c['icon']) ?></span>
                            </td>
                            <td class="px-6 py-4 font-bold text-on-surface"><?= htmlspecialchars($c['name']) ?></td>
                            <td class="px-6 py-4 text-on-surface-variant font-mono text-[11px]"><?= htmlspecialchars($c['slug']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
