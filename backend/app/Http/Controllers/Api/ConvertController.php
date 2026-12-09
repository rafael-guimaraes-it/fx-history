<?php

namespace App\Http\Controllers\Api;

use App\Actions\ConvertAmount;
use App\Http\Controllers\Controller;
use App\Http\Requests\ConvertRequest;
use App\Http\Resources\ConversionResultResource;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;

class ConvertController extends Controller
{
    public function __invoke(ConvertRequest $request, ConvertAmount $convert): JsonResponse
    {
        $result = $convert($request->from(), $request->to(), $request->amount());

        return ApiResponse::success(
            new ConversionResultResource($result),
            $result->stale ? 'Rate provider unavailable. Showing the last known rate.' : 'OK',
        );
    }
}
