<?php

namespace App\DTO;

class BankAccountDTO
{
    public string $accountNumber;
    public string $accountType;
    public float $balance;
    public float $overdraftLimit;
    public ?float $depositCap = null;
}
