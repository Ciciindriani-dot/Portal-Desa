<?php
include '../config/koneksi.php';
include '../includes/header_tailwind.php';
include '../lib/format-tanggal.php';
$url = '/kuliah/pbl/'; // sesuaikan path sesuai projectmu
$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama ASC");

// Cek apakah user sudah login dan rolenya
$is_logged_in = isset($_SESSION['id_user']);
$user_role = $is_logged_in ? $_SESSION['role'] : 'guest';

// Ambil berita berdasarkan role
if ($is_logged_in && $user_role == 'admin') {
    // Admin: tampilkan semua berita
    $berita_user = mysqli_query($conn, "SELECT b.*, k.nama as nama_kategori, u.username as nama_user 
                                        FROM berita b 
                                        LEFT JOIN kategori k ON b.id_kategori = k.id 
                                        LEFT JOIN users u ON b.id_user = u.id
                                        ORDER BY b.tanggal DESC LIMIT 4");
} else {
    // User biasa atau belum login: tampilkan semua berita yang sudah diterima
    if ($is_logged_in) {
        $id_user = $_SESSION['id_user'];
        // Tampilkan berita user sendiri (semua status)
        $berita_user = mysqli_query($conn, "SELECT b.*, k.nama as nama_kategori, u.username as nama_user 
                                            FROM berita b 
                                            LEFT JOIN kategori k ON b.id_kategori = k.id 
                                            LEFT JOIN users u ON b.id_user = u.id
                                            WHERE b.id_user = '$id_user'
                                            ORDER BY b.tanggal DESC LIMIT 4");
    } else {
        // Belum login: tampilkan hanya berita yang diterima
        $berita_user = mysqli_query($conn, "SELECT b.*, k.nama as nama_kategori, u.username as nama_user 
                                            FROM berita b 
                                            LEFT JOIN kategori k ON b.id_kategori = k.id 
                                            LEFT JOIN users u ON b.id_user = u.id
                                            WHERE b.status = 'diterima' AND u.role = 'user'
                                            ORDER BY b.tanggal DESC LIMIT 4");
    }
}

// Proses form hanya jika user sudah login
if ($is_logged_in && isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $id_kategori = $_POST['id_kategori'];
    $id_user = $_SESSION['id_user'];
    $tanggal = date('Y-m-d');

    // Upload gambar
    $gambar = null;
    if (!empty($_FILES['gambar']['name'])) {
        $targetDir = "../../uploads/";
        $fileName = time() . "_" . basename($_FILES["gambar"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFilePath);
        $gambar = $fileName;
    }

    $query = "INSERT INTO berita (judul, isi, gambar, id_kategori, id_user, tanggal, status)
              VALUES ('$judul', '$isi', '$gambar', '$id_kategori', '$id_user', '$tanggal', 'pending')";

    $result = mysqli_query($conn, $query);
    if ($result) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "Berita dengan judul <b>{$judul}</b> berhasil ditambah."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal tambah berita: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
}

include '../includes/navbar.php';
?>
<main class="min-h-screen bg-[#faf8f3]">
    <!-- Hero Section -->
    <section class="bg-[#2d5016] text-[#faf8f3] py-16 md:py-20">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex items-center gap-3 mb-4">
                <h1 class="text-4xl font-bold md:text-5xl">
                    Citizen Journalism
                </h1>
            </div>
            <p class="text-lg text-[#d4ccc0] max-w-3xl leading-relaxed">
                <?= $is_logged_in ?
                    'Berpartisipasilah dalam jurnalisme warga! Kirimkan berita, laporan, atau artikel Anda untuk dipublikasikan di portal berita kami.' :
                    'Platform untuk masyarakat menyampaikan berita, informasi, dan cerita yang terjadi di sekitar Anda. Suara Anda, Berita Kami.'
                ?>
            </p>
            <?php if (!$is_logged_in): ?>
                <div class="flex gap-4 mt-6">
                    <a href="../auth/register.php" class="px-6 py-3 font-semibold transition-colors bg-white text-[#2d5016] hover:bg-gray-100 rounded-lg">
                        Mulai Berkontribusi
                    </a>
                    <a href="#berita-terbaru" class="px-6 py-3 font-semibold tracking-wide text-white transition-all duration-300 border-2 rounded-lg bg-white/10 backdrop-blur-sm border-white/30 hover:bg-white/20 hover:border-white/50">
                        Lihat Berita Warga
                    </a>
                </div>
            <?php endif; ?>
            <?php if ($is_logged_in && $user_role == "user"): ?>
                <div class="flex gap-4 mt-6">
                    <a href="<?= $url ?>/berita" class="px-6 py-3 font-semibold transition-colors bg-white text-[#2d5016] hover:bg-gray-100 rounded-lg">
                        Lihat Semua Berita
                    </a>
                    <a href="<?= $url ?>user/berita/index.php" class="px-6 py-3 font-semibold tracking-wide text-white transition-all duration-300 border-2 rounded-lg bg-white/10 backdrop-blur-sm border-white/30 hover:bg-white/20 hover:border-white/50">
                        Kelola Berita Anda !
                    </a>
                </div>
            <?php endif ?>
        </div>
    </section>

    <!-- Two Column Layout -->
    <section class="py-16 bg-[#faf8f3]">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                <!-- KOLOM KIRI: Form Input atau CTA Login -->
                <?php if ($is_logged_in): ?>
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                            <h2 class="text-2xl font-bold text-foreground">Kirim Berita Anda</h2>
                        </div>

                        <!-- Info Box -->
                        <div class="p-4 mb-6 border-l-4 border-blue-500 bg-blue-50">
                            <p class="text-sm text-blue-800">
                                <strong>💡 Tips:</strong> Pastikan berita yang Anda kirim faktual, jelas, dan dilengkapi dengan sumber yang valid. Berita akan direview oleh tim redaksi sebelum dipublikasikan.
                            </p>
                        </div>
                        <form
                            method="POST"
                            enctype="multipart/form-data"
                            class="p-8 border rounded-lg bg-background border-border">

                            <!-- Judul -->
                            <div class="mb-6">
                                <label class="block mb-2 text-sm font-medium text-foreground">
                                    Judul Berita
                                </label>
                                <input
                                    type="text"
                                    id="judul"
                                    name="judul"
                                    required
                                    class="w-full px-4 py-3 border bg-secondary/50 border-border text-foreground placeholder-foreground/50 focus:outline-none focus:border-primary"
                                    placeholder="Masukkan judul berita" />
                            </div>

                            <!-- Isi Berita -->
                            <div class="mb-6">
                                <label class="block mb-2 text-sm font-medium text-foreground">
                                    Isi Berita
                                </label>
                                <textarea
                                    id="isi"
                                    name="isi"
                                    required
                                    rows="6"
                                    class="w-full px-4 py-3 border resize-none bg-secondary/50 border-border text-foreground placeholder-foreground/50 focus:outline-none focus:border-primary"
                                    placeholder="Tulis isi berita di sini..."></textarea>
                            </div>

                            <!-- ID Kategori -->
                            <div class="mb-6">
                                <label class="block mb-2 text-sm font-medium text-foreground">
                                    Kategori Berita
                                </label>
                                <select
                                    id="id_kategori"
                                    name="id_kategori"
                                    required
                                    class="w-full px-4 py-3 border bg-secondary/50 border-border text-foreground focus:outline-none focus:border-primary">
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php
                                    mysqli_data_seek($kategori, 0);
                                    while ($k = mysqli_fetch_assoc($kategori)):
                                    ?>
                                        <option value="<?= $k['id'] ?>"><?= $k['nama'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <!-- Gambar -->
                            <div class="mb-6">
                                <label class="block mb-2 text-sm font-medium text-foreground">
                                    Gambar (opsional)
                                </label>
                                <div class="relative p-8 text-center transition border-2 border-black border-dashed rounded-lg cursor-pointer bg-secondary/50 hover:bg-gray-100" id="fileWrapper">
                                    <input
                                        type="file"
                                        name="gambar"
                                        id="fileInput"
                                        accept="image/*"
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                                    <div class="pointer-events-none">
                                        <p class="font-semibold">KLIK UNTUK PILIH GAMBAR</p>
                                        <span class="block mt-2 text-sm text-gray-600">
                                            Format: JPG, PNG, GIF (Maks. 2MB)
                                        </span>
                                    </div>
                                </div>

                                <!-- Preview -->
                                <div class="hidden p-4 mt-4 bg-white border-2 border-black rounded-lg" id="filePreview">
                                    <img
                                        id="previewImage"
                                        src=""
                                        alt="Preview"
                                        class="max-w-[200px] border-2 border-black rounded">
                                    <div class="mt-2 text-sm text-gray-600">
                                        <strong>File:</strong> <span id="fileName"></span>
                                    </div>
                                </div>
                            </div>

                            <button
                                type="submit"
                                name="simpan"
                                class="w-full px-8 py-3 font-medium transition-colors rounded-lg bg-primary text-primary-foreground hover:bg-primary/90">
                                Kirim Berita
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                    <!-- CTA untuk User Belum Login -->
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                            </svg>
                            <h2 class="text-2xl font-bold text-foreground">Jadi Jurnalis Warga</h2>
                        </div>

                        <!-- Card CTA Menarik -->
                        <div class="relative overflow-hidden border bg-gradient-to-br rounded-lg from-[#2d5016] to-[#1a3009] border-border">
                            <div class="p-8 text-white">
                                <div class="mb-6">
                                    <h3 class="mb-3 text-2xl font-bold">Beritakan yang Terjadi di Sekitar Anda</h3>
                                    <p class="mb-4 text-[#d4ccc0] leading-relaxed">
                                        Menjadi mata dan telinga di lingkungan Anda. Laporkan kejadian, event, atau isu penting yang perlu diketahui publik.
                                    </p>
                                </div>

                                <!-- Keuntungan -->
                                <div class="mb-6 space-y-3">
                                    <div class="flex items-start gap-3">
                                        <svg class="flex-shrink-0 w-6 h-6 mt-1 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        <div>
                                            <p class="font-semibold">Suara Anda Didengar</p>
                                            <p class="text-sm text-[#d4ccc0]">Informasi dari Anda akan sampai ke ribuan pembaca di seluruh Indonesia</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3">
                                        <svg class="flex-shrink-0 w-6 h-6 mt-1 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        <div>
                                            <p class="font-semibold">Proses Mudah & Cepat</p>
                                            <p class="text-sm text-[#d4ccc0]">Cukup isi form, upload foto, dan kirim. Tim redaksi kami akan memverifikasi</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3">
                                        <svg class="flex-shrink-0 w-6 h-6 mt-1 text-green-300" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        <div>
                                            <p class="font-semibold">100% Gratis</p>
                                            <p class="text-sm text-[#d4ccc0]">Tidak ada biaya apapun, cukup daftar dan mulai meliput</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tombol CTA -->
                                <div class="space-y-3">
                                    <a href="../auth/register.php"
                                        class="block w-full px-8 py-4 rounded-lg font-bold text-center transition-all bg-white text-[#2d5016] hover:bg-gray-100 hover:shadow-lg">
                                        Daftar & Kirim Berita Pertama Anda
                                    </a>
                                    <a href="../auth/login.php"
                                        class="block w-full px-8 py-4 font-medium text-center text-white transition-all border-2 border-white rounded-lg hover:bg-white/10">
                                        Sudah Terdaftar? Login Di Sini
                                    </a>
                                </div>
                            </div>

                            <!-- Decorative Elements -->
                            <div class="absolute opacity-10 -right-8 -bottom-8">
                                <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z" />
                                    <path d="M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z" />
                                </svg>
                            </div>
                        </div>

                        <!-- Kategori Berita yang Bisa Dikirim -->
                        <div class="p-6 mt-6 border rounded-lg bg-background border-border">
                            <h3 class="mb-4 font-bold text-foreground">Jenis Berita yang Bisa Anda Kirim:</h3>
                            <div class="grid grid-cols-2 gap-3">
                                <?php
                                mysqli_data_seek($kategori, 0);
                                while ($k = mysqli_fetch_assoc($kategori)):
                                ?>
                                    <div class="flex items-center gap-2 p-3 transition-colors rounded bg-secondary/30 hover:bg-secondary/50">
                                        <svg class="flex-shrink-0 w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="text-sm font-medium"><?= htmlspecialchars($k['nama']) ?></span>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>

                        <!-- Statistik Menarik -->
                        <div class="grid grid-cols-3 gap-4 mt-6">
                            <div class="p-4 text-center border rounded-lg bg-background border-border">
                                <p class="text-3xl font-bold text-primary">
                                    <?php
                                    $total_berita = mysqli_query($conn, "SELECT COUNT(b.id_user) AS total FROM berita b LEFT JOIN users u ON b.id_user = u.id WHERE u.role = 'user' AND b.status = 'diterima'");
                                    $count = mysqli_fetch_assoc($total_berita);
                                    echo $count['total'];
                                    ?>+
                                </p>
                                <p class="text-xs text-gray-600">Berita Warga Terpublikasi</p>
                            </div>
                            <div class="p-4 text-center border rounded-lg bg-background border-border">
                                <p class="text-3xl font-bold text-primary">
                                    <?php
                                    $total_penulis = mysqli_query($conn, "SELECT COUNT(DISTINCT b.id_user) AS total FROM berita b LEFT JOIN users u ON b.id_user = u.id WHERE u.role = 'user'");
                                    $count = mysqli_fetch_assoc($total_penulis);
                                    echo $count['total'];
                                    ?>+
                                </p>
                                <p class="text-xs text-gray-600">Jurnalis Warga</p>
                            </div>
                            <div class="p-4 text-center border rounded-lg bg-background border-border">
                                <p class="text-3xl font-bold text-primary">
                                    <?php
                                    // Hitung berita hari ini
                                    $today = date('Y-m-d');
                                    $berita_hari_ini = mysqli_query($conn, "SELECT COUNT(*) as total FROM berita WHERE DATE(tanggal) = '$today' AND status = 'diterima'");
                                    $count = mysqli_fetch_assoc($berita_hari_ini);
                                    echo $count['total'];
                                    ?>
                                </p>
                                <p class="text-xs text-gray-600">Berita Hari Ini</p>
                            </div>
                        </div>

                        <!-- Panduan Singkat -->
                        <div class="p-6 mt-6 border border-blue-200 rounded-lg bg-blue-50">
                            <h3 class="mb-3 font-bold text-blue-900"> Panduan Pengajuan Berita</h3>
                            <ol class="space-y-2 text-sm text-blue-800">
                                <li class="flex gap-2">
                                    <span class="font-bold">1.</span>
                                    <span>Daftar akun gratis atau login jika sudah punya</span>
                                </li>
                                <li class="flex gap-2">
                                    <span class="font-bold">2.</span>
                                    <span>Tulis berita dengan judul jelas dan isi yang lengkap</span>
                                </li>
                                <li class="flex gap-2">
                                    <span class="font-bold">3.</span>
                                    <span>Upload foto pendukung (jika ada)</span>
                                </li>
                                <li class="flex gap-2">
                                    <span class="font-bold">4.</span>
                                    <span>Pilih kategori yang sesuai</span>
                                </li>
                                <li class="flex gap-2">
                                    <span class="font-bold">5.</span>
                                    <span>Tim redaksi akan review dalam 1x24 jam</span>
                                </li>
                            </ol>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- KOLOM KANAN: Daftar Berita -->
                <div id="berita-terbaru">
                    <div class="flex items-center justify-between gap-3 mb-6">
                        <h2 class="text-2xl font-bold text-foreground">
                            <?= $is_logged_in ? ($user_role == 'admin' ? 'Cuplikan Berita Warga' : 'Cuplikan Berita Anda') : 'Cuplikan Berita dari Warga' ?>
                        </h2>
                        <?php if ($is_logged_in) : ?>
                            <?php if ($user_role == "admin") : ?>
                                <a href="<?= $url ?>admin/berita/index.php" class="inline-flex px-4 py-2 text-sm border rounded-md border-primary h-fit">
                                    Kelola Berita
                                </a>
                            <?php else: ?>
                                <a href="<?= $url ?>user/berita/index.php" class="inline-flex px-4 py-2 text-sm border rounded-md border-primary h-fit">
                                    Kelola Berita
                                </a>
                            <?php endif ?>
                        <?php else: ?>
                            <a href="<?= $url ?>berita" class="inline-flex px-4 py-2 text-sm border rounded-md border-primary h-fit">
                                Lihat Berita
                            </a>
                        <?php endif ?>
                    </div>

                    <?php if (mysqli_num_rows($berita_user) > 0): ?>
                        <div class="grid gap-x-2 gap-y-4 md:grid-cols-2">

                            <?php while ($berita = mysqli_fetch_assoc($berita_user)): ?>
                                <a href="http://localhost/kuliah/pbl/detail-berita.php?id=<?php echo $berita['id']; ?>" class="group bg-white rounded-lg hover:border overflow-hidden hover:border-[#2d5016] transition-all duration-300 hover:shadow-lg ">
                                    <!-- Image -->
                                    <div class="relative  overflow-hidden bg-[#e8e0d5]">
                                        <div class="aspect-[4/3]">

                                            <?php if (!empty($berita['gambar'])): ?>
                                                <img src="../uploads/<?= $berita['gambar'] ?>"
                                                    alt="<?= htmlspecialchars($berita['judul']) ?>"
                                                    class="object-cover w-full h-full transition-transform duration-300" />
                                            <?php else: ?>
                                                <div class="flex items-center justify-center w-full h-full text-[#2d5016] text-sm font-medium">
                                                    Tidak ada gambar
                                                </div>
                                            <?php endif; ?>
                                        </div>


                                        <div class="absolute flex gap-2 top-4 right-4">
                                            <span class="inline-block bg-[#2d5016] capitalize text-[#faf8f3] px-3 py-1 rounded-full text-xs font-medium">
                                                <?= $berita['nama_kategori'] ?>
                                            </span>

                                            <?php if ($is_logged_in && $user_role != "admin") : ?>
                                                <span class="inline-block 
                <?= $berita['status'] == 'diterima' ? 'bg-green-600' : ($berita['status'] == 'ditolak' ? 'bg-red-600' : 'bg-yellow-600') ?> 
                capitalize text-white px-3 py-1 rounded-full text-xs font-medium">
                                                    <?= $berita['status'] ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>


                                    <!-- Content -->
                                    <div class="p-6">
                                        <p class="text-xs text-[#6b6b6b] mb-3 font-medium"><?= tanggal_indo($berita['tanggal']) ?></p>
                                        <h3 class="text-lg font-serif font-bold text-[#2d5016] mb-3 line-clamp-2 group-hover:underline">
                                            <?= $berita['judul'] ?>
                                        </h3>
                                        <p class="text-sm text-[#6b6b6b] line-clamp-2 mb-4">
                                            <?= htmlspecialchars(substr(strip_tags($berita['isi']), 0, 150)) ?>...
                                        </p>
                                        <div class="inline-flex items-center text-sm font-medium text-[#2d5016] gap-1 group-hover:gap-2 transition-all">
                                            Baca Selengkapnya
                                            <span>→</span>
                                        </div>
                                    </div>
                                </a>
                            <?php endwhile; ?>
                        </div>

                    <?php else: ?>
                        <div class="p-8 mt-8 text-center border bg-background border-border">
                            <p class="text-gray-500">
                                <?= $is_logged_in ? 'Belum ada berita yang tersedia.' : 'Belum ada berita yang dipublikasikan.' ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </section>

</main>

<script>
    const fileInput = document.getElementById("fileInput");
    if (fileInput) {
        fileInput.addEventListener("change", function() {
            const file = this.files[0];
            const preview = document.getElementById("filePreview");
            const previewImage = document.getElementById("previewImage");
            const fileName = document.getElementById("fileName");

            if (file) {
                preview.classList.remove("hidden");
                preview.classList.add("block");

                previewImage.src = URL.createObjectURL(file);
                fileName.innerText = file.name;
            }
        });
    }
</script>