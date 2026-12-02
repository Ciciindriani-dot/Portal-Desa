<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

// Pastikan user sudah login dan memiliki role 'user'
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'user') {
    header("Location: ../../login.php");
    exit();
}

$id_user = $_SESSION['id_user']; // ID user yang sedang login

// Query hanya menampilkan berita milik user yang sedang login
$query = "SELECT berita.*, kategori.nama AS nama_kategori, users.username
          FROM berita 
          LEFT JOIN kategori ON berita.id_kategori = kategori.id 
          LEFT JOIN users ON berita.id_user = users.id
          WHERE berita.id_user = '$id_user'
          ORDER BY berita.id DESC";
$result = mysqli_query($conn, $query);

// Proses hapus berita

if (isset($_POST['hapus'])) {
    $id     = $_POST['id'];
    $judul  = $_POST['judul']; // Ambil judul dari form

    // Verifikasi bahwa berita milik user yang sedang login
    $check = mysqli_query($conn, "SELECT * FROM berita WHERE id='$id' AND id_user='$id_user'");

    if (mysqli_num_rows($check) > 0) {
        $data = mysqli_fetch_assoc($check);

        // Hapus gambar jika ada
        if ($data && $data['gambar']) {
            $file_path = "../../uploads/" . $data['gambar'];
            if (file_exists($file_path)) {
                @unlink($file_path);
            }
        }

        // Hapus berita dari database
        $query = mysqli_query($conn, "DELETE FROM berita WHERE id='$id' AND id_user='$id_user'");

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
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Anda tidak memiliki akses untuk menghapus berita ini!'
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
    exit;
}
?>

<div class="layout-container">

    <div class="layout-header">
        <h3>BERITA SAYA</h3>
        <p class="subtitle">Kelola berita yang telah Anda buat</p>
    </div>

    <?php
    $total = mysqli_num_rows($result);

    // Hitung status berita
    mysqli_data_seek($result, 0);
    $count_pending = 0;
    $count_diterima = 0;
    $count_ditolak = 0;

    while ($row = mysqli_fetch_assoc($result)) {
        if ($row['status'] == 'pending') $count_pending++;
        if ($row['status'] == 'diterima') $count_diterima++;
        if ($row['status'] == 'ditolak') $count_ditolak++;
    }

    // Reset pointer
    mysqli_data_seek($result, 0);
    ?>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?= $total ?></div>
            <div class="stat-label">Total Berita</div>
        </div>
        <div class="stat-card pending">
            <div class="stat-number"><?= $count_pending ?></div>
            <div class="stat-label">Menunggu Review</div>
        </div>
        <div class="stat-card success">
            <div class="stat-number"><?= $count_diterima ?></div>
            <div class="stat-label">Diterima</div>
        </div>
        <div class="stat-card danger">
            <div class="stat-number"><?= $count_ditolak ?></div>
            <div class="stat-label">Ditolak</div>
        </div>
    </div>

    <div class="filter-section">
        <div class="stats">
            TOTAL: <?= $total ?> BERITA
        </div>
        <a href="tambah.php" class="btn-add">+ TAMBAH BERITA BARU</a>
    </div>

    <div class="table-wrapper">
        <table class="minimal-table" id="beritaTable">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>JUDUL</th>
                    <th>KATEGORI</th>
                    <th>TANGGAL</th>
                    <th>STATUS</th>
                    <th width="100">GAMBAR</th>
                    <th width="200">AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                mysqli_data_seek($result, 0);
                while ($row = mysqli_fetch_assoc($result)):
                    // Tentukan class status
                    $status_class = 'badge-warning';
                    $status_text = 'PENDING';

                    if ($row['status'] == 'diterima') {
                        $status_class = 'badge-success';
                        $status_text = 'DITERIMA';
                    } elseif ($row['status'] == 'ditolak') {
                        $status_class = 'badge-danger';
                        $status_text = 'DITOLAK';
                    }
                ?>
                    <tr>
                        <td><span class="badge-no"><?= $no++ ?></span></td>
                        <td><strong><?= htmlspecialchars($row['judul']) ?></strong></td>
                        <td><?= $row['nama_kategori'] ?: '<span class="text-muted">-</span>' ?></td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                        <td><span class="<?= $status_class ?>"><?= $status_text ?></span></td>
                        <td>
                            <?php if ($row['gambar']): ?>
                                <img src="../../uploads/<?= $row['gambar'] ?>" class="gallery-img" alt="<?= htmlspecialchars($row['judul']) ?>">
                            <?php else: ?>
                                <span class="text-muted">Tidak ada</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="detail.php?id=<?= $row['id'] ?>" class="btn-info" title="Lihat Detail">DETAIL</a>

                            <?php if ($row['status'] == 'pending' || $row['status'] == 'ditolak'): ?>
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn-action" title="Edit Berita">EDIT</a>
                            <?php endif; ?>

                            <button class="btn-danger" onclick="openModal('modalHapus<?= $row['id'] ?>')" title="Hapus Berita">HAPUS</button>
                        </td>
                    </tr>

                    <!-- Modal Hapus -->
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
                                        <p>Yakin ingin menghapus berita <strong><?= htmlspecialchars($row['judul']) ?></strong>?</p>
                                        <p class="text-muted">Data yang dihapus tidak dapat dikembalikan.</p>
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

<style>
    .subtitle {
        color: #666;
        font-size: 14px;
        margin-top: 5px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .stat-card {
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        border-left: 4px solid #007bff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .stat-card.pending {
        border-left-color: #ffc107;
    }

    .stat-card.success {
        border-left-color: #28a745;
    }

    .stat-card.danger {
        border-left-color: #dc3545;
    }

    .stat-number {
        font-size: 32px;
        font-weight: bold;
        color: #333;
    }

    .stat-label {
        color: #666;
        font-size: 14px;
        margin-top: 5px;
    }
</style>

<script>
    $(document).ready(function() {
        // Initialize DataTables
        var table = $('#beritaTable').DataTable({
            "autoWidth": false,
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Belum ada berita yang dibuat",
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
                "targets": [5, 6]
            }],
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