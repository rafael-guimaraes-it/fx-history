<?php

namespace App\Providers;

use App\Contracts\RateSource;
use App\Services\Rates\FrankfurterRateSource;
use App\Services\Rates\RateService;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RateSource::class, function () {
            $driver = config('rates.driver');

            return match ($driver) {
                'frankfurter' => new FrankfurterRateSource(
                    baseUrl: (string) config('rates.providers.frankfurter.base_url'),
                    timeout: (int) config('rates.timeout'),
                ),
                default => throw new InvalidArgumentException("Unsupported rate source driver [{$driver}]."),
            };
        });

        $this->app->bind(RateService::class, fn ($app) => new RateService(
            source: $app->make(RateSource::class),
            cache: $app->make(Cache::class),
            ttlMinutes: (int) config('rates.cache_ttl_minutes'),
        ));
    }

    public function boot(): void
    {
        //
    }
}
