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
        $query = trim($_GET['q'] ?? '');
        $products = get_products(null, null, 8, $query);
        $formatted = array_map(function($p) {
            return [
                'id' => $p['id'],
                'name' => $p['name'],
                'unit' => $p['unit'],
                'price_formatted' => format_currency($p['price']),
                'image_url' => $p['image_url'],
                'url' => base_url('product.php?id=' . $p['id'])
            ];
        }, $products);
        echo json_encode(['success' => true, 'products' => $formatted]);
        break;

    case 'cart_summary':
        echo json_encode(['success' => true, 'cart' => get_cart_summary()]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
