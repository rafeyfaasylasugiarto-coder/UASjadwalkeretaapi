<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalKeretaApiController;
use App\Http\Controllers\PublicJadwalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicJadwalController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/jadwal', [JadwalKeretaApiController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/create', [JadwalKeretaApiController::class, 'create'])->name('jadwal.create');
    Route::post('/jadwal', [JadwalKeretaApiController::class, 'store'])->name('jadwal.store');
    Route::get('/jadwal/export-pdf', [JadwalKeretaApiController::class, 'exportPdf'])->name('jadwal.export.pdf');
    Route::get('/jadwal/{jadwal}/edit', [JadwalKeretaApiController::class, 'edit'])->name('jadwal.edit');
    Route::put('/jadwal/{jadwal}', [JadwalKeretaApiController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/{jadwal}', [JadwalKeretaApiController::class, 'destroy'])->name('jadwal.destroy');
});