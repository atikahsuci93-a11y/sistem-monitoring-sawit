<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
// WAJIB IMPORT KELAS SEEDER AGAR TIDAK UNDEFINED
use Database\Seeders\TransportasiSeeder;
use Database\Seeders\KaryawanSeeder; // Pastikan huruf 'K' sesuai nama file asli Anda
use Database\Seeders\RewardSeeder;

class callSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            TransportasiSeeder::class,
            KaryawanSeeder::class, // Jika nama filenya karyawanSeeder (k kecil), ubah jadi karyawanSeeder::class
            RewardSeeder::class,
        ]);
    }
}
