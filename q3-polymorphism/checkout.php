<?php
declare(strict_types=1);
// Name: Boabeng Ophelia
// Student ID: 22485603
// Question 3: Polymorphism (checkout)
require_once 'PaymentMethod.php';
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return "Amount: GHS " . number_format($amount, 2)
    . " - Method: " . $method->getName()
    . " - Fee: GHS " . number_format($fee,2)
    . " - Total: GHS " . number_format($total, 2);
}