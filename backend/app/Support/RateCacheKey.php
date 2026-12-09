<?php

namespace App\Support;

use App\Enums\Currency;
use App\Enums\HistoryRange;

/**
 * Single place where cache keys for rates are built.
 * Bump VERSION whenever the cached payload shape changes.
 */
final class RateCacheKey
{
    private const VERSION = 'v1';

    public static function latest(Currency $from, Currency $to): string
    {
        return self::prefix()."latest:{$from->value}:{$to->value}";
    }

    public static function lastKnownLatest(Currency $from, Currency $to): string
    {
        return self::prefix()."last-known:latest:{$from->value}:{$to->value}";
    }

    public static function history(Currency $from, Currency $to, HistoryRange $range): string
    {
        return self::prefix()."history:{$from->value}:{$to->value}:{$range->value}";
    }

    public static function lastKnownHistory(Currency $from, Currency $to, HistoryRange $range): string
    {
        return self::prefix()."last-known:history:{$from->value}:{$to->value}:{$range->value}";
    }

    private static function prefix(): string
    {
        return 'rates:'.self::VERSION.':';
    }
}
