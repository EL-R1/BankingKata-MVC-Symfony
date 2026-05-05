<?php

namespace App\DTO;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(schema="OperationDTO")
 */

class OperationDTO
{
    /**
     * @OA\Property(property="type", type="string", enum={"deposit", "withdraw"})
     */
    public string $type;

    /**
     * @OA\Property(property="amount", type="number", format="float", example=500.0)
     */
    public float $amount;

    /**
     * @OA\Property(property="date", type="string", format="date-time", example="2026-05-04 18:27:19")
     */
    public string $date;
}
