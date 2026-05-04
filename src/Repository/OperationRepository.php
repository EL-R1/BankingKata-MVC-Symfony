<?php

namespace App\Repository;

use App\Entity\Operation;

class OperationRepository
{
    private array $operations = [];

    public function save(Operation $operation): void
    {
        $this->operations[] = $operation;
    }

    public function findByAccountAndDateRange(string $accountNumber, \DateTimeImmutable $startDate, \DateTimeImmutable $endDate): array
    {
        return array_filter($this->operations, function (Operation $op) use ($accountNumber, $startDate, $endDate) {
            return $op->getAccountNumber() === $accountNumber
                && $op->getDate() >= $startDate
                && $op->getDate() <= $endDate;
        });
    }

    public function findByAccount(string $accountNumber): array
    {
        return array_filter($this->operations, function (Operation $op) use ($accountNumber) {
            return $op->getAccountNumber() === $accountNumber;
        });
    }
}
