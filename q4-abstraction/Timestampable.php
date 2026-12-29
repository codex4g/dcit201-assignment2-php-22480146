<?php
// Name: Ntremah Prince Obeng
// Student ID: 22480146
// Question: 4-Abstraction

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
