<?php

namespace App\Data;

final readonly class ConversionResult
{
    public function __construct(
        public RateQuote $quote,
        public float $amount,
        public float $convertedAmount,
        public bool $stale,
    ) {}
}
