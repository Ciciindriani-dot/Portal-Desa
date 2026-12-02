<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

if (isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Upload gambar
    $gambar = null;
    if (!empty($_FILES['gambar']['name'])) {
        $targetDir = "../../uploads/";
        $fileName = time() . "_" . basename($_FILES["gambar"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFilePath);
        $gambar = $fileName;
    }

    $query = "INSERT INTO galeri (judul, deskripsi, gambar)
                VALUES ('$judul', '$deskripsi', '$gambar')";
    $result = mysqli_query($conn, $query);
    if ($result) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "Galeri dengan judul <b>{$judul}</b> berhasil ditambahkan."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal menambahkan galeri: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
}
?>


<div class="form-container">
    <div class="form-header">
        <h3>TAMBAH GALERI</h3>
        <p>Lengkapi form di bawah untuk menambahkan gambar ke galeri</p>
    </div>

    <div class="form-box">
        <div class="form-note">
            <strong>CATATAN:</strong> Field yang ditandai dengan <span class="required">*</span> wajib diisi
        </div>

        <form method="POST" enctype="multipart/form-data" id="galeriForm">
            <div class="form-group">
                <label>JUDUL <span class="required">*</span></label>
                <input type="text"
                    name="judul"
                    placeholder="Masukkan judul galeri"
                    required>
            </div>

            <div class="form-group">
                <label>DESKRIPSI</label>
                <textarea name="deskripsi"
                    placeholder="Masukkan deskripsi galeri (opsional)"></textarea>
            </div>

            <div class="form-group">
                <label>GAMBAR</label>
                <div class="file-input-wrapper" id="fileWrapper">
                    <input type="file"
                        name="gambar"
                        id="fileInput"
                        accept="image/*">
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
    // Preview gambar
    document.getElementById('fileInput').addEventListener('change', function(e) {
        const file = e.target.files[0];

        if (file) {
            // Validasi ukuran file (2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 2MB');
                this.value = '';
                return;
            }

            // Validasi tipe file
            if (!file.type.match('image.*')) {
                alert('File harus berupa gambar!');
                this.value = '';
                return;
            }

            // Preview
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImage').src = e.target.result;
                document.getElementById('fileName').textContent = file.name;
                document.getElementById('filePreview').classList.add('active');
            }
            reader.readAsDataURL(file);

            // Update label
            document.querySelector('.file-input-label').innerHTML =
                'GAMBAR TERPILIH<span class="file-input-hint">Klik lagi untuk mengganti</span>';
        }
    });

    // Validasi form sebelum submit
    document.getElementById('galeriForm').addEventListener('submit', function(e) {
        const judul = this.querySelector('[name="judul"]').value.trim();

        if (judul === '') {
            e.preventDefault();
            alert('Judul harus diisi!');
            return false;
        }

        return true;
    });
</script>

<?php include('../../includes/footer.php'); ?>