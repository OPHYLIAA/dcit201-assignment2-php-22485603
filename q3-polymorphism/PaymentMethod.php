<?php
declare(strict_types=1);
//Name: Boabeng Ophelia
//Student ID: 22485603
//Qusetion 3: Polymorphism (PaymentMethod)
interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}