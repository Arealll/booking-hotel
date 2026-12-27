<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use Illuminate\Database\Seeder;

class FasilitasSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['WiFi', 'AC', 'TV', 'Sarapan', 'Kolam Renang', 'Bathtub'] as $nama) {
            Fasilitas::create(['nama_fasilitas' => $nama]);
        }
    }
}
