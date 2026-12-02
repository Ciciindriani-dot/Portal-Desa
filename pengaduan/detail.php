<?php
include '../config/koneksi.php';
include '../includes/header_tailwind.php';
include '../lib/format-tanggal.php';


$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM kontak WHERE id='$id'");



if (mysqli_num_rows($q) > 0) {
    $data = mysqli_fetch_assoc($q);
?>
    <?php
    include '../includes/navbar.php';
    ?>
    <main>
        <article class="max-w-4xl px-4 py-16 mx-auto sm:px-6 lg:px-8 sm:py-20">
            <!-- Back Button -->
            <a href="http://localhost/kuliah/pbl/pengaduan/" class="inline-flex items-center text-[#2d5016] font-semibold mb-8 hover:gap-1 transition-all duration-300">
                <span class="mr-2">←</span>
                Kembali ke Berita
            </a>

            <!-- Article Header -->
            <div class="mb-10">
                <div class="flex items-center gap-3 mb-4">
                    <span class="text-xs font-semibold text-white bg-[#2d5016] px-3 py-1 rounded-full">
                        <?= tanggal_indo($data['tanggal']) ?>
                    </span>

                </div>

                <!-- REPLACE: title -->
                <h1 class="text-4xl sm:text-5xl font-serif font-bold text-[#1a1a1a] mb-4">
                    Detail Pengaduan
                </h1>

                <div class="flex items-center gap-2 text-[#6b6b6b]">
                    <span class="text-sm">Oleh</span>
                    <!-- REPLACE: author -->
                    <span class="font-semibold text-[#1a1a1a]">
                        <?= $data['nama'] ?>
                    </span>
                </div>
            </div>



            <!-- Article Content -->
            <div class="mb-16 prose prose-lg max-w-none">
                <div class="space-y-6">
                    <div class="whitespace-pre-line">
                        <?= htmlspecialchars($data['pesan']) ?>
                    </div>

                </div>
            </div>


        </article>
    </main>
    <?php
    include '../includes/home/footer.php';
    ?>
<?php
} else {
?>
    <?php
    include '../includes/navbar.php';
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
        include '../includes/home/footer.php';
        ?>
    </div>
<?php
}
?>