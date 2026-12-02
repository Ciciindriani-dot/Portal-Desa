-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 06, 2026 at 11:36 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `portal_berita`
--

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `isi` text COLLATE utf8mb4_general_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_kategori` int DEFAULT NULL,
  `id_user` int NOT NULL,
  `tanggal` date DEFAULT NULL,
  `status` enum('diterima','pending','ditolak') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `judul`, `isi`, `gambar`, `id_kategori`, `id_user`, `tanggal`, `status`) VALUES
(6, 'MTQ ke-VI Lintau Buo Utara 2025: 357 Kafilah Ramaikan Lubuak Jantan, Warga Tegas Tolak LGBT dan Judi Online', 'Tanah Datar — MTQ Nasional tingkat Kecamatan Lintau Buo Utara ke-VI digelar di Lapangan Bola Kaki Kubang, Nagari Lubuak Jantan, Jumat (17/10/2025). Mengangkat tema “Bumikan Al-Qur’an Guna Mewujudkan Masyarakat Madani Menuju Kemakmuran Berjiwa Qur’ani”, kegiatan ini diikuti 357 kafilah dari lima nagari dan mempertandingkan tujuh cabang lomba seperti Tilawah, Hifzil Qur’an hingga Kaligrafi. Suasana acara dipadati peserta dan warga yang antusias mendukung kegiatan syiar Islam ini.\r\n\r\nAsisten I Pemkab Tanah Datar, Elizar, menyebut MTQ bukan sekadar lomba, namun wadah membangun karakter Qur’ani pada generasi muda. Hal senada disampaikan Camat Lintau Buo Utara, Edo Fakhrhazi, yang menilai kegiatan ini menguatkan kebersamaan dan nilai keagamaan masyarakat. Kegiatan berjalan tertib didukung sinergi aparat dan masyarakat. Panitia berharap dari MTQ ini lahir qori-qoriah terbaik yang mampu mengharumkan nama daerah di level provinsi hingga nasional.', '1762321394_8.jpg', 4, 1, '2025-10-29', 'diterima'),
(7, 'Menatap Masa Depan: Siswa SMAN 1 Lintau Sambangi Universitas Andalas', 'Padang — Sebanyak 318 siswa kelas XII SMAN 1 Lintau bersama 18 guru pendamping mengunjungi Universitas Andalas pada Rabu, 22 Oktober 2025. Mereka melihat langsung suasana kampus, fasilitas laboratorium, ruang kelas, perpustakaan, serta berdiskusi dengan dosen di beberapa fakultas seperti Hukum, MIPA, dan Teknik untuk memperluas wawasan mengenai pilihan jurusan kuliah.\r\nKepala SMAN 1 Lintau, Dr. Irda Suryani, menyebut kunjungan ini bertujuan menumbuhkan motivasi siswa agar lebih percaya diri menentukan masa depan. Para siswa pun mengaku terinspirasi dan semakin yakin dengan minat masing-masing, sehingga kunjungan ini menjadi pengalaman berharga dalam mempersiapkan diri menuju pendidikan tinggi.', '1762321116_6.jpg', 2, 1, '2025-10-29', 'diterima'),
(8, 'Rumah Sutan Hasyim Tuanku Tinggi di Lintau (1880)', 'Judul foto dari Tropen Museum menyebut ini “Mesjid dan Surau di Lintau” (1880–1900). Namun setelah diteliti, bangunan ini lebih tepat adalah rumah Angku Sutan Hasyim Tuanku Tinggi, bukan mesjid. Ciri arsitektur Minang lama untuk mesjid berbentuk limas bersusun tiga, sedangkan bangunan pada foto ini tidak. Selain itu terlihat ada lumbung padi dan kandang bendi di sekitar bangunan—dua hal yang menunjukkan ini adalah komplek rumah.\r\n\r\nSutan Hasyim Tuanku Tinggi adalah putra dari raja adat Buo terakhir. Ia lahir sekitar 1832. Keluarganya terimbas Perang Paderi, dan bahkan setelah Belanda menduduki Lintau tahun 1833, perlawanan masih terjadi hingga 1855. Belanda kemudian mengangkat Sutan Hasyim sebagai Penghulu Kepala di Lintau sebagai strategi politik agar mudah mengontrol masyarakat. Ia memimpin hingga akhir hayatnya sekitar 1917.\r\n\r\nJika foto diperhatikan, ada seorang pria berpenampilan terpandang duduk di tangga rumah dengan dua pria berpostur besar di jendela atas yang diduga pejabat Belanda. Kemungkinan besar sosok yang duduk di tangga depan itulah Angku Sutan Hasyim Tuanku Tinggi sendiri.', '1762321259_7.jpg', 3, 1, '2025-11-01', 'diterima'),
(9, 'Buka Jalur Baru, Gunung Sago Via Lintau Buo Utara Tawarkan Panorama Eksotik', 'Tanah Datar — Pembukaan jalur baru pendakian Gunung Sago dari Jorong Bukik Nagari Tanjung Bonai dan Jorong Lingkung Nagari Batu Bulek, Lintau Buo Utara, resmi dimulai pada 1 Juli 2025. Kegiatan ini diinisiasi Agung Kosgoro, Asisten Pribadi Bupati Tanah Datar, sesuai instruksi Bupati yang menutup jalur Gunung Marapi akibat cuaca buruk dan pasca erupsi, lalu mengalihkan pendakian menuju Gunung Sago.\r\n\r\nAgung menyebut jalur baru ini cukup ekstrem namun masih alami dan perawan. Pada ketinggian 2.060 mdpl, puncak Sago menawarkan panorama eksotis—sunset di samping Gunung Marapi hingga pemandangan Danau Singkarak. Tim ekspedisi mengajak para pendaki profesional untuk mencoba jalur baru via Tanah Datar dan merasakan sendiri keindahan Sago.', '1762321546_9.jpg', 5, 1, '2025-11-05', 'diterima'),
(10, 'Dibuka Bupati, Pemuda Balai Tangah Pererat Persatuan Melalui Turnamen Bola Voly ', 'Batusangkar — Untuk mempererat silaturahmi Lintau IX Koto, pemuda Nagari Balai Tangah menggelar Open Turnamen Bola Voli Cup 1 di lapangan Tanjung Ambacang, Lintau Buo Utara, Minggu (15/9/2024). Bupati Tanah Datar Eka Putra membuka resmi kegiatan ini serta mengapresiasi pemuda sebagai panitia dan masyarakat yang mendukung. Ia menyebut turnamen ini bukan hanya ajang mencari bibit atlet, tapi juga ruang mempererat persatuan dan menggerakkan ekonomi warga. Turnamen yang diinisiasi pemuda Balai Tangah dan didukung perantau ini diharapkan berjalan aman, lancar, serta bisa dilanjutkan di masa depan. Hadir saat pembukaan camat, wali nagari, tokoh masyarakat, dan ratusan penonton menyaksikan laga perdana VBTA vs Pemuda Batu Bulek.', '1762321647_10.jpg', 6, 1, '2025-11-05', 'diterima'),
(11, 'Dulang yang Mulai Kosong: Ironi Talam Ampek di Era Modern', 'Talam ampek adalah tradisi penting dalam adat pernikahan Minangkabau di Lintau Buo Utara. Empat sajian (wajik, sikuning, siputiah, pinyaram) bukan sekadar makanan, tetapi simbol tatanan sosial dan nilai moral yang pernah menjadi media pendidikan budaya. Namun seiring modernisasi, makna ini makin kabur. Generasi muda lebih dekat ke budaya digital daripada filosofi adat. Banyak keluarga hanya menjadikan talam ampek sebagai formalitas upacara, dan bahkan mengganti isi talam demi alasan “praktis”. Kondisi ini diperkuat minimnya dukungan negara terhadap pelestarian budaya, sehingga tradisi kehilangan ruang hidupnya.\r\n\r\nPelestarian talam ampek tidak cukup hanya dengan seremoni, tapi membutuhkan revitalisasi makna. Perempuan Minangkabau (bundo kanduang) sejak lama adalah penjaga paling kuat tradisi ini, sehingga peran mereka perlu diperkuat kembali. Nilai talam ampek bisa dihidupkan lewat festival budaya, kurikulum sekolah, hingga media digital yang edukatif. Tradisi harus berdialog dengan zaman, bukan sekadar difoto untuk kenangan. Menjaga talam ampek berarti menjaga identitas kita sendiri—selama masih ada yang memahami dan merawat maknanya, tradisi ini tidak akan mati, hanya menunggu disentuh kembali dengan rasa.', '1762321831_12.jpg', 7, 1, '2025-11-05', 'diterima'),
(16, 'Kenakalan Remaja di Silaiang Bawah', 'asdasdada', '1764061810_babymetal.jpg', 4, 3, '2025-11-25', 'diterima'),
(32, 'Dolor dolores aut au', 'Cum aperiam quam rer', '', 5, 3, '2025-11-29', 'pending'),
(36, 'Minim voluptatem Ev', 'Eveniet nulla digni', '', 3, 3, '2025-11-29', 'ditolak'),
(37, 'Vitae distinctio Ci', 'Incidunt maiores ex', '', 2, 3, '2025-11-29', 'pending'),
(38, 'Veniam labore autem', 'Eius repudiandae qua', '', 3, 3, '2025-11-29', 'pending'),
(39, 'Rerum nostrud ration', 'Voluptate ullamco co', '', 5, 3, '2025-11-29', 'pending'),
(40, 'Sit nostrum perspic', 'Cupiditate qui excep', '', 4, 3, '2025-11-29', 'pending'),
(41, 'A odio excepteur sit', 'Aut nostrud quisquam', '', 7, 3, '2025-11-29', 'pending'),
(42, 'Quisquam ad asperior', 'Et unde est praesent', '', 4, 3, '2025-11-29', 'pending'),
(43, 'Quo vero tempor mole', 'Dolor eiusmod labori', '', 2, 3, '2025-12-02', 'pending'),
(44, 'Illo amet quod even', 'Tempor eveniet ipsa', '', 5, 3, '2025-12-02', 'pending'),
(47, 'Excepteur consequatu', 'Dolore sint ut ullam', '', 6, 3, '2025-12-02', 'ditolak');

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id` int NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `galeri`
--

