<?php
$query = "SELECT * FROM layanan ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<section id="layanan" class="py-24 bg-slate-50">
    <div class="px-6 mx-auto max-w-7xl sm:px-8 lg:px-12">

        <div class="mb-20 text-center">
            <span class="text-xs font-semibold text-slate-600 tracking-[0.2em] uppercase border-b border-slate-300 pb-2 inline-block mb-6">
                Layanan Publik
            </span>
            <h2 class="text-5xl sm:text-6xl font-bold text-slate-900 mb-6 tracking-tight leading-[1.1]">
                Layanan Kami
            </h2>
            <p class="max-w-2xl mx-auto text-xl font-light leading-relaxed text-slate-600">
                Berbagai layanan untuk masyarakat Lintau Buo.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">

            <!-- Card Layanan -->
            <?php while ($data = mysqli_fetch_assoc($result)) { ?>
                <div class="relative p-8 transition-all duration-300 bg-white border rounded-lg border-slate-200 hover:border-emerald-700 hover:shadow-lg group">

                    <div class="relative z-10">
                        <h3 class="mb-4 text-2xl font-bold tracking-tight text-slate-900">
                            <?php echo $data['nama']; ?>
                        </h3>
                        <div class="font-light leading-relaxed whitespace-pre-line text-slate-600">
                            <?= htmlspecialchars($data['deskripsi']) ?>
                        </div>
                    </div>

                </div>
            <?php } ?>
        </div>

    </div>
</section>