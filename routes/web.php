<?php


use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::get("/", function () {
    return view("welcome");
});

Route::get("/register", [RegisterController::class , 'create']);
Route::get("/login", [SessionController::class , 'create']);
