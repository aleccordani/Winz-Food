<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PreOrderController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\KantinController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfilTokoController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\StatistikController;
use App\Http\Controllers\CustomerController;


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

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [ProfilTokoController::class, 'index'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/produk/report', [ProdukController::class, 'report'])->name('produk.report');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('produk', ProdukController::class);
    Route::resource('event', EventController::class);
    Route::resource('preorder', PreOrderController::class);
    Route::resource('pesanan', PesananController::class);
    Route::resource('kantin', KantinController::class);
    Route::resource('orders', PesananController::class);
    Route::resource('profil_toko', ProfilTokoController::class);
    Route::resource('customer', CustomerController::class);
    Route::get('/produk-by-tanggal', [PesananController::class, 'getProdukByTanggal'])->name('pesanan.getProdukByTanggal');
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::get('/penjualan/pdf', [PenjualanController::class, 'downloadPdf'])->name('penjualan.pdf');
    Route::get('/penjualan/statistik', [PenjualanController::class, 'statistik'])->name('penjualan.statistik');
    Route::get('/penjualan/chart', [PenjualanController::class, 'chart'])->name('penjualan.chart');
    Route::get('/penjualan/kantin', [PenjualanController::class, 'reportKantin'])->name('penjualan.report_kantin');
    Route::get('/penjualan/event', [PenjualanController::class, 'reportEvent'])->name('penjualan.report_event');
    Route::get('/statistik', [StatistikController::class, 'statistik'])->name('statistik.index');
    Route::post('/kantin/{kantinId}/pesanan/{pesananId}/stok-terjual', [KantinController::class, 'updateStokTerjual'])->name('kantin.updateStokTerjual');

});

// Route::middleware(['auth', 'admin'])->group(function () {
//     Route::resource('produk', ProdukController::class);
// });

// Route::middleware(['auth', 'admin'])->group(function () {

// });

//detail produk id
//Route::get('/produk/{id}/detail', [ProdukController::class, 'show'])->name('produk.show');

//report produk



//preorder
//Route::get('preorder/{preOrder}/edit', [PreOrderController::class, 'edit'])->name('preorder.edit');


// produk
//Route::resource('produk', ProdukController::class);

