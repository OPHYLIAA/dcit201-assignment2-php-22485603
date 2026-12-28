<?php
declare(strict_types=1);
// Name: Boabeng Ophelia
//Student ID: 22485603
// Question 3: Polymorphism (index.php)
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'checkout.php';
$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111234"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];
$amount = 200.00;
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}
echo PHP_EOL;
echo "Total of all fees: GHS " . number_format($totalFees,2) . PHP_EOL;
echo PHP_EOL;
try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid mobile money number rejected: " . $e->getMessage() . PHP_EOL;
}     

