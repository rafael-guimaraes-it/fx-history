<?php

namespace App\Http\Requests;

class ConvertRequest extends CurrencyPairRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            ...$this->pairRules(),
            'amount' => ['required', 'numeric', 'gt:0', 'max:1000000000'],
        ];
    }

    public function amount(): float
    {
        return (float) $this->input('amount');
    }
}
