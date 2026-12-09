<?php

namespace App\Models;

use App\Enums\Currency;
use Database\Factories\ConversionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property Currency $from_currency
 * @property Currency $to_currency
 * @property string $amount
 * @property string $rate
 * @property string $converted_amount
 * @property Carbon $rate_date
 * @property Carbon $created_at
 */
class Conversion extends Model
{
    /** @use HasFactory<ConversionFactory> */
    use HasFactory;

    protected $fillable = [
        'from_currency',
        'to_currency',
        'amount',
        'rate',
        'converted_amount',
        'rate_date',
    ];

    protected function casts(): array
    {
        return [
            'from_currency' => Currency::class,
            'to_currency' => Currency::class,
            'amount' => 'decimal:4',
            'rate' => 'decimal:8',
            'converted_amount' => 'decimal:4',
            'rate_date' => 'date',
        ];
    }

    /** @param Builder<Conversion> $query */
    public function scopeInvolving(Builder $query, Currency $currency): void
    {
        $query->where(fn (Builder $q) => $q
            ->where('from_currency', $currency->value)
            ->orWhere('to_currency', $currency->value));
    }
}
