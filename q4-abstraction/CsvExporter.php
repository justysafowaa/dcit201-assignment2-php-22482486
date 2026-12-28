<?php

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map(fn($col) => '"' . str_replace('"', '""', (string) $col) . '"', $columns));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(fn($val) => '"' . str_replace('"', '""', (string) $val) . '"', array_values($row)));
    }

    protected function formatFooter(int $count): string
    {
        return '"' . str_replace('"', '""', parent::formatFooter($count)) . '"';
    }
}