<?php
/**
 * KK STORE - Universal Header & Navigation System
 * Desktop: Row 1 (Announcement Bar) -> Row 2 (Main Header) -> Row 3 (Desktop Menu Bar)
 * Mobile: App-like Responsive Header + Search + Offcanvas Menu
 */
$categories = get_categories();
$cart = get_cart_summary();
$user = get_logged_in_user();
$currentLoc = $_SESSION['delivery_location'] ?? DEFAULT_LOCATION;
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!-- =========================================================================
     ROW 1: ANNOUNCEMENT / UPDATES BAR
     ========================================================================= -->
<div class="kk-topbar bg-dark text-white py-1.5 px-3 border-bottom border-success-subtle">
    <div class="container-xl d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2 small text-light">
            <span class="badge bg-success fw-bold px-2 py-0.5" style="font-size: 0.65rem; background-color: var(--color-primary) !important;">UPDATE</span>
            <span class="d-none d-sm-inline fw-semibold">Latest Updates &bull; Farm Fresh Daily &bull; 10-Minute Delivery &bull; Mega Deals</span>
            <span class="d-sm-none fw-semibold">⚡ 10-Min Fast Grocery Delivery</span>
        </div>
        <div class="d-flex align-items-center gap-3 small">
            <span class="d-none d-md-flex align-items-center gap-1 text-light">
                <span class="material-symbols-outlined text-success" style="font-size: 16px;">bolt</span>
                <span>Free delivery on orders above <?= format_currency(FREE_DELIVERY_THRESHOLD) ?></span>
            </span>
            <a href="<?= base_url('track-order.php') ?>" class="text-white-50 text-decoration-none hover-white d-flex align-items-center gap-1">
                <span class="material-symbols-outlined" style="font-size: 15px;">local_shipping</span>
                <span>Track Order</span>
            </a>
            <span class="text-secondary">|</span>
            <a href="<?= base_url('admin/dashboard.php') ?>" class="text-warning text-decoration-none fw-bold d-flex align-items-center gap-1">
                <span class="material-symbols-outlined" style="font-size: 15px;">admin_panel_settings</span>
                <span>Admin</span>
            </a>
        </div>
    </div>
</div>

<!-- =========================================================================
     ROW 2: MAIN STORE HEADER
     ========================================================================= -->
