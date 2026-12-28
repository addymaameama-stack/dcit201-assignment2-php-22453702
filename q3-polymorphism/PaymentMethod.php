<?php
// Name: Addy Maame Ama Boakyewaa
// ID: 22453702
// Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}