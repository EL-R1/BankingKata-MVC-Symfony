<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class TransactionRequest
{
    #[Assert\GreaterThan(0)]
    public float $amount;
}