<header class="kk-main-header bg-white sticky-top shadow-sm border-bottom">
    <div class="container-xl py-2.5">
        <div class="d-flex align-items-center justify-content-between gap-3">
            
            <!-- Left: Mobile Menu Toggle & Brand Logo & Location -->
            <div class="d-flex align-items-center gap-2 gap-lg-3">
                <!-- Mobile Hamburger (Visible on < lg) -->
                <button class="btn btn-light d-lg-none p-1.5 rounded-3 text-dark border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileOffcanvasMenu" aria-controls="mobileOffcanvasMenu" aria-label="Toggle navigation">
                    <span class="material-symbols-outlined fs-4">menu</span>
                </button>

                <!-- Brand Logo -->
                <a href="<?= base_url('index.php') ?>" class="d-flex align-items-center gap-2 text-decoration-none">
                    <div class="bg-success text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background-color: var(--color-primary) !important;">
                        <span class="material-symbols-outlined fs-4">eco</span>
                    </div>
                    <div>
                        <div class="fw-black text-dark lh-1" style="font-size: 1.35rem; letter-spacing: -0.03em;">KK STORE</div>
                        <div class="text-success fw-bold lh-1 mt-0.5" style="font-size: 0.65rem; letter-spacing: 0.08em;">10-MIN GROCERY</div>
                    </div>
                </a>

                <!-- Location Selector (Desktop) -->
                <div class="d-none d-sm-block ms-lg-2">
                    <button type="button" class="btn btn-light bg-light rounded-pill px-3 py-1.5 d-flex align-items-center gap-2 border text-start" data-bs-toggle="modal" data-bs-target="#locationModal">
                        <span class="material-symbols-outlined text-success" style="font-size: 20px;">location_on</span>
                        <div class="lh-1">
                            <span class="text-muted text-uppercase fw-bold d-block" style="font-size: 0.6rem; letter-spacing: 0.04em;">DELIVERING TO</span>
                            <span class="fw-bold text-dark location-name-display" style="font-size: 0.8rem;"><?= htmlspecialchars($currentLoc) ?> <i class="bi bi-chevron-down ms-0.5 small text-muted"></i></span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Center: Large Desktop Search Bar -->
            <div class="flex-grow-1 mx-2 mx-lg-4 d-none d-md-block" style="max-width: 540px;">
                <form action="<?= base_url('search.php') ?>" method="GET" class="position-relative search-form">
                    <div class="input-group search-input-group rounded-pill border bg-light overflow-hidden">
                        <span class="input-group-text bg-transparent border-0 pe-1 text-muted ps-3">
                            <span class="material-symbols-outlined fs-5">search</span>
                        </span>
                        <input type="text" name="q" class="form-control bg-transparent border-0 shadow-none text-dark search-autocomplete-input" placeholder="Search fresh vegetables, fruits, milk, snacks..." autocomplete="off" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                        <button type="button" class="btn bg-transparent border-0 text-muted px-2 clear-search-btn d-none">
                            <span class="material-symbols-outlined fs-5">close</span>
                        </button>
                        <button type="submit" class="btn btn-success px-4 fw-bold rounded-pill m-1" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                            Search
                        </button>
                    </div>
                    <!-- Live Autocomplete Results Container -->
                    <div class="search-results-dropdown shadow-lg rounded-4 border position-absolute start-0 end-0 bg-white mt-1 p-2 d-none" style="z-index: 1060; max-height: 380px; overflow-y: auto;"></div>
                </form>
            </div>

            <!-- Right: Actions (Account, Cart) -->
            <div class="d-flex align-items-center gap-2 gap-lg-3">
                <!-- Location Selector (Mobile Icon) -->
                <button type="button" class="btn btn-light d-sm-none p-2 rounded-circle border text-success" data-bs-toggle="modal" data-bs-target="#locationModal" title="Select Location">
                    <span class="material-symbols-outlined fs-5">location_on</span>
                </button>

                <!-- User Account Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-light rounded-pill px-3 py-1.5 d-flex align-items-center gap-2 border text-dark dropdown-toggle" type="button" id="userMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="material-symbols-outlined text-muted fs-5">person</span>
                        <span class="fw-bold small d-none d-lg-inline"><?= $user ? htmlspecialchars(explode(' ', $user['name'])[0]) : 'Sign In' ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-2 mt-2" aria-labelledby="userMenuDropdown" style="min-width: 220px;">
                        <?php if ($user): ?>
                            <li class="px-3 py-2 border-bottom mb-1">
                                <div class="fw-bold text-dark"><?= htmlspecialchars($user['name']) ?></div>
                                <div class="text-muted small"><?= htmlspecialchars($user['email']) ?></div>
                            </li>
                            <li><a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2 small fw-semibold" href="<?= base_url('account.php') ?>"><span class="material-symbols-outlined fs-5 text-muted">account_circle</span> My Profile</a></li>
                            <li><a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2 small fw-semibold" href="<?= base_url('orders.php') ?>"><span class="material-symbols-outlined fs-5 text-muted">receipt_long</span> My Orders</a></li>
                            <li><a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2 small fw-semibold" href="<?= base_url('track-order.php') ?>"><span class="material-symbols-outlined fs-5 text-muted">local_shipping</span> Track Order</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2 small fw-semibold text-danger" href="<?= base_url('account.php?action=logout') ?>"><span class="material-symbols-outlined fs-5">logout</span> Sign Out</a></li>
                        <?php else: ?>
                            <li class="px-3 py-2 mb-1">
                                <div class="fw-bold text-dark">Welcome to KK Store</div>
                                <div class="text-muted small">Manage orders & fast checkout</div>
                            </li>
                            <li><a class="dropdown-item btn btn-success text-white fw-bold rounded-pill text-center py-2 mb-1" style="background-color: var(--color-primary);" href="<?= base_url('login.php') ?>">Sign In / Register</a></li>
                            <li><a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2 small fw-semibold" href="<?= base_url('orders.php') ?>"><span class="material-symbols-outlined fs-5 text-muted">receipt_long</span> Orders</a></li>
                            <li><a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2 small fw-semibold" href="<?= base_url('track-order.php') ?>"><span class="material-symbols-outlined fs-5 text-muted">local_shipping</span> Track Delivery</a></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Shopping Cart Button -->
                <a href="<?= base_url('cart.php') ?>" class="btn btn-success rounded-pill px-3 py-1.5 d-flex align-items-center gap-2 shadow-sm text-white position-relative" style="background-color: var(--color-primary); border-color: var(--color-primary);">
                    <span class="material-symbols-outlined fs-5">shopping_bag</span>
                    <div class="d-flex flex-column text-start lh-1 d-none d-sm-flex">
                        <span class="fw-bold small cart-items-text"><span class="cart-count-badge"><?= $cart['count'] ?></span> items</span>
                        <span class="fw-black cart-total-text" style="font-size: 0.75rem;"><?= $cart['item_total_formatted'] ?></span>
                    </div>
                    <!-- Mobile Count Badge -->
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-sm-none cart-count-badge">
                        <?= $cart['count'] ?>
                    </span>
                </a>
            </div>
        </div>

        <!-- Mobile Search Bar (Visible on < md) -->
        <div class="d-md-none mt-2">
            <form action="<?= base_url('search.php') ?>" method="GET" class="position-relative search-form">
                <div class="input-group rounded-pill border bg-light overflow-hidden">
                    <span class="input-group-text bg-transparent border-0 pe-1 text-muted ps-3">
                        <span class="material-symbols-outlined fs-5">search</span>
                    </span>
                    <input type="text" name="q" class="form-control bg-transparent border-0 shadow-none text-dark search-autocomplete-input py-2" placeholder="Search 10-min groceries, milk, fruits..." autocomplete="off" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                </div>
                <div class="search-results-dropdown shadow-lg rounded-4 border position-absolute start-0 end-0 bg-white mt-1 p-2 d-none" style="z-index: 1060; max-height: 320px; overflow-y: auto;"></div>
            </form>
        </div>
    </div>

    <!-- =========================================================================
         ROW 3: SEPARATE MAIN MENU BAR (VISIBLE ON DESKTOP 1200px+)
         ========================================================================= -->
    <nav class="kk-desktop-nav d-none d-lg-block border-top bg-light">
        <div class="container-xl">
            <div class="d-flex align-items-center justify-content-between">
                <!-- Navigation Items -->
                <ul class="nav kk-nav-list align-items-center gap-1 py-1 mb-0">
                    <!-- Home -->
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 fw-bold text-dark rounded-pill <?= $currentPage === 'index.php' ? 'active-nav-link text-success' : '' ?>" href="<?= base_url('index.php') ?>">
                            Home
                        </a>
                    </li>

                    <!-- All Categories Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link px-3 py-2 fw-bold text-dark rounded-pill dropdown-toggle d-flex align-items-center gap-1" href="#" id="desktopCatDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="material-symbols-outlined fs-5 text-success">grid_view</span>
                            <span>All Categories</span>
                        </a>
                        <ul class="dropdown-menu shadow-lg border-0 rounded-4 p-2 mt-1" aria-labelledby="desktopCatDropdown" style="min-width: 260px;">
                            <?php foreach ($categories as $c): ?>
                                <li>
                                    <a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2 small fw-bold" href="<?= base_url('category.php?slug=' . urlencode($c['slug'])) ?>">
                                        <span class="material-symbols-outlined text-success fs-5"><?= htmlspecialchars($c['icon']) ?></span>
                                        <span><?= htmlspecialchars($c['name']) ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item rounded-3 py-2 text-center text-success fw-bold small" href="<?= base_url('shop.php') ?>">
                                    View All Products &rarr;
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Direct Category Links from Database -->
                    <?php 
                    $navCats = array_slice($categories, 0, 7);
                    foreach ($navCats as $nc): 
                    ?>
                        <li class="nav-item">
                            <a class="nav-link px-2.5 py-2 small fw-semibold text-secondary hover-dark" href="<?= base_url('category.php?slug=' . urlencode($nc['slug'])) ?>">
                                <?= htmlspecialchars($nc['name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>

                    <!-- Offers -->
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 fw-bold text-danger d-flex align-items-center gap-1" href="<?= base_url('shop.php?filter=offers') ?>">
                            <span class="material-symbols-outlined fs-5">local_offer</span>
                            <span>Offers</span>
                        </a>
                    </li>
                </ul>

                <!-- Right Quick Links -->
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= base_url('orders.php') ?>" class="nav-link px-3 py-2 small fw-bold text-dark rounded-pill d-flex align-items-center gap-1 hover-light">
                        <span class="material-symbols-outlined fs-5 text-muted">receipt_long</span>
                        <span>My Orders</span>
                    </a>
                    <a href="<?= base_url('track-order.php') ?>" class="btn btn-outline-success btn-sm rounded-pill fw-bold px-3 py-1 d-flex align-items-center gap-1">
                        <span class="material-symbols-outlined fs-6">near_me</span>
                        <span>Live Track</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- =========================================================================
     MOBILE OFFCANVAS MENU DRAWER
     ========================================================================= -->
<div class="offcanvas offcanvas-start rounded-end-4" tabindex="-1" id="mobileOffcanvasMenu" aria-labelledby="mobileOffcanvasMenuLabel">
    <div class="offcanvas-header bg-light border-bottom p-3">
        <div class="d-flex align-items-center gap-2" id="mobileOffcanvasMenuLabel">
            <div class="bg-success text-white rounded-3 p-2 d-flex align-items-center justify-content-center" style="background-color: var(--color-primary) !important;">
                <span class="material-symbols-outlined fs-5">eco</span>
            </div>
            <div>
                <h5 class="fw-black mb-0 text-dark">KK STORE</h5>
                <span class="text-success fw-bold small">10-Minute Fresh Groceries</span>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <!-- User Status Bar in Offcanvas -->
        <div class="p-3 border-bottom bg-light-subtle">
            <?php if ($user): ?>
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success-subtle text-success rounded-circle p-2">
                        <span class="material-symbols-outlined fs-4">account_circle</span>
                    </div>
                    <div>
                        <div class="fw-bold text-dark"><?= htmlspecialchars($user['name']) ?></div>
                        <div class="text-muted small"><?= htmlspecialchars($user['email']) ?></div>
                    </div>
                </div>
            <?php else: ?>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold text-dark">Sign in to your account</div>
                        <div class="text-muted small">Access orders & fast checkout</div>
                    </div>
                    <a href="<?= base_url('login.php') ?>" class="btn btn-sm btn-success rounded-pill fw-bold px-3" style="background-color: var(--color-primary);">Sign In</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Navigation Links -->
        <div class="p-3">
            <h6 class="text-uppercase text-muted fw-bold small mb-2" style="font-size: 0.7rem; letter-spacing: 0.05em;">Shop by Category</h6>
            <div class="list-group list-group-flush mb-4">
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= base_url('category.php?slug=' . urlencode($cat['slug'])) ?>" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between px-2 py-2.5 border-0 rounded-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-success fs-5"><?= htmlspecialchars($cat['icon']) ?></span>
                            <span class="fw-semibold text-dark"><?= htmlspecialchars($cat['name']) ?></span>
                        </div>
                        <span class="material-symbols-outlined text-muted fs-6">chevron_right</span>
                    </a>
                <?php endforeach; ?>
            </div>

            <h6 class="text-uppercase text-muted fw-bold small mb-2" style="font-size: 0.7rem; letter-spacing: 0.05em;">Quick Links</h6>
            <div class="list-group list-group-flush">
                <a href="<?= base_url('index.php') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-2 px-2 py-2 border-0 rounded-3">
                    <span class="material-symbols-outlined text-muted fs-5">home</span>
                    <span class="fw-semibold">Home</span>
                </a>
                <a href="<?= base_url('shop.php') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-2 px-2 py-2 border-0 rounded-3">
                    <span class="material-symbols-outlined text-muted fs-5">storefront</span>
                    <span class="fw-semibold">All Products</span>
                </a>
                <a href="<?= base_url('shop.php?filter=offers') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-2 px-2 py-2 border-0 rounded-3 text-danger">
                    <span class="material-symbols-outlined fs-5">local_offer</span>
                    <span class="fw-bold">Today's Deals & Offers</span>
                </a>
                <a href="<?= base_url('orders.php') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-2 px-2 py-2 border-0 rounded-3">
                    <span class="material-symbols-outlined text-muted fs-5">receipt_long</span>
                    <span class="fw-semibold">My Orders</span>
                </a>
                <a href="<?= base_url('track-order.php') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-2 px-2 py-2 border-0 rounded-3">
                    <span class="material-symbols-outlined text-muted fs-5">local_shipping</span>
                    <span class="fw-semibold">Track Live Delivery</span>
                </a>
                <a href="<?= base_url('admin/dashboard.php') ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-2 px-2 py-2 border-0 rounded-3 text-warning-emphasis">
                    <span class="material-symbols-outlined fs-5">admin_panel_settings</span>
                    <span class="fw-bold">Admin Management Hub</span>
                </a>
            </div>
        </div>
    </div>
</div>
