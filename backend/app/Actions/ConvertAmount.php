<?php

namespace App\Actions;

use App\Data\ConversionResult;
use App\Enums\Currency;
use App\Services\Rates\RateService;

final class ConvertAmount
{
    public function __construct(private readonly RateService $rates) {}

    public function __invoke(Currency $from, Currency $to, float $amount): ConversionResult
    {
        $fetched = $this->rates->latest($from, $to);
        $quote = $fetched->value;

        return new ConversionResult(
            quote: $quote,
            amount: $amount,
            convertedAmount: round($amount * $quote->rate, 4),
            stale: $fetched->isStale(),
        );
    }
}
