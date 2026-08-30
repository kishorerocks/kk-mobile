<?php
/**
 * KK STORE - 5-Image Promotional Hero Carousel
 * Responsive, Bootstrap 5 Carousel with Autoplay, Indicators, and CTAs
 */
?>
<section class="kk-hero-carousel-section mb-4 mb-lg-5">
    <div id="kkHomePromoCarousel" class="carousel slide carousel-fade shadow-sm rounded-4 overflow-hidden" data-bs-ride="carousel" data-bs-interval="4500">
        
        <!-- Indicators (5 Slides) -->
        <div class="carousel-indicators mb-2 mb-md-3">
            <button type="button" data-bs-target="#kkHomePromoCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1 - Fresh Fruits & Veg"></button>
            <button type="button" data-bs-target="#kkHomePromoCarousel" data-bs-slide-to="1" aria-label="Slide 2 - Pure Dairy & Eggs"></button>
            <button type="button" data-bs-target="#kkHomePromoCarousel" data-bs-slide-to="2" aria-label="Slide 3 - Snacks & Drinks"></button>
            <button type="button" data-bs-target="#kkHomePromoCarousel" data-bs-slide-to="3" aria-label="Slide 4 - Monthly Groceries & Rice"></button>
            <button type="button" data-bs-target="#kkHomePromoCarousel" data-bs-slide-to="4" aria-label="Slide 5 - Bakery & Breakfast"></button>
        </div>

        <!-- Carousel Slides Inner -->
        <div class="carousel-inner">
            
            <!-- Slide 1: Fresh Vegetables & Fruits -->
            <div class="carousel-item active" style="background: linear-gradient(135deg, #004d25 0%, #00783c 60%, #15803d 100%);">
                <div class="row g-0 align-items-center min-vh-25 py-4 py-md-5 px-4 px-md-5">
                    <div class="col-12 col-md-7 text-white z-1 py-2 pe-md-4">
                        <span class="badge bg-warning text-dark fw-black px-3 py-1.5 rounded-pill mb-2 mb-md-3" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                            FLAT 20% OFF &bull; FARM FRESH
                        </span>
                        <h1 class="display-6 fw-black mb-2 text-white lh-sm">
                            Farm-Fresh Vegetables & Crisp Organic Fruits
                        </h1>
                        <p class="text-white-50 small fs-6 mb-4 d-none d-sm-block" style="max-width: 480px;">
                            Harvested fresh at dawn from certified regional farms. No cold storage, 100% natural, delivered in 10 minutes.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= base_url('category.php?slug=fruits-veg') ?>" class="btn btn-light fw-black px-4 py-2.5 rounded-pill shadow-sm text-dark d-flex align-items-center gap-2">
                                <span>Shop Fresh Fruits & Veg</span>
                                <span class="material-symbols-outlined fs-5">arrow_forward</span>
                            </a>
                            <a href="<?= base_url('shop.php?filter=offers') ?>" class="btn btn-outline-light fw-bold px-3 py-2.5 rounded-pill d-none d-md-inline-block">
                                View Deals
                            </a>
                        </div>
                    </div>
                    <div class="col-12 col-md-5 text-center d-none d-md-block">
                        <img src="https://images.unsplash.com/photo-1610348725531-843dff563e2c?auto=format&fit=crop&w=600&q=80" alt="Fresh Vegetables" class="img-fluid rounded-4 shadow-lg object-fit-cover" style="max-height: 260px; width: 100%; border: 3px solid rgba(255,255,255,0.2);" onerror="this.src='https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=600&q=80';">
                    </div>
                </div>
            </div>

            <!-- Slide 2: Dairy & Farm Fresh Eggs -->
            <div class="carousel-item" style="background: linear-gradient(135deg, #0b3b60 0%, #1565c0 60%, #1e88e5 100%);">
                <div class="row g-0 align-items-center min-vh-25 py-4 py-md-5 px-4 px-md-5">
                    <div class="col-12 col-md-7 text-white z-1 py-2 pe-md-4">
                        <span class="badge bg-warning text-dark fw-black px-3 py-1.5 rounded-pill mb-2 mb-md-3" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                            BUY 1 GET 1 &bull; MORNING DAIRY
                        </span>
                        <h2 class="display-6 fw-black mb-2 text-white lh-sm">
                            Pure Country Milk, Malai Paneer & Organic Eggs
                        </h2>
                        <p class="text-white-50 small fs-6 mb-4 d-none d-sm-block" style="max-width: 480px;">
                            Start your family's morning with pure, unadulterated cow milk, artisanal cottage cheese, and nutrient-dense brown eggs.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= base_url('category.php?slug=dairy') ?>" class="btn btn-warning fw-black px-4 py-2.5 rounded-pill shadow-sm text-dark d-flex align-items-center gap-2">
                                <span>Shop Morning Dairy</span>
                                <span class="material-symbols-outlined fs-5">arrow_forward</span>
                            </a>
                            <a href="<?= base_url('category.php?slug=eggs') ?>" class="btn btn-outline-light fw-bold px-3 py-2.5 rounded-pill d-none d-md-inline-block">
                                Fresh Eggs
                            </a>
                        </div>
                    </div>
                    <div class="col-12 col-md-5 text-center d-none d-md-block">
                        <img src="https://images.unsplash.com/photo-1528750997573-59b89d56f4f7?auto=format&fit=crop&w=600&q=80" alt="Dairy Products" class="img-fluid rounded-4 shadow-lg object-fit-cover" style="max-height: 260px; width: 100%; border: 3px solid rgba(255,255,255,0.2);">
                    </div>
                </div>
            </div>

            <!-- Slide 3: Snacks & Beverages -->
            <div class="carousel-item" style="background: linear-gradient(135deg, #4a148c 0%, #7b1fa2 60%, #9c27b0 100%);">
                <div class="row g-0 align-items-center min-vh-25 py-4 py-md-5 px-4 px-md-5">
                    <div class="col-12 col-md-7 text-white z-1 py-2 pe-md-4">
                        <span class="badge bg-warning text-dark fw-black px-3 py-1.5 rounded-pill mb-2 mb-md-3" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                            UP TO 30% OFF &bull; CRUNCH & CHILL
                        </span>
                        <h2 class="display-6 fw-black mb-2 text-white lh-sm">
                            Weekend Snacks, Namkeen & Chilled Soft Drinks
                        </h2>
                        <p class="text-white-50 small fs-6 mb-4 d-none d-sm-block" style="max-width: 480px;">
                            Crunchy potato chips, spicy roasted mixtures, cookies, juices, and cold sodas delivered chilled in 10 minutes.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= base_url('category.php?slug=snacks') ?>" class="btn btn-light fw-black px-4 py-2.5 rounded-pill shadow-sm text-dark d-flex align-items-center gap-2">
                                <span>Explore Snacks & Drinks</span>
                                <span class="material-symbols-outlined fs-5">arrow_forward</span>
                            </a>
                            <a href="<?= base_url('category.php?slug=beverages') ?>" class="btn btn-outline-light fw-bold px-3 py-2.5 rounded-pill d-none d-md-inline-block">
                                Cold Beverages
                            </a>
                        </div>
                    </div>
                    <div class="col-12 col-md-5 text-center d-none d-md-block">
                        <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=600&q=80" alt="Snacks and Drinks" class="img-fluid rounded-4 shadow-lg object-fit-cover" style="max-height: 260px; width: 100%; border: 3px solid rgba(255,255,255,0.2);">
                    </div>
                </div>
            </div>

            <!-- Slide 4: Monthly Groceries & Staples -->
            <div class="carousel-item" style="background: linear-gradient(135deg, #7c2d12 0%, #c2410c 60%, #ea580c 100%);">
                <div class="row g-0 align-items-center min-vh-25 py-4 py-md-5 px-4 px-md-5">
                    <div class="col-12 col-md-7 text-white z-1 py-2 pe-md-4">
                        <span class="badge bg-warning text-dark fw-black px-3 py-1.5 rounded-pill mb-2 mb-md-3" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                            MONTHLY RATION &bull; BIG BASKET SAVINGS
                        </span>
                        <h2 class="display-6 fw-black mb-2 text-white lh-sm">
                            Royal Basmati Rice, Unpolished Dals & Pure Oils
                        </h2>
                        <p class="text-white-50 small fs-6 mb-4 d-none d-sm-block" style="max-width: 480px;">
                            Restock your kitchen with top-grade grains, aromatic aged basmati, cold-pressed sunflower oils, and authentic whole spices.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= base_url('category.php?slug=groceries') ?>" class="btn btn-warning fw-black px-4 py-2.5 rounded-pill shadow-sm text-dark d-flex align-items-center gap-2">
                                <span>Shop Kitchen Staples</span>
                                <span class="material-symbols-outlined fs-5">arrow_forward</span>
                            </a>
                            <a href="<?= base_url('shop.php') ?>" class="btn btn-outline-light fw-bold px-3 py-2.5 rounded-pill d-none d-md-inline-block">
                                All Categories
                            </a>
                        </div>
                    </div>
                    <div class="col-12 col-md-5 text-center d-none d-md-block">
                        <img src="https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=600&q=80" alt="Rice and Grains" class="img-fluid rounded-4 shadow-lg object-fit-cover" style="max-height: 260px; width: 100%; border: 3px solid rgba(255,255,255,0.2);">
                    </div>
                </div>
            </div>

            <!-- Slide 5: Daily Bakery & Filter Coffee -->
            <div class="carousel-item" style="background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 60%, #3b82f6 100%);">
                <div class="row g-0 align-items-center min-vh-25 py-4 py-md-5 px-4 px-md-5">
                    <div class="col-12 col-md-7 text-white z-1 py-2 pe-md-4">
                        <span class="badge bg-warning text-dark fw-black px-3 py-1.5 rounded-pill mb-2 mb-md-3" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                            OVEN FRESH &bull; MORNING DISPATCH
                        </span>
                        <h2 class="display-6 fw-black mb-2 text-white lh-sm">
                            100% Whole Wheat Bread & Arabica Roast Coffee
                        </h2>
                        <p class="text-white-50 small fs-6 mb-4 d-none d-sm-block" style="max-width: 480px;">
                            Breads baked fresh every 4 hours, garlic toast, cookies, and traditional South Indian filter coffee blend for the best breakfast.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= base_url('shop.php') ?>" class="btn btn-light fw-black px-4 py-2.5 rounded-pill shadow-sm text-dark d-flex align-items-center gap-2">
                                <span>Order Breakfast Essentials</span>
                                <span class="material-symbols-outlined fs-5">arrow_forward</span>
                            </a>
                            <a href="<?= base_url('category.php?slug=beverages') ?>" class="btn btn-outline-light fw-bold px-3 py-2.5 rounded-pill d-none d-md-inline-block">
                                Filter Coffee
                            </a>
                        </div>
                    </div>
                    <div class="col-12 col-md-5 text-center d-none d-md-block">
                        <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80" alt="Bakery and Bread" class="img-fluid rounded-4 shadow-lg object-fit-cover" style="max-height: 260px; width: 100%; border: 3px solid rgba(255,255,255,0.2);">
                    </div>
                </div>
            </div>

        </div>

        <!-- Carousel Controls (Previous / Next) -->
        <button class="carousel-control-prev" type="button" data-bs-target="#kkHomePromoCarousel" data-bs-slide="prev" aria-label="Previous Slide">
            <span class="carousel-control-prev-icon p-3 bg-dark bg-opacity-25 rounded-circle" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#kkHomePromoCarousel" data-bs-slide="next" aria-label="Next Slide">
            <span class="carousel-control-next-icon p-3 bg-dark bg-opacity-25 rounded-circle" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>
