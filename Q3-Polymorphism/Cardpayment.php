//Calvin Tetteh Quarshie 
// 22451692
//Question 3: Polymorphism

<?php

require_once "PaymentMethod.php";

class CardPayment implements PaymentMethod
{
private string $cardNumber;

public function __construct(string $cardNumber)
{
if (!preg_match('/^\d{4,}$/', $cardNumber)) {
throw new InvalidArgumentException("Invalid card number.");
}

$this->cardNumber = $cardNumber;
}

public function getName(): string
{
return "Card Payment (****" . substr($this->cardNumber, -4) . ")";
}

public function getFee(float $amount): float
{
return $amount * 0.025;
}
}