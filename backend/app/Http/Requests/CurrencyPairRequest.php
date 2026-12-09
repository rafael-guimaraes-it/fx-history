<?php

namespace App\Http\Requests;

use App\Enums\Currency;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class CurrencyPairRequest extends FormRequest
{
    /** @return array<string, mixed> */
    protected function pairRules(): array
    {
        return [
            'from' => ['required', Rule::enum(Currency::class)],
            'to' => ['required', Rule::enum(Currency::class), 'different:from'],
        ];
    }

    public function from(): Currency
    {
        return Currency::from($this->string('from')->upper()->toString());
    }

    public function to(): Currency
    {
        return Currency::from($this->string('to')->upper()->toString());
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'from' => is_string($this->input('from')) ? strtoupper($this->input('from')) : $this->input('from'),
            'to' => is_string($this->input('to')) ? strtoupper($this->input('to')) : $this->input('to'),
        ]);
    }
}
