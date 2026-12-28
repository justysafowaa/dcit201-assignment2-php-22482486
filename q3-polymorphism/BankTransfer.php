<?php

// Name: JUSTINA SAFOWAA | ID: 22482486 |
declare(strict_types=1);

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private readonly string $bankName
    ) {}

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}