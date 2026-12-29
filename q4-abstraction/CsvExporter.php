<?php
declare(strict_types=1);
// Name: Boabeng Ophelia
// Student ID: 22485603
// Quetion 4: Abstraction (CsvExporter)
require_once 'ReportExporter.php';
class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string 
    {
        return implode(',', $columns);
    }
    protected function formatRow(array $row): string 
    {
        return implode(',', $row);
    }
    public function getFileExtension(): string 
    {
        return 'csv';
    }
}