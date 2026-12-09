<?php

namespace App\Enums;

enum RateFreshness: string
{
    /** Fetched from the provider (or its short-lived cache). */
    case Fresh = 'fresh';

    /** Provider failed; serving the last value we know. */
    case Stale = 'stale';
}
