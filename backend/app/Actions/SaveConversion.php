<?php

namespace App\Actions;

use App\Data\ConversionResult;
use App\Enums\Currency;
use App\Models\Conversion;

/**
 * Saves a conversion using a rate fetched on the server, never one sent by the client.
 */
final class SaveConversion
{
    public function __construct(private readonly ConvertAmount $convert) {}

    /** @return array{0: Conversion, 1: ConversionResult} */
    public function __invoke(Currency $from, Currency $to, float $amount): array
    {
        $result = ($this->convert)($from, $to, $amount);

        $conversion = Conversion::create([
            'from_currency' => $from,
            'to_currency' => $to,
            'amount' => $amount,
            'rate' => $result->quote->rate,
            'converted_amount' => $result->convertedAmount,
            'rate_date' => $result->quote->date->toDateString(),
        ]);

        return [$conversion, $result];
    }
}
