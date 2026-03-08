<?php

use Illuminate\Support\Facades\Route;
use Modules\Circulation\Http\Controllers\CirculationController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('circulations', CirculationController::class)->names('circulation');
});
