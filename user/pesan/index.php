<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');
include '../../lib/format-tanggal.php';

$pengaduan_terbaru = mysqli_query($conn, "SELECT * FROM kontak ORDER BY id DESC LIMIT 4");
// Ambil kategori
$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama ASC");
if (isset($_POST['simpan'])) {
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

    echo "<script>window.location.href='index.php';</script>";
}
?>


<div class="form-container">

    <div class="form-header">
        <h3>Sampaikan Pengaduan Anda</h3>

    </div>

    <div class="gap-4 p-3 row">

        <div class="form-box col">
            <div class="form-note">
                💡 Tips: Sampaikan pengaduan dengan jelas dan sopan. Sertakan detail yang relevan agar tim kami dapat menindaklanjuti dengan tepat.
            </div>

            <form method="POST" enctype="multipart/form-data" id="beritaForm">

                <!-- Judul -->
                <div class="form-group">
                    <label>Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="nama" placeholder="Masukkan nama lengkap Anda" required>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label>Email <span class="required">*</span></label>
                    <input type="text" name="email" placeholder="contoh@email.com" required>
                </div>

                <!-- Isi Berita -->
                <div class="form-group">
                    <label>ISI BERITA <span class="required">*</span></label>
                    <textarea name="pesan" placeholder="Sampaikan pengaduan Anda dengan jelas dan detail..." rows="6" required></textarea>
                </div>

                <!-- Tombol -->
                <div class="button-group">
                    <button type="submit" name="simpan" class="btn-submit">
                        SIMPAN DATA
                    </button>
                    <a href="index.php" class="btn-cancel">
                        KEMBALI
                    </a>
                </div>

            </form>
        </div>
        <div class="col">
            <div id="daftar-pengaduan">
                <div class="mb-4 d-flex align-items-center justify-content-between">
                    <h2 class="mb-0 h3 fw-bold text-dark">
                        Cuplikan Pengaduan Terbaru
                    </h2>
                </div>

                <?php if (mysqli_num_rows($pengaduan_terbaru) > 0): ?>
                    <div class="row g-3">
                        <?php while ($pengaduan = mysqli_fetch_assoc($pengaduan_terbaru)): ?>
                            <div class="col-12">
                                <div class="border card hover-card">
                                    <div class="p-4 card-body">
                                        <!-- Header -->
                                        <div class="mb-3 d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                <h3 class="mb-1 h5 fw-bold text-success">
                                                    <?= htmlspecialchars($pengaduan['nama']) ?>
                                                </h3>
                                            </div>
                                            <span class="badge bg-success rounded-pill">
                                                #<?= $pengaduan['id'] ?>
                                            </span>
                                        </div>

                                        <!-- Content -->
                                        <p class="mb-3 text-muted small" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                            <?= htmlspecialchars(substr($pengaduan['pesan'], 0, 200)) ?>...
                                        </p>

                                        <!-- Footer -->
                                        <div class="pt-3 d-flex justify-content-between align-items-center border-top">
                                            <span class="text-muted small">
                                                <?= tanggal_indo($pengaduan['tanggal']) ?>
                                            </span>
                                            <a href="detail.php?id=<?= $pengaduan['id'] ?>"
                                                class="p-0 btn btn-link btn-sm text-success text-decoration-none">
                                                Lihat Detail <span class="ms-1">→</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="border card">
                        <div class="p-5 text-center card-body">
                            <svg class="mb-3 text-muted" width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                            <p class="mb-0 text-muted">Belum ada pengaduan yang masuk</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <style>
                .hover-card {
                    transition: all 0.3s ease;
                }

                .hover-card:hover {
                    border-color: #2d5016 !important;
                    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
                    transform: translateY(-2px);
                }

                .text-success {
                    color: #2d5016 !important;
                }

                .bg-success {
                    background-color: #2d5016 !important;
                }

                .border-success {
                    border-color: #198754 !important;
                }

                .text-success-emphasis {
                    color: #0f5132 !important;
                }
            </style>
        </div>
    </div>

</div>

<script>
    // Preview gambar sama seperti gallery.php
    document.getElementById('fileInput').addEventListener('change', function(e) {
        const file = e.target.files[0];

        if (file) {
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 2MB');
                this.value = '';
                return;
            }

            if (!file.type.match('image.*')) {
                alert('File harus berupa gambar!');
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImage').src = e.target.result;
                document.getElementById('fileName').textContent = file.name;
                document.getElementById('filePreview').classList.add('active');
            }
            reader.readAsDataURL(file);

            document.querySelector('.file-input-label').innerHTML =
                'GAMBAR TERPILIH <span class="file-input-hint">Klik lagi untuk mengganti</span>';
        }
    });

    // Validasi form
    document.getElementById('beritaForm').addEventListener('submit', function(e) {
        const judul = this.querySelector('[name="judul"]').value.trim();
        const isi = this.querySelector('[name="isi"]').value.trim();
        const kategori = this.querySelector('[name="id_kategori"]').value;

        if (judul === '' || isi === '' || kategori === '') {
            e.preventDefault();
            alert('Pastikan semua field wajib sudah diisi!');
            return false;
        }

        return true;
    });
</script>



<?php include('../../includes/footer.php'); ?>