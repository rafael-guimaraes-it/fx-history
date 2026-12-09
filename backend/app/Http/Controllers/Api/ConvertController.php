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

        // A stale rate is signalled by data.stale, not by the status: the conversion still worked.
        return ApiResponse::data(new ConversionResultResource($result));
    }
}
