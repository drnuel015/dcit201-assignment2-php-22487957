<?php
declare(strict_types=1);
// Name: Emmanuel Boakye Sarfo | Student ID: 22487957 | Question 3

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0242513325'),
    new CardPayment('4532015112830366'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo sprintf('Total Fees: GHS %.2f%s', $totalFees, PHP_EOL);

try {
    new MobileMoney(Network::Telecel, '0505675');
} catch (InvalidArgumentException $e) {
    echo 'Invalid mobile money rejected: ' . $e->getMessage() . PHP_EOL;
}