//Calvin Tetteh Quarshie 
// 22451692
//Question 2: Inheritance


<?php

require_once "Product.php";

class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);

        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException("Warranty cannot be negative.");
        }

        $this->warrantyMonths = $warrantyMonths;
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            " - Warranty: " . $this->warrantyMonths . " months";
    }
}
