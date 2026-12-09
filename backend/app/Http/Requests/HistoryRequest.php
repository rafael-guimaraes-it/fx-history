<?php

namespace App\Http\Requests;

use App\Enums\HistoryRange;
use Illuminate\Validation\Rule;

class HistoryRequest extends CurrencyPairRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            ...$this->pairRules(),
            'range' => ['sometimes', Rule::enum(HistoryRange::class)],
        ];
    }

    public function range(): HistoryRange
    {
        return HistoryRange::from($this->integer('range', HistoryRange::Month->value));
    }
}
