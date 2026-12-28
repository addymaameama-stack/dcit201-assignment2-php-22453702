<?php
// Name: Addy Maame Ama Boakyewaa
// ID: 22453702
// Question 4
declare(strict_types=1);

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->title . "\n" . $this->stamp($this->date) . "\n" . implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
