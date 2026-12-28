//Calvin Tetteh Quarshie 
// 22451692
//Question 2: Inheritance


<?php

require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

echo "CAMPUS SHOP PRODUCTS\n";
echo "====================\n\n";

$today = date('Y-m-d');

// Create two food items
$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-12-20"
);

$food2 = new FoodItem(
    "Milk Powder",
    85.00,
    "FD-002",
    "2027-06-30"
);

// Create an electronic item
$electronic = new ElectronicItem(
    "Laptop",
    4500.00,
    "EL-001",
    12
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy",
    3500.00,
    "SP-001",
    24,
    256
);

echo "FOOD ITEMS\n";

echo $food1->getSummary() . "\n";
echo "Expired: " . ($food1->isExpired($today) ? "Yes" : "No") . "\n\n";

echo $food2->getSummary() . "\n";
echo "Expired: " . ($food2->isExpired($today) ? "Yes" : "No") . "\n\n";

echo "ELECTRONIC ITEM\n";
echo $electronic->getSummary() . "\n\n";

echo "SMARTPHONE\n";
echo $phone->getSummary() . "\n\n";

// Apply discount to the smartphone
echo "SMARTPHONE AFTER 10% DISCOUNT\n";

$phone->applyDiscount(10);

echo $phone->getSummary() . "\n\n";

// Test inheritance
echo "INHERITANCE TEST\n";

echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "Parent class of SmartPhone: ";
echo get_parent_class($phone) . "\n";
