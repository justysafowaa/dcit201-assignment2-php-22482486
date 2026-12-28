<?php

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0777, true);
    }

    $ext = ltrim($e->getFileExtension(), '.');
    $path = $outputDir . DIRECTORY_SEPARATOR . $basename . '.' . $ext;
    file_put_contents($path, $e->export($rows) . PHP_EOL);

    return $path;
}