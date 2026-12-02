<?php
include '../config/koneksi.php';
include '../includes/header_tailwind.php';
include '../lib/format-tanggal.php';

// Ambil parameter filter dari URL
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$kategori_filter = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, $_GET['kategori']) : '';

// Build query dengan filter
$query = "SELECT berita.*, kategori.nama AS nama_kategori, users.username
            FROM berita 
            LEFT JOIN kategori ON berita.id_kategori = kategori.id 
            LEFT JOIN users ON berita.id_user = users.id
            WHERE berita.status = 'diterima' AND 1=1";

// Filter search
if (!empty($search)) {
    $query .= " AND (berita.judul LIKE '%$search%' OR berita.isi LIKE '%$search%')";
}

// Filter kategori
if (!empty($kategori_filter)) {
    $query .= " AND kategori.nama = '$kategori_filter'";
}

$query .= " ORDER BY berita.id DESC";

$result = mysqli_query($conn, $query);
$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id DESC");

?>
<?php include '../includes/navbar.php'; ?>

<main class="min-h-screen bg-[#faf8f3]">

    <!-- Hero Section -->
    <section class="bg-[#2d5016] text-[#faf8f3] py-16 md:py-20">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <h1 class="mb-4 font-serif text-4xl font-bold md:text-5xl">Berita & Pengumuman</h1>
            <p class="text-lg text-[#d4ccc0] max-w-2xl">
                Tetap terdepan dengan informasi terbaru, acara mendatang, dan pengembangan desa kami
            </p>
        </div>
    </section>

    <!-- Search & Filter Section -->
    <section class="bg-[#faf8f3] py-8 border-b border-[#e8e0d5]">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">

            <!-- Search Bar -->
            <form method="GET" action="" class="mb-6">
                <div class="flex gap-2">
                    <input
                        type="text"
                        name="search"
                        value="<?= htmlspecialchars($search) ?>"
                        placeholder="Cari berita..."
                        class="flex-1 px-4 py-3 bg-white border border-[#d4ccc0] rounded-lg text-[#2d5016] placeholder-[#6b6b6b]/50 focus:outline-none focus:ring-2 focus:ring-[#2d5016]" />

                    <!-- Hidden input untuk maintain kategori saat search -->
                    <?php if (!empty($kategori_filter)) { ?>
                        <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori_filter) ?>">
                    <?php } ?>

                    <button type="submit" class="px-6 py-3 bg-[#2d5016] text-[#faf8f3] rounded-lg font-medium hover:bg-[#234012] transition-colors">
                        Cari
                    </button>

                    <?php if (!empty($search) || !empty($kategori_filter)) { ?>
                        <a href="?" class="px-6 py-3 bg-[#d4ccc0] text-[#2d5016] rounded-lg font-medium hover:bg-[#c4bca0] transition-colors">
                            Reset
                        </a>
                    <?php } ?>
                </div>
            </form>

            <!-- Category Filter -->
            <div class="flex flex-wrap gap-3">
                <a href="?<?= !empty($search) ? 'search=' . urlencode($search) : '' ?>"
                    class="px-4 py-2 rounded-full text-sm font-medium <?= empty($kategori_filter) ? 'bg-[#2d5016] text-[#faf8f3]' : 'bg-white text-[#2d5016] border border-[#d4ccc0] hover:bg-[#2d5016] hover:text-[#faf8f3]' ?> transition-all">
                    Semua Kategori
                </a>

                <?php while ($kat = mysqli_fetch_assoc($kategori)) {
                    $is_active = ($kategori_filter == $kat['nama']);
                    $url_params = !empty($search) ? 'search=' . urlencode($search) . '&kategori=' . urlencode($kat['nama']) : 'kategori=' . urlencode($kat['nama']);
                ?>
                    <a href="?<?= $url_params ?>"
                        class="px-4 py-2 rounded-full text-sm capitalize font-medium <?= $is_active ? 'bg-[#2d5016] text-[#faf8f3]' : 'bg-white text-[#2d5016] border border-[#d4ccc0] hover:bg-[#2d5016] hover:text-[#faf8f3]' ?> transition-all">
                        <?= $kat['nama'] ?>
                    </a>
                <?php } ?>
            </div>

            <!-- Filter Info -->
            <?php if (!empty($search) || !empty($kategori_filter)) { ?>
                <div class="mt-4 text-sm text-[#6b6b6b]">
                    Menampilkan hasil untuk:
                    <?php if (!empty($search)) { ?>
                        <span class="font-medium text-[#2d5016]">"<?= htmlspecialchars($search) ?>"</span>
                    <?php } ?>
                    <?php if (!empty($kategori_filter)) { ?>
                        <?= !empty($search) ? 'di kategori' : '' ?>
                        <span class="font-medium text-[#2d5016] capitalize"><?= htmlspecialchars($kategori_filter) ?></span>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- News Grid -->
    <section class="py-16 bg-[#faf8f3]">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">

            <?php if (mysqli_num_rows($result) > 0) { ?>
                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    <?php while ($data = mysqli_fetch_assoc($result)) { ?>
                        <a href="http://localhost/kuliah/pbl/detail-berita.php?id=<?php echo $data['id']; ?>" class="group bg-white rounded-lg overflow-hidden border border-[#e8e0d5] hover:border-[#2d5016] transition-all duration-300 hover:shadow-lg hover:-translate-y-1">

                            <!-- Image -->
                            <div class="relative aspect-[4/3] overflow-hidden bg-[#e8e0d5]">
                                <?php if (!empty($data['gambar'])): ?>
                                    <img src="../uploads/<?= $data['gambar'] ?>"
                                        alt="<?= htmlspecialchars($data['judul']) ?>"
                                        class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-110" />
                                    <div class="absolute top-4 right-4">
                                        <span class="inline-block bg-[#2d5016] capitalize text-[#faf8f3] px-3 py-1 rounded-full text-xs font-medium">
                                            <?= $data['nama_kategori'] ?>
                                        </span>
                                    </div>
                                <?php else: ?>
                                    <div class="flex items-center justify-center w-full h-full text-[#2d5016] text-sm font-medium">
                                        Tidak ada gambar
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Content -->
                            <div class="p-6">
                                <p class="text-xs text-[#6b6b6b] mb-3 font-medium"><?= tanggal_indo($data['tanggal']) ?></p>
                                <h3 class="text-lg font-serif font-bold text-[#2d5016] mb-3 line-clamp-2 group-hover:underline">
                                    <?= $data['judul'] ?>
                                </h3>
                                <p class="text-sm text-[#6b6b6b] line-clamp-2 mb-4">
                                    <?= htmlspecialchars(substr(strip_tags($data['isi']), 0, 150)) ?>...
                                </p>
                                <div class="inline-flex items-center text-sm font-medium text-[#2d5016] gap-1 group-hover:gap-2 transition-all">
                                    Baca Selengkapnya
                                    <span>→</span>
                                </div>
                            </div>

                        </a>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <!-- Tidak ada berita -->
                <div class="py-16 text-center">
                    <p class="text-xl text-[#6b6b6b] mb-2">Tidak ada berita ditemukan</p>
                    <p class="text-[#6b6b6b]/70 mb-4">Coba ubah filter atau cari dengan kata kunci lain</p>
                    <a href="?" class="inline-block px-6 py-3 bg-[#2d5016] text-[#faf8f3] rounded-lg font-medium hover:bg-[#234012] transition-colors">
                        Lihat Semua Berita
                    </a>
                </div>
            <?php } ?>

        </div>
    </section>

</main>

<?php include '../includes/home/footer.php'; ?>