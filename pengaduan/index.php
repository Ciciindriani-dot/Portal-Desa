<?php
include '../config/koneksi.php';
include '../includes/header_tailwind.php';
include '../lib/format-tanggal.php';

// Cek apakah user sudah login
$is_logged_in = isset($_SESSION['id_user']);
$user_role = $is_logged_in ? $_SESSION['role'] : 'guest';

// Proses submit pengaduan
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_pengaduan'])) {
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $pesan = mysqli_real_escape_string($conn, trim($_POST['pesan']));
    $tanggal = date('Y-m-d');
    // Validasi input
    if (empty($nama) || empty($email) || empty($pesan)) {
        $error_message = 'Semua field harus diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Format email tidak valid!';
    } else {
        $query = "INSERT INTO kontak (nama, email, pesan, tanggal) VALUES ('$nama', '$email', '$pesan', '$tanggal')";

        if (mysqli_query($conn, $query)) {
            $success_message = 'Pengaduan Anda berhasil dikirim! Terima kasih atas partisipasi Anda.';
            // Reset form
            echo "<script>
            window.location.href = '';
          </script>";
            exit;
        } else {
            $error_message = 'Gagal mengirim pengaduan. Silakan coba lagi.';
        }
    }
}

// Ambil pengaduan terbaru (4 terakhir)
$pengaduan_terbaru = mysqli_query($conn, "SELECT * FROM kontak ORDER BY id DESC LIMIT 4");

// Hitung statistik
$total_pengaduan = mysqli_query($conn, "SELECT COUNT(*) as total FROM kontak");
$count_total = mysqli_fetch_assoc($total_pengaduan);

$today = date('Y-m-d');
$pengaduan_hari_ini = mysqli_query($conn, "SELECT COUNT(*) as total FROM kontak WHERE tanggal = '$today'");
$count_today = mysqli_fetch_assoc($pengaduan_hari_ini);

