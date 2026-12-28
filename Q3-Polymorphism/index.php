//Calvin Tetteh Quarshie 
// 22451692
//Question 3: Polymorphism

<?php

require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";

function checkout(PaymentMethod $method, float $amount): string
{
$fee = $method->getFee($amount);
$total = $amount + $fee;

return "Payment Method: " . $method->getName() . "\n" .
"Amount: GHS " . number_format($amount, 2) . "\n" .
"Fee: GHS " . number_format($fee, 2) . "\n" .
"Total: GHS " . number_format($total, 2) . "\n";
}

echo "ONLINE CHECKOUT SYSTEM\n";
echo "======================\n\n";

try {

$payments = [
new MobileMoney(Network::MTN, "0241234567"),
new CardPayment("1234567890123456"),
new CashPayment(),
new BankTransfer("Ghana Commercial Bank")
];

$amount = 200.00;
$totalFees = 0;

foreach ($payments as $payment) {
echo checkout($payment, $amount);
echo "----------------------\n";

$totalFees += $payment->getFee($amount);
}

echo "\nTOTAL FEES: GHS " .
number_format($totalFees, 2) . "\n";

echo "\nTESTING INVALID MOBILE MONEY NUMBER\n";

try {
$invalidPayment = new MobileMoney(
Network::MTN,
"123456"
);
} catch (InvalidArgumentException $e) {
echo "Error: " . $e->getMessage() . "\n";
}

} catch (InvalidArgumentException $e) {
echo "Error: " . $e->getMessage() . "\n";
}