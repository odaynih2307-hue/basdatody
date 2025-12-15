<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\MarginPenjualanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\KartuStokController;

Route::get('/', function () {
    return redirect()->route('login'); // Halaman awal langsung ke login
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ROUTE YANG BUTUH LOGIN (cek manual di controller)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');

// BARANG CRUD
Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
Route::post('/barang/store', [BarangController::class, 'store'])->name('barang.store');

Route::get('/barang/edit/{id}', [BarangController::class, 'edit'])->name('barang.edit');
Route::post('/barang/update/{id}', [BarangController::class, 'update'])->name('barang.update');

Route::get('/barang/delete/{id}', [BarangController::class, 'delete'])->name('barang.delete');






Route::get('/role', [RoleController::class, 'index'])->name('role.index');
// ROLE CRUD
Route::get('/role/create', [RoleController::class, 'create'])->name('role.create');
Route::post('/role/store', [RoleController::class, 'store'])->name('role.store');

Route::get('/role/edit/{id}', [RoleController::class, 'edit'])->name('role.edit');
Route::post('/role/update/{id}', [RoleController::class, 'update'])->name('role.update');

Route::get('/role/delete/{id}', [RoleController::class, 'delete'])->name('role.delete');






Route::get('/user', [UserController::class, 'index'])->name('user.index');
// USER CRUD
Route::get('/user/create', [App\Http\Controllers\UserController::class, 'create']);
Route::post('/user/store', [App\Http\Controllers\UserController::class, 'store']);
Route::get('/user/edit/{id}', [App\Http\Controllers\UserController::class, 'edit']);
Route::post('/user/update/{id}', [App\Http\Controllers\UserController::class, 'update']);
Route::get('/user/delete/{id}', [App\Http\Controllers\UserController::class, 'delete']);








Route::get('/satuan', [SatuanController::class, 'index'])->name('satuan.index');
// SATUAN CRUD
Route::get('/satuan/create', [App\Http\Controllers\SatuanController::class, 'create']);
Route::post('/satuan/store', [App\Http\Controllers\SatuanController::class, 'store']);
Route::get('/satuan/edit/{id}', [App\Http\Controllers\SatuanController::class, 'edit']);
Route::post('/satuan/update/{id}', [App\Http\Controllers\SatuanController::class, 'update']);
Route::get('/satuan/delete/{id}', [App\Http\Controllers\SatuanController::class, 'delete']);







Route::get('/vendor', [VendorController::class, 'index'])->name('vendor.index');

// VENDOR CRUD
Route::get('/vendor/create', [App\Http\Controllers\VendorController::class, 'create']);
Route::post('/vendor/store', [App\Http\Controllers\VendorController::class, 'store']);
Route::get('/vendor/edit/{id}', [App\Http\Controllers\VendorController::class, 'edit']);
Route::post('/vendor/update/{id}', [App\Http\Controllers\VendorController::class, 'update']);
Route::get('/vendor/delete/{id}', [App\Http\Controllers\VendorController::class, 'delete']);






Route::get('/margin-penjualan', [MarginPenjualanController::class, 'index'])->name('marginpenjualan.index');

// MARGIN PENJUALAN CRUD
Route::get('margin-penjualan/create', [MarginPenjualanController::class, 'create']);
Route::post('margin-penjualan/store', [MarginPenjualanController::class, 'store']);
Route::get('margin-penjualan/edit/{id}', [MarginPenjualanController::class, 'edit']);
Route::put('margin-penjualan/update/{id}', [MarginPenjualanController::class, 'update']);
Route::get('margin-penjualan/delete/{id}', [MarginPenjualanController::class, 'delete']);







Route::get('/pengadaan', [PengadaanController::class, 'index'])->name('pengadaan.index');
// PENGADAAN

Route::get('/pengadaan/create', [PengadaanController::class, 'create'])->name('pengadaan.create');
Route::post('/pengadaan/store', [PengadaanController::class, 'store'])->name('pengadaan.store');

Route::get('/pengadaan/detail/{id}', [PengadaanController::class, 'detail'])->name('pengadaan.detail');








Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
// PENJUALAN CRUD
Route::get('/penjualan/create', [App\Http\Controllers\PenjualanController::class, 'create'])->name('penjualan.create');
Route::post('/penjualan/store', [App\Http\Controllers\PenjualanController::class, 'store'])->name('penjualan.store');

Route::get('/penjualan/detail/{id}', [App\Http\Controllers\PenjualanController::class, 'detail'])->name('penjualan.detail');
Route::get('/penjualan/delete/{id}', [App\Http\Controllers\PenjualanController::class, 'delete'])->name('penjualan.delete');












// PENERIMAAN CRUD
Route::get('/penerimaan', [App\Http\Controllers\PenerimaanController::class, 'index'])->name('penerimaan.index');

Route::get('/penerimaan/create', [App\Http\Controllers\PenerimaanController::class, 'create'])->name('penerimaan.create');
Route::post('/penerimaan/load', [App\Http\Controllers\PenerimaanController::class, 'loadBarang'])->name('penerimaan.load');
Route::post('/penerimaan/store', [App\Http\Controllers\PenerimaanController::class, 'store'])->name('penerimaan.store');

Route::get('/penerimaan/detail/{id}', [App\Http\Controllers\PenerimaanController::class, 'detail'])->name('penerimaan.detail');








Route::get('/kartu-stok', [KartuStokController::class, 'index'])->name('kartustok.index');
