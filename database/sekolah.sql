-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 03, 2026 at 02:00 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sekolah-profil`
--

-- --------------------------------------------------------

--
-- Table structure for table `achievements`
--

CREATE TABLE `achievements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `date` date NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Pengumuman', 'pengumuman', 'Pengumuman resmi dari sekolah', '2026-03-15 21:04:12', '2026-03-15 21:04:12'),
(2, 'Prestasi', 'prestasi', 'Berita tentang prestasi siswa dan sekolah', '2026-03-15 21:04:12', '2026-03-15 21:04:12'),
(3, 'Kegiatan', 'kegiatan', 'Kegiatan-kegiatan sekolah', '2026-03-15 21:04:12', '2026-03-15 21:04:12'),
(4, 'Berita Umum', 'berita-umum', 'Berita umum seputar sekolah', '2026-03-15 21:04:12', '2026-03-15 21:04:12');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `subject`, `message`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 'kasep', 'kasep@gmail.com', '081212121212', 'Mau Daftar', 'Mau Daftar PSB min', 1, '2026-03-30 23:28:03', '2026-03-30 23:28:09');

-- --------------------------------------------------------

--
-- Table structure for table `extracurriculars`
--

CREATE TABLE `extracurriculars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `schedule` varchar(255) DEFAULT NULL,
  `coach` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `extracurriculars`
--

INSERT INTO `extracurriculars` (`id`, `name`, `description`, `schedule`, `coach`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Ekstrakurikuler Pramuka', 'Kegiatan kepramukaan melatih siswa berkarakter baik, displin, saling bekerjasama.', 'Kamis & Sabtu 13.00 s/d 16.00 WIB', 'Budi.,SP.d', 'extracurriculars/MZTbYs4gR6KwfsGr83fGqFb4NpjJgo2lFiFUKJL5.jpg', '2026-03-25 19:37:24', '2026-03-25 19:37:24'),
(2, 'Paskibra (Pasukan Pengibar Bendera)', 'Ekskul Paskibra (Pasukan Pengibar Bendera) di sekolah kami adalah wadah bagi para siswa untuk mengembangkan keterampilan kepemimpinan, kedisiplinan, dan patriotisme melalui pelatihan militer-style dan partisipasi dalam upacara bendera dan kegiatan-kegiatan seremonial lainnya. Di bawah bimbingan instruktur yang berpengalaman, para siswa akan belajar tentang protokol militer, kedisiplinan baris-berbaris, penggunaan tanda tangan, dan tata cara pengibaran bendera.', 'Jumat & Sabtu 13:00 s/d 16:00 WIB', 'Yono Fikri S.Pd', 'extracurriculars/DUYHFjbc4sGR0s7uWcpEfS0D0HrZl5CwasQ0Zxq3.jpg', '2026-03-25 19:49:52', '2026-03-25 19:49:52'),
(3, 'Ekskul Komputer & Desain Grafis', 'Kegiatan ini diharapkan dapat menjadi langkah awal bagi anggota ekskul Komputer & Desain Grafis untuk mengasah keterampilan mereka dalam bidang media digital dan desain. Dengan ilmu yang diperoleh, diharapkan peserta dapat lebih aktif berkontribusi dalam pengelolaan konten website sekolah serta mendukung dokumentasi visual yang lebih profesional.', 'Selasa & Jumat. 13:30 s/d 17:00 WIB', 'Pak Budis', 'extracurriculars/lxwizT3tJofup7VzYZ4PM5utu602Pn0tPzmOdJ1s.jpg', '2026-03-31 00:45:15', '2026-03-31 00:45:15');

-- --------------------------------------------------------

--
-- Table structure for table `facilities`
--

CREATE TABLE `facilities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `facilities`
--

