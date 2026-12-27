<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Reservasi;
use App\Models\Tamu;
use Illuminate\Database\Seeder;

class ReservasiSeeder extends Seeder
{
    public function run(): void
    {
        $budi = Tamu::where('email', 'budi@contoh.com')->first();
        $siti = Tamu::where('email', 'siti@contoh.com')->first();

        // Reservasi 1: Budi, 1 kamar Standard (101), 2 malam
        $r1 = Reservasi::create([
            'tamu_id' => $budi->id,
            'tanggal_checkin' => '2026-12-01',
            'tanggal_checkout' => '2026-12-03',
            'total_harga' => 700000,
            'status' => 'selesai',
        ]);
        $r1->kamar()->attach(Kamar::where('nomor_kamar', '101')->first()->id);
        Pembayaran::create([
            'reservasi_id' => $r1->id,
            'metode' => 'Transfer Bank',
            'jumlah' => 700000,
            'tanggal_bayar' => '2026-12-01',
        ]);

        // Reservasi 2: Siti, 2 kamar Deluxe (201 dan 202), 3 malam
        $r2 = Reservasi::create([
            'tamu_id' => $siti->id,
            'tanggal_checkin' => '2026-12-10',
            'tanggal_checkout' => '2026-12-13',
            'total_harga' => 3300000,
            'status' => 'dikonfirmasi',
        ]);
        $r2->kamar()->attach(
            Kamar::whereIn('nomor_kamar', ['201', '202'])->pluck('id')->all()
        );
        Pembayaran::create([
            'reservasi_id' => $r2->id,
            'metode' => 'QRIS',
            'jumlah' => 3300000,
            'tanggal_bayar' => '2026-12-05',
        ]);
    }
}
