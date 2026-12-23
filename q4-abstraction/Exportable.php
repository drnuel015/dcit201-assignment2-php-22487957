<?php
declare(strict_types=1);
// Name: Emmanuel Boakye Sarfo | Student ID: 22487957 | Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}