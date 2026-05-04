<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class CreateCurrentAccountRequest
{
    #[Assert\NotBlank]
    public string $accountNumber;

    #[Assert\GreaterThanOrEqual(0)]
    public float $overdraftLimit = 0.0;
}
