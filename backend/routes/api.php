<?php

use App\Http\Controllers\Api\ConversionController;
use App\Http\Controllers\Api\ConvertController;
use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\Api\HistoryController;
use Illuminate\Support\Facades\Route;

Route::get('currencies', [CurrencyController::class, 'index']);
Route::get('convert', ConvertController::class);
Route::get('rates/history', HistoryController::class);
Route::get('conversions', [ConversionController::class, 'index']);
Route::post('conversions', [ConversionController::class, 'store']);
