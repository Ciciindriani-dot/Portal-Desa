<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

$query = "SELECT * FROM galeri ORDER BY id DESC";
$result = mysqli_query($conn, $query);
if (isset($_POST['hapus'])) {
    $id     = $_POST['id'];
    $judul  = $_POST['judul']; // Judul galeri dari form

    // Ambil data gambar
    $q = mysqli_query($conn, "SELECT gambar FROM galeri WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);

    // Hapus file gambar jika ada
    if ($data && $data['gambar']) {
        @unlink("../../uploads/" . $data['gambar']);
    }

    $query = mysqli_query($conn, "DELETE FROM galeri WHERE id='$id'");

    if ($query) {
        $_SESSION['alert'] = [
            'type'    => 'success',
            'title'   => 'Berhasil!',
            'message' => "Galeri dengan judul <b>{$judul}</b> berhasil dihapus."
        ];
    } else {
        $_SESSION['alert'] = [
            'type'    => 'error',
            'title'   => 'Gagal!',
            'message' => 'Gagal menghapus galeri: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
    exit;
}
?>


<div class="layout-container">
    <div class="layout-header">
        <h3>DATA GALERI</h3>
    </div>

    <?php
    $total = mysqli_num_rows($result);
    mysqli_data_seek($result, 0);
    ?>

    <div class="mb-4 stats">
        TOTAL: <?= $total ?> GALERI
    </div>

    <div class="filter-section">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Cari judul atau deskripsi...">
        </div>
        <a href="tambah.php" class="btn-add">+ TAMBAH GALERI</a>
    </div>

    <div class="table-wrapper">
        <table class="minimal-table" id="galeriTable">
            <thead>
                <tr>
                    <th width="60">NO</th>
                    <th>JUDUL</th>
                    <th>DESKRIPSI</th>
                    <th width="100">GAMBAR</th>
                    <th width="200">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($result) > 0):
                    while ($row = mysqli_fetch_assoc($result)):
                ?>
                        <tr>
                            <td><span class="badge-no"><?= $no++ ?></span></td>
                            <td><strong><?= htmlspecialchars($row['judul']) ?></strong></td>
                            <td><?= $row['deskripsi'] ? htmlspecialchars(substr($row['deskripsi'], 0, 100)) . (strlen($row['deskripsi']) > 100 ? '...' : '') : '<span class="text-muted">-</span>' ?></td>
                            <td>
                                <?php if ($row['gambar']): ?>
                                    <img src="../../uploads/<?= $row['gambar'] ?>"
                                        class="gallery-img"
                                        alt="<?= htmlspecialchars($row['judul']) ?>">
                                <?php else: ?>
                                    <span class="text-muted">Tidak ada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn-action">EDIT</a>
                                <button class="btn-danger" onclick="openModal('modalHapus<?= $row['id'] ?>')">HAPUS</button>
                            </td>
                        </tr>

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
                                        <input type="hidden" name="judul" value="<?= $row['judul'] ?>">
                                        <div class="alert-text">
                                            <p>Yakin ingin menghapus gambar <strong><?= htmlspecialchars($row['judul']) ?></strong>?</p>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn-cancel" onclick="closeModal('modalHapus<?= $row['id'] ?>')">BATAL</button>
                                        <button type="submit" name="hapus" class="btn-submit">HAPUS</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php
                    endwhile;
                else:
                    ?>
                    <tr>
                        <td colspan="5" class="no-data">
                            Belum ada data galeri
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Search filter
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#galeriTable tbody tr');

        tableRows.forEach(row => {
            const judul = row.cells[1]?.textContent.toLowerCase() || '';
            const deskripsi = row.cells[2]?.textContent.toLowerCase() || '';

            if (judul.includes(searchValue) || deskripsi.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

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

    // Image modal
    document.querySelectorAll('.gallery-img').forEach(img => {
        img.addEventListener('click', function() {
            const modal = document.createElement('div');
            modal.className = 'image-modal';

            const bigImg = document.createElement('img');
            bigImg.src = this.src;

            modal.appendChild(bigImg);
            document.body.appendChild(modal);

            modal.addEventListener('click', () => modal.remove());
        });
    });
</script>

<?php include('../../includes/footer.php'); ?>