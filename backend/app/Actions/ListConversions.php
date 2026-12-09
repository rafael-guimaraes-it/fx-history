<?php

namespace App\Actions;

use App\Enums\Currency;
use App\Models\Conversion;
use Illuminate\Pagination\LengthAwarePaginator;

final class ListConversions
{
    /** @return LengthAwarePaginator<int, Conversion> */
    public function __invoke(?Currency $currency, int $perPage): LengthAwarePaginator
    {
        return Conversion::query()
            ->when($currency, fn ($query, Currency $c) => $query->involving($c))
            ->latest()
            ->latest('id')
            ->paginate($perPage);
    }
}
