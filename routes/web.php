<?php
use App\Http\Controllers\AntreanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AntreanController::class, 'index'])->name('beranda');
Route::post('/antrean', [AntreanController::class, 'store'])->middleware('throttle:10,1')->name('antrean.store');
Route::get('/tiket/{antrean}', [AntreanController::class, 'tiket'])->name('tiket');
Route::get('/layar', [AntreanController::class, 'layar'])->name('layar');
