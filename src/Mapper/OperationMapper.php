<?php

namespace App\Mapper;

use App\DTO\OperationDTO;
use App\Entity\Operation;

class OperationMapper
{
    public static function toDTO(Operation $operation): OperationDTO
    {
        $dto = new OperationDTO();
        $dto->type = $operation->getType()->value;
        $dto->amount = $operation->getAmount();
        $dto->date = $operation->getDate()->format('Y-m-d H:i:s');

        return $dto;
    }
}
