<?php
require_once __DIR__ . '/../functions.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$product = get_product_by_id($id);

if (!$product) {
    header('Location: ' . base_url('admin/products.php'));
    exit;
}

$categories = get_categories();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $unit = trim($_POST['unit'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $origPrice = !empty($_POST['original_price']) ? (float)$_POST['original_price'] : null;
    $stock = (int)($_POST['stock'] ?? 50);
    $imageUrl = trim($_POST['image_url'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $isBestseller = isset($_POST['is_bestseller']) ? 1 : 0;
    $isOffer = isset($_POST['is_offer']) ? 1 : 0;
    $offerTag = trim($_POST['offer_tag'] ?? '');

    if ($name && $categoryId && $price > 0 && $imageUrl) {
        $discount = ($origPrice && $origPrice > $price) ? round((($origPrice - $price) / $origPrice) * 100) : 0;

        try {
            $stmt = db()->prepare("
                UPDATE products SET
                    category_id = ?, name = ?, unit = ?, price = ?, original_price = ?, discount_percent = ?, stock = ?, image_url = ?, description = ?, is_bestseller = ?, is_offer = ?, offer_tag = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $categoryId, $name, $unit, $price, $origPrice, $discount, $stock, $imageUrl, $description, $isBestseller, $isOffer, $offerTag, $id
            ]);
            set_flash('success', 'Product updated successfully');
            header('Location: ' . base_url('admin/products.php'));
            exit;
        } catch (PDOException $e) {
            $error = 'Database error updating product: ' . $e->getMessage();
        }
    } else {
        $error = 'Please fill all required fields';
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - KK Store Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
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
                        "surface": "#f7fafc",
                        "surface-container": "#ebeef0",
                        "surface-container-high": "#e5e9eb",
                        "surface-container-highest": "#e0e3e5",
                        "surface-container-lowest": "#ffffff",
                        "on-surface": "#181c1e",
                        "on-surface-variant": "#3d4a3e"
                    }
                }
            }
        };
    </script>
    <link rel="stylesheet" href="<?= asset_url('css/style.css') ?>">
</head>
<body class="bg-surface text-on-background min-h-screen p-6">
    <div class="max-w-2xl mx-auto bg-surface-container-lowest rounded-2xl p-6 shadow-sm border border-surface-container-highest">
        <div class="flex items-center justify-between pb-4 border-b border-surface-container-highest mb-6">
            <h1 class="text-lg font-bold text-on-surface">Edit Product #<?= $product['id'] ?></h1>
            <a href="<?= base_url('admin/products.php') ?>" class="text-xs text-primary font-bold hover:underline">&larr; Back to Products</a>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 text-red-700 text-xs p-3 rounded-xl mb-4 font-semibold"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= base_url('admin/product-edit.php?id=' . $product['id']) ?>" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-on-surface-variant mb-1">Product Name *</label>
                <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required class="w-full bg-slate-50 rounded-xl border border-surface-container-highest px-3 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-on-surface-variant mb-1">Category *</label>
                    <select name="category_id" required class="w-full bg-slate-50 rounded-xl border border-surface-container-highest px-3 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $product['category_id']) ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-on-surface-variant mb-1">Unit / Pack Size *</label>
                    <input type="text" name="unit" value="<?= htmlspecialchars($product['unit']) ?>" required class="w-full bg-slate-50 rounded-xl border border-surface-container-highest px-3 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-on-surface-variant mb-1">Selling Price (₹) *</label>
                    <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required class="w-full bg-slate-50 rounded-xl border border-surface-container-highest px-3 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
                </div>

                <div>
                    <label class="block text-xs font-bold text-on-surface-variant mb-1">Original Price (₹)</label>
                    <input type="number" step="0.01" name="original_price" value="<?= $product['original_price'] ?? '' ?>" class="w-full bg-slate-50 rounded-xl border border-surface-container-highest px-3 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
                </div>

                <div>
                    <label class="block text-xs font-bold text-on-surface-variant mb-1">Stock Quantity</label>
                    <input type="number" name="stock" value="<?= $product['stock'] ?>" required class="w-full bg-slate-50 rounded-xl border border-surface-container-highest px-3 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-on-surface-variant mb-1">Image URL *</label>
                <input type="url" name="image_url" value="<?= htmlspecialchars($product['image_url']) ?>" required class="w-full bg-slate-50 rounded-xl border border-surface-container-highest px-3 py-2 text-xs text-on-surface focus:outline-none focus:border-primary">
            </div>

            <div>
                <label class="block text-xs font-bold text-on-surface-variant mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full bg-slate-50 rounded-xl border border-surface-container-highest px-3 py-2 text-xs text-on-surface focus:outline-none focus:border-primary"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
            </div>

            <div class="flex gap-6 pt-2">
                <label class="flex items-center gap-2 text-xs font-bold text-on-surface cursor-pointer">
                    <input type="checkbox" name="is_bestseller" value="1" <?= $product['is_bestseller'] ? 'checked' : '' ?> class="rounded text-primary focus:ring-primary">
                    <span>Mark as Bestseller</span>
                </label>

                <label class="flex items-center gap-2 text-xs font-bold text-on-surface cursor-pointer">
                    <input type="checkbox" name="is_offer" value="1" <?= $product['is_offer'] ? 'checked' : '' ?> class="rounded text-primary focus:ring-primary">
                    <span>Mark as Today's Offer</span>
                </label>
            </div>

            <div class="pt-4 border-t border-surface-container-highest flex justify-end gap-3">
                <a href="<?= base_url('admin/products.php') ?>" class="px-4 py-2 text-xs font-bold text-on-surface-variant hover:bg-surface-container-high rounded-xl">Cancel</a>
                <button type="submit" class="bg-primary text-on-primary font-bold text-xs px-6 py-2.5 rounded-xl hover:bg-surface-tint shadow-sm">Save Changes</button>
            </div>
        </form>
    </div>
</body>
</html>
