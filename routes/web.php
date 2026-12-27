<?php

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\Tamu;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard', [
        'jumlahTamu' => Tamu::count(),
        'jumlahKamar' => Kamar::count(),
        'jumlahReservasi' => Reservasi::count(),
        'jumlahPembayaran' => Pembayaran::count(),
    ]);
});

Route::view('/tables', 'tables')->name('tables');
Route::view('/edit', 'edit')->name('edit');
Route::view('/datatables', 'datatables')->name('datatables');
