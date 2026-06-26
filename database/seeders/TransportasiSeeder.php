<?php

namespace Database\Seeders;

use App\Models\Transportasi;
use Illuminate\Database\Seeder;

class TransportasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // PERBAIKAN REVISI DOSEN: Kolom driver dan no_telepon_driver telah dihapus total
        $data = [
            [
                'jenis_kendaraan'   => 'Truk Colt Diesel',
                'plat_nomor'        => 'BN 8123 PY',
                'kapasitas'         => 4000,
                'status'            => 'Tersedia',
                'keterangan'        => 'Kondisi prima, khusus rute kebun utama',
            ],
            [
                'jenis_kendaraan'   => 'Truk Fuso',
                'plat_nomor'        => 'BN 8991 QA',
                'kapasitas'         => 8000,
                'status'            => 'Tersedia',
                'keterangan'        => 'Muatan besar, untuk pengiriman ke pabrik pusat',
            ],
            [
                'jenis_kendaraan'   => 'Pick Up L300',
                'plat_nomor'        => 'BN 8432 XT',
                'kapasitas'         => 1500,
                'status'            => 'Digunakan',
                'keterangan'        => 'Sedang jalan, digunakan untuk area kebun yang sempit',
            ],
            [
                'jenis_kendaraan'   => 'Truk Colt Diesel',
                'plat_nomor'        => 'BN 8011 LS',
                'kapasitas'         => 4000,
                'status'            => 'Perbaikan',
                'keterangan'        => 'Sedang servis rutin ganti oli dan perbaikan rem',
            ],
            [
                'jenis_kendaraan'   => 'Dump Truck',
                'plat_nomor'        => 'BN 8554 OP',
                'kapasitas'         => 5000,
                'status'            => 'Perbaikan',
                'keterangan'        => 'Menunggu perpanjangan STNK dan pengecekan kelayakan jalan',
            ],
        ];

        foreach ($data as $item) {
            Transportasi::create($item);
        }
    }
}
