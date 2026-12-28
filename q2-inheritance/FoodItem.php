<?php
// Name: Ntremah Prince Obeng
// Student ID: 22480146
// Question: 2-Inheritance

declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);

        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException("Expiry date must use Y-m-d format.");
        }

        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        $todayDate = DateTime::createFromFormat('!Y-m-d', $today);

        if (!$todayDate || $todayDate->format('Y-m-d') !== $today) {
            throw new InvalidArgumentException("Today's date must use Y-m-d format.");
        }

        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: " . $this->expiryDate;
    }
}
