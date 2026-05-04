<?php

namespace App\Helper;

class DateHelper
{
    public static function getOneMonthAgo(): \DateTimeImmutable
    {
        return (new \DateTimeImmutable())->modify('-1 month');
    }
}
