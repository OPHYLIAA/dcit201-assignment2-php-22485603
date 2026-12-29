<?php
declare(strict_types=1);
// Name: Boabeng Ophelia
// Student ID: 22485603
// Question 4: Abstraction (Exportable)
interface Explortable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}