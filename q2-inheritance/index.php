<?php
// Name: Reginald Kissiedu | Student ID: 22477281 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/products.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 18.5, "FD-002", "2026-11-15");
$kettle = new ElectronicItem("Electric Kettle", 150, "EL-001", 12);
$phone = new SmartPhone("Galaxy A15", 2200, "PH-001", 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = date('Y-m-d');
foreach ([$rice, $milk] as $food) {
    echo "{$food->getSku()} expired? " . ($food->isExpired($today) ? "Yes" : "No") . PHP_EOL;
}

$phone->applyDiscount(10);
echo "After 10% discount: {$phone->getSummary()}" . PHP_EOL;

echo "Phone is a Product? " . ($phone instanceof Product ? "Yes" : "No") . PHP_EOL;

$class = get_class($phone);
while ($parent = get_parent_class($class)) {
    echo "$class extends $parent" . PHP_EOL;
    $class = $parent;
}
