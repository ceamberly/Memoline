<?php

use Illuminate\Support\Facades\Route;
use App\Models\Memory;
use App\Http\Controllers\MemoryController;

Route::get('/', function () {
    return view('intro');
})->name('intro');

Route::get('/dashboard', function () {
    $memories = Memory::with('photos')
        ->latest()
        ->get();

    return view('dashboard', compact('memories'));
})->name('dashboard');

Route::post('/memories', [MemoryController::class, 'store'])
    ->name('memories.store');