INSERT INTO `facilities` (`id`, `name`, `description`, `image`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'Laboratorium Komputer', 'Laboratorium biologi merupakan salah satu sarana untuk mendukung aktivitas belajar mengajar, penelitian serta peningkatan keterampilan mahasiswa Jurusan Biologi yang terdiri atas enam sub laboratorium, yaitu Lab. Penelitian, Lab. Kultur Jaringan, Lab. Mikrobiologi, Lab. Akuakultur, Lab. Zoologi dan Lab. Botani.', 'facilities/69HWr6HTkC5lFy3ysWvrTMSm6bDVAQ2gfZeb6tVH.jpg', NULL, '2026-03-16 03:33:58', '2026-03-16 03:35:53'),
(2, 'Laboratorium Biologi', 'Laboratorium Biologi IPA', 'facilities/QGsHP5lO67Vgca4qGI7hY49IvAju1s4UOebRBEQI.jpg', NULL, '2026-03-16 03:35:26', '2026-03-16 03:35:26'),
(3, 'Lab Komputer Desain', 'Lab Komputer Desain di dukung dengan komputer yang memiliki spek yang cukup untuk mendukung kegiatan belajar mengajar', 'facilities/dEstwCoSNTyrV32Mn48BBrcXCf73t9zYDCYkmlzQ.jpg', NULL, '2026-03-31 16:59:31', '2026-03-31 17:04:14'),
(4, 'Lapangan 3 in 1', 'Lapangan Futsal & Basket', 'facilities/5X06AsuYbXGUqeH7UD2cgGfJ6IkTf5zcl2G2eeqF.jpg', NULL, '2026-03-31 17:07:32', '2026-03-31 17:07:32');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `gallery_category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `gallery_category_id`, `title`, `description`, `image`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 1, 'Pelajaran Kimia', 'Keseluruhan aktivitas ini membutuhkan waktu kurang lebih 13 hari. Persepsi siswa kelas 10 terhadapnya cukup beragam, tetapi secara umum positif. Mereka merasa puas dengan keseluruhan aktivitas, meskipun ada beberapa bagian yang kurang maksimal. Mereka belajar mengaplikasikan konsep kimia dalam konteks dunia nyata melalui cerita-cerita sederhana. Proyek ini berhasil membantu siswa kelas 10 belajar kimia dengan cara yang lebih menyenangkan.', 'galleries/kguffi2uKqfyeF6A8FPfhXXLvmPjEXEE0oM6AT1P.jpg', 0, '2026-03-15 21:10:50', '2026-03-15 21:10:50'),
(2, 2, 'Masuk Sekolah Setelah Lebaran 2026', 'Masuk Sekolah Setelah Lebaran 2026', 'galleries/SxLMlgHhG54h3mASMkYDW8kfC3wolYgxLQLlLDe8.png', 1, '2026-03-31 00:33:43', '2026-03-31 00:33:43'),
(3, 2, 'Prestasi', 'Juar Sains', 'galleries/fxciKijK8Gz3hHQKgDob6c6GZEA1eUsupQwKj4Qz.jpg', 0, '2026-03-31 00:35:02', '2026-03-31 00:35:02'),
(4, 2, 'Pramuka', 'Kegiatan Pramuka', 'galleries/TEG020YFdV4WDX1S4j1aQ1N7EQNLLIYKYQ6U2vg5.jpg', 0, '2026-03-31 00:46:47', '2026-03-31 00:46:47'),
(5, 1, 'Belajar', 'Belajar', 'galleries/z0051CS9QiZUuARNFSAEGTeRHkrWOY3arBoSG5T4.png', 0, '2026-03-31 00:49:50', '2026-03-31 00:49:50'),
(6, 1, 'Belajar Bersama', 'Penghargaan Belajar Bersama', 'galleries/B0XS104LOLH93Fx7JxSUC8fFKLrGCcDbkmZuhWP5.jpg', 0, '2026-03-31 00:52:11', '2026-03-31 00:52:11'),
(7, 2, 'Paskibraka', 'Paskibraka tingkat kota', 'galleries/7DjYSXFpZ4NgzC9eqA9iiZs5dT311DURWAwOQlMX.jpg', 0, '2026-03-31 16:38:14', '2026-03-31 16:38:14'),
(8, 2, 'Kegiatan Pramuka', 'Kegiatan Pramuka Tingkat Nasional', 'galleries/qtMBO3N5eq6Ll3n24yzyYofRL8Z24hQ8sgCMuCGd.jpg', 0, '2026-03-31 16:39:30', '2026-03-31 16:39:30');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_categories`
--

