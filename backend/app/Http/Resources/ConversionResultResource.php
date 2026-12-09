<?php

namespace App\Http\Resources;

use App\Data\ConversionResult;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property ConversionResult $resource */
class ConversionResultResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'from' => $this->resource->quote->from->value,
            'to' => $this->resource->quote->to->value,
            'amount' => $this->resource->amount,
            'rate' => $this->resource->quote->rate,
            'converted_amount' => $this->resource->convertedAmount,
            'rate_date' => $this->resource->quote->date->toDateString(),
            'stale' => $this->resource->stale,
        ];
    }
}
