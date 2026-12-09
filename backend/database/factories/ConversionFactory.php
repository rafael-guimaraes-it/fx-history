<?php

namespace Database\Factories;

use App\Enums\Currency;
use App\Models\Conversion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Conversion>
 */
class ConversionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $from = fake()->randomElement([Currency::USD, Currency::EUR, Currency::GBP]);
        $to = fake()->randomElement([Currency::BRL, Currency::JPY, Currency::CAD]);
        $amount = fake()->randomFloat(2, 10, 5000);
        $rate = fake()->randomFloat(6, 0.5, 160);

        return [
            'from_currency' => $from,
            'to_currency' => $to,
            'amount' => $amount,
            'rate' => $rate,
            'converted_amount' => round($amount * $rate, 4),
            'rate_date' => fake()->dateTimeBetween('-60 days')->format('Y-m-d'),
        ];
    }
}
