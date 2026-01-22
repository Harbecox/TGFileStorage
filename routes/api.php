<?php

use App\Http\Middleware\ForceJson;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileController;

Route::middleware(ForceJson::class)->group(function () {
    Route::post('/files', [FileController::class, 'upload']);
    Route::get('/files', [FileController::class, 'index']);
    Route::get('/files/{file}/download', [FileController::class, 'download']);
});

