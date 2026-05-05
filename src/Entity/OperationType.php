<?php

namespace App\Entity;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="OperationType",
 *     type="string",
 *     enum={"deposit", "withdraw"},
 *     description="Type d'opération bancaire"
 * )
 */

enum OperationType: string
{
    case DEPOSIT = 'deposit';
    case WITHDRAW = 'withdraw';
}
