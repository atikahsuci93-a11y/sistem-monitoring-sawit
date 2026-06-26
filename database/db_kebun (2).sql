-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 25 Jun 2026 pada 01.03
-- Versi server: 8.0.30
-- Versi PHP: 8.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `db_kebun`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `estimasi`
--

CREATE TABLE `estimasi` (
  `id` bigint UNSIGNED NOT NULL,
  `lokasi_kebun_id` bigint UNSIGNED NOT NULL,
  `tanggal_estimasi` date NOT NULL,
  `estimasi_jumlah` decimal(10,2) NOT NULL,
  `satuan` enum('Kg','Ton') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Kg',
  `status` enum('Menunggu','Diterima','Dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `gallery`
--

CREATE TABLE `gallery` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_kebun_id` bigint UNSIGNED DEFAULT NULL,
  `kategori` enum('Panen','Kebun','Kegiatan','Lainnya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Panen',
  `tanggal` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `gallery`
--

INSERT INTO `gallery` (`id`, `judul`, `deskripsi`, `gambar`, `lokasi_kebun_id`, `kategori`, `tanggal`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'kebun ko', '\"Kebun [Nama Kebun Anda] merupakan unit usaha agrikultur yang berfokus pada produksi hasil bumi berkualitas tinggi dengan penerapan manajemen modern. Terletak di area strategis yang subur, kami berkomitmen untuk mengelola sumber daya alam secara berkelanjutan guna menghasilkan panen yang optimal. Melalui integrasi sistem informasi digital, kami memastikan setiap tahap—mulai dari estimasi lokasi, proses pemanenan, hingga distribusi transportasi—tercatat dengan akurat dan transparan demi kesejahteraan seluruh tenaga kerja dan kemajuan perusahaan.\"', 'gallery/yGsh2LiI3uc3tzOom7eiIVVCrJA64wJvalmBbZFh.jpg', 1, 'Panen', '2026-04-16', 1, '2026-04-16 04:55:19', '2026-04-16 04:55:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawan`
--

CREATE TABLE `karyawan` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_ktp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jabatan` enum('Pimpinan','Staf','Driver','Staff Gudang') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Staf',
  `status` enum('Aktif','Nonaktif','Cuti') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `tanggal_masuk` date DEFAULT NULL,
  `foto` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `karyawan`
--

INSERT INTO `karyawan` (`id`, `user_id`, `nama`, `no_ktp`, `no_telepon`, `alamat`, `tanggal_lahir`, `jenis_kelamin`, `jabatan`, `status`, `tanggal_masuk`, `foto`, `created_at`, `updated_at`) VALUES
(1, 7, 'budi santoso', '3171012805950001', '0895417380105', 'tesss oke', NULL, NULL, 'Staf', 'Aktif', '2026-05-28', NULL, '2026-05-27 17:56:56', '2026-05-27 17:56:56'),
(2, 16, 'eko priyadi', '3171012805950004', '0895417380109', 'jalan simpang melati22', NULL, NULL, 'Staf', 'Aktif', '2026-05-28', NULL, '2026-05-27 18:37:18', '2026-05-27 18:37:18'),
(4, 6, 'petugas', '32736657856519001', '081619299827', 'Jl. Perkebunan Sawit Raya No. 12', '1988-03-06', 'L', 'Staf', 'Aktif', '2024-10-06', NULL, '2026-06-05 22:59:46', '2026-06-05 22:59:46'),
(6, 8, 'staff gudang ges', '32739586657583003', '081362569697', 'Jl. Perkebunan Sawit Raya No. 14', '1985-06-01', 'P', 'Staff Gudang', 'Aktif', '2024-10-28', NULL, '2026-05-27 19:57:40', '2026-06-06 00:07:54'),
(7, 9, 'Dewi Lestari', '32738414242188004', '081174619994', 'Jl. Perkebunan Sawit Raya No. 15', '1986-12-22', 'P', 'Staf', 'Aktif', '2026-01-28', NULL, '2026-05-27 19:57:40', '2026-05-27 19:57:40'),
(8, 10, 'Ahmad Fauzi', '32736326731086005', '081868908929', 'Jl. Perkebunan Sawit Raya No. 16', '1999-12-06', 'L', 'Pimpinan', 'Aktif', '2025-07-28', NULL, '2026-05-27 19:57:40', '2026-05-28 18:26:57'),
(9, 11, 'Rian gudang staff', '32734442533409006', '081322279750', 'Jl. Perkebunan Sawit Raya No. 17', '2000-07-25', 'L', 'Staff Gudang', 'Aktif', '2024-05-28', NULL, '2026-05-27 19:57:40', '2026-06-06 00:28:50'),
(10, 12, 'Eka Putri', '32739089477135007', '081552325367', 'Jl. Perkebunan Sawit Raya No. 18', '1997-06-28', 'P', 'Staf', 'Aktif', '2025-04-28', NULL, '2026-05-27 19:57:40', '2026-05-27 19:57:40'),
(11, 13, 'Rizky Pratama', '32731596475527008', '081970777571', 'Jl. Perkebunan Sawit Raya No. 19', '1990-10-13', 'L', 'Staf', 'Aktif', '2025-08-28', NULL, '2026-05-27 19:57:40', '2026-05-27 19:57:40'),
(12, 14, 'driperr', '32736555873454009', '081457172959', 'Jl. Perkebunan Sawit Raya No. 20', '1995-04-05', 'P', 'Driver', 'Aktif', '2026-04-28', NULL, '2026-05-27 19:57:40', '2026-06-06 00:13:10'),
(13, 15, 'Andi Wijaya', '327358835056700010', '081241932283', 'Jl. Perkebunan Sawit Raya No. 21', '1998-02-13', 'L', 'Staf', 'Aktif', '2024-10-28', NULL, '2026-05-27 19:57:40', '2026-05-27 19:57:40'),
(14, 20, 'sopir', '3171012805950005', '0895417380109', '67 main street', NULL, NULL, 'Driver', 'Aktif', '2026-06-06', NULL, '2026-06-05 23:49:23', '2026-06-05 23:49:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lokasi_kebun`
--

CREATE TABLE `lokasi_kebun` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kebun` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `luas` decimal(10,2) DEFAULT NULL,
  `jenis_tanaman` enum('Karet','Kelapa Sawit','Kakao','Kopi','Teh','Lainnya') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Karet',
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Aktif','Tidak Aktif','Pemeliharaan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `lokasi_kebun`
--

INSERT INTO `lokasi_kebun` (`id`, `nama_kebun`, `lokasi`, `luas`, `jenis_tanaman`, `deskripsi`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Kebun Karet Utama', 'Jl. Raya Kebun No. 1', 50.00, 'Karet', 'Kebun karet utama dengan luas 50 hektar', 'Aktif', '2026-04-16 03:47:33', '2026-04-16 03:47:33'),
(2, 'Kebun Sawit Sejahtera', 'Jl. Perkebunan No. 2', 75.50, 'Kelapa Sawit', 'Kebun kelapa sawit dengan sistem pemeliharaan modern', 'Aktif', '2026-04-16 03:47:33', '2026-04-16 03:47:33'),
(3, 'Kebun Kopi Hills', 'Jl. Kopi Organik No. 3', 25.00, 'Kopi', 'Kebun kopi premium ketinggian tinggi', 'Aktif', '2026-04-16 03:47:33', '2026-04-16 03:47:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_01_01_000001_add_role_to_users_table', 1),
(5, '2024_01_02_000001_create_profil_table', 1),
(6, '2024_01_02_000002_create_lokasi_kebun_table', 1),
(7, '2024_01_02_000003_create_gallery_table', 1),
(8, '2024_01_02_000004_create_tenaga_pemanen_table', 1),
(9, '2024_01_02_000005_create_transportasi_table', 1),
(10, '2024_01_02_000006_create_estimasi_table', 1),
(11, '2024_01_02_000007_create_panen_table', 1),
(12, '2024_01_02_000008_create_rewards_table', 1),
(13, '2024_01_02_000009_create_karyawan_table', 1),
(14, '2026_04_16_121256_create_settings_table', 2),
(15, '2026_05_28_011241_update_tenaga_pemanen_table', 3),
(16, '2026_05_29_020508_change_panen_id_to_nullable_in_rewards_table', 4),
(17, '2026_05_29_022257_create_pengajuans_table', 5),
(18, '2026_05_29_022321_create_notifications_table', 5),
(19, '2026_06_06_060825_update_role_enum_in_users_table', 6),
(20, '2026_06_06_060856_create_penugasan_logistiks_table', 6),
(21, '2026_06_06_060948_update_panen_table_structure', 6),
(22, '2026_06_06_064846_update_enum_jabatan_in_karyawan_table', 7),
(23, '2026_06_06_065833_add_lokasi_kebun_and_transportasi_to_penugasan_logistiks_table', 8),
(24, '2026_06_17_080923_add_driver_and_staff_gudang_to_penugasan_logistiks_table', 9);

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint UNSIGNED NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('2b1253e8-d0bc-4880-8934-ff0878411e6d', 'App\\Notifications\\NewPengajuanNotification', 'App\\Models\\User', 4, '{\"pengajuan_id\":1,\"judul\":\"tolong admin berikan reward 2jt ke petugas\",\"kategori\":\"Bonus\",\"user_name\":\"Pimpinan\",\"message\":\"Pengajuan baru dari Pimpinan\"}', '2026-05-28 19:48:05', '2026-05-28 19:47:35', '2026-05-28 19:48:05'),
('7d48c430-6248-43a7-8642-dda5bd93d82b', 'App\\Notifications\\PengajuanStatusUpdatedNotification', 'App\\Models\\User', 5, '{\"pengajuan_id\":1,\"judul\":\"tolong admin berikan reward 2jt ke petugas\",\"status\":\"Disetujui\",\"message\":\"Pengajuan Anda \\\"tolong admin berikan reward 2jt ke petugas\\\" telah didisetujui\"}', NULL, '2026-05-28 19:48:23', '2026-05-28 19:48:23'),
('ea1b2f10-91e4-4e3e-a6a7-ccd3eab70f28', 'App\\Notifications\\NewRewardNotification', 'App\\Models\\User', 6, '{\"reward_id\":3,\"kode_kupon\":\"RWD-6A18FE87A4027\",\"jenis_reward\":\"mobil avanza\",\"nilai_reward\":\"2000000.00\",\"message\":\"Anda mendapatkan reward baru! Kode kupon: RWD-6A18FE87A4027\"}', '2026-05-28 20:04:22', '2026-05-28 19:48:59', '2026-05-28 20:04:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `panen`
--

CREATE TABLE `panen` (
  `id` bigint UNSIGNED NOT NULL,
  `lokasi_kebun_id` bigint UNSIGNED NOT NULL,
  `tenaga_pemanen_id` bigint UNSIGNED NOT NULL,
  `tanggal_panen` date NOT NULL,
  `jumlah` decimal(10,2) NOT NULL,
  `status` enum('Proses','Selesai','Batal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Proses',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `panen`
--

INSERT INTO `panen` (`id`, `lokasi_kebun_id`, `tenaga_pemanen_id`, `tanggal_panen`, `jumlah`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 5, '2026-05-28', 100.00, 'Selesai', 'asdadasdasd', '2026-05-27 20:37:28', '2026-05-28 19:31:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengajuans`
--

CREATE TABLE `pengajuans` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengajuans`
--

INSERT INTO `pengajuans` (`id`, `user_id`, `judul`, `kategori`, `deskripsi`, `status`, `created_at`, `updated_at`) VALUES
(1, 5, 'tolong admin berikan reward 2jt ke petugas', 'Bonus', 'oke mantap', 'Disetujui', '2026-05-28 19:47:35', '2026-05-28 19:48:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penugasan_logistiks`
--

CREATE TABLE `penugasan_logistiks` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `tanggal_tugas` date NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_pengambilan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_pengantaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_drop_barang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_pengemasan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_proses_pengantaran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_selesai` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Proses','Selesai','Batal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Proses',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `lokasi_kebun_id` bigint UNSIGNED DEFAULT NULL,
  `transportasi_id` bigint UNSIGNED DEFAULT NULL,
  `driver_id` bigint UNSIGNED DEFAULT NULL,
  `staff_gudang_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penugasan_logistiks`
--

INSERT INTO `penugasan_logistiks` (`id`, `user_id`, `tanggal_tugas`, `deskripsi`, `foto_pengambilan`, `foto_pengantaran`, `foto_drop_barang`, `foto_pengemasan`, `foto_proses_pengantaran`, `foto_selesai`, `status`, `created_at`, `updated_at`, `lokasi_kebun_id`, `transportasi_id`, `driver_id`, `staff_gudang_id`) VALUES
(2, 8, '2026-06-06', 'tes aja', NULL, NULL, NULL, 'logistik/yJtUUCGOGrHe7kUBmJLfgvJ6qROFrhuhdHhOWWaU.jpg', 'logistik/hP4DuIsuNCk6SvP9p0S59DZGDlNi9eKBVvRw0sxJ.jpg', 'logistik/TFgMTu8Q2IfKAH2KU83eld7111VW52exGEQaEf8W.jpg', 'Selesai', '2026-06-06 00:24:31', '2026-06-17 01:24:47', 3, 6, 14, 8),
(3, 20, '2026-06-06', 'lanjutkan ya', 'logistik/byZVHY8yJ6vX4TQcmy5GorTrPNxCiVnS6TSP1pP3.jpg', 'logistik/lFjh8rwuHXPfVJKUX7KpJwJZeb0vI3zZ18arrdeL.jpg', 'logistik/woWoCtbDrHGCfY7e1zFmq7Jz2zCWYApzHsNjy8zu.jpg', NULL, NULL, NULL, 'Selesai', '2026-06-06 00:27:45', '2026-06-17 01:24:36', 1, 6, 14, 8);

-- --------------------------------------------------------

--
-- Struktur dari tabel `profil`
--

CREATE TABLE `profil` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `nama_lengkap` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_profil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `rewards`
--

CREATE TABLE `rewards` (
  `id` bigint UNSIGNED NOT NULL,
  `tenaga_pemanen_id` bigint UNSIGNED NOT NULL,
  `panen_id` bigint UNSIGNED DEFAULT NULL,
  `kode_kupon` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_reward` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai_reward` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` enum('Aktif','Digunakan','Kadaluarsa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `tanggal_reward` date NOT NULL,
  `tanggal_expired` date DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `rewards`
--

INSERT INTO `rewards` (`id`, `tenaga_pemanen_id`, `panen_id`, `kode_kupon`, `jenis_reward`, `nilai_reward`, `status`, `tanggal_reward`, `tanggal_expired`, `keterangan`, `created_at`, `updated_at`) VALUES
(3, 5, NULL, 'RWD-6A18FE87A4027', 'mobil avanza', 2000000.00, 'Digunakan', '2026-05-29', '2026-05-30', 'kerja yang semangat', '2026-05-28 19:48:59', '2026-05-28 20:00:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('SPxmPZ94ATP42OnkwrmiUBKOKYmonSD5myz34G3l', 5, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJKbHFmejlLTEt4RVBTcUV4MElPV1Z5ZzZCNEFxV2ZtQnJHQTQxekZBIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL3JlcG9ydHNcL3BhbmVuIiwicm91dGUiOiJyZXBvcnRzLnBhbmVuIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjo1fQ==', 1781684773);

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES
(1, 'app_name', 'PT TANI BERKAH SEJAHTERA', 'text', '2026-04-16 05:13:39', '2026-04-16 05:19:24'),
(2, 'app_logo', NULL, 'image', '2026-04-16 05:13:39', '2026-04-16 05:13:39'),
(3, 'app_theme', 'light', 'text', '2026-04-16 05:13:39', '2026-05-28 18:32:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tenaga_pemanen`
--

CREATE TABLE `tenaga_pemanen` (
  `id` bigint UNSIGNED NOT NULL,
  `upah_per_kg` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `karyawan_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tenaga_pemanen`
--

INSERT INTO `tenaga_pemanen` (`id`, `upah_per_kg`, `created_at`, `updated_at`, `karyawan_id`) VALUES
(3, 500.00, '2026-05-27 18:32:57', '2026-05-27 18:32:57', 1),
(4, 500.00, '2026-05-27 20:01:18', '2026-05-27 20:01:18', 8),
(5, 500.00, '2026-05-27 20:37:00', '2026-05-27 20:37:00', 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transportasi`
--

CREATE TABLE `transportasi` (
  `id` bigint UNSIGNED NOT NULL,
  `jenis_kendaraan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plat_nomor` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kapasitas` decimal(10,2) DEFAULT NULL,
  `status` enum('Tersedia','Digunakan','Perbaikan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tersedia',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `transportasi`
--

INSERT INTO `transportasi` (`id`, `jenis_kendaraan`, `plat_nomor`, `kapasitas`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES
(6, 'Truk Colt Diesel', 'BN 8123 PY', 4000.00, 'Tersedia', 'Kondisi prima, khusus rute kebun utama', '2026-06-05 23:46:45', '2026-06-05 23:46:45'),
(7, 'Truk Fuso', 'BN 8991 QA', 8000.00, 'Tersedia', 'Muatan besar, untuk pengiriman ke pabrik pusat', '2026-06-05 23:46:45', '2026-06-05 23:46:45'),
(8, 'Pick Up L300', 'BN 8432 XT', 1500.00, 'Digunakan', 'Sedang jalan, digunakan untuk area kebun yang sempit', '2026-06-05 23:46:45', '2026-06-05 23:46:45'),
(9, 'Truk Colt Diesel', 'BN 8011 LS', 4000.00, 'Perbaikan', 'Sedang servis rutin ganti oli dan perbaikan rem', '2026-06-05 23:46:45', '2026-06-05 23:46:45'),
(10, 'Dump Truck', 'BN 8554 OP', 5000.00, 'Perbaikan', 'Menunggu perpanjangan STNK dan pengecekan kelayakan jalan', '2026-06-05 23:46:45', '2026-06-05 23:46:45'),
(11, 'bmw', 'BN 8123 Pk', 12.00, 'Tersedia', 'gas aja', '2026-06-06 00:31:06', '2026-06-06 00:31:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('Admin','Pimpinan','Karyawan','Driver','Staff_Gudang') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Karyawan',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(4, 'Admin', 'admin@gmail.com', NULL, '$2y$12$6kW7XJvezn1pZ4Xsn8NJIOJm5PF.70cCMBM/6/uoE3ps2iVwrIbEq', 'Admin', NULL, '2026-05-27 17:44:59', '2026-05-27 17:44:59'),
(5, 'Pimpinan', 'pimpinan@gmail.com', NULL, '$2y$12$hTchRGKxkLSpXyUdl4/v/ebLjhZ7lf9QcYHryHj/ofiOHJffMLaMm', 'Pimpinan', NULL, '2026-05-27 17:44:59', '2026-05-27 17:44:59'),
(6, 'petugas', 'petugas@gmail.com', NULL, '$2y$12$suFtAn7arFz7OUgStaoeRum0OMGo5wD.Q3/Z4Fj6oeTIjV.UGxqBW', 'Karyawan', NULL, '2026-05-27 17:44:59', '2026-05-27 17:44:59'),
(7, 'Budi Santoso', 'budi.santoso@example.com', NULL, '$2y$12$0oEUojfFsAchJoAudD6wLuPGAk5XZQYh4dT2xfst9.4KBSZg4EEYm', 'Karyawan', NULL, '2026-05-27 17:44:59', '2026-05-27 17:44:59'),
(8, 'staff gudang ges', 'gudang@gmail.com', NULL, '$2y$12$WZFHTLVZE3q1sfWZBL5leuLdzTJrY8kqhgB6ngBHaUsQkxnRC0oJu', 'Staff_Gudang', NULL, '2026-05-27 17:44:59', '2026-06-06 00:07:54'),
(9, 'Dewi Lestari', 'dewi.lestari@example.com', NULL, '$2y$12$RHWFWJ2MHMxuhdDk/ME8z.L0uGk4sC7an39xINI4lH56bRD1FT.KK', 'Karyawan', NULL, '2026-05-27 17:44:59', '2026-05-27 17:44:59'),
(10, 'Ahmad Fauzi', 'ahmad.fauzi@example.com', NULL, '$2y$12$i73QIkDyQT/gTdCjMrXUWuFAmOBEB2n8DCugMWPGYUDEuBoP1b6cC', 'Pimpinan', NULL, '2026-05-27 17:44:59', '2026-05-28 18:26:57'),
(11, 'Rian gudang staff', 'rian@gmail.com', NULL, '$2y$12$iMrnR.zEiHcKlSbMdGsRH.Ox\\uOnkzJV9ylF7Iby3A.5zSIKBG.E', 'Staff_Gudang', NULL, '2026-05-27 17:44:59', '2026-06-06 00:28:50'),
(12, 'Eka Putri', 'eka.putri@example.com', NULL, '$2y$12$1jlNddHDLc3EA1U4pw6TreHqo/QWCxD6xK0G.Hv6Ndqf5JYMHBVPu', 'Karyawan', NULL, '2026-05-27 17:44:59', '2026-05-27 17:44:59'),
(13, 'Rizky Pratama', 'rizky.pratama@example.com', NULL, '$2y$12$R.JD2.IsYQfqMPyodHEZN.2R6Rv3xa2mHJmL0DVSScsDAlNhbEVI6', 'Karyawan', NULL, '2026-05-27 17:44:59', '2026-05-27 17:44:59'),
(14, 'driperr', 'driper@gmail.com', NULL, '$2y$12$lv0fNkED60bq7c5aBuX1aOo9nqS/uGjP4YGF/wvvMUrxgEB3FCkc2', 'Driver', NULL, '2026-05-27 17:44:59', '2026-06-06 00:13:10'),
(15, 'Andi Wijaya', 'andi.wijaya@example.com', NULL, '$2y$12$CgGjhXVhh8oJepIGfyNgOeE9hlk4QAPOYsQHgbuMas5guUeWkVda6', 'Karyawan', NULL, '2026-05-27 17:44:59', '2026-05-27 17:44:59'),
(16, 'eko priyadi', 'eko@gmail.com', NULL, '$2y$12$nwSQFzSZJG0mOTXJC55MDexVq/QtpMwnbGgMKXkUVbJbYZ6z3/kDa', 'Karyawan', NULL, '2026-05-27 18:37:18', '2026-05-27 18:37:18'),
(20, 'sopir', 'sopir@gmail.com', NULL, '$2y$12$krpomOtGS4h5maWNUVEG0OS1zkX1d2D7L71Vb.trijtZvBy1dV7q.', 'Driver', NULL, '2026-06-05 23:49:23', '2026-06-05 23:49:23');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `estimasi`
--
ALTER TABLE `estimasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `estimasi_lokasi_kebun_id_foreign` (`lokasi_kebun_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gallery_lokasi_kebun_id_foreign` (`lokasi_kebun_id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `karyawan_no_ktp_unique` (`no_ktp`),
  ADD KEY `karyawan_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `lokasi_kebun`
--
ALTER TABLE `lokasi_kebun`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indeks untuk tabel `panen`
--
ALTER TABLE `panen`
  ADD PRIMARY KEY (`id`),
  ADD KEY `panen_lokasi_kebun_id_foreign` (`lokasi_kebun_id`),
  ADD KEY `panen_tenaga_pemanen_id_foreign` (`tenaga_pemanen_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pengajuans`
--
ALTER TABLE `pengajuans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengajuans_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `penugasan_logistiks`
--
ALTER TABLE `penugasan_logistiks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `penugasan_logistiks_user_id_foreign` (`user_id`),
  ADD KEY `penugasan_logistiks_lokasi_kebun_id_foreign` (`lokasi_kebun_id`),
  ADD KEY `penugasan_logistiks_transportasi_id_foreign` (`transportasi_id`),
  ADD KEY `penugasan_logistiks_driver_id_foreign` (`driver_id`),
  ADD KEY `penugasan_logistiks_staff_gudang_id_foreign` (`staff_gudang_id`);

--
-- Indeks untuk tabel `profil`
--
ALTER TABLE `profil`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profil_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `rewards`
--
ALTER TABLE `rewards`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rewards_kode_kupon_unique` (`kode_kupon`),
  ADD KEY `rewards_tenaga_pemanen_id_foreign` (`tenaga_pemanen_id`),
  ADD KEY `rewards_panen_id_foreign` (`panen_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indeks untuk tabel `tenaga_pemanen`
--
ALTER TABLE `tenaga_pemanen`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tenaga_pemanen_karyawan_id_foreign` (`karyawan_id`);

--
-- Indeks untuk tabel `transportasi`
--
ALTER TABLE `transportasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transportasi_plat_nomor_unique` (`plat_nomor`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `estimasi`
--
ALTER TABLE `estimasi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `lokasi_kebun`
--
ALTER TABLE `lokasi_kebun`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `panen`
--
ALTER TABLE `panen`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pengajuans`
--
ALTER TABLE `pengajuans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `penugasan_logistiks`
--
ALTER TABLE `penugasan_logistiks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `profil`
--
ALTER TABLE `profil`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `rewards`
--
ALTER TABLE `rewards`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tenaga_pemanen`
--
ALTER TABLE `tenaga_pemanen`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `transportasi`
--
ALTER TABLE `transportasi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `estimasi`
--
ALTER TABLE `estimasi`
  ADD CONSTRAINT `estimasi_lokasi_kebun_id_foreign` FOREIGN KEY (`lokasi_kebun_id`) REFERENCES `lokasi_kebun` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `gallery`
--
ALTER TABLE `gallery`
  ADD CONSTRAINT `gallery_lokasi_kebun_id_foreign` FOREIGN KEY (`lokasi_kebun_id`) REFERENCES `lokasi_kebun` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `karyawan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `panen`
--
ALTER TABLE `panen`
  ADD CONSTRAINT `panen_lokasi_kebun_id_foreign` FOREIGN KEY (`lokasi_kebun_id`) REFERENCES `lokasi_kebun` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `panen_tenaga_pemanen_id_foreign` FOREIGN KEY (`tenaga_pemanen_id`) REFERENCES `tenaga_pemanen` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengajuans`
--
ALTER TABLE `pengajuans`
  ADD CONSTRAINT `pengajuans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penugasan_logistiks`
--
ALTER TABLE `penugasan_logistiks`
  ADD CONSTRAINT `penugasan_logistiks_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `penugasan_logistiks_lokasi_kebun_id_foreign` FOREIGN KEY (`lokasi_kebun_id`) REFERENCES `lokasi_kebun` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `penugasan_logistiks_staff_gudang_id_foreign` FOREIGN KEY (`staff_gudang_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `penugasan_logistiks_transportasi_id_foreign` FOREIGN KEY (`transportasi_id`) REFERENCES `transportasi` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `penugasan_logistiks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `profil`
--
ALTER TABLE `profil`
  ADD CONSTRAINT `profil_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `rewards`
--
ALTER TABLE `rewards`
  ADD CONSTRAINT `rewards_panen_id_foreign` FOREIGN KEY (`panen_id`) REFERENCES `panen` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rewards_tenaga_pemanen_id_foreign` FOREIGN KEY (`tenaga_pemanen_id`) REFERENCES `tenaga_pemanen` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tenaga_pemanen`
--
ALTER TABLE `tenaga_pemanen`
  ADD CONSTRAINT `tenaga_pemanen_karyawan_id_foreign` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
