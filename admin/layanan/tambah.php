<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

if (isset($_POST['simpan'])) {
    $nama       = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $query = "INSERT INTO layanan (nama, deskripsi) VALUES ('$nama', '$deskripsi')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "Layanan <b>{$nama}</b> berhasil ditambahkan."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal menambahkan layanan: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
    exit;
}
?>

<div class="form-container">
    <div class="form-header">
        <h3 class="mb-3">Edit Layanan</h3>
        <p>Lengkapi form di bawah untuk menambah data layanan</p>
    </div>
    <div class="form-box">
        <div class="form-note">
            <strong>CATATAN:</strong> Field yang ditandai dengan <span class="required">*</span> wajib diisi
        </div>
        <form method="POST">
            <div class="form-group">
                <label>Nama Layanan</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="5" required></textarea>
            </div>
            <div class="button-group">
                <button type="submit" name="simpan" class="btn-submit">Simpan Data</button>
                <a href="index.php" class="btn-cancel">Kembali</a>
            </div>
        </form>
    </div>
</div>
<?php include('../../includes/footer.php'); ?>