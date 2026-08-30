<?php
$pageTitle = 'Home';
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/navbar.php';

$categories = get_categories();
$offers = get_today_offers();
$bestsellers = get_bestsellers(8);
?>

<main class="container px-3 px-md-4 mx-auto" style="max-width: 1000px; padding-top: 75px; padding-bottom: 90px;">
    <!-- Large Rounded Pill Search Bar -->
    <div class="kk-search-wrapper" id="global-search-container">
        <form id="global-search-form" action="<?= base_url('search.php') ?>" method="GET" class="kk-search-form">
            <span class="material-symbols-outlined kk-search-icon">search</span>
            <input 
                id="global-search-input"
                name="q" 
                type="text" 
                placeholder="Search for fresh fruits, vegetables, milk, snacks..." 
                autocomplete="off"
                class="kk-search-input"
            />
            <button type="button" class="kk-search-clear" id="global-search-clear">
                <span class="material-symbols-outlined" style="font-size: 18px;">close</span>
            </button>
        </form>
        <!-- Auto-Suggest Dropdown -->
        <div id="search-autocomplete-dropdown" class="kk-search-dropdown"></div>
    </div>

    <!-- Original Rich Stitch Hero Banner -->
    <div class="kk-hero-banner">
        <img class="kk-hero-bg-art d-none d-sm-block" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDpxgL1ToGbMO19_IK-ubK4vQxyiIWChHahVMWYn3V4Xqra3yk5NPCdVFqiVsnGMB9vKbSHS9pp8Sv9i_gD5gcU-6FecKj3oPJwZsF8RHNv5U9dZ9BGUKXK0MCvuKGYhN2_FIA8CFoss2QyrpuvjAYCktpWylj606A-gUJw85CyIOdQV0hP3J1qy3AswDMpdkQvena82OTqsscRK5nLLNOoKOJo1ujto8MAR2uu-xEsAELulsPlljk" alt="Fresh Groceries Artwork" />
        
        <div class="kk-hero-content">
            <div class="kk-hero-badge">
                <span class="material-symbols-outlined" style="font-size: 14px;">bolt</span>
                <span>10-MIN EXPRESS DELIVERY</span>
            </div>
            <h1 class="kk-hero-title">Fresh groceries.<br/>Delivered in minutes.</h1>
            <p class="kk-hero-subtitle d-none d-sm-block">Farm-fresh produce, dairy, bakery & daily staples delivered right to your door.</p>
            <a href="<?= base_url('shop.php') ?>" class="kk-hero-btn">
                <span>Shop Now</span>
                <span class="material-symbols-outlined" style="font-size: 16px;">arrow_forward</span>
            </a>
        </div>
    </div>

    <!-- Categories Grid -->
    <section class="mb-4">
        <div class="kk-section-header">
            <h2 class="kk-section-title">Shop by Category</h2>
            <a href="<?= base_url('shop.php') ?>" class="kk-section-link">View All Categories &rarr;</a>
        </div>
        
        <div class="kk-categories-grid">
            <?php foreach ($categories as $cat): ?>
                <?php include __DIR__ . '/components/category-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Today's Offers Section -->
    <section class="mb-4">
        <div class="kk-section-header">
            <h2 class="kk-section-title">Today's Mega Offers</h2>
            <a href="<?= base_url('shop.php') ?>" class="kk-section-link">See All Deals &rarr;</a>
        </div>
        
        <div class="kk-offers-scroll no-scrollbar">
            <!-- Offer Card 1: Fruits & Veggies -->
            <a href="<?= base_url('category.php?slug=fruits-veg') ?>" class="kk-offer-card offer-amber">
                <span class="kk-offer-tag">FLAT 20% OFF</span>
                <h3 class="kk-offer-title">Farm Fresh<br/>Vegetables</h3>
                <img class="kk-offer-bg-img" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCaU8ibyQ3SSekXjwxToVoN1a_9febk5NV5R4iB1EPVvj4KoppHc5sYCCOOQYReQhq0BmKjLqInpD81wZvS3LulsRPIusDuRs_jYTzBuJa0izwrYKkt-TQvHKVfWPpYZhgFVYstKqJUcZsIHVWrg6gYD67b6e_W11gm0AWyzWYti13ngRCRYQF0_33CSCkUZj0RZl3yGDgd6SvgoOmrYSQjfyv2aoZ-wze3AiaFbQiNrb8fi5kRmj8" alt="Vegetables Offer" />
            </a>

            <!-- Offer Card 2: Dairy & Eggs -->
            <a href="<?= base_url('category.php?slug=dairy') ?>" class="kk-offer-card offer-blue">
                <span class="kk-offer-tag" style="background-color: var(--color-primary); color: #ffffff;">BUY 1 GET 1</span>
                <h3 class="kk-offer-title">Fresh Dairy &<br/>Morning Milk</h3>
                <img class="kk-offer-bg-img" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDC-gY7h46Y-5Dk8f1_0x0U71jEa09K6xXjUqI2M8r9O9N9uG0l7A1D5bC6F2G1H4J6K3L4M5N7O1P9Q3R6S2T8U7V1W" alt="Dairy Offer" onerror="this.style.display='none'" />
            </a>

            <!-- Offer Card 3: Snacks & Beverages -->
            <a href="<?= base_url('category.php?slug=snacks') ?>" class="kk-offer-card offer-green">
                <span class="kk-offer-tag" style="background-color: #003e1c; color: #5cdf86;">UP TO 30% OFF</span>
                <h3 class="kk-offer-title">Weekend Crunch<br/>& Cold Drinks</h3>
                <img class="kk-offer-bg-img" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCaU8ibyQ3SSekXjwxToVoN1a_9febk5NV5R4iB1EPVvj4KoppHc5sYCCOOQYReQhq0BmKjLqInpD81wZvS3LulsRPIusDuRs_jYTzBuJa0izwrYKkt-TQvHKVfWPpYZhgFVYstKqJUcZsIHVWrg6gYD67b6e_W11gm0AWyzWYti13ngRCRYQF0_33CSCkUZj0RZl3yGDgd6SvgoOmrYSQjfyv2aoZ-wze3AiaFbQiNrb8fi5kRmj8" alt="Snacks Offer" />
            </a>
        </div>
    </section>

    <!-- Best Sellers Section -->
    <section class="mb-4">
        <div class="kk-section-header">
            <h2 class="kk-section-title">Best Sellers</h2>
            <a href="<?= base_url('shop.php') ?>" class="kk-section-link">View All (<?= count($bestsellers) ?>+) &rarr;</a>
        </div>

        <div class="kk-product-grid">
            <?php foreach ($bestsellers as $product): ?>
                <?php include __DIR__ . '/components/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<!-- Reusable Location Selection Modal -->
<?php require_once __DIR__ . '/components/location-modal.php'; ?>

<?php require_once __DIR__ . '/footer.php'; ?>
