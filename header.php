<?php
require_once __DIR__ . '/functions.php';
$pageTitle = isset($pageTitle) ? $pageTitle . ' - ' . STORE_NAME : STORE_NAME . ' - Fresh Groceries Delivered in Minutes';
$cartSummary = get_cart_summary();
$user = get_logged_in_user();
$currentLocation = $_SESSION['delivery_location'] ?? DEFAULT_LOCATION;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    
    <!-- Typography & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- KK Store Custom Vibrant Freshness Theme -->
    <link rel="stylesheet" href="<?= asset_url('css/style.css') ?>">
    
    <script>
        window.KK_CONFIG = {
            baseUrl: "<?= BASE_URL ?>",
            currency: "<?= CURRENCY_SYMBOL ?>"
        };
    </script>
</head>
<body class="<?= !empty($bodyClass) ? $bodyClass : 'pb-5' ?>">
