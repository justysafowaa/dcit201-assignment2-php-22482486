<?php
// Name: JUSTINA SAFOWAA | ID: 22482486

declare(strict_types=1);


require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.0;

$payments = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111222233334444'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . PHP_EOL;
    $totalFees += $payment->getFee($amount);
}

echo sprintf('Total of all fees: GHS %.2f', $totalFees) . PHP_EOL;

echo PHP_EOL . '--- Invalid Mobile Money Test ---' . PHP_EOL;
try {
    new MobileMoney(Network::Telecel, '241234567');
} catch (InvalidArgumentException $e) {
    echo 'Rejected: ' . $e->getMessage() . PHP_EOL;
}