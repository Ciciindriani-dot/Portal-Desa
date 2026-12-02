<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

// Ambil kategori
$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama ASC");

if (isset($_POST['simpan'])) {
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
            'message' => "Berita dengan judul <b>{$judul}</b> berhasil dihapus."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal hapus berita: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
}
?>


<div class="form-container">
    <div class="form-header">
        <h3>TAMBAH BERITA</h3>
        <p>Lengkapi form di bawah untuk menambahkan berita</p>
    </div>

    <div class="form-box">
        <div class="form-note">
            <strong>CATATAN:</strong> Field yang ditandai dengan <span class="required">*</span> wajib diisi
        </div>

        <form method="POST" enctype="multipart/form-data" id="beritaForm">

            <!-- Judul -->
            <div class="form-group">
                <label>JUDUL <span class="required">*</span></label>
                <input type="text" name="judul" placeholder="Masukkan judul berita" required>
            </div>

            <!-- Isi Berita -->
            <div class="form-group">
                <label>ISI BERITA <span class="required">*</span></label>
                <textarea name="isi" placeholder="Masukkan isi berita" rows="6" required></textarea>
            </div>

            <!-- Kategori -->
            <div class="form-group">
                <label>KATEGORI <span class="required">*</span></label>
                <select name="id_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                        <option value="<?= $k['id'] ?>"><?= $k['nama'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Gambar -->
            <div class="form-group">
                <label>GAMBAR (Opsional)</label>

                <div class="file-input-wrapper" id="fileWrapper">
                    <input type="file" name="gambar" id="fileInput" accept="image/*">
                    <div class="file-input-label">
                        KLIK UNTUK PILIH GAMBAR
                        <span class="file-input-hint">Format: JPG, PNG, GIF (Maks. 2MB)</span>
                    </div>
                </div>

                <div class="file-preview" id="filePreview">
                    <img id="previewImage" src="" alt="Preview">
                    <div class="file-preview-info">
                        <strong>File:</strong> <span id="fileName"></span>
                    </div>
                </div>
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