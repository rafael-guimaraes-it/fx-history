<?php

namespace App\Services\Rates;

use App\Contracts\RateSource;
use App\Data\Fetched;
use App\Data\RatePoint;
use App\Data\RateQuote;
use App\Enums\Currency;
use App\Enums\HistoryRange;
use App\Enums\RateFreshness;
use App\Exceptions\RateSourceException;
use App\Exceptions\RatesUnavailableException;
use App\Support\RateCacheKey;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Cache\Repository as Cache;

/**
 * Resilient access to a RateSource.
 *
 * - Short cache: avoids hammering a free provider with identical requests.
 * - Last-known copy (no expiry): if the provider fails, serve it flagged as stale
 *   instead of failing the user's action.
 */
final class RateService
{
    public function __construct(
        private readonly RateSource $source,
        private readonly Cache $cache,
        private readonly int $ttlMinutes,
    ) {}

    /** @return Fetched<RateQuote> */
    public function latest(Currency $from, Currency $to): Fetched
    {
        /** @var Fetched<array{from: string, to: string, rate: float, date: string}> $result */
        $result = $this->resilient(
            RateCacheKey::latest($from, $to),
            RateCacheKey::lastKnownLatest($from, $to),
            fn () => $this->source->latest($from, $to)->toArray(),
        );

        return new Fetched(RateQuote::fromArray($result->value), $result->freshness);
    }

    /** @return Fetched<list<RatePoint>> */
    public function history(Currency $from, Currency $to, HistoryRange $range): Fetched
    {
        $end = CarbonImmutable::today();
        $start = $end->subDays($range->days());

        /** @var Fetched<list<array{date: string, rate: float}>> $result */
        $result = $this->resilient(
            RateCacheKey::history($from, $to, $range),
            RateCacheKey::lastKnownHistory($from, $to, $range),
            fn () => array_map(
                fn (RatePoint $p) => ['date' => $p->date, 'rate' => $p->rate],
                $this->source->history($from, $to, $start, $end),
            ),
        );

        $points = array_map(fn (array $p) => new RatePoint($p['date'], $p['rate']), $result->value);

        return new Fetched($points, $result->freshness);
    }

    /**
     * @template T of array
     *
     * @param  callable(): T  $fetch
     * @return Fetched<T>
     */
    private function resilient(string $key, string $lastKnownKey, callable $fetch): Fetched
    {
        $cached = $this->cache->get($key);
        if (is_array($cached)) {
            return new Fetched($cached, RateFreshness::Fresh);
        }

        try {
            $value = $fetch();
        } catch (RateSourceException $e) {
            report($e);

            $lastKnown = $this->cache->get($lastKnownKey);
            if (is_array($lastKnown)) {
                return new Fetched($lastKnown, RateFreshness::Stale);
            }

            throw new RatesUnavailableException('No rate available.', previous: $e);
        }

        $this->cache->put($key, $value, now()->addMinutes($this->ttlMinutes));
        $this->cache->forever($lastKnownKey, $value);

        return new Fetched($value, RateFreshness::Fresh);
    }
}
