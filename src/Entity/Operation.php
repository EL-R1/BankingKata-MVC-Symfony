<?php

namespace App\Entity;

class Operation
{
    private string $id;
    private string $accountNumber;
    private OperationType $type;
    private float $amount;
    private \DateTimeImmutable $date;

    public function __construct(string $accountNumber, OperationType $type, float $amount)
    {
        $this->id = uniqid('op_', true);
        $this->accountNumber = $accountNumber;
        $this->type = $type;
        $this->amount = $amount;
        $this->date = new \DateTimeImmutable();
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }

    public function getType(): OperationType
    {
        return $this->type;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getDate(): \DateTimeImmutable
    {
        return $this->date;
    }
}
