<?php

namespace App\Services\Rates;

use App\Contracts\RateSource;
use App\Data\RatePoint;
use App\Data\RateQuote;
use App\Enums\Currency;
use App\Exceptions\RateSourceException;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * European Central Bank reference rates via https://frankfurter.dev (no API key).
 */
final class FrankfurterRateSource implements RateSource
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly int $timeout,
    ) {}

    public function latest(Currency $from, Currency $to): RateQuote
    {
        $body = $this->get('latest', ['base' => $from->value, 'symbols' => $to->value]);

        $rate = $body['rates'][$to->value] ?? null;
        $date = $body['date'] ?? null;

        if (! is_numeric($rate) || ! is_string($date)) {
            throw new RateSourceException('Unexpected payload from Frankfurter /latest.');
        }

        return new RateQuote($from, $to, (float) $rate, CarbonImmutable::parse($date));
    }

    public function history(Currency $from, Currency $to, CarbonImmutable $start, CarbonImmutable $end): array
    {
        $body = $this->get(
            $start->toDateString().'..'.$end->toDateString(),
            ['base' => $from->value, 'symbols' => $to->value],
        );

        $rates = $body['rates'] ?? null;

        if (! is_array($rates)) {
            throw new RateSourceException('Unexpected payload from Frankfurter time series.');
        }

        $points = [];
        foreach ($rates as $date => $values) {
            $rate = is_array($values) ? ($values[$to->value] ?? null) : null;
            if (is_numeric($rate)) {
                $points[] = new RatePoint((string) $date, (float) $rate);
            }
        }

        usort($points, fn (RatePoint $a, RatePoint $b) => strcmp($a->date, $b->date));

        return $points;
    }

    /**
     * @param  array<string, string>  $query
     * @return array<string, mixed>
     */
    private function get(string $path, array $query): array
    {
        try {
            /** @var Response $response */
            $response = $this->client()->get($path, $query);
            $response->throw();
        } catch (Throwable $e) {
            throw new RateSourceException('Frankfurter request failed.', previous: $e);
        }

        $body = $response->json();

        if (! is_array($body)) {
            throw new RateSourceException('Frankfurter returned a non-JSON body.');
        }

        return $body;
    }

    private function client(): PendingRequest
    {
        return Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->timeout($this->timeout)
            ->connectTimeout($this->timeout);
    }
}