CREATE TABLE `gallery_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery_categories`
--

INSERT INTO `gallery_categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Kegiatan Belajar', 'kegiatan-belajar', 'Foto kegiatan belajar mengajar di kelas', '2026-03-15 21:04:12', '2026-03-15 21:04:12'),
(2, 'Kegiatan Ekstrakurikuler', 'kegiatan-ekstrakurikuler', 'Foto kegiatan ekstrakurikuler', '2026-03-15 21:04:12', '2026-03-15 21:04:12'),
(3, 'Perayaan & Acara', 'perayaan-acara', 'Foto perayaan dan acara sekolah', '2026-03-15 21:04:12', '2026-03-15 21:04:12'),
(4, 'Fasilitas', 'fasilitas', 'Foto fasilitas sekolah', '2026-03-15 21:04:12', '2026-03-15 21:04:12');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_04_105936_create_categories_table', 1),
(5, '2026_01_04_105937_create_contacts_table', 1),
(6, '2026_01_04_105937_create_facilities_table', 1),
(7, '2026_01_04_105937_create_gallery_categories_table', 1),
(8, '2026_01_04_105937_create_gallery_table', 1),
(9, '2026_01_04_105937_create_posts_table', 1),
(10, '2026_01_04_105937_create_teachers_table', 1),
(11, '2026_01_04_105938_create_achievements_table', 1),
(12, '2026_01_04_105938_create_extracurriculars_table', 1),
(13, '2026_01_04_105938_create_school_infos_table', 1),
(14, '2026_01_04_105938_create_settings_table', 1),
(15, '2026_03_16_040641_add_sort_order_to_teachers_table', 2),
(16, '2026_03_31_063106_add_date_to_achievements_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `meta_description` text DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `views_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `category_id`, `user_id`, `title`, `slug`, `excerpt`, `content`, `meta_description`, `featured_image`, `is_published`, `published_at`, `views_count`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'Mengajarkan Senyawa Kimia dengan Cara yang Asyik', 'mengajarkan-senyawa-kimia-dengan-cara-yang-asyik', 'Kimia dianggap sebagai salah satu materi yang paling sulit oleh sebagian besar siswa SMA, hal ini tercermin dari hasil belajar siswa yang cenderung rendah dalam pelajaran kimia. Kondisi tersebut mengindikasikan adanya kesulitan belajar yang dihadapi siswa, meskipun bentuk kesulitannya belum jelas. Mari kita bahas lebih lanjut.', 'Mengapa kimia itu sulit?\r\n\r\nAda beberapa alasan mengapa mata pelajaran ini dianggap sulit. Pertama, kimia dianggap membosankan, karena seringkali diajarkan dengan cara yang sangat konvensional, yaitu ceramah (komunikasi satu arah) dan hafalan. Kedua, meskipun dalam mata pelajaran ini terdapat aktivitas praktikum, seringkali aktivitas ini masih berdasarkan buku teks dan kurang relevan dengan pengalaman sehari-hari. Siswa seringkali tidak bisa menemukan benang merah dari praktikum itu dengan manfaatnya dalam kehidupan sehari-hari.\r\n\r\nMengajar kimia, terlebih senyawa kimia, memerlukan strategi yang cermat. Untuk apa siswa harus menghafalkan jenis-jenis senyawa asam dengan penamaannya yang satu kata saja bisa sampai puluhan huruf? Guru Kimia perlu membantu siswa mendapatkan konteks yang lebih luas untuk menempatkan materi senyawa kimia. Dengan demikian pembelajaran ini menjadi lebih bermakna.\r\n\r\nSolusi: Storytelling!\r\n\r\nSalah satu cara yang bisa digunakan untuk membuat pembelajaran lebih menarik adalah dengan storytelling. Siapa yang tidak suka storytelling? Semua orang suka cerita! Kita bisa melihat bagaimana sinetron dan infotainment diminati oleh banyak orang, karena dua program tersebut menyampaikan informasi dengan bercerita.\r\n\r\nPreferensi terhadap aktivitas bercerita ini bukan tanpa alasan. Dengan aktivitas bercerita, pendengar terbantu memahami konsep yang sulit dan membantu mereka menemukan keterkaitan dengan dunia nyata. Selain itu, metode ini menyenangkan! Mendengar cerita tidak membutuhkan aktivitas kognitif yang tinggi. Kita lebih mudah mengingat kisah yang disampaikan dibandingkan mengingat detail informasi yang disampaikan melalui kisah tersebut.\r\n\r\nLalu, bagaimana seharusnya guru mengajarkan senyawa kimia dengan bercerita? Apakah guru harus bercerita tentang sejarah garam? Tentu tidak.\r\n\r\nBagaimana menggunakan storytelling untuk mengajar kimia?\r\n\r\nRita, seorang guru di salah satu sekolah di Bandung, memiliki cara yang menarik dalam menggunakan metode bercerita untuk mengajarkan senyawa kimia. Ia mengajak siswa kelas 10 untuk membuat cerita anak-anak menggunakan senyawa kimia yang telah dipelajari. Cerita ini akan dibacakan untuk anak-anak kelas 2.\r\n\r\nTentunya, aktivitas tetap dimulai dengan pembelajaran “konvensional”. Siswa harus menghafalkan nama, jenis, dan karakteristik senyawa kimia. Bagian “membosankan” yang memang harus dilewati. Namun, bagian membosankan ini tidak perlu lama-lama dilakukan, karena setelah itu para siswa akan dibagi menjadi beberapa kelompok.\r\n\r\nSetiap kelompok menentukan alur cerita yang akan mereka gunakan, kemudian memilih senyawa kimia yang akan dimasukkan ke dalam cerita tersebut. Setelah itu, para siswa mulai mengembangkan buku cerita mereka dengan merangkai kalimat sederhana dan memilih diksi yang mudah dipahami oleh anak kelas 2.\r\n\r\nPada bagian ini, tantangan mulai muncul. Meskipun sejak awal mereka diizinkan untuk menggunakan AI, tetapi hasil yang diberikan AI tidak selalu sesuai dengan yang mereka inginkan. Pemilihan kalimat dan diksi tetap harus mereka periksa secara manual, agar benar-benar dapat dipahami oleh anak kelas 2.', 'belajar kimia', 'posts/D9YYt0FY3ofq9THYqJBLJRCvMAzou9UVUexaktfU.jpg', 1, '2026-03-15 04:13:00', 14, '2026-03-15 21:13:02', '2026-03-30 17:04:10'),
(2, 2, 1, 'Siswa Juara Lomba Sains', 'siswa-juara-lomba-sains', 'Kabar membanggakan datang dari Sekolah Smart. Salah satu siswa berprestasi berhasil mengharumkan nama sekolah dengan meraih juara pada ajang Lomba Sains Tingkat Nasional.', 'Kabar membanggakan datang dari Sekolah Smart. Salah satu siswa berprestasi berhasil mengharumkan nama sekolah dengan meraih juara pada ajang Lomba Sains Tingkat Nasional. Pencapaian ini menjadi wujud nyata dari dedikasi, ketekunan, dan semangat belajar yang tinggi, sekaligus mencerminkan komitmen sekolah dalam menciptakan generasi unggul yang mampu bersaing di tingkat nasional. Prestasi tersebut diharapkan menjadi motivasi bagi seluruh peserta didik untuk terus berprestasi dan mengembangkan potensi terbaik yang dimiliki.', 'juara, sains', 'posts/jI9B3QPTVOrFh3Ymgab5FfqaknwLnD3ytwN0akX6.jpg', 1, '2026-03-30 01:00:00', 1, '2026-03-30 23:38:36', '2026-03-30 23:38:42'),
(3, 2, 1, 'Siswa Sekolah Smart Raih Juara Lomba Matematika', 'siswa-sekolah-smart-raih-juara-lomba-matematika', 'Kabar membanggakan datang dari Sekolah Smart. Salah satu siswa berprestasi berhasil mengukir prestasi gemilang dengan meraih juara pada ajang Lomba Matematika.', 'Kabar membanggakan datang dari Sekolah Smart. Salah satu siswa berprestasi berhasil mengukir prestasi gemilang dengan meraih juara pada ajang Lomba Matematika. Pencapaian ini mencerminkan ketekunan, kemampuan berpikir logis, serta kualitas pembinaan akademik yang terus dikembangkan di lingkungan sekolah. Keberhasilan tersebut diharapkan menjadi motivasi bagi seluruh peserta didik untuk terus meningkatkan prestasi dan percaya diri dalam berkompetisi. Siswa Sekolah Smart berhasil meraih juara dalam ajang Lomba Matematika. Prestasi ini menjadi kebanggaan bagi sekolah sekaligus bukti nyata semangat belajar dan kerja keras dalam meraih hasil terbaik.', 'Lomba Mtematika', 'posts/5OZbPLLgwZMTAQTrzcSUDU9OuJoNHHDMwsOhgIFP.jpg', 1, '2026-03-23 01:00:00', 0, '2026-03-30 23:40:47', '2026-03-30 23:40:47'),
(4, 4, 1, 'Memperingati Hari Guru Nasional 2024: Guru Hebat, Indonesia Kuat', 'memperingati-hari-guru-nasional-2024-guru-hebat-indonesia-kuat', 'Pada tanggal 25 November 2025, seluruh masyarakat Indonesia memperingati Hari Guru Nasional dengan tema \"Guru Hebat, Indonesia Kuat.\"', 'Memperingati Hari Guru Nasional 2024: Guru Hebat, Indonesia Kuat\r\n\r\n 24 November 2024    Dibaca: 1241 Pengunjung\r\n\r\nSelamat Hari Guru Nasional 2025! Terima kasih kepada semua guru yang telah berkontribusi dalam mencerdaskan bangsa. Guru Hebat, Indonesia Kuat!\r\n\r\nPada tanggal 25 November 2025, seluruh masyarakat Indonesia memperingati Hari Guru Nasional dengan tema \"Guru Hebat, Indonesia Kuat.\" Hari ini memberikan penghargaan yang setinggi-tingginya kepada para guru yang telah berkontribusi dalam mencerdaskan kehidupan bangsa. Para guru bukan hanya sebagai pengajar, tetapi juga sebagai pahlawan yang mendidik dan membentuk karakter generasi penerus.\r\n\r\nSebagai lembaga pendidikan dan kesehatan yang turut mendukung perkembangan masyarakat, RSU Negara turut merayakan hari spesial ini. Para tenaga pendidik berperan penting dalam menciptakan generasi yang sehat, cerdas, dan bermanfaat bagi bangsa. Di momen Hari Guru Nasional ini, mari kita bersama-sama menghargai perjuangan dan dedikasi guru-guru di seluruh Indonesia.\r\n\r\nSelamat Hari Guru Nasional 2024! Terima kasih atas dedikasi, pengorbanan, dan kontribusinya dalam memajukan pendidikan di Indonesia.', 'Hari Guru', 'posts/X1CW6rB9FLIxGHNrrNVB6Hgpk257Ea2mPJnVFCJb.jpg', 1, '2025-11-25 01:00:00', 1, '2026-03-30 23:45:19', '2026-03-30 23:45:32'),
(5, 1, 1, 'Masuk Sekolah Setelah Lebaran 2026', 'masuk-sekolah-setelah-lebaran-2026', 'Pemerintah sudah menetapkan jadwal libur panjang Idulfitri 1447 Hijriah atau Lebaran 2026 melalui kalender pendidikan. Momen ini menjadi waktu berharga bagi siswa dan orang tua untuk berkumpul bersama keluarga besar.', 'Persiapan kembali ke sekolah membutuhkan koordinasi yang sangat baik antara orang tua dan anak di rumah. Orang tua sebaiknya memeriksa kembali tugas atau proyek sekolah yang guru berikan sebelum libur dimulai. Jangan biarkan anak mengerjakan semua tugas tersebut secara mendadak pada malam hari sebelum sekolah masuk. Tindakan tersebut hanya akan memicu rasa stres yang tidak perlu pada anak maupun orang tua. Pastikan juga kondisi kesehatan fisik anak tetap prima setelah mereka melakukan perjalanan mudik yang melelahkan. Berikan asupan nutrisi yang seimbang dan waktu istirahat yang cukup untuk menjaga daya tahan tubuh anak.\r\nKami menyarankan orang tua untuk rutin mengecek pengumuman terbaru dari pihak sekolah secara berkala. Sekolah biasanya mengadakan acara halal bihalal sederhana pada hari pertama anak-anak masuk ke kelas. Terkadang, guru juga akan memberikan pengarahan singkat terkait persiapan ujian akhir semester yang sudah dekat. Dengan mengetahui jadwal pasti lebih awal, Anda bisa merencanakan waktu kepulangan dari kampung halaman dengan lebih tenang. Hindari melakukan perjalanan balik pada puncak arus mudik agar anak tidak terlalu lelah saat sampai di rumah.', 'Masuk Sekolah', 'posts/4sCa106jeQlM3PxBjZQCJ42ZGn8tcLzmirLRPF2B.png', 1, '2026-03-30 01:00:00', 0, '2026-03-31 00:32:16', '2026-03-31 00:32:16');

