<?php

namespace App\Entity;

class CurrentAccount extends BankAccount
{
    public function __construct(string $accountNumber, float $overdraftLimit = 0.0)
    {
        parent::__construct($accountNumber, $overdraftLimit);
    }

    public function getAccountType(): string
    {
        return 'Current Account';
    }
}
