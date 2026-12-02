<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM layanan WHERE id='$id'");
$data = mysqli_fetch_assoc($q);


if (isset($_POST['update'])) {
    $nama       = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi  = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $update = "UPDATE layanan SET nama='$nama', deskripsi='$deskripsi' WHERE id='$id'";
    $result = mysqli_query($conn, $update);

    if ($result) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "Layanan <b>{$nama}</b> berhasil diperbarui."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal memperbarui layanan: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
    exit;
}
?>


<div class="form-container">
    <div class="form-header">
        <h3 class="mb-3">Edit Layanan</h3>
        <p>Lengkapi form di bawah untuk mengubah data layanan</p>
    </div>
    <div class="form-box">
        <div class="form-note">
            <strong>CATATAN:</strong> Field yang ditandai dengan <span class="required">*</span> wajib diisi
        </div>
        <form method="POST">
            <div class="form-group">
                <label>Nama Layanan *</label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
            </div>
            <div class="form-group">
                <label>Deskripsi *</label>
                <textarea name="deskripsi" class="form-control" rows="5" required><?= htmlspecialchars($data['deskripsi']) ?></textarea>
            </div>
            <div class="button-group">
                <button type="submit" name="update" class="btn-submit">Update</button>
                <a href="index.php" class="btn-cancel">Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>