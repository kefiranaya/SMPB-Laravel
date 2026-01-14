-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 04, 2024 at 06:51 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ppdbsman`
--

-- --------------------------------------------------------

--
-- Table structure for table `alur_pendaftarans`
--

CREATE TABLE `alur_pendaftarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `file` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `alur_pendaftarans`
--

INSERT INTO `alur_pendaftarans` (`id`, `file`, `created_at`, `updated_at`) VALUES
(1, 'alur_pendaftaran.png', '2023-03-03 07:58:28', '2023-03-03 07:58:28');

-- --------------------------------------------------------

--
-- Table structure for table `booklets`
--

CREATE TABLE `booklets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `file` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booklets`
--

INSERT INTO `booklets` (`id`, `file`, `created_at`, `updated_at`) VALUES
(1, 'booklet.pdf', '2023-03-03 07:58:28', '2023-03-03 07:58:28');

-- --------------------------------------------------------

--
-- Table structure for table `calon_pesertas`
--

CREATE TABLE `calon_pesertas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_siswa` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_peserta` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_pendaftaran` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jalur` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category_persyaratans`
--

CREATE TABLE `category_persyaratans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category_persyaratans`
--

INSERT INTO `category_persyaratans` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Persyaratan Umum', '2023-03-03 07:58:24', '2023-03-03 07:58:24'),
(3, 'Persyaratan Khusus Jalur Reguler', '2023-03-03 07:58:24', '2023-03-03 07:58:24'),
(4, 'Tempat dan Waktu Pendaftaran', '2023-03-03 07:58:24', '2023-03-03 07:58:24'),
(5, 'Daftar Ulang', '2023-03-03 07:58:24', '2023-03-03 07:58:24'),
(6, 'Hal-Hal lain', '2023-03-03 07:58:24', '2023-03-03 07:58:24');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jadwals`
--

CREATE TABLE `jadwals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `file` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwals`
--

INSERT INTO `jadwals` (`id`, `file`, `created_at`, `updated_at`) VALUES
(1, 'jadwal_pendaftaran.png', '2023-03-03 07:58:28', '2023-03-03 07:58:28');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_tests`
--

