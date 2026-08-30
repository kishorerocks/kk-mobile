<?php
/**
 * KK Store - Core Helper Functions
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';

/**
 * Generate full URL using BASE_URL
 */
function base_url(string $path = ''): string {
    $base = rtrim(BASE_URL, '/') . '/';
    $path = ltrim($path, '/');
    return $base . $path;
}

/**
 * Asset URL helper
 */
function asset_url(string $path = ''): string {
    return base_url('assets/' . ltrim($path, '/'));
}

/**
 * Format currency with Indian Rupee symbol
 */
function format_currency(float|int|string $amount): string {
    $num = (float)$amount;
    $symbol = defined('STORE_CURRENCY') ? STORE_CURRENCY : '₹';
    if (floor($num) == $num) {
        return $symbol . number_format($num, 0);
    }
    return $symbol . number_format($num, 2);
}

/**
 * Sanitize strings
 */
function sanitize(?string $data): string {
    if ($data === null) return '';
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Flash messages
 */
function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = [
        'type' => $type, // success, error, warning, info
        'message' => $message
    ];
}

function get_flash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Category Functions
 */
function get_categories(): array {
    try {
        $stmt = db()->query("SELECT * FROM categories WHERE status = 1 ORDER BY sort_order ASC, name ASC");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function get_category_by_slug(string $slug): ?array {
    try {
        $stmt = db()->prepare("SELECT * FROM categories WHERE slug = ? AND status = 1 LIMIT 1");
        $stmt->execute([$slug]);
        $cat = $stmt->fetch();
        return $cat ?: null;
    } catch (PDOException $e) {
        return null;
    }
}

function get_category_by_id(int $id): ?array {
    try {
        $stmt = db()->prepare("SELECT * FROM categories WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $cat = $stmt->fetch();
        return $cat ?: null;
    } catch (PDOException $e) {
        return null;
    }
}

/**
 * Product Functions
 */
function get_products(?int $categoryId = null, ?bool $bestsellerOnly = null, ?int $limit = null, ?string $search = null, string $sort = 'default'): array {
    try {
        $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
                FROM products p 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.status = 1";
        $params = [];

        if ($categoryId !== null && $categoryId > 0) {
            $sql .= " AND p.category_id = ?";
            $params[] = $categoryId;
        }

        if ($bestsellerOnly === true) {
            $sql .= " AND p.is_bestseller = 1";
        }

        if ($search !== null && trim($search) !== '') {
            $sql .= " AND (p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?)";
            $searchTerm = '%' . trim($search) . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        switch ($sort) {
            case 'price_low':
                $sql .= " ORDER BY p.price ASC";
                break;
            case 'price_high':
                $sql .= " ORDER BY p.price DESC";
                break;
            case 'name_asc':
                $sql .= " ORDER BY p.name ASC";
                break;
            case 'newest':
                $sql .= " ORDER BY p.id DESC";
                break;
            default:
                $sql .= " ORDER BY p.is_bestseller DESC, p.id ASC";
                break;
        }

        if ($limit !== null && $limit > 0) {
            $sql .= " LIMIT " . (int)$limit;
        }

        $stmt = db()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function get_product_by_id(int $id): ?array {
    try {
        $stmt = db()->prepare("
            SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            JOIN categories c ON p.category_id = c.id 
            WHERE p.id = ? AND p.status = 1 LIMIT 1
        ");
        $stmt->execute([$id]);
        $prod = $stmt->fetch();
        return $prod ?: null;
    } catch (PDOException $e) {
        return null;
    }
}

function get_product_by_slug(string $slug): ?array {
    try {
        $stmt = db()->prepare("
            SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            JOIN categories c ON p.category_id = c.id 
            WHERE p.slug = ? AND p.status = 1 LIMIT 1
        ");
        $stmt->execute([$slug]);
        $prod = $stmt->fetch();
        return $prod ?: null;
    } catch (PDOException $e) {
        return null;
    }
}

function get_bestsellers(int $limit = 8): array {
    return get_products(null, true, $limit);
}

function get_popular_products(int $limit = 8): array {
    return get_products(null, null, $limit, null, 'default');
}

function get_fresh_products(int $limit = 8): array {
    return get_products(2, null, $limit); // Fruits & Veg category
}

function get_today_offers(): array {
    try {
        $stmt = db()->query("
            SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            JOIN categories c ON p.category_id = c.id 
            WHERE p.status = 1 AND (p.is_offer = 1 OR p.discount_percent > 0)
            ORDER BY p.discount_percent DESC, p.id ASC
        ");
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

/**
 * Shopping Cart Functions
 */
function get_cart_item_qty(int $productId): int {
    return isset($_SESSION['cart'][$productId]) ? (int)$_SESSION['cart'][$productId] : 0;
}

function add_to_cart(int $productId, int $qty = 1): array {
    if ($qty <= 0) {
        return remove_from_cart($productId);
    }
    
    $product = get_product_by_id($productId);
    if (!$product) {
        return ['success' => false, 'message' => 'Product not found'];
    }

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $currentQty = $_SESSION['cart'][$productId] ?? 0;
    $newQty = $currentQty + $qty;

    if ($newQty > $product['stock']) {
        $newQty = $product['stock'];
    }

    $_SESSION['cart'][$productId] = $newQty;

    return [
        'success' => true,
        'product_id' => $productId,
        'quantity' => $newQty,
        'cart' => get_cart_summary()
    ];
}

function update_cart_quantity(int $productId, int $qty): array {
    if ($qty <= 0) {
        return remove_from_cart($productId);
    }

    $product = get_product_by_id($productId);
    if (!$product) {
        return ['success' => false, 'message' => 'Product not found'];
    }

    if ($qty > $product['stock']) {
        $qty = $product['stock'];
    }

    $_SESSION['cart'][$productId] = $qty;

    return [
        'success' => true,
        'product_id' => $productId,
        'quantity' => $qty,
        'cart' => get_cart_summary()
    ];
}

function remove_from_cart(int $productId): array {
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
    return [
        'success' => true,
        'product_id' => $productId,
        'quantity' => 0,
        'cart' => get_cart_summary()
    ];
}

function clear_cart(): void {
    $_SESSION['cart'] = [];
}

function get_cart_details(): array {
    $items = [];
    $itemTotal = 0;
    $itemDiscount = 0;
    $totalCount = 0;

    if (!empty($_SESSION['cart'])) {
        $productIds = array_keys($_SESSION['cart']);
        if (!empty($productIds)) {
            $placeholders = str_repeat('?,', count($productIds) - 1) . '?';
            $stmt = db()->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
            $stmt->execute($productIds);
            $products = $stmt->fetchAll();

            $productsMap = [];
            foreach ($products as $p) {
                $productsMap[$p['id']] = $p;
            }

            foreach ($_SESSION['cart'] as $id => $qty) {
                if (isset($productsMap[$id]) && $qty > 0) {
                    $prod = $productsMap[$id];
                    $lineTotal = (float)$prod['price'] * $qty;
                    $origLineTotal = ((float)($prod['original_price'] ?: $prod['price'])) * $qty;
                    $lineDiscount = max(0, $origLineTotal - $lineTotal);

                    $itemTotal += $lineTotal;
                    $itemDiscount += $lineDiscount;
                    $totalCount += $qty;

                    $items[] = [
                        'product_id' => $prod['id'],
                        'name' => $prod['name'],
                        'slug' => $prod['slug'],
                        'unit' => $prod['unit'],
                        'price' => (float)$prod['price'],
                        'original_price' => (float)($prod['original_price'] ?: $prod['price']),
                        'image_url' => $prod['image_url'],
                        'quantity' => $qty,
                        'line_total' => $lineTotal,
                        'stock' => (int)$prod['stock']
                    ];
                }
            }
        }
    }

    $deliveryFee = ($itemTotal >= FREE_DELIVERY_THRESHOLD || $itemTotal == 0) ? 0 : DEFAULT_DELIVERY_FEE;
    $deliveryTip = isset($_SESSION['delivery_tip']) ? (float)$_SESSION['delivery_tip'] : 20.0;
    $grandTotal = $itemTotal > 0 ? ($itemTotal + $deliveryFee + $deliveryTip) : 0;

    return [
        'items' => $items,
        'total_count' => $totalCount,
        'item_total' => $itemTotal,
        'item_discount' => $itemDiscount,
        'delivery_fee' => $deliveryFee,
        'delivery_tip' => $deliveryTip,
        'grand_total' => $grandTotal
    ];
}

function get_cart_summary(): array {
    $cart = get_cart_details();
    return [
        'count' => $cart['total_count'],
        'item_total' => $cart['item_total'],
        'item_total_formatted' => format_currency($cart['item_total']),
        'grand_total' => $cart['grand_total'],
        'grand_total_formatted' => format_currency($cart['grand_total']),
        'delivery_fee' => $cart['delivery_fee'],
        'delivery_tip' => $cart['delivery_tip'],
        'item_discount' => $cart['item_discount']
    ];
}

/**
 * Authentication Helpers
 */
function is_logged_in(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function get_logged_in_user(): ?array {
    if (!is_logged_in()) {
        return null;
    }
    try {
        $stmt = db()->prepare("SELECT id, name, email, phone, address, role, created_at FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        return $user ?: null;
    } catch (PDOException $e) {
        return null;
    }
}

function is_admin_logged_in(): bool {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function get_logged_in_admin(): ?array {
    if (!is_admin_logged_in()) {
        return null;
    }
    try {
        $stmt = db()->prepare("SELECT id, name, email, phone, role FROM users WHERE id = ? AND role = 'admin' LIMIT 1");
        $stmt->execute([$_SESSION['admin_id']]);
        $admin = $stmt->fetch();
        return $admin ?: null;
    } catch (PDOException $e) {
        return null;
    }
}

function require_login(): void {
    if (!is_logged_in()) {
        set_flash('error', 'Please login to continue');
        header('Location: ' . base_url('login.php?redirect=' . urlencode($_SERVER['REQUEST_URI'])));
        exit;
    }
}

function require_admin(): void {
    if (!is_admin_logged_in()) {
        set_flash('error', 'Admin authorization required');
        header('Location: ' . base_url('admin/login.php'));
        exit;
    }
}

/**
 * Order Helpers
 */
function create_order(
    ?int $userId,
    string $customerName,
    string $customerPhone,
    string $deliveryAddress,
    string $paymentMethod = 'Online Payment'
): ?string {
    $cart = get_cart_details();
    if (empty($cart['items'])) {
        return null;
    }

    $pdo = db();
    try {
        $pdo->beginTransaction();

        $orderNumber = 'KK' . rand(100202, 999999);
        $stmt = $pdo->prepare("
            INSERT INTO orders (
                order_number, user_id, customer_name, customer_phone, delivery_address,
                subtotal, discount, delivery_fee, delivery_tip, total_amount,
                payment_method, payment_status, order_status, estimated_delivery, rider_name, rider_phone
            ) VALUES (
                ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?,
                ?, 'paid', 'placed', '15 mins', 'Ramesh Kumar', '+91 98765 43210'
            )
        ");

        $stmt->execute([
            $orderNumber,
            $userId,
            $customerName,
            $customerPhone,
            $deliveryAddress,
            $cart['item_total'],
            $cart['item_discount'],
            $cart['delivery_fee'],
            $cart['delivery_tip'],
            $cart['grand_total'],
            $paymentMethod
        ]);

        $orderId = $pdo->lastInsertId();

        $itemStmt = $pdo->prepare("
            INSERT INTO order_items (order_id, product_id, product_name, unit, price, quantity, total)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stockStmt = $pdo->prepare("UPDATE products SET stock = MAX(0, stock - ?) WHERE id = ?");

        foreach ($cart['items'] as $item) {
            $itemStmt->execute([
                $orderId,
                $item['product_id'],
                $item['name'],
                $item['unit'],
                $item['price'],
                $item['quantity'],
                $item['line_total']
            ]);
            $stockStmt->execute([$item['quantity'], $item['product_id']]);
        }

        $pdo->commit();
        clear_cart();
        return $orderNumber;
    } catch (Exception $e) {
        $pdo->rollBack();
        return null;
    }
}

function get_order_by_number(string $orderNumber): ?array {
    try {
        $stmt = db()->prepare("SELECT * FROM orders WHERE order_number = ? LIMIT 1");
        $stmt->execute([$orderNumber]);
        $order = $stmt->fetch();
        if ($order) {
            $order['items'] = get_order_items((int)$order['id']);
        }
        return $order ?: null;
    } catch (PDOException $e) {
        return null;
    }
}

function get_order_by_id(int $id): ?array {
    try {
        $stmt = db()->prepare("SELECT * FROM orders WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $order = $stmt->fetch();
        if ($order) {
            $order['items'] = get_order_items((int)$order['id']);
        }
        return $order ?: null;
    } catch (PDOException $e) {
        return null;
    }
}

function get_order_items(int $orderId): array {
    try {
        $stmt = db()->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function get_user_orders(?int $userId): array {
    try {
        if ($userId) {
            $stmt = db()->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
            $stmt->execute([$userId]);
        } else {
            $stmt = db()->query("SELECT * FROM orders ORDER BY id DESC LIMIT 10");
        }
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function get_all_orders(?string $status = null, int $limit = 50): array {
    try {
        if ($status) {
            $stmt = db()->prepare("SELECT * FROM orders WHERE order_status = ? ORDER BY id DESC LIMIT " . (int)$limit);
            $stmt->execute([$status]);
        } else {
            $stmt = db()->query("SELECT * FROM orders ORDER BY id DESC LIMIT " . (int)$limit);
        }
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

function update_order_status(int $orderId, string $status): bool {
    try {
        $stmt = db()->prepare("UPDATE orders SET order_status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        return $stmt->execute([$status, $orderId]);
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Admin Dashboard Stats
 */
function get_dashboard_stats(): array {
    try {
        $pdo = db();
        
        $salesRow = $pdo->query("SELECT SUM(total_amount) as total_sales, COUNT(*) as total_orders FROM orders WHERE order_status != 'cancelled'")->fetch();
        $activeRow = $pdo->query("SELECT COUNT(*) as active_count FROM orders WHERE order_status IN ('placed', 'accepted', 'preparing', 'out_for_delivery')")->fetch();
        $prodRow = $pdo->query("SELECT COUNT(*) as total_products, SUM(CASE WHEN stock <= 10 THEN 1 ELSE 0 END) as low_stock FROM products WHERE status = 1")->fetch();
        $userRow = $pdo->query("SELECT COUNT(*) as total_customers FROM users WHERE role = 'customer'")->fetch();

        return [
            'total_sales' => (float)($salesRow['total_sales'] ?? 12450),
            'total_orders' => (int)($salesRow['total_orders'] ?? 142),
            'active_deliveries' => (int)($activeRow['active_count'] ?? 24),
            'total_products' => (int)($prodRow['total_products'] ?? 12),
            'low_stock' => (int)($prodRow['low_stock'] ?? 0),
            'total_customers' => (int)($userRow['total_customers'] ?? 2),
        ];
    } catch (PDOException $e) {
        return [
            'total_sales' => 12450,
            'total_orders' => 142,
            'active_deliveries' => 24,
            'total_products' => 12,
            'low_stock' => 0,
            'total_customers' => 2,
        ];
    }
}
