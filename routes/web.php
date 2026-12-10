<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return redirect('/form');
});

Route::get('/form', [MahasiswaController::class, 'index']);
Route::post('/simpan', [MahasiswaController::class, 'store']);
Route::get('/hasil', [MahasiswaController::class, 'show']);
