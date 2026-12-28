<?php
// Name: Addy Maame Ama Boakyewaa
// ID: 22453702
// Question 2
declare(strict_types=1);


require_once 'Product.php';

class Electronicitem extends Product
{
    public function __construct(
        string        $name,
        float         $price,
        string        $sku,
        protected int $warrantyMonths
    )
    {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Warranty: " . $this->warrantyMonths . " months";
    }
}