CREATE TABLE `jadwal_tests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_mulai` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_selesai` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_mulai` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_selesai` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2022_01_30_081322_create_siswas_table', 1),
(6, '2022_01_30_093452_create_calon_pesertas_table', 1),
(7, '2022_02_01_141238_create_category_persyaratans_table', 1),
(8, '2022_02_01_141612_create_persyaratans_table', 1),
(11, '2022_02_02_174312_create_jadwals_table', 1),
(12, '2022_02_02_174452_create_booklets_table', 1),
(13, '2022_02_02_174516_create_alur_pendaftarans_table', 1),
(15, '2022_02_04_200125_create_nilai_tests_table', 1),
(16, '2022_02_10_151145_create_jadwal_tests_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `nilai_tests`
--

CREATE TABLE `nilai_tests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `nilai` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nilai_tests`
--

INSERT INTO `nilai_tests` (`id`, `id_siswa`, `nilai`, `created_at`, `updated_at`) VALUES
(1, 4, 70, '2024-09-02 23:16:40', '2024-09-02 23:16:40');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `persyaratans`
--

CREATE TABLE `persyaratans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `number` int(11) NOT NULL,
  `sub_persyaratan` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_category` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `persyaratans`
--

INSERT INTO `persyaratans` (`id`, `name`, `number`, `sub_persyaratan`, `id_category`, `created_at`, `updated_at`) VALUES
(1, 'Beragama islam', 1, '', 1, '2023-03-03 07:58:24', '2023-03-03 07:58:24'),
(2, 'Umur tidak tidak lebih dari 21 tahun pada saat mendaftarkan diri', 2, '', 1, '2023-03-03 07:58:25', '2023-03-03 07:58:25'),
(3, 'Memiliki ijazah/STTB/SKHU dan Raport MTs/sederajat', 3, '', 1, '2023-03-03 07:58:25', '2023-03-03 07:58:25'),
(4, 'Calon peserta didik baru didaftarkan secara kolektif oleh Madrasah atau sekolah dengan format yang terlampir', 2, '', 2, '2023-03-03 07:58:25', '2023-03-03 07:58:25'),
(5, 'Pilihan peminatan IPA, rata rata nilai mata pelajaran IPA dan Matemarika dari semester 1 sampai 5 minimal 81,00 atau rata rata nilainya 80,00 dengan syarat berprestasi dalam lomba Juara (1,2,3) tingkat propinsi atau mewakili sebagai peserta tingkat nasonal dalam cabang lomba (Foto copy bukti dilampirkan)', 5, '7', 2, '2023-03-03 07:58:25', '2023-03-03 07:58:25'),
(6, 'Pemilihan peminatan IPS, rata rata nilai mata pelajaran IPS dan Matematika dari semester 1 sampai 5 minimal 81,00 atay rata rata nilainya 80,00 dengan syarat berprestasi dalam lomba juara (1,2,3) tingkat propinsi atau mewakili sebagai peserta tingkat nasional dalam cabang lomba (Foto copy bukti dilampirkan)', 6, '7', 2, '2023-03-03 07:58:25', '2023-03-03 07:58:25'),
(7, 'Pemilihan peminatan IIK (Ilmu ilmu keagamaan), rata rata nilai mata pelajaran PAI (Aqidah-Akhlaq, Qur an Hadits, Fiqih, SKI) dari semester 1 sampai 5 minimal 81,00 atay rata rata nilainya 80,00 dengan syarat berprestasi dalam lomba juara (1,2,3) tingkat propinsi atau mewakili sebagai peserta tingkat nasional dalam cabang lomba (Foto copy bukti dilampirkan)', 7, '7', 2, '2023-03-03 07:58:25', '2023-03-03 07:58:25'),
(8, 'Melampirkan fotocopy nilai raport semester I,II,III,IV,V sebanyak 1 rangkap yang telah dilegalisir setiap calon peserta didik baru yang direkomendasikan oleh pihak Madrasah', 8, '7', 2, '2023-03-03 07:58:25', '2023-03-03 07:58:25'),
(9, 'Melampirkan fotocopy kartu keluarga sebanyak 1 lembar (yang ada NIK nya) dan Akta Kelahiran', 9, '', 2, '2023-03-03 07:58:25', '2023-03-03 07:58:25'),
(10, 'Melampirkan pas photo ukuran 3x4 sebanyak 2 lembar yang disetempel dii formulir pendaftaran', 10, '', 2, '2023-03-03 07:58:25', '2023-03-03 07:58:25'),
(11, 'Semua persyaratan dimasukkan kedalam MAP : Warna hijau program IIK, Kuning program IPA, Merah program IPS', 12, '', 2, '2023-03-03 07:58:25', '2023-03-03 07:58:25'),
(12, 'Bagi calon peserta seleksi yang berprestasi juara dalam bidang lomba kejuaraan harus memperlihatkan piagam aslinya', 13, '', 2, '2023-03-03 07:58:25', '2023-03-03 07:58:25'),
(13, 'Photocopi kartu peserta ujian nasional', 14, '', 2, '2023-03-03 07:58:25', '2023-03-03 07:58:25'),
(14, 'Tempat MAN 1 Hulu Sungai TEngah', 1, '', 4, '2023-03-03 07:58:25', '2023-03-03 07:58:25'),
(15, 'Bagi peserta didik baru yang telah meregistrasi biaya atau uang regristasi tidak bisa diambil kembali jika mengundurkan diri', 2, '', 5, '2023-03-03 07:58:25', '2023-03-03 07:58:25'),
(16, 'Bagi peserta seleksi penerimaan peserta didik baru yang dinyatakan lulus namun tidak lulus pada Madrasah/Sekolah asal (MTs/SMP) maka dinyatakan gugur sebagai peserta didik di Madrasah Aliyah Negeri 1 Hulu Sungai Tengah', 3, '', 5, '2023-03-03 07:58:25', '2023-03-03 07:58:25'),
(17, 'Hal-hal lain yang belum jelas dapat ditanyakan pada panitia penerimaan peserta didik baru', 2, '', 6, '2023-03-03 07:58:26', '2023-03-03 07:58:26'),
(18, 'Biaya registrasi akan ditentukan oleh panitia setelah pengumuman kelulusan', 3, '', 6, '2023-03-03 07:58:26', '2023-03-03 07:58:26');

-- --------------------------------------------------------

--
-- Table structure for table `siswas`
--

CREATE TABLE `siswas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `photo` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_lengkap` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tempat_lahir` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_kelamin` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nisn` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `asal_sekolah` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `desa_kelurahan` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kecamatan` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_kk` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_ayah` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon_ayah` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pekerjaan_ayah` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_ibu` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon_ibu` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pekerjaan_ibu` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_kss_kps` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_kip` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  'nama_wali'	varchar(100)	COLLATE utf8mb4_unicode_ci	DEFAULT NULL,		
 	'pekerjaan_wali'	varchar(100)	COLLATE utf8mb4_unicode_ci	DEFAULT NULL,	
 	'hubungan_wali'	varchar(100)	COLLATE utf8mb4_unicode_ci	DEFAULT NULL,
 	'telepon_wali'	varchar(100)	COLLATE utf8mb4_unicode_ci	DEFAULT NULL,

  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int(11) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `status`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@gmail.com', 'Root', 1, NULL, '$2y$10$7dN5zrYhA2OdWUHZHINWj.oi.2xMRYp7bCZyJaTzq1cb2xu47/H9q', NULL, '2023-03-03 00:58:23', '2024-09-03 21:50:45'),
(2, 'Pegawai', 'pegawai123@gmail.com', 'Admin', 1, NULL, '$2y$10$a5DlW8I221p3k/cgVThSBuR4iaHXNTfpYtU3Rggwfiz/W8hb9WLly', NULL, '2023-03-03 00:58:23', '2024-09-03 21:47:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alur_pendaftarans`
--
ALTER TABLE `alur_pendaftarans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booklets`
--
ALTER TABLE `booklets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `calon_pesertas`
--
ALTER TABLE `calon_pesertas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category_persyaratans`
--
ALTER TABLE `category_persyaratans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jadwals`
--
ALTER TABLE `jadwals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jadwal_tests`
--
ALTER TABLE `jadwal_tests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nilai_tests`
--
ALTER TABLE `nilai_tests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `persyaratans`
--
ALTER TABLE `persyaratans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `siswas`
--
ALTER TABLE `siswas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `siswas_nisn_unique` (`nisn`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alur_pendaftarans`
--
ALTER TABLE `alur_pendaftarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booklets`
--
ALTER TABLE `booklets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `calon_pesertas`
--
ALTER TABLE `calon_pesertas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `category_persyaratans`
--
ALTER TABLE `category_persyaratans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jadwals`
--
ALTER TABLE `jadwals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jadwal_tests`
--
ALTER TABLE `jadwal_tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `nilai_tests`
--
ALTER TABLE `nilai_tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `persyaratans`
--
ALTER TABLE `persyaratans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `siswas`
--
ALTER TABLE `siswas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
