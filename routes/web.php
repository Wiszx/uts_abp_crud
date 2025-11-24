<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// Route::get('/barang', function () {
//     return view('barang.view_barang');
// });
Route::get('/barang', [App\Http\Controllers\BarangController::class, 'index']);
Route::post('/barang', [App\Http\Controllers\BarangController::class, 'store'])->name('barang.store');
// Route::get('/barang/{id}', [App\Http\Controllers\BarangController::class, 'show'])->name('barang.show');
Route::put('/barang/{id}', [App\Http\Controllers\BarangController::class, 'update'])->name('barang.update');
Route::delete('/barang/{id}', [App\Http\Controllers\BarangController::class, 'destroy'])->name('barang.destroy');
