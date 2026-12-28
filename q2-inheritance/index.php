<?php
declare(strict_types=1);
//Name: Boabeng Ophelia
//Student ID: 22485603
//Question 2: Inheritance (index.php)
require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';
$today = "2026-12-28";
$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 15.50, "FD-002", "2026-11-01");
$speaker = new ElectronicItem("Bluetooth Speaker", 250.00, "EL-001", 12);
$phone = new SmartPhone("Galaxy A15", 2200.00, "EL-002", 24, 128);
echo "--- Summaries ---" . PHP_EOL;
echo $rice->getSummary() . PHP_EOL;
echo $milk->getSummary() . PHP_EOL;
echo $speaker->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;
echo PHP_EOL;
echo "---Expiry check (today is " . $today . ")---". PHP_EOL;
echo "Rice expired? " . ($rice->isExpired($today) ? "yes" : "no") . PHP_EOL;
echo "Milk expired? " . ($milk->isExpired($today) ? "yes" : "no") . PHP_EOL;
echo PHP_EOL;
echo "--- Discount of 10 percent on the phone ---" . PHP_EOL;
$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;
echo PHP_EOL;
echo "--- Inheritance checks ---" , PHP_EOL;
echo "Phone instanceof SmartPhone:" . ($phone instanceof SmartPhone ? "yes" : "no") . PHP_EOL;
echo "Phone instanceof ElectronicItem:" . ($phone instanceof ElectronicItem ? "yes" : "no") . PHP_EOL;
echo "Phone instanceof Product:" . ($phone instanceof Product ? "yes" : "no") . PHP_EOL;
echo "Parent of SmartPhone:" . get_parent_class($phone) . PHP_EOL;
echo "Parent of ElectronicItem:" . get_parent_class(get_parent_class($phone)) . PHP_EOL;
