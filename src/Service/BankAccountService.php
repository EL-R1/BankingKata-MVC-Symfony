<?php

namespace App\Service;

use App\Entity\CurrentAccount;
use App\Entity\SavingsAccount;
use App\Entity\Operation;
use App\DTO\StatementDTO;
use App\Repository\BankAccountRepository;
use App\Repository\OperationRepository;
use App\Helper\DateHelper;
use App\Mapper\BankAccountMapper;
use App\Mapper\OperationMapper;

class BankAccountService
{
    private BankAccountRepository $accountRepository;
    private OperationRepository $operationRepository;

    public function __construct(BankAccountRepository $accountRepository, OperationRepository $operationRepository)
    {
        $this->accountRepository = $accountRepository;
        $this->operationRepository = $operationRepository;
    }

    public function createCurrentAccount(string $accountNumber, float $overdraftLimit = 0.0): CurrentAccount
    {
        $account = new CurrentAccount($accountNumber, $overdraftLimit);
        $this->accountRepository->save($account);
        return $account;
    }

    public function createSavingsAccount(string $accountNumber, float $depositCap): SavingsAccount
    {
        $account = new SavingsAccount($accountNumber, $depositCap);
        $this->accountRepository->save($account);
        return $account;
    }

    public function deposit(string $accountNumber, float $amount): void
    {
        $account = $this->accountRepository->findByNumber($accountNumber);
        if (!$account) {
            throw new \InvalidArgumentException('Account not found');
        }
        $account->deposit($amount);
        $operations = $account->getOperations();
        $lastOperation = end($operations);
        if ($lastOperation) {
            $this->operationRepository->save($lastOperation);
        }
    }

    public function withdraw(string $accountNumber, float $amount): void
    {
        $account = $this->accountRepository->findByNumber($accountNumber);
        if (!$account) {
            throw new \InvalidArgumentException('Account not found');
        }
        $account->withdraw($amount);
        $operations = $account->getOperations();
        $lastOperation = end($operations);
        if ($lastOperation) {
            $this->operationRepository->save($lastOperation);
        }
    }

    public function getStatement(string $accountNumber): StatementDTO
    {
        $account = $this->accountRepository->findByNumber($accountNumber);
        if (!$account) {
            throw new \InvalidArgumentException('Account not found');
        }

        $statement = new StatementDTO();
        $statement->accountType = $account->getAccountType();
        $statement->balance = $account->getBalance();

        $oneMonthAgo = DateHelper::getOneMonthAgo();
        $now = new \DateTimeImmutable();

        $operations = $this->operationRepository->findByAccountAndDateRange(
            $accountNumber,
            $oneMonthAgo,
            $now
        );

        usort($operations, function (Operation $a, Operation $b) {
            return $b->getDate() <=> $a->getDate();
        });

        foreach ($operations as $operation) {
            $statement->operations[] = OperationMapper::toDTO($operation);
        }

        return $statement;
    }
}
