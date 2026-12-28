<?php

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$scores = [
    ['Student' => 'Ama Mensah', 'Lab1' => 18, 'Lab2' => 19, 'Score' => 37],
    ['Student' => 'Kwame Boateng', 'Lab1' => 16, 'Lab2' => 17, 'Score' => 33],
    ['Student' => 'Efua Owusu', 'Lab1' => 20, 'Lab2' => 18, 'Score' => 38],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
$md = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28');

echo "=== CSV EXPORT ===" . PHP_EOL;
echo $csv->export($scores) . PHP_EOL . PHP_EOL;

echo "=== MARKDOWN EXPORT ===" . PHP_EOL;
echo $md->export($scores) . PHP_EOL . PHP_EOL;

$csvPath = saveReport($csv, $scores, 'lab-scores');
$mdPath = saveReport($md, $scores, 'lab-scores');

echo "Saved CSV: {$csvPath}" . PHP_EOL;
echo "Saved MD:  {$mdPath}" . PHP_EOL . PHP_EOL;

echo "=== Instantiation Check ===" . PHP_EOL;
try {
    new ReportExporter('Test', '2026-12-28');
} catch (Throwable $e) {
    echo 'Blocked: ' . $e->getMessage() . PHP_EOL;
}