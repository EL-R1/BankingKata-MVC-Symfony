<?php

namespace App\Entity;

class SavingsAccount extends BankAccount
{
    private float $depositCap;

    public function __construct(string $accountNumber, float $depositCap)
    {
        parent::__construct($accountNumber, 0.0);
        $this->depositCap = $depositCap;
    }

    public function getAccountType(): string
    {
        return 'Savings Account';
    }

    public function getDepositCap(): float
    {
        return $this->depositCap;
    }

    public function deposit(float $amount): void
    {
        if ($this->balance + $amount > $this->depositCap) {
            throw new \DomainException('Deposit exceeds cap limit');
        }
        parent::deposit($amount);
    }
}
