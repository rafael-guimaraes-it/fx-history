<?php

namespace App\Http\Controllers\Api;

use App\Data\RatePoint;
use App\Http\Controllers\Controller;
use App\Http\Requests\HistoryRequest;
use App\Http\Responses\ApiResponse;
use App\Services\Rates\RateService;
use Illuminate\Http\JsonResponse;

class HistoryController extends Controller
{
    public function __invoke(HistoryRequest $request, RateService $rates): JsonResponse
    {
        $fetched = $rates->history($request->from(), $request->to(), $request->range());

        return ApiResponse::success(
            [
                'from' => $request->from()->value,
                'to' => $request->to()->value,
                'range' => $request->range()->value,
                'stale' => $fetched->isStale(),
                'points' => array_map(fn (RatePoint $p) => ['date' => $p->date, 'rate' => $p->rate], $fetched->value),
            ],
            $fetched->isStale() ? 'Rate provider unavailable. Showing the last known history.' : 'OK',
        );
    }
}
