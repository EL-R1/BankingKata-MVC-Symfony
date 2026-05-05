<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(schema="CreateCurrentAccountRequest")
 */

class CreateCurrentAccountRequest
{
    /**
     * @OA\Property(property="accountNumber", type="string", example="ACC001")
     */
    #[Assert\NotBlank]
    public string $accountNumber;

    /**
     * @OA\Property(property="overdraftLimit", type="number", format="float", example=100.0)
     */
    #[Assert\GreaterThanOrEqual(0)]
    public float $overdraftLimit = 0.0;
}