-- --------------------------------------------------------

--
-- Table structure for table `school_infos`
--

CREATE TABLE `school_infos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `about` text DEFAULT NULL,
  `history` text DEFAULT NULL,
  `vision` text DEFAULT NULL,
  `mission` text DEFAULT NULL,
  `motto` varchar(255) DEFAULT NULL,
  `organizational_structure_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `school_infos`
--

INSERT INTO `school_infos` (`id`, `about`, `history`, `vision`, `mission`, `motto`, `organizational_structure_image`, `created_at`, `updated_at`) VALUES
(1, 'Sekolah Smart adalah sekolah dasar negeri yang berkomitmen untuk memberikan pendidikan berkualitas tinggi kepada siswa-siswi kami. Kami percaya bahwa setiap anak memiliki potensi unik yang perlu dikembangkan dalam lingkungan yang aman, mendukung, dan menyenangkannnnnnnnnnn.', 'Sekolah Smart didirikan pada tahun 2001 dengan tujuan memberikan akses pendidikan yang merata bagi anak-anak di daerah Ketawang Karay dan sekitarnya. Selama lebih dari 40 tahun, sekolah kami telah menjadi pilar pendidikan di komunitas kami, menghasilkan lulusan-lulusan yang berprestasi dan berkarakter.', 'Menjadi sekolah dasar yang unggul dalam prestasi, berkarakter mulia, dan berwawasan lingkungannnnnnnnnnnnn.', '1. Menyelenggarakan pendidikan yang berkualitas dan inovatif\r\n2. Mengembangkan potensi siswa secara optimal\r\n3. Menanamkan nilai-nilai karakter yang kuat\r\n4. Menciptakan lingkungan belajar yang kondusif\r\n5. Menjalin kerjasama yang baik dengan orang tua dan masyarakatttttttt', 'Cerdas, Berkarakter, dan Berprestasi', NULL, '2026-03-15 21:04:12', '2026-03-16 03:27:59');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'text',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES
(1, 'school_name', 'SDN Ketawang Karay', 'text', '2026-03-15 21:04:12', '2026-03-15 21:04:12'),
(2, 'school_address', 'Jl. Pendidikan No. 123, Ketawang Karay, Kecamatan Ganding, Kabupaten Sumenep', 'textarea', '2026-03-15 21:04:12', '2026-03-15 21:04:12'),
(3, 'school_phone', '(0328) 123-4567', 'text', '2026-03-15 21:04:12', '2026-03-15 21:04:12'),
(4, 'school_email', 'info@sdnketawangkaray.sch.id', 'text', '2026-03-15 21:04:12', '2026-03-15 21:04:12'),
(5, 'school_logo', NULL, 'image', '2026-03-15 21:04:12', '2026-03-15 21:04:12'),
(6, 'facebook_url', 'https://www.youtube.com/@kasep_code/videos', 'text', '2026-03-15 21:04:12', '2026-03-16 03:26:04'),
(7, 'twitter_url', 'https://www.youtube.com/@kasep_code/videos', 'text', '2026-03-15 21:04:12', '2026-03-16 03:26:04'),
(8, 'instagram_url', 'https://www.youtube.com/@kasep_code/videos', 'text', '2026-03-15 21:04:12', '2026-03-16 03:26:04'),
(9, 'youtube_url', 'https://www.youtube.com/@kasep_code/videos', 'text', '2026-03-15 21:04:12', '2026-03-16 03:26:04'),
(10, 'meta_description', 'SDN Ketawang Karay - Sekolah Dasar Negeri yang berkualitas dengan pendidikan terbaik untuk generasi masa depan.', 'textarea', '2026-03-15 21:04:12', '2026-03-15 21:04:12'),
(11, 'meta_keywords', 'SDN Ketawang Karay, Sekolah Dasar, Pendidikan, Sekolah Negeri, Sumenep', 'text', '2026-03-15 21:04:12', '2026-03-15 21:04:12'),
(12, 'site_name', 'SMA XYZ 12', 'text', '2026-03-16 03:26:04', '2026-03-16 03:26:04'),
(13, 'site_description', 'SMA XYZ 12', 'text', '2026-03-16 03:26:04', '2026-03-16 03:26:04'),
(14, 'site_address', 'Konoha 121211', 'text', '2026-03-16 03:26:04', '2026-03-16 03:26:04'),
(15, 'site_phone', '081212121212', 'text', '2026-03-16 03:26:04', '2026-03-16 03:26:04'),
(16, 'site_email', 'sekolah@gmail.com', 'text', '2026-03-16 03:26:04', '2026-03-16 03:26:04'),
(17, 'site_logo', 'settings/CazsR4ofxpKashvQpyEYUnwdwzCyVZS656ysUInx.jpg', 'text', '2026-03-16 03:26:04', '2026-03-16 03:26:04');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `name` varchar(255) NOT NULL,
  `nip` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `sort_order`, `name`, `nip`, `position`, `subject`, `photo`, `bio`, `email`, `phone`, `created_at`, `updated_at`) VALUES
