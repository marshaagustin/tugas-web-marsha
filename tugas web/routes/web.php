<?php

use App\Livewire\Kategori\DaftarKategori;
use App\Livewire\Pembelian\DaftarPembelian;
use App\Livewire\Produk\DaftarProduk;
use App\Livewire\Supplier\DaftarSupplier;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/produk', DaftarProduk::class)->name('produk');
    Route::get('/kategori', DaftarKategori::class)->name('kategori');
    Route::get('/supplier', DaftarSupplier::class)->name('supplier');
    Route::get('/pembelian', DaftarPembelian::class)->name('pembelian');
});