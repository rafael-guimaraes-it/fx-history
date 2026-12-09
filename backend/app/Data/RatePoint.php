<?php

namespace App\Data;

final readonly class RatePoint
{
    public function __construct(
        public string $date,
        public float $rate,
    ) {}
}
