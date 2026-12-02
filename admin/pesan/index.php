<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

// Proses Hapus
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama']; // Ambil nama untuk ditampilkan di alert

    $query = mysqli_query($conn, "DELETE FROM kontak WHERE id='$id'");

    if ($query) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "Pesan dari {$nama} berhasil dihapus"
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal menghapus pesan: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location='index.php';</script>";
    exit;
}

// Ambil data pesan
$result = mysqli_query($conn, "SELECT * FROM kontak ORDER BY id DESC");
?>


<div class="layout-container">
    <div class="layout-header">
        <h3>DATA PESAN MASYARAKAT</h3>
    </div>

    <?php
    $total = mysqli_num_rows($result);
    mysqli_data_seek($result, 0);
    ?>

    <div class="mb-4 stats">
        TOTAL: <?= $total ?> LAYANAN
    </div>

    <div class="table-wrapper">
        <table class="minimal-table" id="pesanTable">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Pesan</th>
                    <th width="220">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><span class="badge-no"><?= $no++ ?></span></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <!-- <td><?= htmlspecialchars($row['pesan']) ?></td> -->
                        <td><?= htmlspecialchars(substr($row['pesan'], 0, 100)) ?>...</td>
                        <td>
                            <a href="detail.php?id=<?= $row['id'] ?>" class="btn-info">DETAIL</a>
                            <button class="btn-danger" onclick="openModal('modalHapus<?= $row['id'] ?>')">HAPUS</button>
                        </td>
                    </tr>

                    <!-- Modal Hapus -->
                    <div class="modal-overlay" id="modalHapus<?= $row['id'] ?>">
                        <div class="modal-box">
                            <form method="POST">
                                <div class="modal-header danger">
                                    <h5>Hapus Pesan</h5>
                                    <button type="button" class="btn-close" onclick="closeModal('modalHapus<?= $row['id'] ?>')">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="nama" value="<?= htmlspecialchars($row['nama']) ?>">
                                    <div class="alert-text">
                                        <p>Yakin ingin menghapus pesan dari <strong><?= htmlspecialchars($row['nama']) ?></strong>?</p>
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
        var table = $('#pesanTable').DataTable({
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
                    "targets": [1, 4]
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
</script>

<?php include('../../includes/footer.php'); ?>