<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

$query = "SELECT * FROM layanan ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if (isset($_POST['hapus'])) {
    $id    = $_POST['id'];
    $nama  = $_POST['nama']; // ambil nama layanan dari form

    $query = mysqli_query($conn, "DELETE FROM layanan WHERE id='$id'");

    if ($query) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "Layanan <b>{$nama}</b> berhasil dihapus."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal menghapus layanan: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
    exit;
}
?>


<div class="layout-container">
    <div class="layout-header">
        <h3>DATA LAYANAN</h3>
    </div>

    <?php
    $total = mysqli_num_rows($result);
    mysqli_data_seek($result, 0);
    ?>

    <div class="mb-4 stats">
        TOTAL: <?= $total ?> LAYANAN
    </div>

    <div class="filter-section">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Cari judul atau deskripsi...">
        </div>
        <a href="tambah.php" class="btn-add">+ TAMBAH LAYANAN</a>
    </div>

    <div class="table-wrapper">
        <table class="minimal-table" id="layananTable">
            <thead>
                <tr>
                    <th width="70">No</th>
                    <th>Nama Layanan</th>
                    <th>Deskripsi</th>
                    <th width="200">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><span class="badge-no"><?= $no++ ?></span></td>
                        <td>
                            <strong>
                                <?= htmlspecialchars($row['nama']) ?>
                            </strong>
                        </td>
                        <td><?= htmlspecialchars(substr($row['deskripsi'], 0, 100)) ?>...</td>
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

    // Search filter
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchValue = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#layananTable tbody tr');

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
</script>

<?php include('../../includes/footer.php'); ?>