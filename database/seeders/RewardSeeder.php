<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\TenagaPemanen;
use Illuminate\Support\Str;

class RewardSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua ID dari tabel tenaga_pemanen yang ada di database
        $pemanenIds = TenagaPemanen::pluck('id')->toArray();

        // Jika tabel tenaga_pemanen masih kosong, berikan pesan log peringatan
        if (empty($pemanenIds)) {
            $this->command->warn("Gagal membuat seeder Reward: Isi seeder User/Karyawan dan Tenaga Pemanen terlebih dahulu!");
            return;
        }

        $data = [
            [
                'tenaga_pemanen_id' => $pemanenIds[array_rand($pemanenIds)], // Ambil ID acak dari yang tersedia
                'panen_id'          => null,
                'kode_kupon'        => 'RWD-' . strtoupper(Str::random(8)),
                'jenis_reward'      => 'Bonus Sembako Mulia',
                'nilai_reward'      => 150000.00,
                'status'            => 'Aktif',
                'tanggal_reward'    => '2026-05-01',
                'tanggal_expired'   => '2026-06-01',
                'keterangan'        => 'Bonus pencapaian target panen di atas 2 ton awal bulan',
            ],
            [
                'tenaga_pemanen_id' => $pemanenIds[array_rand($pemanenIds)],
                'panen_id'          => null,
                'kode_kupon'        => 'RWD-' . strtoupper(Str::random(8)),
                'jenis_reward'      => 'Voucher Belanja Mingguan',
                'nilai_reward'      => 100000.00,
                'status'            => 'Aktif',
                'tanggal_reward'    => '2026-05-10',
                'tanggal_expired'   => '2026-06-10',
                'keterangan'        => 'Reward performa kerja paling rajin minggu kedua',
            ],
            [
                'tenaga_pemanen_id' => $pemanenIds[array_rand($pemanenIds)],
                'panen_id'          => null,
                'kode_kupon'        => 'RWD-' . strtoupper(Str::random(8)),
                'jenis_reward'      => 'Insentif Lembur Lebaran',
                'nilai_reward'      => 250000.00,
                'status'            => 'Digunakan',
                'tanggal_reward'    => '2026-04-15',
                'tanggal_expired'   => '2026-05-15',
                'keterangan'        => 'Kupon insentif tambahan piket lemur hari raya',
            ],
            [
                'tenaga_pemanen_id' => $pemanenIds[array_rand($pemanenIds)],
                'panen_id'          => null,
                'kode_kupon'        => 'RWD-' . strtoupper(Str::random(8)),
                'jenis_reward'      => 'Bonus Kerajinan Bulanan',
                'nilai_reward'      => 200000.00,
                'status'            => 'Aktif',
                'tanggal_reward'    => '2026-05-20',
                'tanggal_expired'   => '2026-06-20',
                'keterangan'        => 'Absensi 100% penuh tanpa sakit/izin dalam sebulan',
            ],
            [
                'tenaga_pemanen_id' => $pemanenIds[array_rand($pemanenIds)],
                'panen_id'          => null,
                'kode_kupon'        => 'RWD-' . strtoupper(Str::random(8)),
                'jenis_reward'      => 'Voucher BBM Solar',
                'nilai_reward'      => 75000.00,
                'status'            => 'Digunakan',
                'tanggal_reward'    => '2026-05-02',
                'tanggal_expired'   => '2026-05-15',
                'keterangan'        => 'Bantuan operasional BBM angkutan panen darurat',
            ],
            [
                'tenaga_pemanen_id' => $pemanenIds[array_rand($pemanenIds)],
                'panen_id'          => null,
                'kode_kupon'        => 'RWD-' . strtoupper(Str::random(8)),
                'jenis_reward'      => 'Kupon Servis Motor',
                'nilai_reward'      => 120000.00,
                'status'            => 'Kadaluarsa',
                'tanggal_reward'    => '2026-03-01',
                'tanggal_expired'   => '2026-04-01',
                'keterangan'        => 'Kupon perawatan kendaraan dinas rute kebun sawit',
            ],
            [
                'tenaga_pemanen_id' => $pemanenIds[array_rand($pemanenIds)],
                'panen_id'          => null,
                'kode_kupon'        => 'RWD-' . strtoupper(Str::random(8)),
                'jenis_reward'      => 'Voucher Belanja Toko',
                'nilai_reward'      => 100000.00,
                'status'            => 'Aktif',
                'tanggal_reward'    => '2026-05-25',
                'tanggal_expired'   => '2026-06-25',
                'keterangan'        => 'Apresiasi penanganan konflik kebun tercepat',
            ],
            [
                'tenaga_pemanen_id' => $pemanenIds[array_rand($pemanenIds)],
                'panen_id'          => null,
                'kode_kupon'        => 'RWD-' . strtoupper(Str::random(8)),
                'jenis_reward'      => 'Bonus Tonase Ekstra',
                'nilai_reward'      => 300000.00,
                'status'            => 'Aktif',
                'tanggal_reward'    => '2026-05-27',
                'tanggal_expired'   => '2026-06-27',
                'keterangan'        => 'Rekor panen bersih harian tertinggi blok b',
            ],
            [
                'tenaga_pemanen_id' => $pemanenIds[array_rand($pemanenIds)],
                'panen_id'          => null,
                'kode_kupon'        => 'RWD-' . strtoupper(Str::random(8)),
                'jenis_reward'      => 'Paket Sembako Berkah',
                'nilai_reward' => 150000.00,
                'status'            => 'Digunakan',
                'tanggal_reward'    => '2026-04-20',
                'tanggal_expired'   => '2026-05-20',
                'keterangan'        => 'Bantuan pangan rutin bulanan kemitraan pekerja',
            ],
            [
                'tenaga_pemanen_id' => $pemanenIds[array_rand($pemanenIds)],
                'panen_id'          => null,
                'kode_kupon'        => 'RWD-' . strtoupper(Str::random(8)),
                'jenis_reward'      => 'Kupon Jaket Safety Kebun',
                'nilai_reward'      => 175000.00,
                'status'            => 'Aktif',
                'tanggal_reward'    => '2026-05-28',
                'tanggal_expired'   => '2026-06-28',
                'keterangan'        => 'Klaim perlengkapan K3 baru atas loyalitas kerja',
            ],
        ];

        // Memasukkan 10 data ke tabel rewards sekaligus
        DB::table('rewards')->insert($data);
    }
}
