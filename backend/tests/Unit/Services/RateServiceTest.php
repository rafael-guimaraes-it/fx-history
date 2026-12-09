<?php

namespace Tests\Unit\Services;

use App\Contracts\RateSource;
use App\Data\RateQuote;
use App\Enums\Currency;
use App\Enums\RateFreshness;
use App\Exceptions\RateSourceException;
use App\Exceptions\RatesUnavailableException;
use App\Services\Rates\RateService;
use Carbon\CarbonImmutable;
use Illuminate\Cache\ArrayStore;
use Illuminate\Cache\Repository;
use Tests\TestCase;

class RateServiceTest extends TestCase
{
    public function test_any_rate_source_implementation_can_be_plugged_in(): void
    {
        $service = new RateService($this->source(fn () => 4.2), new Repository(new ArrayStore), 60);

        $result = $service->latest(Currency::USD, Currency::BRL);

        $this->assertSame(4.2, $result->value->rate);
        $this->assertSame(RateFreshness::Fresh, $result->freshness);
    }

    public function test_falls_back_to_last_known_after_cache_expires(): void
    {
        $cache = new Repository(new ArrayStore);
        $fail = false;
        $source = $this->source(function () use (&$fail) {
            if ($fail) {
                throw new RateSourceException('down');
            }

            return 5.0;
        });
        $service = new RateService($source, $cache, 60);

        $service->latest(Currency::USD, Currency::BRL);
        $this->travel(61)->minutes();
        $fail = true;

        $result = $service->latest(Currency::USD, Currency::BRL);

        $this->assertTrue($result->isStale());
        $this->assertSame(5.0, $result->value->rate);
    }

    public function test_throws_when_nothing_to_fall_back_on(): void
    {
        $service = new RateService(
            $this->source(fn () => throw new RateSourceException('down')),
            new Repository(new ArrayStore),
            60,
        );

        $this->expectException(RatesUnavailableException::class);
        $service->latest(Currency::USD, Currency::BRL);
    }

    /** @param callable(): float $rate */
    private function source(callable $rate): RateSource
    {
        return new class($rate) implements RateSource
        {
            /** @param callable(): float $rate */
            public function __construct(private $rate) {}

            public function latest(Currency $from, Currency $to): RateQuote
            {
                return new RateQuote($from, $to, ($this->rate)(), CarbonImmutable::parse('2026-12-08'));
            }

            public function history(Currency $from, Currency $to, CarbonImmutable $start, CarbonImmutable $end): array
            {
                return [];
            }
        };
    }
}
