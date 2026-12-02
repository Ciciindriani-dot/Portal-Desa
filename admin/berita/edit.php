<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM berita WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama ASC");

if (isset($_POST['update'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $id_kategori = $_POST['id_kategori'];

    $gambar = $data['gambar'];
    if (!empty($_FILES['gambar']['name'])) {
        $targetDir = "../../uploads/";
        $fileName = time() . "_" . basename($_FILES["gambar"]["name"]);
        $targetFile = $targetDir . $fileName;

        // 🔥 Hapus gambar lama jika ada
        if (!empty($data['gambar']) && file_exists($targetDir . $data['gambar'])) {
            unlink($targetDir . $data['gambar']);
        }

        // Upload gambar baru
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFile);
        $gambar = $fileName;
    }

    $update = "UPDATE berita SET 
                judul='$judul', isi='$isi', id_kategori='$id_kategori', gambar='$gambar'
               WHERE id='$id'";

    $result = mysqli_query($conn, $update);

    if ($result) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "Berita dengan judul <b>{$judul}</b> berhasil diperbarui."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal update berita: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
}
?>


<div class="form-container">
    <div class="form-header">
        <h3 class="mb-3">Edit Berita</h3>
        <p>Lengkapi form di bawah untuk mengubah data berita</p>
    </div>

    <div class="form-box">
        <div class="form-note">
            <strong>CATATAN:</strong> Field yang ditandai dengan <span class="required">*</span> wajib diisi
        </div>

        <form method="POST" enctype="multipart/form-data" id="beritaForm">

            <!-- Judul -->
            <div class="form-group">
                <label>Judul <span class="required">*</span></label>
                <input type="text" name="judul"
                    value="<?= htmlspecialchars($data['judul']) ?>"
                    placeholder="Masukkan judul berita" required>
            </div>

            <!-- Isi -->
            <div class="form-group">
                <label>Isi Berita <span class="required">*</span></label>
                <textarea name="isi" rows="6" required
                    placeholder="Masukkan isi berita"><?= htmlspecialchars($data['isi']) ?></textarea>
            </div>

            <!-- Kategori -->
            <div class="form-group">
                <label>Kategori <span class="required">*</span></label>
                <select name="id_kategori" required>
                    <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                        <option value="<?= $k['id'] ?>"
                            <?= ($k['id'] == $data['id_kategori']) ? 'selected' : '' ?>>
                            <?= $k['nama'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Gambar -->
            <div class="form-group">
                <label>Gambar</label>

                <!-- Input file seperti galeri -->
                <div class="file-input-wrapper" id="fileWrapper">
                    <input type="file" name="gambar" id="fileInput" accept="image/*">
                    <div class="file-input-label">
                        KLIK UNTUK PILIH GAMBAR
                        <span class="file-input-hint">Format: JPG, PNG, GIF (Maks. 2MB)</span>
                    </div>
                </div>

                <!-- Preview -->
                <div class="file-preview <?= $data['gambar'] ? 'active' : '' ?>" id="filePreview">
                    <img id="previewImage"
                        src="<?= $data['gambar'] ? '../../uploads/' . $data['gambar'] : '' ?>"
                        alt="Preview">
                    <div class="file-preview-info" <?= $data['gambar'] ? '' : 'style="display:none"' ?>>
                        <strong>File:</strong>
                        <span id="fileName"><?= $data['gambar'] ?></span>
                    </div>
                </div>
            </div>

            <!-- Tombol -->
            <div class="button-group">
                <button type="submit" name="update" class="btn-submit">Update</button>
                <a href="index.php" class="btn-cancel">Kembali</a>
            </div>

        </form>
    </div>
</div>

<script>
    // Preview gambar baru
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
                const preview = document.getElementById('filePreview');
                const img = document.getElementById('previewImage');
                const fileName = document.getElementById('fileName');

                img.src = e.target.result;
                fileName.textContent = file.name;

                preview.classList.add('active');
                document.querySelector('.file-preview-info').style.display = 'block';
            };

            reader.readAsDataURL(file);

            // Ubah label
            document.querySelector('.file-input-label').innerHTML =
                'GAMBAR TERPILIH <span class="file-input-hint">Klik lagi untuk mengganti</span>';
        }
    });
</script>


<?php include('../../includes/footer.php'); ?>