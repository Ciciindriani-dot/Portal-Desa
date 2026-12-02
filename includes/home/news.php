<?php
$query = "SELECT berita.*, kategori.nama AS nama_kategori, users.username
            FROM berita 
            LEFT JOIN kategori ON berita.id_kategori = kategori.id 
            LEFT JOIN users ON berita.id_user = users.id
            WHERE berita.status = 'diterima'
            ORDER BY berita.id DESC";
$result = mysqli_query($conn, $query);
include "./lib/format-tanggal.php"
?>


<section id="berita" class="py-24 bg-white">
    <div class="px-6 mx-auto max-w-7xl sm:px-8 lg:px-12">

        <!-- Header -->
        <div class="mb-20">
            <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center">
                <div class="space-y-4">
                    <span class="text-xs font-semibold text-slate-600 tracking-[0.2em] uppercase border-b border-slate-300 pb-2 inline-block">
                        Informasi Terbaru
                    </span>
                    <h2 class="text-5xl sm:text-6xl font-bold text-slate-900 tracking-tight leading-[1.1]">
                        Berita Terkini
                    </h2>
                    <p class="max-w-2xl text-xl font-light leading-relaxed text-slate-600">
                        Ikuti perkembangan terbaru dan informasi penting dari desa kami.
                    </p>
                </div>
                <a href="http://localhost/kuliah/pbl/berita"
                    class="inline-flex px-8 py-3 font-semibold tracking-wide transition-all duration-300 border-2 rounded-lg border-slate-300 text-slate-900 hover:border-[#2D5016] hover:bg-[#2D5016] hover:text-white whitespace-nowrap">
                    Lihat Semua
                </a>

            </div>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
            <?php while ($data = mysqli_fetch_assoc($result)) { ?>
                <a href="http://localhost/kuliah/pbl/detail-berita.php?id=<?php echo $data['id']; ?>" class="group bg-white rounded-lg overflow-hidden border border-[#e8e0d5] hover:border-[#2d5016] transition-all duration-300 hover:shadow-lg hover:-translate-y-1">

                    <!-- Image -->
                    <div class="relative aspect-[4/3] overflow-hidden bg-[#e8e0d5]">
                        <?php if (!empty($data['gambar'])): ?>
                            <img src="./uploads/<?= $data['gambar'] ?>"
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
    </div>
</section>