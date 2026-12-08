<?php

use App\Http\Controllers\Jadwal\JadwalController;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------- Jadwal mengajar
Route::prefix('jadwal')->group(function () {
    Route::get('/', [JadwalController::class, 'index'])->middleware('role:GURU,BUDAYA_POSITIF,KURIKULUM');

    Route::middleware('role:KURIKULUM')->group(function () {
        Route::post('/', [JadwalController::class, 'store']);
        Route::put('/{jadwal}', [JadwalController::class, 'update']);
        Route::delete('/{jadwal}', [JadwalController::class, 'destroy']);
    });
});
