<?php
// Name: Addy Maame Ama Boakyewaa
// ID: 22453702
// Question 2
declare(strict_types=1);


require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-12-31");
$milk = new FoodItem("Fresh Milk", 25.00, "FD-002", "2026-01-10");
$tv = new Electronicitem("Samsung TV", 3500.00, "EL-001", 24);
$phone = new SmartPhone("iPhone 15", 8500.00, "SP-001", 12, 256);

echo $rice->getSummary() . PHP_EOL;
echo $milk->getSummary() . PHP_EOL;
echo $tv->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo "Rice expired? " . ($rice->isExpired("2026-06-01") ? "Yes" : "No") . PHP_EOL;
echo "Milk expired? " . ($milk->isExpired("2026-06-01") ? "Yes" : "No") . PHP_EOL;

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . PHP_EOL;

var_dump($phone instanceof Product);
echo "Parent of SmartPhone: " . get_parent_class($phone) . PHP_EOL;