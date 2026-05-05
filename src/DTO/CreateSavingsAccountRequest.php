<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(schema="CreateSavingsAccountRequest")
 */

class CreateSavingsAccountRequest
{
    /**
     * @OA\Property(property="accountNumber", type="string", example="ACC002")
     */
    #[Assert\NotBlank]
    public string $accountNumber;

    /**
     * @OA\Property(property="depositCap", type="number", format="float", example=22950.0)
     */
    #[Assert\GreaterThan(0)]
    public float $depositCap;
}
