<?php
// Name: Addy Maame Ama Boakyewaa
// ID: 22453702
// Question 4
declare(strict_types=1);


require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output');
    }
    $path = 'output/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}

$rows = [
    ["Name" => "Ama", "ID" => "22453702", "Score" => 85],
    ["Name" => "Kofi", "ID" => "22453703", "Score" => 78],
    ["Name" => "Efua", "ID" => "22453704", "Score" => 92],
];

$csv = new CsvExporter("Lab Scores", "2026-12-27");
echo "CSV (" . $csv->getFileExtension() . ")\n";
echo $csv->export($rows) . "\n";
echo "Saved to: " . saveReport($csv, $rows, "scores") . "\n\n";

$md = new MarkdownExporter("Lab Scores", "2026-12-27");
echo "Markdown (" . $md->getFileExtension() . ") \n";
echo $md->export($rows) . "\n";
echo "Saved to: " . saveReport($md, $rows, "scores") . "\n\n";

try {
    $r = new ReportExporter("Lab Scores", "2026-12-27");
} catch (Error $e) {
    echo "Cannot instantiate ReportExporter: " . $e->getMessage() . "\n";
}