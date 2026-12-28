<?php
declare(strict_types=1);
// Name: Boabeng Ophelia
// Student ID: 22485603
// Question 3: Polymorphism (CashPayment)
require_once 'PaymentMethod.php';
class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }
    public function getFee(float $amount): float
    {
        return 0.0;
    }
}