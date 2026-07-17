<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VentureController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ModuleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/startups', [VentureController::class, 'index'])->name('startup.index');
    Route::get('/startups/create', [VentureController::class, 'create'])->name('startup.create');
    Route::post('/startups', [VentureController::class, 'store'])->name('startup.store');
    
    // RUTE BARU UNTUK MENAMPILKAN DAN MENG-GENERATE MODUL
    Route::get('/startups/{venture}/module/{type}', [ModuleController::class, 'show'])->name('startup.module.show');
    Route::post('/startups/{venture}/generate/{type}', [ModuleController::class, 'generate'])->name('startup.generate-module');

    Route::get('/startups/{venture}', [VentureController::class, 'show'])->name('startup.show');
    Route::get('/startups/{venture}/edit', [VentureController::class, 'edit'])->name('startup.edit');
    Route::put('/startups/{venture}', [VentureController::class, 'update'])->name('startup.update');
});

// Route cek gemini biarkan saja di sini untuk testing
Route::get('/cek-gemini', function () {
    $apiKey = env('GEMINI_API_KEY');
    $response = Illuminate\Support\Facades\Http::get("https://generativelanguage.googleapis.com/v1beta/models?key={$apiKey}");
    
    return response()->json($response->json());
});

require __DIR__.'/auth.php';