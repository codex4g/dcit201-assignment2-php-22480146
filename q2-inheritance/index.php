<?php
// Name: Ntremah Prince Obeng
// Student ID: 22480146
// Question: 2-Inheritance

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "QUESTION 2: INHERITANCE\n";

$expiredFood = new FoodItem("Yoghurt", 18.50, "FD-001", "2025-01-10");
$freshFood = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-002", "2027-12-31");
$laptop = new ElectronicItem("Laptop", 6500.00, "EL-001", 24);
$phone = new SmartPhone("Samsung Galaxy", 5200.00, "EL-002", 12, 256);

$today = date('Y-m-d');

echo $expiredFood->getSummary() . PHP_EOL;
echo $freshFood->getSummary() . PHP_EOL;
echo $laptop->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo "Yoghurt expired? " . ($expiredFood->isExpired($today) ? "Yes" : "No") . PHP_EOL;
echo "Rice expired? " . ($freshFood->isExpired($today) ? "Yes" : "No") . PHP_EOL;

$phone->applyDiscount(10);
echo "Phone after 10% discount: " . $phone->getSummary() . PHP_EOL;

echo "SmartPhone is a Product? " . ($phone instanceof Product ? "Yes" : "No") . PHP_EOL;
echo "SmartPhone parent class: " . get_parent_class($phone) . PHP_EOL;
