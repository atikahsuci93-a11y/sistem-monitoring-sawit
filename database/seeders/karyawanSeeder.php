<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class karyawanSeeder extends Seeder
{
    public function run(): void
    {
        // Data akun user sesuai permintaan Anda
        $usersData = [
            ['name' => 'petugas', 'email' => 'petugas@gmail.com', 'password' => bcrypt('petugas123'), 'role' => 'Karyawan', 'jk' => 'L', 'jabatan' => 'Staf'],
            ['name' => 'Budi Santoso', 'email' => 'budi.santoso@example.com', 'password' => bcrypt('123456'), 'role' => 'Karyawan', 'jk' => 'L', 'jabatan' => 'Mandor'],
            ['name' => 'Siti Aminah', 'email' => 'siti.aminah@example.com', 'password' => bcrypt('123456'), 'role' => 'Karyawan', 'jk' => 'P', 'jabatan' => 'Staf'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi.lestari@example.com', 'password' => bcrypt('123456'), 'role' => 'Karyawan', 'jk' => 'P', 'jabatan' => 'Staf'],
            ['name' => 'Ahmad Fauzi', 'email' => 'ahmad.fauzi@example.com', 'password' => bcrypt('123456'), 'role' => 'Karyawan', 'jk' => 'L', 'jabatan' => 'Mandor'],
            ['name' => 'Rian Hidayat', 'email' => 'rian.hidayat@example.com', 'password' => bcrypt('123456'), 'role' => 'Karyawan', 'jk' => 'L', 'jabatan' => 'Staf'],
            ['name' => 'Eka Putri', 'email' => 'eka.putri@example.com', 'password' => bcrypt('123456'), 'role' => 'Karyawan', 'jk' => 'P', 'jabatan' => 'Staf'],
            ['name' => 'Rizky Pratama', 'email' => 'rizky.pratama@example.com', 'password' => bcrypt('123456'), 'role' => 'Karyawan', 'jk' => 'L', 'jabatan' => 'Supervisor'],
            ['name' => 'Sari Wijaya', 'email' => 'sari.wijaya@example.com', 'password' => bcrypt('123456'), 'role' => 'Karyawan', 'jk' => 'P', 'jabatan' => 'Staf'],
            ['name' => 'Andi Wijaya', 'email' => 'andi.wijaya@example.com', 'password' => bcrypt('123456'), 'role' => 'Karyawan', 'jk' => 'L', 'jabatan' => 'Staf'],
        ];

        foreach ($usersData as $index => $u) {
            // PERBAIKAN 1: Cek email terlebih dahulu, jika sudah ada maka ambil data yang sudah ada (tidak bikin baru)
            $user = User::firstOrCreate(
                ['email' => $u['email']], // Kolom kunci pengecekan unik
                [
                    'name' => $u['name'],
                    'password' => $u['password'],
                    'role' => $u['role'],
                ]
            );

            // PERBAIKAN 2: Gunakan updateOrInsert agar data biodata tidak menumpuk ganda berdasarkan user_id
            DB::table('karyawan')->updateOrInsert(
                ['user_id' => $user->id], // Kolom kunci pengecekan unik
                [
                    'nama'          => $u['name'],
                    'no_ktp'        => '3273' . rand(10, 99) . rand(10, 99) . rand(100000, 999999) . '00' . ($index + 1),
                    'no_telepon'    => '08' . rand(11, 19) . rand(10000000, 99999999),
                    'alamat'        => 'Jl. Perkebunan Sawit Raya No. ' . ($index + 12),
                    'tanggal_lahir' => rand(1985, 2000) . '-' . str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT),
                    'jenis_kelamin' => $u['jk'],
                    'jabatan'       => $u['jabatan'],
                    'status'        => 'Aktif',
                    'tanggal_masuk' => now()->subMonths(rand(1, 24))->format('Y-m-d'),
                    'foto'          => null,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]
            );
        }
    }
}
