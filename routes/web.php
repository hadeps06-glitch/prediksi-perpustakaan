<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;


Route::get('/', [DashboardController::class, 'index'])
->name('dashboard');


Route::resource('buku', BukuController::class);

Route::resource('peminjaman', PeminjamanController::class);

Route::get('/prediksi',function(){
Route::get('/peminjaman',[PeminjamanController::class,'index']);
Route::post('/peminjaman',[PeminjamanController::class,'store']);
Route::delete('/peminjaman/{id}',[PeminjamanController::class,'destroy']);


return view('prediksi.index');

});