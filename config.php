<?php
/**
 * KK Store - Configuration File
 * Quick Commerce Grocery Application
 */

// Define Base URL - As specified by project requirements
if (!defined('BASE_URL')) {
    // Check if running in subfolder or root
    $currentPath = dirname($_SERVER['SCRIPT_NAME'] ?? '');
    // Default fallback to /kk-store/ as required
    define('BASE_URL', '/kk-store/');
}

// Database Configuration
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'kk_store');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// Store Settings
define('STORE_NAME', 'KK Store');
define('STORE_TAGLINE', 'Fresh groceries. Delivered in minutes.');
define('CURRENCY', '₹');
define('STORE_CURRENCY', '₹');
define('DEFAULT_DELIVERY_FEE', 20);
define('FREE_DELIVERY_THRESHOLD', 500);
define('DEFAULT_LOCATION', 'Marathahalli');
define('DEFAULT_DELIVERY_TIME', '15 mins');

// Start Session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize Cart Session if not set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Initialize Delivery Tip Session if not set
if (!isset($_SESSION['delivery_tip'])) {
    $_SESSION['delivery_tip'] = 20; // Default matching reference design
}

// Initialize Delivery Address Session
if (!isset($_SESSION['delivery_address'])) {
    $_SESSION['delivery_address'] = [
        'type' => 'Home',
        'address_line' => 'Flat 302, Sai Garden, Marathahalli',
        'city' => 'Bengaluru',
        'state' => 'Karnataka',
        'pincode' => '560037'
    ];
}
