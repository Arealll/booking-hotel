<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: tabel induk dulu, baru tabel yang memakai FK
        $this->call([
            TamuSeeder::class,
            TipeKamarSeeder::class,
            FasilitasSeeder::class,
            KamarSeeder::class,
            FasilitasTipeKamarSeeder::class,
            ReservasiSeeder::class,
        ]);
    }
}
