<?php

use App\Http\Controllers\IdeaController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'login'])->group(function () {
    Route::get('/idea', [IdeaController::class, 'index'])->name('idea');
    Route::get('/idea/create', [IdeaController::class, 'create'])->name(
        'idea.create',
    );
    Route::post('/idea', [IdeaController::class, 'store'])->name(
        'idea.store',
    );
    Route::get('/idea/{idea}', [IdeaController::class, 'show'])->name(
        'idea.show',
    );
    Route::get('/idea/{idea}/edit', [IdeaController::class, 'edit'])->name(
        'idea.edit',
    );
    Route::put('/idea/{idea}', [IdeaController::class, 'update'])->name(
        'idea.update',
    );
    Route::delete('/idea/{idea}', [IdeaController::class, 'destroy'])->name(
        'idea.destroy',
    );
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create']);
    Route::post('/register', [RegisterController::class, 'store'])->name(
        'registerUser',
    );

    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])->name(
        'loginUser',
    );
});

Route::post('/logout', [SessionController::class, 'destroy'])->name('logout')->middleware(
    'auth',
);
