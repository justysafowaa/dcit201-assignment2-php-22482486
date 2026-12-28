<?php

declare(strict_types=1);

class MobileMoney implements PaymentMethod
{
    private string $phone;

    public function __construct(
        private readonly Network $network,
        string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException(
                'Mobile money phone number must be 10 digits starting with 0.'
            );
        }
        $this->phone = $phone;
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->network->value} - {$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}