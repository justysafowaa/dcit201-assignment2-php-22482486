<?php

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $heading = "# {$this->title}";
        if ($columns === []) {
            return $heading;
        }

        $header = '| ' . implode(' | ', $columns) . ' |';
        $divider = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $heading . PHP_EOL . PHP_EOL . $header . PHP_EOL . $divider;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(fn($val) => (string) $val, array_values($row))) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . '*' . parent::formatFooter($count) . '*';
    }
}