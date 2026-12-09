<?php

namespace Database\Factories;

use App\Enums\Currency;
use App\Models\Conversion;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Conversion>
 */
class ConversionFactory extends Factory
{
    /**
     * Approximate units per 1 USD, only to keep fictitious demo data plausible.
     *
     * @var array<string, float>
     */
    private const UNITS_PER_USD = [
        'USD' => 1.0,
        'EUR' => 0.86,
        'GBP' => 0.75,
        'BRL' => 5.7,
        'JPY' => 152.0,
        'CAD' => 1.38,
    ];

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $from = fake()->randomElement([Currency::USD, Currency::EUR, Currency::GBP]);
        $to = fake()->randomElement([Currency::BRL, Currency::JPY, Currency::CAD]);
        $amount = fake()->randomFloat(2, 10, 5000);
        $savedAt = CarbonImmutable::instance(fake()->dateTimeBetween('-60 days'));

        // ECB publishes once per business day: use the previous business day, so the
        // quote date is never after the save time in any timezone.
        $rateDate = $savedAt->subDay();
        while ($rateDate->isWeekend()) {
            $rateDate = $rateDate->subDay();
        }

        $rate = round(
            self::UNITS_PER_USD[$to->value] / self::UNITS_PER_USD[$from->value] * fake()->randomFloat(4, 0.97, 1.03),
            6,
        );

        return [
            'from_currency' => $from,
            'to_currency' => $to,
            'amount' => $amount,
            'rate' => $rate,
            'converted_amount' => round($amount * $rate, 4),
            'rate_date' => $rateDate->toDateString(),
            'created_at' => $savedAt,
            'updated_at' => $savedAt,
        ];
    }
}
