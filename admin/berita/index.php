<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

// Ambil parameter filter dari GET
$filter_type = isset($_GET['filter']) ? $_GET['filter'] : '';
$tanggal_dari = isset($_GET['tanggal_dari']) ? $_GET['tanggal_dari'] : '';
$tanggal_sampai = isset($_GET['tanggal_sampai']) ? $_GET['tanggal_sampai'] : '';

// Base query
$query = "SELECT berita.*, kategori.nama AS nama_kategori, users.username
          FROM berita 
          LEFT JOIN kategori ON berita.id_kategori = kategori.id 
          LEFT JOIN users ON berita.id_user = users.id
          WHERE berita.status = 'diterima'";

// Filter berdasarkan pilihan
if ($filter_type == 'hari_ini') {
    $query .= " AND DATE(berita.tanggal) = CURDATE()";
} elseif ($filter_type == 'minggu_ini') {
    $query .= " AND YEARWEEK(berita.tanggal, 1) = YEARWEEK(CURDATE(), 1)";
} elseif ($filter_type == 'bulan_ini') {
    $query .= " AND MONTH(berita.tanggal) = MONTH(CURDATE()) AND YEAR(berita.tanggal) = YEAR(CURDATE())";
} elseif ($filter_type == 'custom' && $tanggal_dari && $tanggal_sampai) {
    $query .= " AND DATE(berita.tanggal) BETWEEN '$tanggal_dari' AND '$tanggal_sampai'";
}

$query .= " ORDER BY berita.id DESC";
$result = mysqli_query($conn, $query);

if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $q = mysqli_query($conn, "SELECT gambar FROM berita WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);

    if ($data && $data['gambar']) {
        unlink("../../uploads/" . $data['gambar']);
    }


    $result = mysqli_query($conn, "DELETE FROM berita WHERE id='$id'");

    if ($result) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "Berita dengan judul <b>{$judul}</b> berhasil dihapus."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal hapus berita: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
}
?>


<div class="layout-container">

    <div class="layout-header">
        <h3>DATA BERITA</h3>
    </div>

    <?php
    $total = mysqli_num_rows($result);
    mysqli_data_seek($result, 0);

    // Info filter aktif
    $filter_info = '';
    if ($filter_type == 'hari_ini') {
        $filter_info = 'Filter: Postingan Hari Ini';
    } elseif ($filter_type == 'minggu_ini') {
        $filter_info = 'Filter: Postingan Minggu Ini';
    } elseif ($filter_type == 'bulan_ini') {
        $filter_info = 'Filter: Postingan Bulan Ini';
    } elseif ($filter_type == 'custom' && $tanggal_dari && $tanggal_sampai) {
        $filter_info = 'Filter: ' . date('d/m/Y', strtotime($tanggal_dari)) . ' s/d ' . date('d/m/Y', strtotime($tanggal_sampai));
    }
    ?>

    <!-- Filter Buttons -->
    <div class="filter-buttons">
        <button class="btn-filter <?= $filter_type == '' ? 'active' : '' ?>"
            onclick="window.location='index.php'">
            Semua
        </button>
        <button class="btn-filter <?= $filter_type == 'hari_ini' ? 'active' : '' ?>"
            onclick="window.location='index.php?filter=hari_ini'">
            Hari Ini
        </button>
        <button class="btn-filter <?= $filter_type == 'minggu_ini' ? 'active' : '' ?>"
            onclick="window.location='index.php?filter=minggu_ini'">
            Minggu Ini
        </button>
        <button class="btn-filter <?= $filter_type == 'bulan_ini' ? 'active' : '' ?>"
            onclick="window.location='index.php?filter=bulan_ini'">
            Bulan Ini
        </button>
        <button class="btn-filter <?= $filter_type == 'custom' ? 'active' : '' ?>"
            onclick="toggleCustomFilter()">
            Custom Range
        </button>
        <?php if ($filter_type != ''): ?>
            <button class="btn-reset-filter" onclick="window.location='index.php'">
                Reset Filter
            </button>
        <?php endif; ?>
    </div>

    <!-- Custom Date Filter -->
    <div class="custom-date-filter <?= $filter_type == 'custom' ? 'active' : '' ?>" id="customDateFilter">
        <span>Dari:</span>
        <input type="date" id="tanggalDari" value="<?= $tanggal_dari ?>">
        <span>Sampai:</span>
        <input type="date" id="tanggalSampai" value="<?= $tanggal_sampai ?>">
        <button class="btn-apply-filter" onclick="applyCustomFilter()">Terapkan</button>
    </div>

    <?php if ($filter_info): ?>
        <div class="filter-info">
            <?= $filter_info ?> - Ditemukan <?= $total ?> berita
        </div>
    <?php endif; ?>

    <div class="filter-section">
        <div class="stats">
            TOTAL: <?= $total ?> BERITA
        </div>
        <a href="tambah.php" class="btn-add">+ TAMBAH BERITA</a>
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
                    <th width="200">AKSI</th>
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
                        <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                        <td>
                            <?php if ($row['gambar']): ?>
                                <img src="../../uploads/<?= $row['gambar'] ?>" class="gallery-img">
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
                                    <h5>Hapus Berita</h5>
                                    <button type="button" class="btn-close" onclick="closeModal('modalHapus<?= $row['id'] ?>')">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="judul" value="<?= $row['judul'] ?>">
                                    <div class="alert-text">
                                        <p>Yakin ingin menghapus berita <strong><?= htmlspecialchars($row['judul']) ?></strong>?</p>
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

    function toggleCustomFilter() {
        const customFilter = document.getElementById('customDateFilter');
        customFilter.classList.toggle('active');
    }

    function applyCustomFilter() {
        const tanggalDari = document.getElementById('tanggalDari').value;
        const tanggalSampai = document.getElementById('tanggalSampai').value;

        if (!tanggalDari || !tanggalSampai) {
            alert('Pilih tanggal dari dan sampai terlebih dahulu!');
            return;
        }

        if (tanggalDari > tanggalSampai) {
            alert('Tanggal dari tidak boleh lebih besar dari tanggal sampai!');
            return;
        }

        window.location = 'index.php?filter=custom&tanggal_dari=' + tanggalDari + '&tanggal_sampai=' + tanggalSampai;
    }

    function openModal(modalId) {
        document.getElementById(modalId).classList.add('active');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('active');
    }

    document.querySelectorAll('.modal-overlay').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('active');
            }
        });
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.active').forEach(modal => {
                modal.classList.remove('active');
            });
        }
    });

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