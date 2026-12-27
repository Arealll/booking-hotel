<?php

namespace Database\Seeders;

use App\Models\TipeKamar;
use Illuminate\Database\Seeder;

class TipeKamarSeeder extends Seeder
{
    public function run(): void
    {
        TipeKamar::create(['nama_tipe' => 'Standard', 'harga_per_malam' => 350000, 'kapasitas' => 2]);
        TipeKamar::create(['nama_tipe' => 'Deluxe', 'harga_per_malam' => 550000, 'kapasitas' => 2]);
        TipeKamar::create(['nama_tipe' => 'Suite', 'harga_per_malam' => 900000, 'kapasitas' => 4]);
        TipeKamar::create(['nama_tipe' => 'Family', 'harga_per_malam' => 700000, 'kapasitas' => 5]);
    }
}
