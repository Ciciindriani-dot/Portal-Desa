<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

if (!isset($_GET['id'])) {
    echo "<script>alert('ID tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

$q = mysqli_query($conn, "
    SELECT b.*, k.nama AS nama_kategori, u.username AS nama_user
    FROM berita b
    LEFT JOIN kategori k ON b.id_kategori = k.id
    LEFT JOIN users u ON b.id_user = u.id
    WHERE b.id='$id'
");

if (mysqli_num_rows($q) == 0) {
    echo "<script>alert('Berita tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

$data = mysqli_fetch_assoc($q);
?>

<div class="form-container">

    <div class="form-header">
        <h3 class="mb-3"><?= htmlspecialchars($data['judul']) ?></h3>
        <p>
            <strong>Kategori:</strong> <?= $data['nama_kategori'] ?> &nbsp; | &nbsp;
            <strong>Penulis:</strong> <?= $data['nama_user'] ?> &nbsp; | &nbsp;
            <strong>Tanggal:</strong> <?= date('d M Y', strtotime($data['tanggal'])) ?>
        </p>
    </div>

    <div class="form-box">

        <!-- Gambar -->
        <?php if (!empty($data['gambar'])): ?>
            <div class="file-preview active" style="margin-bottom: 20px;">
                <img src="../../uploads/<?= $data['gambar'] ?>"
                    alt="Gambar Berita"
                    style="width:100%; max-height:350px; object-fit:cover; border-radius:8px;">
            </div>
        <?php endif; ?>

        <!-- Isi Berita -->
        <div class="form-group">
            <label>Isi Berita</label>
            <textarea name="isi" rows="6" readonly
                placeholder="Masukkan isi berita"><?= htmlspecialchars($data['isi']) ?></textarea>
        </div>

        <br>

        <!-- Tombol -->
        <div class="button-group">
            <a href="index.php" class="btn-cancel">Kembali</a>
            <a href="edit.php?id=<?= $data['id'] ?>" class="btn-submit">Edit Berita</a>
        </div>

    </div>
</div>

<?php include('../../includes/footer.php'); ?>