<?php
/**
 * KK Store - Database Handler (PDO)
 * Supports MySQL with graceful SQLite automatic bootstrap fallback
 */

require_once __DIR__ . '/config.php';

class Database {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            try {
                // Try connecting to MySQL first
                $dsn = sprintf(
                    'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                    DB_HOST,
                    DB_PORT,
                    DB_NAME,
                    DB_CHARSET
                );
                
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                    PDO::ATTR_TIMEOUT            => 2,
                ];

                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // Fallback to embedded SQLite database for local/preview execution without MySQL server
                $sqlitePath = __DIR__ . '/kk_store.sqlite';
                $isNew = !file_exists($sqlitePath);
                
                self::$instance = new PDO('sqlite:' . $sqlitePath, null, null, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);

                if ($isNew || filesize($sqlitePath) < 100) {
                    self::bootstrapSQLite(self::$instance);
                }
            }
        }
        return self::$instance;
    }

    private static function bootstrapSQLite(PDO $pdo): void {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                password TEXT NOT NULL,
                phone TEXT,
                address TEXT,
                role TEXT DEFAULT 'customer',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS categories (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                slug TEXT NOT NULL UNIQUE,
                icon TEXT NOT NULL DEFAULT 'shopping_basket',
                description TEXT,
                status INTEGER DEFAULT 1,
                sort_order INTEGER DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS products (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                category_id INTEGER NOT NULL,
                name TEXT NOT NULL,
                slug TEXT NOT NULL UNIQUE,
                unit TEXT NOT NULL,
                price REAL NOT NULL,
                original_price REAL,
                discount_percent INTEGER DEFAULT 0,
                stock INTEGER NOT NULL DEFAULT 50,
                image_url TEXT NOT NULL,
                description TEXT,
                is_bestseller INTEGER DEFAULT 0,
                is_offer INTEGER DEFAULT 0,
                offer_tag TEXT,
                status INTEGER DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS orders (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                order_number TEXT NOT NULL UNIQUE,
                user_id INTEGER,
                customer_name TEXT NOT NULL,
                customer_phone TEXT NOT NULL,
                delivery_address TEXT NOT NULL,
                subtotal REAL NOT NULL,
                discount REAL DEFAULT 0,
                delivery_fee REAL DEFAULT 20,
                delivery_tip REAL DEFAULT 0,
                total_amount REAL NOT NULL,
                payment_method TEXT DEFAULT 'Online Payment',
                payment_status TEXT DEFAULT 'paid',
                order_status TEXT DEFAULT 'placed',
                placed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                estimated_delivery TEXT DEFAULT '15 mins',
                rider_name TEXT DEFAULT 'Ramesh Kumar',
                rider_phone TEXT DEFAULT '+91 98765 43210',
                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS order_items (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                order_id INTEGER NOT NULL,
                product_id INTEGER,
                product_name TEXT NOT NULL,
                unit TEXT DEFAULT '',
                price REAL NOT NULL,
                quantity INTEGER NOT NULL DEFAULT 1,
                total REAL NOT NULL
            );

            CREATE TABLE IF NOT EXISTS settings (
                key TEXT PRIMARY KEY,
                value TEXT NOT NULL
            );
        ");

        // Seed default users
        $hashed = password_hash('admin123', PASSWORD_BCRYPT);
        $userHash = password_hash('user123', PASSWORD_BCRYPT);

        $pdo->exec("
            INSERT OR IGNORE INTO users (id, name, email, password, phone, address, role) VALUES
            (1, 'Store Manager', 'admin@kkstore.com', '{$hashed}', '+91 9876500000', 'KK Store Admin Hub, Marathahalli, Bengaluru', 'admin'),
            (2, 'Babu Kishore', 'user@example.com', '{$userHash}', '+91 9876543210', 'Flat 302, Sai Garden, Marathahalli, Bengaluru 560037', 'customer');

            INSERT OR IGNORE INTO categories (id, name, slug, icon, description, sort_order) VALUES
            (1, 'Groceries', 'groceries', 'shopping_basket', 'Staples, pulses, oils, flour & daily kitchen needs', 1),
            (2, 'Fruits & Veg', 'fruits-veg', 'nutrition', 'Farm-fresh fruits and crisp organic vegetables', 2),
            (3, 'Dairy', 'dairy', 'water_drop', 'Fresh milk, butter, cheese, curd and paneer', 3),
            (4, 'Eggs', 'eggs', 'egg', 'Farm fresh, organic and brown eggs', 4),
            (5, 'Snacks', 'snacks', 'bakery_dining', 'Biscuits, chips, namkeen and bakery items', 5),
            (6, 'Beverages', 'beverages', 'local_cafe', 'Tea, premium coffee, fresh juices and drinks', 6),
            (7, 'Personal Care', 'personal-care', 'spa', 'Soaps, skin care, oral care and essentials', 7),
            (8, 'Home Care', 'home-care', 'cleaning_services', 'Cleaners, detergents and paper products', 8);

            INSERT OR IGNORE INTO products (id, category_id, name, slug, unit, price, original_price, discount_percent, stock, image_url, description, is_bestseller, is_offer, offer_tag) VALUES
            (1, 3, 'Fresh Full Cream Milk', 'fresh-full-cream-milk', '500 ml', 32.00, 35.00, 8, 120, 'https://lh3.googleusercontent.com/aida-public/AB6AXuBhYNVNC1_tZ2rLhEW8ejTKiP6aDKJqs8jPqV9iDbeEmsJuOlj8WGdDt-uxf-QcyjpD_IXxiRrBQ-7OowJNlNQ1tSFDQYW6fmSzQAWbqI1W7ZXoddl8QZprlIeiqBiI5GdXGfakK6dPh7aSyRO0CycsHNnbQbw482Q5wRD8Ym6QNFe1sqVs__4zGf8yf4fil3R22Pnwzy3PXvGaM-kxzcHHG4TYnKj1fwDSf5N_cjPI-9EiA4XEls0', 'Pasteurized and homogenized fresh full cream milk rich in calcium and essential vitamins.', 1, 0, NULL),
            (2, 5, 'Whole Wheat Bread', 'whole-wheat-bread', '400 g', 45.00, 50.00, 10, 85, 'https://lh3.googleusercontent.com/aida-public/AB6AXuBeUqe3-dp0VqJ-oncYLUXtJDl6PxiYkNnxCdf1jl2JNy9eAleg1oJNtNkbo4fUJXS6g8pdykmjt53GxIxsLuDn_BUZXGV_iJeGdmlSCCZhBhN8ra5YFUC7qytJsQclL3kA_1rfKQOAazqaey9RPi4ooO1xIyrLziQy3J-zYKQ4ixHJxFSLpSHSE6y1Io-2tUMtMJFkpWnV7UBLVvPgLtfKl14uHvKb0upuREO6wN87lLlhCzlnwcA', 'Soft, healthy, high-fiber 100% whole wheat bread loaf baked fresh daily.', 1, 0, NULL),
            (3, 3, 'Farm Fresh Organic Milk', 'farm-fresh-organic-milk', '1 Ltr', 75.00, 85.00, 12, 95, 'https://lh3.googleusercontent.com/aida-public/AB6AXuC4Xomo-CGXTyRQ8dPoM9Blc6u-W--pXiL_WR2CW7DEEJyLU942Rf8Kzb1PVz78GaR_3A7yhiocwxLcKngSv73ib7J-QiyuEMqzrNEfZ1b8IFQWmqOb6hY5EtE2ijObsFFJ4via7DUPEXGRGympt5mXPTbcKQHuuzKN1cyVn7qYHhKoN3itnjLduggucN2dL_9N_zSTZJZcX-qKT-iFXKjdtWfVnfmq1X0PRx7R2Xl24YrrdfYmQCk', 'Pure organic whole milk sourced directly from grass-fed cows with zero preservatives.', 1, 1, 'BUY 1 GET 1'),
            (4, 2, 'Farm Fresh Hybrid Tomatoes', 'farm-fresh-hybrid-tomatoes', '1 kg', 38.00, 48.00, 20, 140, 'https://images.unsplash.com/photo-1546470427-e26264be0b11?auto=format&fit=crop&w=400&q=80', 'Juicy, farm fresh red tomatoes packed with rich lycopene and great flavor.', 0, 1, 'FLAT 20% OFF'),
            (5, 2, 'Fresh Alphonso Mangoes', 'fresh-alphonso-mangoes', '1 kg (approx. 4 pcs)', 180.00, 220.00, 18, 60, 'https://images.unsplash.com/photo-1553279768-865429fa0078?auto=format&fit=crop&w=400&q=80', 'Sweet, aromatic premium Alphonso mangoes handpicked for maximum sweetness.', 1, 0, NULL),
            (6, 2, 'Organic Crunchy Carrots', 'organic-crunchy-carrots', '500 g', 28.00, 35.00, 20, 90, 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?auto=format&fit=crop&w=400&q=80', 'Crisp, bright orange carrots packed with beta-carotene and vitamins.', 0, 1, 'FLAT 20% OFF'),
            (7, 3, 'Fresh Malai Paneer', 'fresh-malai-paneer', '200 g', 85.00, 95.00, 10, 75, 'https://images.unsplash.com/photo-1631452180519-c014fe946bc7?auto=format&fit=crop&w=400&q=80', 'Soft, melt-in-mouth cottage cheese crafted from pure pasteurized cow milk.', 1, 0, NULL),
            (8, 4, 'Farm Fresh Organic Eggs', 'farm-fresh-organic-eggs', 'Pack of 6', 54.00, 60.00, 10, 110, 'https://images.unsplash.com/photo-1582722872445-44dc5f7e3c8f?auto=format&fit=crop&w=400&q=80', 'Nutrient-rich brown table eggs from free-range hens with high protein content.', 1, 0, NULL),
            (9, 1, 'Premium Basmati Rice (Aged)', 'premium-basmati-rice', '1 kg', 125.00, 145.00, 14, 80, 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&w=400&q=80', 'Long grain aromatic aged basmati rice for royal biryanis and everyday luxury dining.', 0, 0, NULL),
            (10, 6, 'Arabica Roast Filter Coffee', 'arabica-roast-filter-coffee', '200 g', 160.00, 180.00, 11, 45, 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=400&q=80', 'Authentic South Indian chicory blend filter coffee with deep aroma and crema.', 0, 0, NULL),
            (11, 7, 'Herbal Aloe Vera Hand Wash', 'herbal-aloe-vera-hand-wash', '250 ml', 99.00, 120.00, 17, 70, 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=400&q=80', 'Germ-defense moisturizing hand soap infused with natural aloe vera extract.', 0, 0, NULL),
            (12, 8, 'Citrus Eco Floor Cleaner', 'citrus-eco-floor-cleaner', '1 Ltr', 125.00, 150.00, 16, 50, 'https://images.unsplash.com/photo-1585670149967-b4f4da88cc9f?auto=format&fit=crop&w=400&q=80', 'Powerful stain and bacteria remover leaving a fresh sparkling citrus fragrance.', 0, 0, NULL);

            INSERT OR IGNORE INTO orders (id, order_number, user_id, customer_name, customer_phone, delivery_address, subtotal, discount, delivery_fee, delivery_tip, total_amount, payment_method, payment_status, order_status, placed_at, estimated_delivery, rider_name, rider_phone) VALUES
            (1, 'KK100201', 2, 'Babu Kishore', '+91 9876543210', 'Flat 302, Sai Garden, Marathahalli, Bengaluru 560037', 365.00, 32.00, 0.00, 20.00, 353.00, 'Online Payment', 'paid', 'out_for_delivery', '2026-08-29 10:45:00', '15 mins', 'Ramesh Kumar', '+91 98765 43210'),
            (2, 'KK100200', 2, 'Babu Kishore', '+91 9876543210', 'Flat 302, Sai Garden, Marathahalli, Bengaluru 560037', 1280.00, 60.00, 0.00, 20.00, 1240.00, 'Online Payment', 'paid', 'delivered', '2026-08-29 10:30:00', 'Delivered', 'Suresh Patel', '+91 98111 22334'),
            (3, 'KK100199', 2, 'Babu Kishore', '+91 9876543210', 'Flat 302, Sai Garden, Marathahalli, Bengaluru 560037', 89.00, 0.00, 20.00, 0.00, 89.00, 'Cash on Delivery', 'pending', 'cancelled', '2026-08-29 10:15:00', 'Cancelled', 'Rajesh N', '+91 99000 11223');

            INSERT OR IGNORE INTO order_items (id, order_id, product_id, product_name, unit, price, quantity, total) VALUES
            (1, 1, 3, 'Farm Fresh Organic Milk', '1 Ltr', 75.00, 2, 150.00),
            (2, 1, 2, 'Whole Wheat Bread', '400 g', 45.00, 1, 45.00),
            (3, 1, 5, 'Fresh Alphonso Mangoes', '1 kg', 180.00, 1, 180.00),
            (4, 2, 9, 'Premium Basmati Rice', '1 kg', 125.00, 4, 500.00),
            (5, 2, 7, 'Fresh Malai Paneer', '200 g', 85.00, 4, 340.00),
            (6, 2, 10, 'Arabica Roast Filter Coffee', '200 g', 160.00, 2, 320.00),
            (7, 2, 8, 'Farm Fresh Organic Eggs', 'Pack of 6', 54.00, 2, 108.00),
            (8, 3, 1, 'Fresh Full Cream Milk', '500 ml', 32.00, 2, 64.00),
            (9, 3, 6, 'Organic Crunchy Carrots', '500 g', 28.00, 1, 28.00);

            INSERT OR IGNORE INTO settings (key, value) VALUES
            ('store_name', 'KK Store'),
            ('delivery_fee', '20'),
            ('free_delivery_above', '500'),
            ('support_phone', '+91 80 4000 5000'),
            ('support_email', 'support@kkstore.com'),
            ('store_location', 'Marathahalli, Bengaluru');
        ");
    }
}

function db(): PDO {
    return Database::getConnection();
}
