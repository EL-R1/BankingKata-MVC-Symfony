<?php

namespace App\DTO;

class StatementDTO
{
    public string $accountType;
    public float $balance;
    public array $operations = [];
}
