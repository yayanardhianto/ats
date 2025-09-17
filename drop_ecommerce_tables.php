<?php

// Script to drop e-commerce related tables
$pdo = new PDO('mysql:host=localhost;dbname=ats', 'root', 'root');

$tables = [
    'basic_payments',
    'coupons', 
    'multi_currencies',
    'order_products',
    'orders',
    'products',
    'shipping_method_translations',
    'shipping_methods'
];

echo "Dropping e-commerce tables...\n";

foreach($tables as $table) {
    try {
        $pdo->exec("DROP TABLE IF EXISTS `$table`");
        echo "✅ Dropped table: $table\n";
    } catch (Exception $e) {
        echo "❌ Error dropping table $table: " . $e->getMessage() . "\n";
    }
}

echo "\n✅ All e-commerce tables have been dropped!\n";
