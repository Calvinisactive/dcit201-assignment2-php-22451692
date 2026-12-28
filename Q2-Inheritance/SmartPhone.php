//Calvin Tetteh Quarshie 
// 22451692
//Question 2: Inheritance


<?php

require_once "ElectronicItem.php";

class SmartPhone extends ElectronicItem
{
private int $storageGB;

public function __construct(
string $name,
float $price,
string $sku,
int $warrantyMonths,
int $storageGB
) {
parent::__construct($name, $price, $sku, $warrantyMonths);

if ($storageGB <= 0) {
throw new InvalidArgumentException("Storage must be greater than zero.");
}

$this->storageGB = $storageGB;
}

public function getSummary(): string
{
return parent::getSummary() .
" - Storage: " . $this->storageGB . "GB";
}
}