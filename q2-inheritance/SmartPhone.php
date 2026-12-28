<?php
// Name: Addy Maame Ama Boakyewaa
// ID: 22453702
// Question 2
declare(strict_types=1);


require_once 'ElectronicItem.php';

class SmartPhone extends Electronicitem
{
    public function __construct(
        string      $name,
        float       $price,
        string      $sku,
        int         $warrantyMonths,
        private readonly int $storageGB
    )
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: " . $this->storageGB . "GB";
    }
}
