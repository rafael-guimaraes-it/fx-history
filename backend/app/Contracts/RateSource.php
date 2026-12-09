<?php

namespace App\Contracts;

use App\Data\RatePoint;
use App\Data\RateQuote;
use App\Enums\Currency;
use App\Exceptions\RateSourceException;
use Carbon\CarbonImmutable;

/**
 * Any provider of exchange rates. Swap implementations in AppServiceProvider.
 */
interface RateSource
{
    /** @throws RateSourceException */
    public function latest(Currency $from, Currency $to): RateQuote;

    /**
     * @return list<RatePoint> ordered by date ascending
     *
     * @throws RateSourceException
     */
    public function history(Currency $from, Currency $to, CarbonImmutable $start, CarbonImmutable $end): array;
}
