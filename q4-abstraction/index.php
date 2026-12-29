<?php
declare(strict_types=1);

// Name: Boabeng Ophelia
// Student ID: 22485603
// Question 4: Abstraction (index.php)

require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$rows = [
    ['name' => 'Ama Mensah', 'id' => '22485601', 'score' => 85],
    ['name' => 'Kofi Boateng', 'id' => '22485602', 'score' => 72],
    ['name' => 'Boabeng Ophelia', 'id' => '22485603', 'score' => 91],
];

$csv = new CsvExporter("Lab Scores", "2026-12-29");
$md = new MarkdownExporter("Lab Scores", "2026-12-29");

echo "--- CSV ---" . PHP_EOL;
echo $csv->export($rows) . PHP_EOL;

echo "--- Markdown ---" . PHP_EOL;
echo $md->export($rows) . PHP_EOL;

echo "Saved: " . saveReport($csv, $rows, "lab-scores") . PHP_EOL;
echo "Saved: " . saveReport($md, $rows, "lab-scores") . PHP_EOL;
echo PHP_EOL;

try {
    $bad = new ReportExporter("Test", "2026-12-29");
} catch (Error $e) {
    echo "Cannot instantiate ReportExporter: " . $e->getMessage() . PHP_EOL;
}