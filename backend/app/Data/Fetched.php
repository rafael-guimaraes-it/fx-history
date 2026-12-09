<?php

namespace App\Data;

use App\Enums\RateFreshness;

/**
 * Wraps any value obtained from a RateSource together with how fresh it is.
 *
 * @template T
 */
final readonly class Fetched
{
    /** @param T $value */
    public function __construct(
        public mixed $value,
        public RateFreshness $freshness,
    ) {}

    public function isStale(): bool
    {
        return $this->freshness === RateFreshness::Stale;
    }
}
