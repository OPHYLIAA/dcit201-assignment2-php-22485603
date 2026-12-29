<?php
declare(strict_types=1);

// Name: Boabeng Ophelia
// Student ID: 22485603
// Question 4: Abstraction (saveReport)

require_once 'Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $path = $folder . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return 'output/' . $basename . '.' . $e->getFileExtension();
}