(1, 0, 'Dr.Kasep.,M.Pd', '121212131314141415', 'Kepala Sekolah', NULL, 'teachers/RiOiMGGfIHGwm9ZeQxyxQ7t98sHxhrjMZDYt7CZk.jpg', NULL, 'kasep@gmail.com', '081213131313', '2026-03-16 03:11:27', '2026-03-16 03:11:27'),
(2, 0, 'Yusri S.Pd', '1414121212121212', 'Guru IPA', NULL, 'teachers/SPqtlSikyTXBT6OmU5sWz6Zy2cTVtU4noNRuDSFZ.png', 'Guru IPA Berwawasan Global, Dengan ilmu terbaru. Guru Smart', 'yusri@gmail.com', '0812121212123', '2026-03-25 19:52:58', '2026-03-25 19:52:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@gmail.com', '2026-03-15 21:04:12', '$2y$12$vlGFxzcaBr.5gsqaeU.Uj.fcR1usJ2oHwG.2.vOO0i5A4nrKSndjS', NULL, '2026-03-15 21:04:12', '2026-03-31 19:13:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `achievements`
--
ALTER TABLE `achievements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `extracurriculars`
--
ALTER TABLE `extracurriculars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `galleries_gallery_category_id_foreign` (`gallery_category_id`);

--
-- Indexes for table `gallery_categories`
--
ALTER TABLE `gallery_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gallery_categories_slug_unique` (`slug`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `posts_slug_unique` (`slug`),
  ADD KEY `posts_category_id_foreign` (`category_id`),
  ADD KEY `posts_user_id_foreign` (`user_id`);

--
-- Indexes for table `school_infos`
--
ALTER TABLE `school_infos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `teachers_nip_unique` (`nip`);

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
-- AUTO_INCREMENT for table `achievements`
--
ALTER TABLE `achievements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `extracurriculars`
--
ALTER TABLE `extracurriculars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `facilities`
--
ALTER TABLE `facilities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `gallery_categories`
--
ALTER TABLE `gallery_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `school_infos`
--
ALTER TABLE `school_infos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `galleries`
--
ALTER TABLE `galleries`
  ADD CONSTRAINT `galleries_gallery_category_id_foreign` FOREIGN KEY (`gallery_category_id`) REFERENCES `gallery_categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
