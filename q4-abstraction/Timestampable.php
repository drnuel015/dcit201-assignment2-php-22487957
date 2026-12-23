<?php
declare(strict_types=1);
// Name: Emmanuel Boakye Sarfo | Student ID: 22487957 | Question 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}