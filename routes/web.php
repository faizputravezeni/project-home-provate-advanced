<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangsController;
use App\Exports\BarangsExport;
use Maatwebsite\Excel\Facades\Excel;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/export-barangs', function () {
    return Excel::download(new BarangsExport, 'barangs.xlsx');
});

Route::get('/', function () {
    return view('home');
});
Route::get('/barangs/export-pdf', [BarangsController::class, 'exportPdf'])->name('barangs.exportPdf');

Route::resource('barangs', \App\Http\Controllers\BarangsController::class);
Route::resource('produk', \App\Http\Controllers\ProductController::class);
Route::resource('categories', \App\Http\Controllers\CategoryController::class);


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

