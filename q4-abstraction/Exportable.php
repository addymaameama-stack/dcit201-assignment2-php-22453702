<?php
// Name: Addy Maame Ama Boakyewaa
// ID: 22453702
// Question 4
declare(strict_types=1);


interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}