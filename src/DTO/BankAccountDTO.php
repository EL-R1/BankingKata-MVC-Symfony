<?php

namespace App\DTO;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(schema="BankAccountDTO")
 */

class BankAccountDTO
{
    /**
     * @OA\Property(property="accountNumber", type="string", example="ACC001")
     */
    public string $accountNumber;

    /**
     * @OA\Property(property="accountType", type="string", example="Current Account")
     */
    public string $accountType;

    /**
     * @OA\Property(property="balance", type="number", format="float", example=500.0)
     */
    public float $balance;

    /**
     * @OA\Property(property="overdraftLimit", type="number", format="float", example=100.0)
     */
    public float $overdraftLimit;

    /**
     * @OA\Property(property="depositCap", type="number", format="float", nullable=true, example=null)
     */
    public ?float $depositCap = null;
}
