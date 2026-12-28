<?php
declare(strict_types=1);
// Name: Boabeng Ophelia
// Student ID: 22485603
// Question 3: Polymorphism (CardPayemnt)
require_once 'PaymentMethod.php';
class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }
    public function getName(): string
    {
        return "Card ending" . substr($this->cardNumber, -4);
    }
    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}