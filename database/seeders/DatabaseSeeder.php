<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LokasiKebun;
use App\Models\TenagaPemanen;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $userAdmin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@kebunsuci.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin',
        ]);

        $userPimpinan = User::create([
            'name' => 'Pimpinan Kebun',
            'email' => 'pimpinan@kebunsuci.com',
            'password' => Hash::make('password123'),
            'role' => 'Pimpinan',
        ]);

        $userKaryawan = User::create([
            'name' => 'Karyawan Kebun',
            'email' => 'karyawan@kebunsuci.com',
            'password' => Hash::make('password123'),
            'role' => 'Karyawan',
        ]);

        LokasiKebun::create([
            'nama_kebun' => 'Kebun Karet Utama',
            'lokasi' => 'Jl. Raya Kebun No. 1',
            'luas' => 50.00,
            'jenis_tanaman' => 'Karet',
            'deskripsi' => 'Kebun karet utama dengan luas 50 hektar',
            'status' => 'Aktif',
        ]);

        LokasiKebun::create([
            'nama_kebun' => 'Kebun Sawit Sejahtera',
            'lokasi' => 'Jl. Perkebunan No. 2',
            'luas' => 75.50,
            'jenis_tanaman' => 'Kelapa Sawit',
            'deskripsi' => 'Kebun kelapa sawit dengan sistem pemeliharaan modern',
            'status' => 'Aktif',
        ]);

        LokasiKebun::create([
            'nama_kebun' => 'Kebun Kopi Hills',
            'lokasi' => 'Jl. Kopi Organik No. 3',
            'luas' => 25.00,
            'jenis_tanaman' => 'Kopi',
            'deskripsi' => 'Kebun kopi premium ketinggian tinggi',
            'status' => 'Aktif',
        ]);

        TenagaPemanen::create([
            'nama' => 'Budi Santoso',
            'no_ktp' => '3201234567890001',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Petani No. 1',
            'jenis_kelamin' => 'L',
            'status' => 'Aktif',
            'upah_per_kg' => 500,
            'tanggal_masuk' => now()->subYear(),
        ]);

        TenagaPemanen::create([
            'nama' => 'Siti Aminah',
            'no_ktp' => '3201234567890002',
            'no_telepon' => '081234567891',
            'alamat' => 'Jl. Petani No. 2',
            'jenis_kelamin' => 'P',
            'status' => 'Aktif',
            'upah_per_kg' => 450,
            'tanggal_masuk' => now()->subMonths(8),
        ]);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Login credentials:');
        $this->command->info('Admin: admin@kebunsuci.com / password123');
        $this->command->info('Pimpinan: pimpinan@kebunsuci.com / password123');
        $this->command->info('Karyawan: karyawan@kebunsuci.com / password123');
    }
}
