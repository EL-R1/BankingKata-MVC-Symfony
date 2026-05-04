<?php

namespace App\Repository;

use App\Entity\BankAccount;

class BankAccountRepository
{
    private array $accounts = [];

    public function save(BankAccount $account): void
    {
        $this->accounts[$account->getAccountNumber()] = $account;
    }

    public function findByNumber(string $accountNumber): ?BankAccount
    {
        return $this->accounts[$accountNumber] ?? null;
    }

    public function findAll(): array
    {
        return array_values($this->accounts);
    }
}
