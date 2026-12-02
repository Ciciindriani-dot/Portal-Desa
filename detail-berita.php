<?php
include 'config/koneksi.php';
include 'includes/header_tailwind.php';
include 'lib/format-tanggal.php';


$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT berita.*, kategori.nama AS nama_kategori, users.username
            FROM berita
            LEFT JOIN kategori ON berita.id_kategori = kategori.id 
            LEFT JOIN users ON berita.id_user = users.id
            WHERE berita.id='$id'
            ORDER BY berita.id DESC");



if (mysqli_num_rows($q) > 0) {
    $data = mysqli_fetch_assoc($q);
    $id_kategori = $data['id_kategori']; // ambil kategori dari berita detail

    $related = mysqli_query($conn, "SELECT berita.*, kategori.nama AS nama_kategori
            FROM berita
            LEFT JOIN kategori ON berita.id_kategori = kategori.id
            WHERE berita.id_kategori = '$id_kategori'
            AND berita.id != '$id'     
            ORDER BY berita.id DESC
            LIMIT 4");
?>
    <?php
    include 'includes/navbar.php';
    ?>
    <main>
        <article class="max-w-4xl px-4 py-16 mx-auto sm:px-6 lg:px-8 sm:py-20">
            <!-- Back Button -->
            <a href="http://localhost/kuliah/pbl/berita/" class="inline-flex items-center text-[#2d5016] font-semibold mb-8 hover:gap-1 transition-all duration-300">
                <span class="mr-2">←</span>
                Kembali ke Berita
            </a>

            <!-- Article Header -->
            <div class="mb-10">
                <div class="flex items-center gap-3 mb-4">
                    <!-- REPLACE: category -->
                    <span class="text-xs font-semibold text-white bg-[#2d5016] px-3 py-1 rounded-full">
                        <?= $data['nama_kategori'] ?>
                    </span>
                    <!-- REPLACE: date -->
                    <span class="text-sm text-[#999999]">
                        <?= tanggal_indo($data['tanggal']) ?>
                    </span>
                </div>

                <!-- REPLACE: title -->
                <h1 class="text-4xl sm:text-5xl font-serif font-bold text-[#1a1a1a] mb-4">
                    <?= $data['judul'] ?>
                </h1>

                <div class="flex items-center gap-2 text-[#6b6b6b]">
                    <span class="text-sm">Oleh</span>
                    <!-- REPLACE: author -->
                    <span class="font-semibold text-[#1a1a1a]">
                        <?= $data['username'] ?>
                    </span>
                </div>
            </div>

            <!-- Featured Image -->
            <div class="relative w-full aspect-[3/4] md:aspect-video  rounded-lg overflow-hidden mb-12 bg-[#f0ede8] border border-[#e8e6e1]">
                <!-- REPLACE: news.image -->
                <img src="uploads/<?= $data['gambar'] ?>" alt="Gambar Berita" class="object-cover w-full h-full" />
            </div>

            <!-- Article Content -->
            <div class="mb-16 prose prose-lg max-w-none">
                <div class="space-y-6">
                    <div class="whitespace-pre-line">
                        <?= htmlspecialchars($data['isi']) ?>
                    </div>

                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-[#e8e6e1] my-12"></div>
            <?php if (mysqli_num_rows($related) > 0) { ?>
                <!-- Related News -->
                <section>
                    <h2 class="text-2xl font-serif font-bold text-[#1a1a1a] mb-8">Berita Terkait</h2>

                    <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                        <?php while ($r = mysqli_fetch_assoc($related)) { ?>
                            <article class="group">
                                <a href="http://localhost/kuliah/pbl/detail-berita.php?id=<?= $r['id'] ?>" class="block bg-white rounded-lg overflow-hidden border border-[#e8e6e1] hover:shadow-lg transition-shadow duration-300">
                                    <div class="relative aspect-[4/3] overflow-hidden bg-[#f0ede8]">
                                        <img src="uploads/<?= $r['gambar'] ?>" alt="Related 1" class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-105" />
                                    </div>
                                    <div class="p-4">
                                        <span class="text-xs font-semibold text-white bg-[#2d5016] px-2 py-1 rounded mb-2 inline-block">
                                            <?= $r['nama_kategori'] ?>
                                        </span>
                                        <h3 class="font-serif font-bold text-[#1a1a1a] group-hover:text-[#2d5016] transition-colors duration-300 line-clamp-2">
                                            <?= $r['judul'] ?>
                                        </h3>
                                        <p class="text-xs text-[#999999] mt-2"><?= tanggal_indo($data['tanggal']) ?></p>
                                    </div>
                                </a>
                            </article>
                        <?php } ?>
                    </div>
                </section>
            <?php } ?>
        </article>
    </main>
    <?php
    include 'includes/home/footer.php';
    ?>
<?php
} else {
?>
    <?php
    include 'includes/navbar.php';
    ?>
    <div class="flex flex-col w-full min-h-screen">
        <main class="flex flex-col justify-center flex-grow w-full max-w-4xl px-4 mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-serif font-bold text-[#1a1a1a] mb-4">Berita Tidak Ditemukan</h1>
            <p class="text-[#6b6b6b] mb-6">Maaf, berita yang Anda cari tidak tersedia.</p>
            <a href="http://localhost/kuliah/pbl/berita/" class="text-[#2d5016] font-semibold hover:underline" aria-label="Kembali ke Berita">
                Kembali ke Berita
            </a>
        </main>
        <?php
        include 'includes/home/footer.php';
        ?>
    </div>
<?php
}
?>