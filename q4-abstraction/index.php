<?php
declare(strict_types=1);
// Name: Emmanuel Boakye Sarfo | Student ID: 22487957 | Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['student' => 'Oliver Twist', 'score' => 88],
    ['student' => 'Mya Myles', 'score' => 79],
    ['student' => 'Franklyn Jackson', 'score' => 94],
];

$csv = new CsvExporter('Lab 1 Scores', '2026-12-23');
$md  = new MarkdownExporter('Lab 1 Scores', '2026-12-23');

echo $csv->export($rows) . PHP_EOL . PHP_EOL;
echo $md->export($rows) . PHP_EOL . PHP_EOL;

echo 'Saved CSV: ' . saveReport($csv, $rows, 'scores') . PHP_EOL;
echo 'Saved MD: ' . saveReport($md, $rows, 'scores') . PHP_EOL;

try {
    new ReportExporter('Test', '2026-12-23');
} catch (Error $e) {
    echo 'Cannot instantiate ReportExporter: ' . $e->getMessage() . PHP_EOL;
}