<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

$query = "SELECT berita.*, kategori.nama AS nama_kategori, users.username
          FROM berita
          LEFT JOIN kategori ON berita.id_kategori = kategori.id
          LEFT JOIN users ON berita.id_user = users.id
          WHERE berita.status = 'pending' OR berita.status = 'ditolak'
          ORDER BY berita.id DESC";
$result = mysqli_query($conn, $query);

// Terima berita
if (isset($_POST['terima'])) {
    $id     = $_POST['id'];
    $judul  = $_POST['judul'];

    $query = mysqli_query($conn, "UPDATE berita SET status='diterima' WHERE id='$id'");

    if ($query) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "Berita dengan judul <b>{$judul}</b> berhasil diterima."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal menerima berita: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
    exit;
}

// Tolak berita
if (isset($_POST['tolak'])) {
    $id     = $_POST['id'];
    $judul  = $_POST['judul'];

    $query = mysqli_query($conn, "UPDATE berita SET status='ditolak' WHERE id='$id'");

    if ($query) {
        $_SESSION['alert'] = [
            'type' => 'warning',
            'title' => 'Ditolak!',
            'message' => "Berita dengan judul <b>{$judul}</b> berhasil ditolak."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal menolak berita: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
    exit;
}

// Hapus berita
if (isset($_POST['hapus'])) {
    $id     = $_POST['id'];
    $judul  = $_POST['judul'];

    // Ambil data gambar
    $q = mysqli_query($conn, "SELECT gambar FROM berita WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);

    if ($data && $data['gambar']) {
        @unlink("../../uploads/" . $data['gambar']);
    }

    $query = mysqli_query($conn, "DELETE FROM berita WHERE id='$id'");

    if ($query) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "Berita dengan judul <b>{$judul}</b> berhasil dihapus."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal menghapus berita: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
    exit;
}
?>


<div class="layout-container">

    <div class="layout-header">
        <h3>MODERASI BERITA</h3>
    </div>

    <?php
    $total = mysqli_num_rows($result);
    mysqli_data_seek($result, 0);
    ?>


    <div class="filter-section">
        <div class="stats">
            TOTAL: <?= $total ?> BERITA PENDING
        </div>
    </div>

    <div class="table-wrapper">
        <table class="minimal-table" id="beritaTable">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>JUDUL</th>
                    <th>KATEGORI</th>
                    <th>PENULIS</th>
                    <th>TANGGAL</th>
                    <th width="100">GAMBAR</th>
                    <th>STATUS</th>
                    <th width="230">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><span class="badge-no"><?= $no++ ?></span></td>
                        <td><strong><?= htmlspecialchars($row['judul']) ?></strong></td>
                        <td><?= $row['nama_kategori'] ?: '<span class="text-muted">-</span>' ?></td>
                        <td><?= $row['username'] ?: '<span class="text-muted">-</span>' ?></td>
                        <td><?= $row['tanggal'] ?></td>
                        <td>
                            <?php if ($row['gambar']): ?>
                                <img src="../../uploads/<?= $row['gambar'] ?>" class="gallery-img">
                            <?php else: ?>
                                <span class="text-muted">Tidak ada</span>
                            <?php endif; ?>
                        </td>
                        <td><span class="<?= ($row['status'] === 'pending' ? "badge-warning" : "badge-danger") ?>"><?= strtoupper($row['status']) ?></span></td>
                        <td>
                            <button class="btn-action btn-success" onclick="openModal('modalTerima<?= $row['id'] ?>')">TERIMA</button>
                            <?php if ($row['status'] === 'ditolak') : ?>
                                <button class="btn-danger" onclick="openModal('modalHapus<?= $row['id'] ?>')">HAPUS</button>
                            <?php else : ?>
                                <button class="btn-danger" onclick="openModal('modalTolak<?= $row['id'] ?>')">TOLAK</button>
                            <?php endif ?>
                        </td>
                    </tr>

                    <!-- Modal Terima -->
                    <div class="modal-overlay" id="modalTerima<?= $row['id'] ?>">
                        <div class="modal-box">
                            <form method="POST">
                                <div class="modal-header success">
                                    <h5>Terima Berita</h5>
                                    <button type="button" class="btn-close" onclick="closeModal('modalTerima<?= $row['id'] ?>')">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="judul" value="<?= $row['judul'] ?>">
                                    <div class="alert-text">
                                        <p>Yakin ingin menerima dan mempublikasikan berita <strong><?= htmlspecialchars($row['judul']) ?></strong>?</p>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn-cancel" onclick="closeModal('modalTerima<?= $row['id'] ?>')">BATAL</button>
                                    <button type="submit" name="terima" class="btn-submit btn-success">TERIMA</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Modal Tolak -->
                    <div class="modal-overlay" id="modalTolak<?= $row['id'] ?>">
                        <div class="modal-box">
                            <form method="POST">
                                <div class="modal-header danger">
                                    <h5>Tolak Berita</h5>
                                    <button type="button" class="btn-close" onclick="closeModal('modalTolak<?= $row['id'] ?>')">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="judul" value="<?= $row['judul'] ?>">
                                    <div class="alert-text">
                                        <p>Anda akan menolak berita: <strong><?= htmlspecialchars($row['judul']) ?></strong></p>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn-cancel" onclick="closeModal('modalTolak<?= $row['id'] ?>')">BATAL</button>
                                    <button type="submit" name="tolak" class="btn-submit">TOLAK</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Modal Tolak -->
                    <div class="modal-overlay" id="modalHapus<?= $row['id'] ?>">
                        <div class="modal-box">
                            <form method="POST">
                                <div class="modal-header danger">
                                    <h5>Hapus Berita</h5>
                                    <button type="button" class="btn-close" onclick="closeModal('modalHapus<?= $row['id'] ?>')">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="judul" value="<?= $row['judul'] ?>">
                                    <div class="alert-text">
                                        <p>Yakin ingin menghapus berita <strong><?= htmlspecialchars($row['judul']) ?></strong></p>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn-cancel" onclick="closeModal('modalHapus<?= $row['id'] ?>')">BATAL</button>
                                    <button type="submit" name="hapus" class="btn-danger">HAPUS</button>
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
    $(document).ready(function() {
        // Initialize DataTables
        var table = $('#beritaTable').DataTable({
            "autoWidth": false,
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Data tidak ditemukan",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data tersedia",
                "infoFiltered": "(difilter dari _MAX_ total data)",
                "search": "Cari:",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            },
            "pageLength": 10,
            "ordering": true,
            "order": [
                [0, 'asc']
            ],
            "columnDefs": [{
                    "orderable": false,
                    "targets": [5, 7]
                } // Disable sorting on image and action columns
            ],
            drawCallback: function() {
                var api = this.api();
                var info = $(api.table().container()).find('.dataTables_info').detach();
                var paginate = $(api.table().container()).find('.dataTables_paginate').detach();

                if ($('.pagination-wrapper').length) {
                    $('.pagination-wrapper').remove();
                }

                var wrapper = $('<div class="pagination-wrapper"></div>');
                var infoSection = $('<div class="info-section"></div>');
                var paginateSection = $('<div class="paginate-section"></div>');

                infoSection.append(info);
                paginateSection.append(paginate);

                wrapper.append(infoSection);
                wrapper.append(paginateSection);

                $(api.table().container()).append(wrapper);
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