<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Database\Seeder;

class KamarSeeder extends Seeder
{
    public function run(): void
    {
        $tipe = TipeKamar::pluck('id', 'nama_tipe');

        $data = [
            ['Standard', '101'], ['Standard', '102'],
            ['Deluxe', '201'], ['Deluxe', '202'],
            ['Suite', '301'],
            ['Family', '401'],
        ];

        foreach ($data as [$namaTipe, $nomor]) {
            Kamar::create([
                'tipe_kamar_id' => $tipe[$namaTipe],
                'nomor_kamar' => $nomor,
                'status' => 'tersedia',
            ]);
        }
    }
}