INSERT INTO `galeri` (`id`, `judul`, `deskripsi`, `gambar`) VALUES
(4, 'pendidikan', 'Menatap Masa Depan: Siswa SMAN 1 Lintau Sambangi Universitas Andalas\r\n\r\nPadang — Atmosfer kampus Universitas Andalas pada Rabu, 22 Oktober 2025, terasa hidup dan penuh antusiasme ketika 318 siswa kelas XII SMAN 1 Lintau mengunjungi kampus bergengsi ini. B', '1762275861_IMG-20251025-WA0047.jpg'),
(5, 'Pesona', ' Wisata Alam dan Sejarah\r\nPuncak Pato\r\n\r\nPuncak Pato menawarkan panorama alam yang indah serta sarat dengan nilai Sejarah. Disinilah diikrarkannya Adat Basandi Syarak, Syarak Basandi Kitabullah.\r\nNagari Batu Bulek\r\nLintau Buo Utara ', '1762276136_images.jpeg'),
(6, 'Pertanian', 'Lintau Buo dikenal sebagai salah satu daerah dengan sektor pertanian yang kuat. Mayoritas masyarakat masih bergantung pada hasil sawah, kebun, dan peternakan sehingga perekonomian lokal masih tetap terjaga dan stabil dari generasi ke generasi.', '1762317011_3.jpg'),
(7, 'Pembangunan', 'Bupati Tanah Datar Letakkan Batu Pertama Pembangunan Kembali Masjid Muslimin Di Nagari Lubuak Jantan\r\n\r\nBatusangkar, Jurnal Minang. Dibangun kembali Masjid Muslimin Jorong Melur Nagari Lubuak Jantan Kecamatan Lintau Buo Utara, Bupati Tanah Datar Eka Putra', '1762276929_IMG-20240908-WA0048.jpg'),
(8, 'Adat Istiadat', 'Sentra Tenun Kriya Minang di Tigo Jangko, Lintau Buo, diresmikan 8 Mei 2018. Sentra terbesar ini jadi pusat pelestarian songket Minang dan tempat masyarakat belajar agar tenun Minangkabau bisa bersaing hingga nasional dan internasional.', '1762317251_4.webp'),
(9, 'Gotong Royong', 'arga Lintau Buo bersama TNI dan Polri bergotong royong memperbaiki irigasi yang rusak akibat longsor. Kerusakan ini membuat ratusan hektare sawah kekurangan air, sehingga perbaikan dilakukan manual karena akses alat berat tidak memungkinkan.', '1763999463_code.png');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama`) VALUES
(2, 'Pendidikan'),
(3, 'Sejarah'),
(4, 'Keagamaan'),
(5, 'Pariwisata'),
(6, 'Olah Raga'),
(7, 'Redaksi');

-- --------------------------------------------------------

--
-- Table structure for table `kontak`
--

CREATE TABLE `kontak` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` text COLLATE utf8mb4_general_ci,
  `pesan` text COLLATE utf8mb4_general_ci,
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kontak`
--

INSERT INTO `kontak` (`id`, `nama`, `email`, `pesan`, `tanggal`) VALUES
(35, 'Quia fugit autem no', 'hefofesu@mailinator.com', 'Aliqua Mollit tempo', '2025-11-29'),
(36, 'Iure deserunt qui es', 'fowyruh@maislinator.com', 'Natus aliquip sint s', '2025-11-29'),
(37, 'Architecto vero et e', 'kecar@mailinator.com', 'Unde id itaque aliqu', '2025-11-29'),
(44, 'Reprehenderit eiusm', 'bejufev@mailinator.com', 'At nesciunt ex magn', '2025-12-02'),
(45, 'Aut incididunt nihil', 'hezyloz@mailinator.com', 'Consequuntur dolorem', '2025-12-02'),
(46, 'Cupidatat incididunt', 'nyjape@mailinator.com', 'Sed dolorum voluptat', '2025-12-02'),
(47, 'Ipsam dolore irure t', 'jekizetu@mailinator.com', 'Et in quo et similiq', '2025-12-02'),
(48, 'Eligendi atque velit', 'zisono@mailinator.com', 'Perspiciatis archit', '2025-12-02'),
(49, 'Fugit eligendi nemo', 'tytyxyhe@mailinator.com', 'Quo iure hic volupta', '2025-12-02'),
(50, 'In reprehenderit co', 'woky@mailinator.com', 'Deserunt ea corporis', '2025-12-02'),
(51, 'Atque dolorem laboru', 'hufel@mailinator.com', 'Tempor neque blandit', '2025-12-02'),
(52, 'Habibie', 'habibiesanji@gmail.com', 'Asd', '2025-12-10');

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id`, `nama`, `deskripsi`) VALUES
(3, 'Kartu Keluarga Baru', 'Persyaratan:\r\n1. Surat nikah asli\r\n2. KTP kedua belah pihak\r\n3. Surat pengantar RT/RW\r\n4. Akta Kelahiran Anak (jika ada)'),
(4, 'Surat Pengantar', 'Persyaratan:\r\n1. KTP asli\r\n2. kartu keluarga\r\n3. Surat pengantar RT/RW\r\n4. Sebutkan kepeluan surat'),
(5, 'Pembuatan KTP', 'Persyaratan:\r\n1. Fotocopy Kartu Keluarga\r\n2. Surat pengantar RT/RW\r\n3. Pas foto 3X4 (2 lembar)\r\n4. Mengisi formulir permohonan'),
(6, 'Surat Keterangan Domisili', 'Persyaratan\r\n1. KTP asli\r\n2. Kertu keluarga\r\n3. Surat pengantar RT/RW\r\n4. Bukti kepemilikan/sewa rumah'),
(7, 'Surat Keterangan Usaha', 'Persyaratan\r\n1. KTP asli\r\n2. Kartu keluarga\r\n3. Surat pengantar RT/RW\r\n4. Foto lokasi usaha '),
(8, 'Akta Kelahiran', 'Persyaratan\r\n1. Surat keterangan lahir dan bidan/RS\r\n2. KTP orang tua\r\n3. Kartu keluarga\r\n4. Surat nikah orang tua');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_general_ci DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$HZS2d/aLWRvUV4kBIGdiG.2QzBVa0SaDQJUt2gednsYhZhr4IFl9m', 'admin'),
(3, 'Habibie', '$2y$10$HZS2d/aLWRvUV4kBIGdiG.2QzBVa0SaDQJUt2gednsYhZhr4IFl9m', 'user'),
(6, 'Testing', '$2y$10$zUKGTpVMfO9M2axbmyhHlOYx08xyMglXC2QscPQT8JGU2WthGHbwm', 'user'),
(8, 'testing2', '$2y$10$znSr.kVl8306szPjY2m02.Rit8PLKBuslovcESjwS92kySj9Ko8hm', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_kategori` (`id_kategori`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `berita`
--
ALTER TABLE `berita`
  ADD CONSTRAINT `berita_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `berita_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
