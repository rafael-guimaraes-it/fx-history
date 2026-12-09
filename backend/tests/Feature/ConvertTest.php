<?php

namespace Tests\Feature;

use App\Enums\Currency;
use App\Support\RateCacheKey;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ConvertTest extends TestCase
{
    public function test_converts_amount_using_the_provider_rate(): void
    {
        Http::fake(['*/latest*' => Http::response(['amount' => 1, 'base' => 'USD', 'date' => '2026-12-08', 'rates' => ['BRL' => 5.5]])]);

        $this->getJson('/api/convert?from=usd&to=BRL&amount=100')
            ->assertOk()
            ->assertExactJson([
                'data' => [
                    'from' => 'USD',
                    'to' => 'BRL',
                    'amount' => 100,
                    'rate' => 5.5,
                    'converted_amount' => 550,
                    'rate_date' => '2026-12-08',
                    'stale' => false,
                ],
            ]);
    }

    public function test_caches_the_rate_to_spare_the_provider(): void
    {
        Http::fake(['*/latest*' => Http::response(['date' => '2026-12-08', 'rates' => ['BRL' => 5.5]])]);

        $this->getJson('/api/convert?from=USD&to=BRL&amount=1')->assertOk();
        $this->getJson('/api/convert?from=USD&to=BRL&amount=2')->assertOk();

        Http::assertSentCount(1);
    }

    public function test_validation_errors_return_422_in_the_standard_shape(): void
    {
        Http::fake();

        $this->getJson('/api/convert?from=USD&to=USD&amount=-5')
            ->assertStatus(422)
            ->assertJsonStructure(['message', 'errors' => ['to', 'amount']])
            ->assertJsonMissingPath('data')
            ->assertJsonValidationErrors(['to', 'amount']);

        Http::assertNothingSent();
    }

    public function test_rejects_unknown_currency(): void
    {
        $this->getJson('/api/convert?from=XYZ&to=BRL&amount=1')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['from']);
    }

    public function test_serves_last_known_rate_flagged_as_stale_when_provider_fails(): void
    {
        Cache::forever(RateCacheKey::lastKnownLatest(Currency::USD, Currency::BRL), [
            'from' => 'USD', 'to' => 'BRL', 'rate' => 5.1, 'date' => '2026-12-01',
        ]);
        Http::fake(['*' => fn () => throw new ConnectionException('timeout')]);

        $this->getJson('/api/convert?from=USD&to=BRL&amount=10')
            ->assertOk()
            ->assertJsonPath('data.stale', true)
            ->assertJsonPath('data.rate_date', '2026-12-01')
            ->assertJsonPath('data.converted_amount', 51);
    }

    public function test_returns_generic_503_when_provider_fails_and_nothing_is_cached(): void
    {
        Http::fake(['*' => Http::response('Internal error: secret stack trace', 500)]);

        $this->getJson('/api/convert?from=USD&to=BRL&amount=10')
            ->assertStatus(503)
            ->assertExactJson(['message' => 'Exchange rates are temporarily unavailable. Please try again in a few minutes.']);
    }

    public function test_unexpected_payload_is_treated_as_provider_failure(): void
    {
        Http::fake(['*' => Http::response(['foo' => 'bar'])]);

        $this->getJson('/api/convert?from=USD&to=BRL&amount=10')->assertStatus(503);
    }

    public function test_unknown_route_returns_message_only(): void
    {
        $this->getJson('/api/nope')
            ->assertNotFound()
            ->assertExactJson(['message' => 'Resource not found.']);
    }
}
