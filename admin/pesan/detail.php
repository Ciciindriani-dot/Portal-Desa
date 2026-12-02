<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM kontak WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $update = "UPDATE kontak SET nama='$nama', deskripsi='$deskripsi' WHERE id='$id'";
    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Layanan berhasil diperbarui!');window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui layanan!');</script>";
    }
}
?>

<div class="form-container">
    <div class="form-header">
        <h3 class="mb-3">Detail Pesan - <?= $data['nama'] ?></h3>
        <p>Detail pesan yang dikirimkan oleh <?= $data['nama'] ?></p>
    </div>
    <div class="form-box">
        <form method="POST">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" readonly name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="text" readonly name="nama" class="form-control" value="<?= htmlspecialchars($data['email']) ?>" required>
            </div>
            <div class="form-group">
                <label>Pesan</label>
                <textarea name="deskripsi" readonly class="form-control" rows="5" required><?= htmlspecialchars($data['pesan']) ?></textarea>
            </div>
            <div class="button-group">
                <a href="index.php" class="btn-cancel">Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php include('../../includes/footer.php'); ?>