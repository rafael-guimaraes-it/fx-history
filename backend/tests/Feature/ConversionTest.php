<?php

namespace Tests\Feature;

use App\Enums\Currency;
use App\Models\Conversion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ConversionTest extends TestCase
{
    use RefreshDatabase;

    public function test_saves_conversion_with_server_side_rate(): void
    {
        Http::fake(['*' => Http::response(['date' => '2026-12-08', 'rates' => ['JPY' => 150.25]])]);

        $this->postJson('/api/conversions', ['from' => 'USD', 'to' => 'JPY', 'amount' => 2, 'rate' => 999])
            ->assertCreated()
            ->assertJsonMissingPath('success')
            ->assertJsonPath('data.rate', 150.25)
            ->assertJsonPath('data.converted_amount', 300.5);

        $saved = Conversion::sole();
        $this->assertSame(Currency::USD, $saved->from_currency);
        $this->assertSame(Currency::JPY, $saved->to_currency);
        $this->assertSame('2026-12-08', $saved->rate_date->toDateString());
        $this->assertSame('150.25000000', $saved->rate);
    }

    public function test_save_validation_returns_422(): void
    {
        $this->postJson('/api/conversions', ['from' => 'USD'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['to', 'amount']);

        $this->assertDatabaseCount('conversions', 0);
    }

    public function test_save_does_not_persist_when_provider_fails_without_fallback(): void
    {
        Http::fake(['*' => Http::response(null, 500)]);

        $this->postJson('/api/conversions', ['from' => 'USD', 'to' => 'BRL', 'amount' => 1])->assertStatus(503);

        $this->assertDatabaseCount('conversions', 0);
    }

    public function test_lists_with_server_side_pagination(): void
    {
        Conversion::factory()->count(23)->create();

        $this->getJson('/api/conversions?per_page=10&page=3')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('pagination', ['page' => 3, 'per_page' => 10, 'total' => 23, 'last_page' => 3]);
    }

    public function test_lists_most_recently_saved_first(): void
    {
        $older = Conversion::factory()->create(['created_at' => now()->subDays(5)]);
        $newer = Conversion::factory()->create(['created_at' => now()->subDay()]);
        $oldest = Conversion::factory()->create(['created_at' => now()->subDays(9)]);

        $this->getJson('/api/conversions')
            ->assertOk()
            ->assertJsonPath('data.*.id', [$newer->id, $older->id, $oldest->id]);
    }

    public function test_filters_by_currency_on_either_side(): void
    {
        Conversion::factory()->create(['from_currency' => Currency::CHF, 'to_currency' => Currency::BRL]);
        Conversion::factory()->create(['from_currency' => Currency::USD, 'to_currency' => Currency::CHF]);
        Conversion::factory()->create(['from_currency' => Currency::USD, 'to_currency' => Currency::BRL]);

        $this->getJson('/api/conversions?currency=chf')
            ->assertOk()
            ->assertJsonPath('pagination.total', 2);
    }

    public function test_caps_per_page(): void
    {
        $this->getJson('/api/conversions?per_page=500')
            ->assertStatus(422)
            ->assertJsonValidationErrors(['per_page']);
    }
}
