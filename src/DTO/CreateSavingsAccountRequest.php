<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class CreateSavingsAccountRequest
{
    #[Assert\NotBlank]
    public string $accountNumber;

    #[Assert\GreaterThan(0)]
    public float $depositCap;
}
