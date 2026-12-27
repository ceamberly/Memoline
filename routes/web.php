<?php

use Illuminate\Support\Facades\Route;
use App\Models\Memory;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemoryController;

/*
|--------------------------------------------------------------------------
| INTRO
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('intro');
})->name('intro');

/*
|--------------------------------------------------------------------------
| GUEST AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED PAGES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', function () {
        $memories = Memory::with('photos')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('dashboard', compact('memories'));
    })->name('dashboard');

    Route::post('/memories', [MemoryController::class, 'store'])
        ->name('memories.store');

    Route::get('/memories/{memory}', [MemoryController::class, 'show'])
        ->name('memories.show');

    Route::get('/memories/{memory}/edit', [MemoryController::class, 'edit'])
        ->name('memories.edit');

    Route::put('/memories/{memory}', [MemoryController::class, 'update'])
        ->name('memories.update');

    Route::delete('/memories/{memory}', [MemoryController::class, 'destroy'])
        ->name('memories.destroy');
});