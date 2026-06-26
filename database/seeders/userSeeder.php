<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class userSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => bcrypt('admin123'),
                'role' => 'Admin',
            ],
            [
                'name' => 'Pimpinan',
                'email' => 'pimpinan@gmail.com',
                'password' => bcrypt('pimpinan123'),
                'role' => 'Pimpinan',
            ],
            [
                'name' => 'petugas',
                'email' => 'petugas@gmail.com',
                'password' => bcrypt('petugas123'),
                'role' => 'Karyawan',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'password' => bcrypt('123456'),
                'role' => 'Karyawan',
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti.aminah@example.com',
                'password' => bcrypt('123456'),
                'role' => 'Karyawan',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@example.com',
                'password' => bcrypt('123456'),
                'role' => 'Karyawan',
            ],
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@example.com',
                'password' => bcrypt('123456'),
                'role' => 'Karyawan',
            ],
            [
                'name' => 'Rian Hidayat',
                'email' => 'rian.hidayat@example.com',
                'password' => bcrypt('123456'),
                'role' => 'Karyawan',
            ],
            [
                'name' => 'Eka Putri',
                'email' => 'eka.putri@example.com',
                'password' => bcrypt('123456'),
                'role' => 'Karyawan',
            ],
            [
                'name' => 'Rizky Pratama',
                'email' => 'rizky.pratama@example.com',
                'password' => bcrypt('123456'),
                'role' => 'Karyawan',
            ],
            [
                'name' => 'Sari Wijaya',
                'email' => 'sari.wijaya@example.com',
                'password' => bcrypt('123456'),
                'role' => 'Karyawan',
            ],
            [
                'name' => 'Andi Wijaya',
                'email' => 'andi.wijaya@example.com',
                'password' => bcrypt('123456'),
                'role' => 'Karyawan',
            ],
        ];

        foreach ($data as $item) {
            User::create($item);
        }

        //
    }
}
