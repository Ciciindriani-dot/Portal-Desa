<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

// Proses Tambah
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);

    $query = mysqli_query($conn, "INSERT INTO kategori (nama) VALUES ('$nama')");

    if ($query) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "Kategori <b>{$nama}</b> berhasil ditambahkan."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal menambahkan kategori: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
    exit;
}

// Proses Edit
if (isset($_POST['edit'])) {
    $id   = $_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);

    $query = mysqli_query($conn, "UPDATE kategori SET nama='$nama' WHERE id='$id'");

    if ($query) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "Kategori <b>{$nama}</b> berhasil diperbarui."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal memperbarui kategori: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
    exit;
}

// Proses Hapus
if (isset($_POST['hapus'])) {
    $id   = $_POST['id'];
    $nama = $_POST['nama']; // ambil nama kategori dari form

    $query = mysqli_query($conn, "DELETE FROM kategori WHERE id='$id'");

    if ($query) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "Kategori <b>{$nama}</b> berhasil dihapus."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal menghapus kategori: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
    exit;
}

// Ambil Data
$result = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id DESC");
?>

<div class="layout-container">
    <div class="layout-header">
        <h3>DATA KATEGORI</h3>
    </div>

    <?php
    $total = mysqli_num_rows($result);
    mysqli_data_seek($result, 0);
    ?>

    <div class="action-section">
        <div class="stats">
            TOTAL: <?= $total ?> KATEGORI
        </div>
        <button class="btn-add" onclick="openModal('modalTambah')">+ TAMBAH KATEGORI</button>
    </div>

    <div class="table-wrapper">
        <table class="minimal-table">
            <thead>
                <tr>
                    <th width="70">NO</th>
                    <th>NAMA KATEGORI</th>
                    <th width="200">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)):
                ?>
                    <tr>
                        <td><span class="badge-no"><?= $no++ ?></span></td>
                        <td><strong><?= htmlspecialchars($row['nama']) ?></strong></td>
                        <td>
                            <button class="btn-action" onclick="openModal('modalEdit<?= $row['id'] ?>')">EDIT</button>
                            <button class="btn-danger" onclick="openModal('modalHapus<?= $row['id'] ?>')">HAPUS</button>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal-overlay" id="modalEdit<?= $row['id'] ?>">
                        <div class="modal-box">
                            <form method="POST">
                                <div class="modal-header">
                                    <h5>Edit Kategori</h5>
                                    <button type="button" class="btn-close" onclick="closeModal('modalEdit<?= $row['id'] ?>')">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <div class="form-group">
                                        <label>Nama Kategori</label>
                                        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn-cancel" onclick="closeModal('modalEdit<?= $row['id'] ?>')">BATAL</button>
                                    <button type="submit" name="edit" class="btn-submit">SIMPAN</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Modal Hapus -->
                    <div class="modal-overlay" id="modalHapus<?= $row['id'] ?>">
                        <div class="modal-box">
                            <form method="POST">
                                <div class="modal-header danger">
                                    <h5>Hapus Kategori</h5>
                                    <button type="button" class="btn-close" onclick="closeModal('modalHapus<?= $row['id'] ?>')">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="nama" value="<?= $row['nama'] ?>">
                                    <div class="alert-text">
                                        <p>Yakin ingin menghapus kategori <strong><?= htmlspecialchars($row['nama']) ?></strong>?</p>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn-cancel" onclick="closeModal('modalHapus<?= $row['id'] ?>')">BATAL</button>
                                    <button type="submit" name="hapus" class="btn-submit">HAPUS</button>
                                </div>
                            </form>
                        </div>
                    </div>

                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal-overlay" id="modalTambah">
    <div class="modal-box">
        <form method="POST">
            <div class="modal-header">
                <h5>Tambah Kategori</h5>
                <button type="button" class="btn-close" onclick="closeModal('modalTambah')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('modalTambah')">BATAL</button>
                <button type="submit" name="tambah" class="btn-submit">SIMPAN</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(modalId) {
        document.getElementById(modalId).classList.add('active');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('active');
    }

    // Close modal when clicking outside
    document.querySelectorAll('.modal-overlay').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
            }
        });
    });

    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.active').forEach(modal => {
                modal.classList.remove('active');
            });
        }
    });
</script>

<?php include('../../includes/footer.php'); ?>