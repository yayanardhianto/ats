<?php

// Script to drop all e-commerce related tables in correct order
$pdo = new PDO('mysql:host=localhost;dbname=ats', 'root', 'root');

// Disable foreign key checks temporarily
$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

$tables = [
    // Drop tables with foreign keys first
    'favorite_product_user',
    'product_reviews', 
    'product_images',
    'product_translations',
    'product_category_translations',
    'order_addresses',
    'coupon_histories',
    'refund_requests',
    'subscription_plan_translations',
    
    // Then drop main tables
    'products',
    'product_categories', 
    'orders',
    'subscription_plans'
];

echo "Dropping all e-commerce tables...\n";

foreach($tables as $table) {
    try {
        $pdo->exec("DROP TABLE IF EXISTS `$table`");
        echo "✅ Dropped table: $table\n";
    } catch (Exception $e) {
        echo "❌ Error dropping table $table: " . $e->getMessage() . "\n";
    }
}

// Re-enable foreign key checks
$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

echo "\n✅ All e-commerce tables have been dropped!\n";
