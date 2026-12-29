<?php

// Name: Boabeng Ophelia
// Student ID: 22485603
// Question 4: Abstraction (Exportable)

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}