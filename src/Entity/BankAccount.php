<?php

namespace App\Entity;

abstract class BankAccount
{
    protected string $accountNumber;
    protected float $balance;
    protected array $operations;
    protected float $overdraftLimit;

    public function __construct(string $accountNumber, float $overdraftLimit = 0.0)
    {
        $this->accountNumber = $accountNumber;
        $this->balance = 0.0;
        $this->operations = [];
        $this->overdraftLimit = $overdraftLimit;
    }

    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }

    public function getOverdraftLimit(): float
    {
        return $this->overdraftLimit;
    }

    public function getOperations(): array
    {
        return $this->operations;
    }

    abstract public function getAccountType(): string;

    public function deposit(float $amount): void
    {
        $this->balance += $amount;
        $this->operations[] = new Operation($this->accountNumber, OperationType::DEPOSIT, $amount);
    }

    public function canWithdraw(float $amount): bool
    {
        return $this->balance - $amount >= -$this->overdraftLimit;
    }

    public function withdraw(float $amount): void
    {
        if (!$this->canWithdraw($amount)) {
            throw new \DomainException('Insufficient funds');
        }
        $this->balance -= $amount;
        $this->operations[] = new Operation($this->accountNumber, OperationType::WITHDRAW, $amount);
    }
}
