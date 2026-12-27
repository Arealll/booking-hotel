<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\TipeKamar;
use Illuminate\Database\Seeder;

class FasilitasTipeKamarSeeder extends Seeder
{
    public function run(): void
    {
        $fasilitas = Fasilitas::pluck('id', 'nama_fasilitas');

        $peta = [
            'Standard' => ['WiFi', 'AC', 'TV'],
            'Deluxe'   => ['WiFi', 'AC', 'TV', 'Sarapan'],
            'Suite'    => ['WiFi', 'AC', 'TV', 'Sarapan', 'Kolam Renang', 'Bathtub'],
            'Family'   => ['WiFi', 'AC', 'TV', 'Sarapan', 'Kolam Renang'],
        ];

        foreach ($peta as $namaTipe => $daftar) {
            $tipe = TipeKamar::where('nama_tipe', $namaTipe)->first();

            // attach() mengisi tabel pivot fasilitas_tipe_kamar
            $tipe->fasilitas()->attach(
                collect($daftar)->map(fn ($nama) => $fasilitas[$nama])->all()
            );
        }
    }
}
