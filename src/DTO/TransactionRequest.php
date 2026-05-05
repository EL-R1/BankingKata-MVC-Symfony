<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(schema="TransactionRequest")
 */

class TransactionRequest
{
    /**
     * @OA\Property(property="amount", type="number", format="float", example=500.0)
     */
    #[Assert\GreaterThan(0)]
    public float $amount;
}
