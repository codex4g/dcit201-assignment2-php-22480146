<?php
// Name: Ntremah Prince Obeng
// Student ID: 22480146
// Question: 2-Inheritance

declare(strict_types=1);

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        if ($storageGb <= 0) {
            throw new InvalidArgumentException("Storage must be greater than zero.");
        }

        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: " . $this->storageGb . " GB";
    }
}
