<?php
$query = "SELECT * FROM galeri  ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<section id="galeri" class="py-24 bg-slate-50">
    <div class="px-6 mx-auto max-w-7xl sm:px-8 lg:px-12">
        <div class="mb-20 text-center">
            <span class="text-xs font-semibold text-slate-600 tracking-[0.2em] uppercase border-b border-slate-300 pb-2 inline-block mb-6">
                Galeri Kami
            </span>
            <h2 class="mb-6 text-5xl sm:text-6xl font-bold text-slate-900 tracking-tight leading-[1.1]">
                Galeri Lintau Buo
            </h2>
            <p class="max-w-2xl mx-auto text-xl font-light leading-relaxed text-slate-600">
                Koleksi momen indah yang menangkap esensi kehidupan desa kami
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">

            <!-- Gambar Item -->
            <?php while ($data = mysqli_fetch_assoc($result)) { ?>
                <div class="relative overflow-hidden transition-all duration-300 rounded-lg shadow-md cursor-pointer group bg-slate-200 aspect-video hover:shadow-xl">

                    <img
                        src="http://localhost/kuliah/pbl/uploads/<?= $data['gambar'] ?>"
                        alt="<?php echo $data['judul']; ?>"
                        class="object-cover w-full h-full transition-transform duration-500 group-hover:scale-110" />

                    <div class="absolute inset-0 flex items-end transition-all duration-300 bg-slate-900/0 group-hover:bg-slate-900/60">
                        <div class="w-full p-6 transition-transform duration-300 translate-y-full group-hover:translate-y-0">

                            <h3 class="mb-2 text-2xl font-bold tracking-tight text-white">
                                <?php echo $data['judul']; ?>
                            </h3>
                            <p class="text-base font-light text-slate-100">
                                <?php echo $data['deskripsi']; ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>