<?php
include('../../config/koneksi.php');
include('../../includes/admin_header.php');

// Proses Tambah
if (isset($_POST['tambah'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);

    $query = mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");

    if ($query) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "User <b>{$username}</b> berhasil ditambahkan."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal menambahkan user: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
    exit;
}

// Proses Edit
if (isset($_POST['edit'])) {
    $id       = $_POST['id'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $query = mysqli_query($conn, "UPDATE users SET username='$username', password='$password', role='$role' WHERE id='$id'");
    } else {
        $query = mysqli_query($conn, "UPDATE users SET username='$username', role='$role' WHERE id='$id'");
    }

    if ($query) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "User <b>{$username}</b> berhasil diperbarui."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal memperbarui user: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
    exit;
}

// Proses Hapus
if (isset($_POST['hapus'])) {
    $id       = $_POST['id'];
    $username = $_POST['username']; // ambil username dari form

    $query = mysqli_query($conn, "DELETE FROM users WHERE id='$id'");

    if ($query) {
        $_SESSION['alert'] = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => "User <b>{$username}</b> berhasil dihapus."
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'title' => 'Gagal!',
            'message' => 'Gagal menghapus user: ' . mysqli_error($conn)
        ];
    }

    echo "<script>window.location.href='index.php';</script>";
    exit;
}

// Ambil Data
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<div class="layout-container">
    <div class="layout-header">
        <h3>DATA USER</h3>
    </div>

    <?php
    $total = mysqli_num_rows($result);
    mysqli_data_seek($result, 0);
    ?>

    <div class="action-section">
        <div class="stats">
            TOTAL: <?= $total ?> USER
        </div>
        <button class="btn-add" onclick="openModal('modalTambah')">+ TAMBAH USER</button>
    </div>

    <div class="table-wrapper">
        <table class="minimal-table" id="userTable">
            <thead>
                <tr>
                    <th width="70">NO</th>
                    <th>USERNAME</th>
                    <th width="120">ROLE</th>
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
                        <td><strong><?= htmlspecialchars($row['username']) ?></strong></td>
                        <td>
                            <span class="badge-role <?= strtolower($row['role']) ?>">
                                <?= strtoupper($row['role']) ?>
                            </span>
                        </td>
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
                                    <h5>Edit User</h5>
                                    <button type="button" class="btn-close" onclick="closeModal('modalEdit<?= $row['id'] ?>')">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">

                                    <div class="form-group">
                                        <label>Username</label>
                                        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($row['username']) ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Password Baru</label>
                                        <input type="password" name="password" class="mb-3 form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                                        <div class="form-note">* Kosongkan jika tidak ingin mengubah password</div>
                                    </div>

                                    <div class="form-group">
                                        <label>Role</label>
                                        <select name="role" class="form-select" required>
                                            <option value="admin" <?= $row['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                            <option value="user" <?= $row['role'] == 'user' ? 'selected' : '' ?>>User</option>
                                        </select>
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
                                    <h5>Hapus User</h5>
                                    <button type="button" class="btn-close" onclick="closeModal('modalHapus<?= $row['id'] ?>')">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <input type="hidden" name="username" value="<?= $row['username'] ?>">
                                    <div class="alert-text">
                                        <p>Yakin ingin menghapus user <strong><?= htmlspecialchars($row['username']) ?></strong>?</p>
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
                <h5>Tambah User</h5>
                <button type="button" class="btn-close" onclick="closeModal('modalTambah')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role" class="form-select" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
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
    $(document).ready(function() {
        // Initialize DataTables
        var table = $('#userTable').DataTable({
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
                    "targets": [1, 2]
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