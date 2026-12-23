<?php
declare(strict_types=1);
// Name: Emmanuel Boakye Sarfo | Student ID: 22487957 | Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$expiredRice = new FoodItem('Jasmine Rice 5kg', 120.0, 'FD-001', '2025-01-01');
$freshMilk   = new FoodItem('Fresh Milk', 25.0, 'FD-002', '2027-06-01');
$lamp        = new ElectronicItem('Desk Lamp', 180.0, 'EL-010', 12);
$phone       = new SmartPhone('Pixel 9', 4500.0, 'PH-100', 24, 256);

$today = '2026-12-23';

echo $expiredRice->getExpirySummary() . ' | Expired: ' . ($expiredRice->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
echo $freshMilk->getExpirySummary()   . ' | Expired: ' . ($freshMilk->isExpired($today)   ? 'yes' : 'no') . PHP_EOL;
echo $lamp->getElectronicSummary() . PHP_EOL;
echo $phone->getSmartPhoneSummary() . PHP_EOL;

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSmartPhoneSummary() . PHP_EOL;

echo 'instanceof Product: ';
var_dump($phone instanceof Product);
echo 'get_parent_class: ';
var_dump(get_parent_class($phone));