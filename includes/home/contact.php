<?php
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $pesan = $_POST['pesan'];
    $tanggal = date('Y-m-d');

    $conn->query("INSERT INTO kontak (nama, email, pesan, tanggal) VALUES ('$nama', '$email', '$pesan', '$tanggal')");
    echo "<script>window.location='index.php';</script>";
}
?>

<section id="kontak" class="py-24 bg-white ">
    <div class="max-w-4xl px-6 mx-auto sm:px-8 lg:px-12">

        <div class="mb-20 text-center">
            <span class="text-xs font-semibold text-slate-600 tracking-[0.2em] uppercase border-b border-slate-300 pb-2 inline-block mb-6">
                Hubungi Kami
            </span>
            <h2 class="text-5xl sm:text-6xl font-bold text-slate-900 mb-6 tracking-tight leading-[1.1]">
                Hubungi Kami
            </h2>
            <p class="text-xl font-light leading-relaxed text-slate-600">
                Kami ingin mendengar dari Anda. Kirimkan pesan atau pertanyaan Anda
            </p>
        </div>

        <div class="grid grid-cols-1 gap-8 mb-16 md:grid-cols-3">
            <div class="p-6 text-center">
                <div class="w-12 h-12 mx-auto mb-4 text-slate-900">
                    <!-- Pin / Location SVG -->
                    <svg role="img" aria-labelledby="locTitle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="w-full h-full">
                        <title id="locTitle">Lokasi</title>
                        <path d="M21 10c0 6-9 12-9 12S3 16 3 10a9 9 0 1 1 18 0z"></path>
                        <circle cx="12" cy="10" r="2.5"></circle>
                    </svg>
                </div>
                <h3 class="mb-3 text-xl font-bold tracking-tight text-slate-900">Lokasi</h3>
                <p class="font-light leading-relaxed text-slate-600">
                    Kecamatan Lintau Buo<br />
                    Kabupaten Tanah Datar
                </p>
            </div>

            <div class="p-6 text-center">
                <div class="w-12 h-12 mx-auto mb-4 text-slate-900">
                    <!-- Phone SVG -->
                    <svg role="img" aria-labelledby="phoneTitle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="w-full h-full">
                        <title id="phoneTitle">Telepon</title>
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.86 19.86 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.86 19.86 0 0 1 2.08 4.18 2 2 0 0 1 4 2h3a2 2 0 0 1 2 1.72c.12.9.37 1.77.73 2.58a2 2 0 0 1-.45 2.11L8.91 9.91a16 16 0 0 0 6 6l1.5-1.5a2 2 0 0 1 2.11-.45c.81.36 1.68.61 2.58.73A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                </div>
                <h3 class="mb-3 text-xl font-bold tracking-tight text-slate-900">Telepon</h3>
                <p class="font-light leading-relaxed text-slate-600">
                    +62 (274) 123-4567<br />
                    +62 812-3456-7890
                </p>
            </div>

            <div class="p-6 text-center">
                <div class="w-12 h-12 mx-auto mb-4 text-slate-900">
                    <!-- Mail / Email SVG -->
                    <svg role="img" aria-labelledby="mailTitle" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="w-full h-full">
                        <title id="mailTitle">Email</title>
                        <path d="M3 8.5v7a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <polyline points="22,8.5 12,14 2,8.5"></polyline>
                        <rect x="3" y="4.5" width="18" height="4"></rect>
                    </svg>
                </div>
                <h3 class="mb-3 text-xl font-bold tracking-tight text-slate-900">Email</h3>
                <p class="font-light leading-relaxed text-slate-600">
                    info@lintaubuo.id<br />
                    contact@lintaubuo.id
                </p>
            </div>
        </div>


        <form method="POST" class="p-8 border rounded-lg sm:p-12 bg-slate-50 border-slate-200">
            <div class="grid grid-cols-1 gap-6 mb-6 md:grid-cols-2">
                <div>
                    <label for="nama" class="block mb-3 text-sm font-semibold tracking-wide text-slate-900">
                        Nama Lengkap
                    </label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        required
                        class="w-full px-4 py-3 transition-all duration-300 bg-white border rounded-lg border-slate-300 text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#2D5016] focus:ring-2 focus:ring-[#2D5016]"
                        placeholder="Nama Anda" />
                </div>
                <div>
                    <label for="email" class="block mb-3 text-sm font-semibold tracking-wide text-slate-900">
                        Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        class="w-full px-4 py-3 transition-all duration-300 bg-white border rounded-lg border-slate-300 text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#2D5016] focus:ring-2 focus:ring-[#2D5016]"
                        placeholder="email@example.com" />
                </div>
            </div>
            <div class="mb-8">
                <label for="pesan" class="block mb-3 text-sm font-semibold tracking-wide text-slate-900">
                    Pesan
                </label>
                <textarea
                    id="pesan"
                    name="pesan"
                    required
                    rows="6"
                    class="w-full px-4 py-3 transition-all duration-300 bg-white border rounded-lg resize-none border-slate-300 text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#2D5016] focus:ring-2 focus:ring-[#2D5016]"
                    placeholder="Tulis pesan Anda di sini..."></textarea>
            </div>
            <button
                type="submit"
                name="tambah"
                class="w-full px-8 py-4 font-semibold tracking-wide text-white transition-all duration-300 rounded-lg shadow-md bg-[#2D5016]/90 hover:bg-[#2D5016] hover:shadow-lg">
                Kirim Pesan
            </button>
        </form>
    </div>
</section>