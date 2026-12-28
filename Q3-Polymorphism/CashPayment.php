//Calvin Tetteh Quarshie 
// 22451692
//Question 3: Polymorphism

<?php

require_once "PaymentMethod.php";

class CashPayment implements PaymentMethod
{
public function getName(): string
{
return "Cash Payment";
}

public function getFee(float $amount): float
{
return 0.0;
}
}