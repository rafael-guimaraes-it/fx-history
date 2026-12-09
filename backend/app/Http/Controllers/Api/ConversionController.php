<?php

namespace App\Http\Controllers\Api;

use App\Actions\ListConversions;
use App\Actions\SaveConversion;
use App\Http\Controllers\Controller;
use App\Http\Requests\ConvertRequest;
use App\Http\Requests\ListConversionsRequest;
use App\Http\Resources\ConversionResource;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\JsonResponse;

class ConversionController extends Controller
{
    public function index(ListConversionsRequest $request, ListConversions $list): JsonResponse
    {
        return ApiResponse::paginated($list($request->currency(), $request->perPage()), ConversionResource::class);
    }

    public function store(ConvertRequest $request, SaveConversion $save): JsonResponse
    {
        [$conversion, $result] = $save($request->from(), $request->to(), $request->amount());

        return ApiResponse::success(
            new ConversionResource($conversion),
            $result->stale ? 'Saved with the last known rate (provider unavailable).' : 'Conversion saved.',
            201,
        );
    }
}
