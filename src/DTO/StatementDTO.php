<?php

namespace App\DTO;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(schema="StatementDTO")
 */

class StatementDTO
{
    /**
     * @OA\Property(type="string", example="Current Account")
     */
    public string $accountType;

    /**
     * @OA\Property(type="number", format="float", example=500.0)
     */
    public float $balance;

    /**
     * @OA\Property(
     *     type="array",
     *     @OA\Items(ref="#/components/schemas/OperationDTO")
     * )
     */
    public array $operations = [];
}
