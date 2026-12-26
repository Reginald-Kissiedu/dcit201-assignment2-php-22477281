<?php
// Name: Reginald Kissiedu | Student ID: 22477281 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

// Sample data
$rows = [
    ["Student ID" => "22477281", "Name" => "Reginald Kissiedu", "Score" => 85],
    ["Student ID" => "22000002", "Name" => "Ama Mensah", "Score" => 78],
    ["Student ID" => "22000003", "Name" => "Kofi Boateng", "Score" => 66],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter("DCIT 201 Lab Scores", $date),
    new MarkdownExporter("DCIT 201 Lab Scores", $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    $path = saveReport($exporter, $rows, "lab-scores");
    echo "Saved: output/" . basename($path) . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter("Test", $date);
} catch (Error $e) {
    echo "Error: {$e->getMessage()}" . PHP_EOL;
}
