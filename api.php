<?php
require_once __DIR__ . '/functions.php';

header('Content-Type: application/json');
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'add_to_cart':
        $productId = (int)($_POST['product_id'] ?? 0);
        $qty = (int)($_POST['quantity'] ?? 1);
        echo json_encode(add_to_cart($productId, $qty));
        break;

    case 'update_cart':
        $productId = (int)($_POST['product_id'] ?? 0);
        $qty = (int)($_POST['quantity'] ?? 1);
        $res = update_cart_quantity($productId, $qty);
        $prod = get_product_by_id($productId);
        $res['line_total_formatted'] = $prod ? format_currency($prod['price'] * $qty) : '₹0';
        echo json_encode($res);
        break;

    case 'remove_from_cart':
        $productId = (int)($_POST['product_id'] ?? 0);
        echo json_encode(remove_from_cart($productId));
        break;

    case 'set_tip':
        $tip = max(0, (float)($_POST['tip'] ?? 0));
        $_SESSION['delivery_tip'] = $tip;
        echo json_encode(['success' => true, 'cart' => get_cart_summary()]);
        break;

    case 'set_location':
        $loc = trim($_POST['location'] ?? '');
        if ($loc) {
            $_SESSION['delivery_location'] = $loc;
            $_SESSION['delivery_address']['address_line'] = 'Delivery Locality, ' . $loc;
        }
        echo json_encode(['success' => true, 'location' => $loc]);
        break;

    case 'search':
    case 'search_products':
        $query = trim($_GET['q'] ?? $_GET['query'] ?? '');
        $products = get_products(null, null, 8, $query);
        $formatted = array_map(function($p) {
            $origPrice = !empty($p['original_price']) ? (float)$p['original_price'] : ($p['price'] * 1.15);
            return [
                'id' => $p['id'],
                'name' => $p['name'],
                'category_name' => $p['category_name'] ?? '',
                'unit' => $p['unit'],
                'price' => (float)$p['price'],
                'price_formatted' => format_currency($p['price']),
                'original_price_formatted' => format_currency($origPrice),
                'discount_percent' => (int)($p['discount_percent'] ?? 0),
                'image_url' => $p['image_url'],
                'url' => base_url('product.php?id=' . $p['id'])
            ];
        }, $products);
        echo json_encode(['success' => true, 'products' => $formatted, 'data' => $formatted]);
        break;

    case 'quick_view':
        $productId = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        $p = get_product_by_id($productId);
        if ($p) {
            $origPrice = !empty($p['original_price']) ? (float)$p['original_price'] : ($p['price'] * 1.15);
            $qty = get_cart_item_qty($productId);
            echo json_encode([
                'success' => true,
                'product' => [
                    'id' => $p['id'],
                    'name' => $p['name'],
                    'category_name' => $p['category_name'],
                    'category_slug' => $p['category_slug'] ?? '',
                    'unit' => $p['unit'],
                    'price' => (float)$p['price'],
                    'price_formatted' => format_currency($p['price']),
                    'original_price' => $origPrice,
                    'original_price_formatted' => format_currency($origPrice),
                    'discount_percent' => (int)($p['discount_percent'] ?? round((($origPrice - $p['price']) / $origPrice) * 100)),
                    'stock' => (int)$p['stock'],
                    'image_url' => $p['image_url'],
                    'description' => $p['description'] ?: 'Fresh and premium quality grocery product sourced directly from certified farms and trusted suppliers.',
                    'url' => base_url('product.php?id=' . $p['id']),
                    'cart_qty' => $qty
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Product not found']);
        }
        break;

    case 'cart_summary':
        echo json_encode(['success' => true, 'cart' => get_cart_summary()]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
