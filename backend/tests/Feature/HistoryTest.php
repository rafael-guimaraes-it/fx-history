<?php

namespace Tests\Feature;

use App\Enums\Currency;
use App\Enums\HistoryRange;
use App\Support\RateCacheKey;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HistoryTest extends TestCase
{
    public function test_returns_points_sorted_by_date(): void
    {
        $this->travelTo('2026-12-09');
        Http::fake(['*' => Http::response([
            'base' => 'EUR',
            'rates' => [
                '2026-12-08' => ['BRL' => 6.2],
                '2026-11-10' => ['BRL' => 6.0],
            ],
        ])]);

        $this->getJson('/api/rates/history?from=EUR&to=BRL&range=30')
            ->assertOk()
            ->assertJsonPath('data.stale', false)
            ->assertJsonPath('data.points', [
                ['date' => '2026-11-10', 'rate' => 6],
                ['date' => '2026-12-08', 'rate' => 6.2],
            ]);

        Http::assertSent(fn (Request $r) => str_contains($r->url(), '2026-11-09..2026-12-09'));
    }

    public function test_rejects_unsupported_range(): void
    {
        $this->getJson('/api/rates/history?from=EUR&to=BRL&range=7')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['range']);
    }

    public function test_serves_stale_history_when_provider_fails(): void
    {
        Cache::forever(
            RateCacheKey::lastKnownHistory(Currency::EUR, Currency::BRL, HistoryRange::Month),
            [['date' => '2026-11-01', 'rate' => 5.9]],
        );
        Http::fake(['*' => fn () => throw new ConnectionException('timeout')]);

        $this->getJson('/api/rates/history?from=EUR&to=BRL')
            ->assertOk()
            ->assertJsonPath('data.stale', true)
            ->assertJsonCount(1, 'data.points');
    }
}
