
<?php

//Name: Emmanuel Boah 
//Student ID: 22490087
//Question: 2 - Inheritance

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "CAMPUS SHOP PRODUCTS \n\n";

// Create two food items
$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-06-30"
);

$milk = new FoodItem(
    "Peak Milk",
    25.00,
    "FD-002",
    "2027-08-15"
);

// Create an electronic item
$laptop = new ElectronicItem(
    "HP Laptop",
    4500.00,
    "EL-001",
    12
);

// Create a smartphone
$phone = new SmartPhone(
    "Samsung Galaxy",
    4000.00,
    "SP-001",
    24,
    256
);

// Print product summaries
echo "PRODUCT SUMMARIES \n";

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Check expiry dates
echo "\n FOOD EXPIRY CHECK \n";

$today = "2026-12-28";

echo "Jasmine Rice expired: ";
var_dump($rice->isExpired($today));

echo "Peak Milk expired: ";
var_dump($milk->isExpired($today));

// Apply discount to smartphone
echo "\n SMARTPHONE DISCOUNT \n";

echo "Original price: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Price after 10% discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

echo $phone->getSummary() . "\n";

// Demonstrate inheritance
echo "\n INHERITANCE TEST \n";

echo "Is SmartPhone a Product? ";

var_dump($phone instanceof Product);

echo "SmartPhone parent class: "
    . get_parent_class(SmartPhone::class) . "\n";

echo "ElectronicItem parent class: "
    . get_parent_class(ElectronicItem::class) . "\n";


