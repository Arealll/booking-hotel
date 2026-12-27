<?php

namespace Database\Seeders;

use App\Models\Tamu;
use Illuminate\Database\Seeder;

class TamuSeeder extends Seeder
{
    public function run(): void
    {
        Tamu::create(['nama' => 'Budi Santoso', 'email' => 'budi@contoh.com', 'no_hp' => '081234567801', 'alamat' => 'Jl. Merdeka No. 10, Tanjung']);
        Tamu::create(['nama' => 'Siti Aminah', 'email' => 'siti@contoh.com', 'no_hp' => '081234567802', 'alamat' => 'Jl. Ahmad Yani No. 5, Banjarmasin']);
        Tamu::create(['nama' => 'Andi Pratama', 'email' => 'andi@contoh.com', 'no_hp' => '081234567803', 'alamat' => 'Jl. Pramuka No. 21, Banjarbaru']);
        Tamu::create(['nama' => 'Dewi Lestari', 'email' => 'dewi@contoh.com', 'no_hp' => '081234567804', 'alamat' => 'Jl. Veteran No. 8, Balikpapan']);
        Tamu::create(['nama' => 'Rizky Maulana', 'email' => 'rizky@contoh.com', 'no_hp' => '081234567805', 'alamat' => 'Jl. Sudirman No. 3, Samarinda']);
    }
}
