<?php

use Illuminate\Support\Facades\Route;
use Modules\Circulation\Http\Controllers\CirculationController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('circulations', CirculationController::class)->names('circulation');
});
