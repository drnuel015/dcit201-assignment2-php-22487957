<?php
declare(strict_types=1);
// Name: Emmanuel Boakye Sarfo | Student ID: 22487957 | Question 1

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22487957', 'Oliver Twist');
var_dump($record->addScore('DCIT 201', 85.0));
var_dump($record->addScore('DCIT 203', 72.5));
var_dump($record->addScore('DCIT 201', 90.0));   // duplicate
var_dump($record->addScore('DCIT 205', 105.0));  // > 100
var_dump($record->addScore('dcit201', 70.0));   // bad format

echo "Average: " . $record->getAverage() . PHP_EOL;
echo "DCIT 201 grade: " . $record->getGrade('DCIT 201') . PHP_EOL;
echo "DCIT 203 grade: " . $record->getGrade('DCIT 203') . PHP_EOL;
echo "MATH 999 grade: " . $record->getGrade('MATH 999') . PHP_EOL;

try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo "Empty name rejected: " . $e->getMessage() . PHP_EOL;
}

try {
    /** @noinspection PhpUndefinedFieldInspection */
    $record->scores = [];
} catch (Throwable $e) {
    echo "Private \$scores rejected: " . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '99999999';
} catch (Throwable $e) {
    echo "Readonly \$studentId rejected: " . $e->getMessage() . PHP_EOL;
}