<?php

namespace App\Data;

use App\Enums\Currency;
use Carbon\CarbonImmutable;

final readonly class RateQuote
{
    public function __construct(
        public Currency $from,
        public Currency $to,
        public float $rate,
        public CarbonImmutable $date,
    ) {}

    /** @return array{from: string, to: string, rate: float, date: string} */
    public function toArray(): array
    {
        return [
            'from' => $this->from->value,
            'to' => $this->to->value,
            'rate' => $this->rate,
            'date' => $this->date->toDateString(),
        ];
    }

    /** @param array{from: string, to: string, rate: float, date: string} $data */
    public static function fromArray(array $data): self
    {
        return new self(
            Currency::from($data['from']),
            Currency::from($data['to']),
            (float) $data['rate'],
            CarbonImmutable::parse($data['date']),
        );
    }
}
