<?php
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/Siswa', [SiswaController::class,'index']);
Route::get('/Siswa/tambah', [SiswaController::class,'create']);
