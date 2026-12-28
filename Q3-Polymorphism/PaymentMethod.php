<?php
//Calvin Tetteh Quarshie 
// 22451692
//Question 3: Polymorphism


interface PaymentMethod
{
public function getName(): string;

public function getFee(float $amount): float;
}