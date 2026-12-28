<?php
// Name: JUSTINA SAFOWAA | ID: 22482486 | Question 2

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-15');
$milk = new FoodItem('Fresh Milk 1L', 28.00, 'FD-002', '2026-10-01');
$kettle = new ElectronicItem('Electric Kettle', 250.00, 'EL-010', 12);
$phone = new SmartPhone('Pixel 9a', 4800.00, 'SP-101', 24, 256);

echo $rice->getSummary() . PHP_EOL;
echo $milk->getSummary() . PHP_EOL;
echo $kettle->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo 'Rice expired? ' . ($rice->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
echo 'Milk expired? ' . ($milk->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;

$phone->applyDiscount(10);
echo 'Phone after 10% discount: ' . $phone->getSummary() . PHP_EOL;

echo 'phone instanceof SmartPhone: ' . ($phone instanceof SmartPhone ? 'true' : 'false') . PHP_EOL;
echo 'phone instanceof ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'true' : 'false') . PHP_EOL;
echo 'phone instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . PHP_EOL;