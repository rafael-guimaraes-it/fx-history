<?php

namespace App\Http\Resources;

use App\Models\Conversion;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Conversion */
class ConversionResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'from' => $this->from_currency->value,
            'to' => $this->to_currency->value,
            'amount' => (float) $this->amount,
            'rate' => (float) $this->rate,
            'converted_amount' => (float) $this->converted_amount,
            'rate_date' => $this->rate_date->toDateString(),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
