<?php

namespace App\Http\Requests;

use App\Enums\Currency;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListConversionsRequest extends FormRequest
{
    public const MAX_PER_PAGE = 50;

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'currency' => ['sometimes', 'nullable', Rule::enum(Currency::class)],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:'.self::MAX_PER_PAGE],
        ];
    }

    public function currency(): ?Currency
    {
        return $this->filled('currency') ? Currency::from($this->string('currency')->upper()->toString()) : null;
    }

    public function perPage(): int
    {
        return $this->integer('per_page', 10);
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('currency'))) {
            $this->merge(['currency' => strtoupper($this->input('currency'))]);
        }
    }
}
