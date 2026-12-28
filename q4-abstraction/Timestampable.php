<?php
// Name: Addy Maame Ama Boakyewaa
// ID: 22453702
// Question 4
declare(strict_types=1);


trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}