<?php
// Name: Ntremah Prince Obeng
// Student ID: 22480146
// Question: 3-Polymorphism

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
