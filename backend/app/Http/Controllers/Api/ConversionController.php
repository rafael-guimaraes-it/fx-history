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
        [$conversion] = $save($request->from(), $request->to(), $request->amount());

        return ApiResponse::data(new ConversionResource($conversion), 201);
    }
}
