<?php
// Name: Ntremah Prince Obeng
// Student ID: 22480146
// Question: 3-Polymorphism

declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

echo "QUESTION 3: POLYMORPHISM\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . PHP_EOL;
    $totalFees += $payment->getFee(200.00);
}

echo "Total of all fees: GHS " . number_format($totalFees, 2) . PHP_EOL;

try {
    new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $exception) {
    echo "Invalid mobile money number rejected: " . $exception->getMessage() . PHP_EOL;
}
