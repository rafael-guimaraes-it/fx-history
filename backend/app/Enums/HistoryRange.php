<?php

namespace App\Enums;

enum HistoryRange: int
{
    case Month = 30;
    case Quarter = 90;
    case Year = 365;

    public function days(): int
    {
        return $this->value;
    }
}
