<?php
// Name: Addy Maame Ama Boakyewaa
// ID: 22453702
// Question 3
declare(strict_types=1);


require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount, $method->getName(), $fee, $total
    );
}

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$totalFees = 0;
foreach ($methods as $method) {
    echo checkout($method, 200) . PHP_EOL;
    $totalFees += $method->getFee(200);
}

echo "Total fees: GHS " . number_format($totalFees, 2) . PHP_EOL;

try {
    $bad = new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid mobile money rejected: " . $e->getMessage() . PHP_EOL;
}