include '../includes/navbar.php';
?>
<main class="min-h-screen bg-[#faf8f3]">

    <!-- Hero Section -->
    <section class="bg-[#2d5016] text-[#faf8f3] py-16 md:py-20">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="flex items-center gap-3 mb-4">
                <h1 class="text-4xl font-bold md:text-5xl">
                    Pengaduan Masyarakat
                </h1>
            </div>
            <p class="text-lg text-[#d4ccc0] max-w-3xl leading-relaxed">
                Platform untuk masyarakat menyampaikan keluhan, saran, dan masukan. Suara Anda sangat berarti bagi kami untuk menciptakan layanan yang lebih baik.
            </p>
            <div class="flex gap-4 mt-6">
                <a href="#form-pengaduan" class="px-6 py-3 font-semibold transition-colors bg-white text-[#2d5016] hover:bg-gray-100 rounded-lg">
                    Sampaikan Pengaduan
                </a>
                <a href="#daftar-pengaduan" class="px-6 py-3 font-semibold tracking-wide text-white transition-all duration-300 border-2 rounded-lg bg-white/10 backdrop-blur-sm border-white/30 hover:bg-white/20 hover:border-white/50">
                    Lihat Pengaduan Lainnya
                </a>
            </div>
        </div>
    </section>

    <!-- Two Column Layout -->
    <section class="py-16 bg-[#faf8f3]">
        <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                <!-- KOLOM KIRI: Form Pengaduan -->
                <div id="form-pengaduan">
                    <div class="flex items-center gap-3 mb-6">
                        <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                        </svg>
                        <h2 class="text-2xl font-bold text-foreground">Sampaikan Pengaduan Anda</h2>
                    </div>

                    <!-- Alert Messages -->
                    <?php if ($success_message): ?>
                        <div class="p-4 mb-6 border border-green-200 rounded-lg bg-green-50">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-green-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <p class="text-sm text-green-800"><?php echo $success_message; ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($error_message): ?>
                        <div class="p-4 mb-6 border border-red-200 rounded-lg bg-red-50">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-red-600 mt-0.5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                </svg>
                                <p class="text-sm text-red-800"><?php echo $error_message; ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Info Box -->
                    <div class="p-4 mb-6 border-l-4 border-blue-500 bg-blue-50">
                        <p class="text-sm text-blue-800">
                            <strong>💡 Tips:</strong> Sampaikan pengaduan dengan jelas dan sopan. Sertakan detail yang relevan agar tim kami dapat menindaklanjuti dengan tepat.
                        </p>
                    </div>

                    <form
                        method="POST"
                        action=""
                        class="p-8 border rounded-lg bg-background border-border">

                        <!-- Nama -->
                        <div class="mb-6">
                            <label class="block mb-2 text-sm font-medium text-foreground">
                                Nama Lengkap
                            </label>
                            <input
                                type="text"
                                name="nama"
                                value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>"
                                required
                                class="w-full px-4 py-3 border bg-secondary/50 border-border text-foreground placeholder-foreground/50 focus:outline-none focus:border-primary"
                                placeholder="Masukkan nama lengkap Anda" />
                        </div>

                        <!-- Email -->
                        <div class="mb-6">
                            <label class="block mb-2 text-sm font-medium text-foreground">
                                Email
                            </label>
                            <input
                                type="email"
                                name="email"
                                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                required
                                class="w-full px-4 py-3 border bg-secondary/50 border-border text-foreground placeholder-foreground/50 focus:outline-none focus:border-primary"
                                placeholder="contoh@email.com" />
                        </div>

                        <!-- Pesan -->
                        <div class="mb-6">
                            <label class="block mb-2 text-sm font-medium text-foreground">
                                Isi Pengaduan
                            </label>
                            <textarea
                                name="pesan"
                                required
                                rows="6"
                                class="w-full px-4 py-3 border resize-none bg-secondary/50 border-border text-foreground placeholder-foreground/50 focus:outline-none focus:border-primary"
                                placeholder="Sampaikan pengaduan Anda dengan jelas dan detail..."><?php echo isset($_POST['pesan']) ? htmlspecialchars($_POST['pesan']) : ''; ?></textarea>
                        </div>

                        <button
                            type="submit"
                            name="submit_pengaduan"
                            class="w-full px-8 py-3 font-medium transition-colors rounded-lg bg-primary text-primary-foreground hover:bg-primary/90">
                            Kirim Pengaduan
                        </button>
                    </form>

                    <!-- Panduan Singkat -->
                    <div class="p-6 mt-6 border border-blue-200 bg-blue-50">
                        <h3 class="mb-3 font-bold text-blue-900">📋 Panduan Pengaduan</h3>
                        <ol class="space-y-2 text-sm text-blue-800">
                            <li class="flex gap-2">
                                <span class="font-bold">1.</span>
                                <span>Isi form dengan data yang valid dan lengkap</span>
                            </li>
                            <li class="flex gap-2">
                                <span class="font-bold">2.</span>
                                <span>Jelaskan permasalahan secara detail dan faktual</span>
                            </li>
                            <li class="flex gap-2">
                                <span class="font-bold">3.</span>
                                <span>Gunakan bahasa yang sopan dan mudah dipahami</span>
                            </li>
                            <li class="flex gap-2">
                                <span class="font-bold">4.</span>
                                <span>Tim kami akan meninjau dalam 1x24 jam</span>
                            </li>
                            <li class="flex gap-2">
                                <span class="font-bold">5.</span>
                                <span>Update akan dikirim ke email yang Anda daftarkan</span>
                            </li>
                        </ol>
                    </div>

                    <!-- Statistik -->
                    <div class="grid grid-cols-3 gap-4 mt-6">
                        <div class="p-4 text-center border rounded-lg bg-background border-border">
                            <p class="text-3xl font-bold text-primary">
                                <?php echo $count_total['total']; ?>+
                            </p>
                            <p class="text-xs text-gray-600">Total Pengaduan</p>
                        </div>
                        <div class="p-4 text-center border rounded-lg bg-background border-border">
                            <p class="text-3xl font-bold text-primary">
                                <?php echo $count_today['total']; ?>
                            </p>
                            <p class="text-xs text-gray-600">Pengaduan Hari Ini</p>
                        </div>
                        <div class="p-4 text-center border rounded-lg bg-background border-border">
                            <p class="text-3xl font-bold text-primary">24</p>
                            <p class="text-xs text-gray-600">Jam Respon</p>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: Daftar Pengaduan Terbaru -->
                <div id="daftar-pengaduan">
                    <div class="flex items-center justify-between gap-3 mb-6">
                        <h2 class="text-2xl font-bold text-foreground">
                            Cuplikan Pengaduan Terbaru
                        </h2>
                    </div>

                    <?php if (mysqli_num_rows($pengaduan_terbaru) > 0): ?>
                        <div class="space-y-4">
                            <?php while ($pengaduan = mysqli_fetch_assoc($pengaduan_terbaru)): ?>
                                <div class="group bg-white rounded-lg border border-border hover:border-[#2d5016] transition-all duration-300 hover:shadow-lg overflow-hidden">
                                    <div class="p-6">
                                        <!-- Header -->
                                        <div class="flex items-start justify-between mb-4">
                                            <div class="flex-1">
                                                <h3 class="text-lg font-serif font-bold text-[#2d5016] mb-1">
                                                    <?= htmlspecialchars($pengaduan['nama']) ?>
                                                </h3>

                                            </div>
                                            <span class="inline-block bg-[#2d5016] text-[#faf8f3] px-3 py-1 rounded-full text-xs font-medium">
                                                #<?= $pengaduan['id'] ?>
                                            </span>
                                        </div>

                                        <!-- Content -->
                                        <p class="text-sm text-[#6b6b6b] line-clamp-3 mb-4">
                                            <?= htmlspecialchars(substr($pengaduan['pesan'], 0, 200)) ?>...
                                        </p>

                                        <!-- Footer -->
                                        <div class="flex items-center justify-between pt-4 border-t border-[#d4ccc0]">
                                            <span class="text-xs font-medium text-gray-500">
                                                <?= tanggal_indo($pengaduan['tanggal']) ?>
                                            </span>
                                            <a
                                                href="detail.php?id=<?= $pengaduan['id'] ?>"
                                                class="inline-flex items-center text-sm font-medium text-[#2d5016] gap-1 group-hover:gap-2 transition-all">
                                                Lihat Detail
                                                <span>→</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="p-8 text-center border bg-background border-border">
                            <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                            <p class="text-gray-500">Belum ada pengaduan yang masuk</p>
                        </div>
                    <?php endif; ?>

                    <!-- Info Keamanan Data -->
                    <div class="p-6 mt-6 border rounded-lg bg-background border-border">
                        <h3 class="mb-4 font-bold text-foreground">🔒 Keamanan & Privasi</h3>
                        <div class="space-y-3 text-sm text-gray-700">
                            <div class="flex items-start gap-2">
                                <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span>Data Anda dijamin aman dan terenkripsi</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span>Email tidak akan disebarluaskan</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <svg class="flex-shrink-0 w-5 h-5 mt-0.5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span>Pengaduan ditangani secara profesional</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kontak Support -->
                    <div class="p-6 mt-6 border border-green-200 rounded-lg bg-green-50">
                        <h3 class="mb-3 font-bold text-green-900">📞 Butuh Bantuan?</h3>
                        <p class="mb-4 text-sm text-green-800">
                            Jika pengaduan Anda bersifat mendesak atau memerlukan penanganan khusus, hubungi tim kami:
                        </p>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center gap-2 text-green-800">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                                </svg>
                                <span><strong>Telepon:</strong> (021) 1234-5678</span>
                            </div>
                            <div class="flex items-center gap-2 text-green-800">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                </svg>
                                <span><strong>Email:</strong> pengaduan@example.com</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

<script>
    function showDetailModal(id) {
        alert('Fitur detail pengaduan #' + id + ' akan ditampilkan dalam modal');
        // Implementasi modal bisa ditambahkan di sini
    }
</script>

<?php
include '../includes/footer.php';
?>