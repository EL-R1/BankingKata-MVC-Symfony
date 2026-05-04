<?php

namespace App\Mapper;

use App\DTO\BankAccountDTO;
use App\Entity\BankAccount;
use App\Entity\SavingsAccount;

class BankAccountMapper
{
    public static function toDTO(BankAccount $account): BankAccountDTO
    {
        $dto = new BankAccountDTO();
        $dto->accountNumber = $account->getAccountNumber();
        $dto->accountType = $account->getAccountType();
        $dto->balance = $account->getBalance();
        $dto->overdraftLimit = $account->getOverdraftLimit();

        if ($account instanceof SavingsAccount) {
            $dto->depositCap = $account->getDepositCap();
        }

        return $dto;
    }
}
