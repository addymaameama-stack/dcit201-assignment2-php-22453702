<?php
// Name: Addy Maame Ama Boakyewaa
// ID: 22453702
// Question 4
declare(strict_types=1);

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = $this->title . "\n" . $this->stamp($this->date) . "\n";
        $header .= "| " . implode(" | ", $columns) . " |\n";
        $header .= "-------|----------|-------|";
        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}