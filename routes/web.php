<?php

use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return view("welcome");
});

Route::group([], function () {
    Route::get("/register", [RegisterController::class, "create"]);
    Route::post("/register" , [RegisterController::class, "store"])->name('registerUser');

    Route::get("/login", [SessionController::class, "create"]);
});
