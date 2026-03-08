<?php

use Illuminate\Support\Facades\Route;
use Modules\Catalog\Http\Controllers\BookController;
use Modules\Catalog\Http\Controllers\CategoryController;

Route::prefix("v1")->group(function () {
    Route::prefix("categories")->group(function () {
        Route::get("", [CategoryController::class, "index"]);
        Route::post("", [CategoryController::class, "store"]);
        Route::get("{id}", [CategoryController::class, "show"]);
        Route::put("{id}", [CategoryController::class, "update"]);
        Route::patch("{id}", [CategoryController::class, "update"]);
        Route::delete("{id}", [CategoryController::class, "destroy"]);
    });

    Route::prefix("books")->group(function () {
        Route::get("", [BookController::class, "index"]);
        Route::post("", [BookController::class, "store"]);
        Route::get("{id}", [BookController::class, "show"]);
        Route::put("{id}", [BookController::class, "update"]);
        Route::patch("{id}", [BookController::class, "update"]);
        Route::delete("{id}", [BookController::class, "destroy"]);
    });
});
