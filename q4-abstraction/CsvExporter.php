<?php
declare(strict_types=1);
// Name: Emmanuel Boakye Sarfo | Student ID: 22487957 | Question 4

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(static fn($v) => (string) $v, $row));
    }
}