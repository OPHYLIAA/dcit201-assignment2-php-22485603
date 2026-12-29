<?php
declare(strict_types=1);

// Name: Boabeng Ophelia
// Student ID: 22485603
// Question 4: Abstraction (MarkdownExporter)

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $line = "| " . implode(' | ', $columns) . " |";
        $divider = "| " . implode(' | ', array_fill(0, count($columns), '---')) . " |";

        return "# " . $this->title . PHP_EOL . PHP_EOL . $line . PHP_EOL . $divider;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(' | ', $row) . " |";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}