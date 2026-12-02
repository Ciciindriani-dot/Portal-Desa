<?php
// include("../config/koneksi.php");
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: http://localhost/kuliah/pbl/admin/login.php");
    exit;
}

$base_url = '/kuliah/pbl/admin/'; // sesuaikan path sesuai projectmu
$url = '/kuliah/pbl/'; // sesuaikan path sesuai projectmu

// Deteksi halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));

// Get user role
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';

// Hitung notifikasi berita pending (hanya untuk admin)
$total_berita = 0;
if ($user_role === 'admin') {
    $query = "SELECT COUNT(*) as total FROM berita WHERE status = 'pending'";
    $result_berita = mysqli_query($conn, $query);
    $total_berita = mysqli_fetch_assoc($result_berita)['total'];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - Portal Berita</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <!-- jQuery (required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="<?= $url ?>css/index.css">
    <link rel="stylesheet" href="<?= $url ?>css/toast.css">
</head>

<body>
    <div id="alertContainer"></div>
    <div class="sidebar minimal-white-sidebar">
        <div class="sidebar-header">
            <h4>ADMIN PANEL</h4>
            <div class="admin-info">
                <strong><?= strtoupper($_SESSION['username']) ?></strong>
                <span><?= $user_role === 'admin' ? 'Administrator' : 'User' ?></span>
            </div>
        </div>

        <div class="sidebar-menu">


            <?php if ($user_role === 'admin') : ?>

                <!-- MENU UTAMA -->
                <div class="menu-section">
                    <div class="menu-section-title">UTAMA</div>
                    <a href="<?= $base_url ?>dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
                        DASHBOARD
                    </a>
                </div>

                <!-- MENU ADMIN - KONTEN -->
                <div class="menu-section">
                    <div class="menu-section-title">KONTEN</div>
                    <a href="<?= $base_url ?>berita/index.php" class="<?= $current_dir == 'berita' ? 'active' : '' ?>">
                        BERITA
                    </a>
                    <a href="<?= $base_url ?>pengajuan_berita/index.php"
                        class="<?= $current_dir == 'pengajuan_berita' ? 'active' : '' ?> d-flex align-items-center gap-1">

                        PENGAJUAN BERITA

                        <?php if ($total_berita > 0) : ?>
                            <span class="badge bg-danger"><?= $total_berita ?></span>
                        <?php endif; ?>

                    </a>

                    <a href="<?= $base_url ?>galeri/index.php" class="<?= $current_dir == 'galeri' ? 'active' : '' ?>">
                        GALERI
                    </a>
                    <a href="<?= $base_url ?>kategori/index.php" class="<?= $current_dir == 'kategori' ? 'active' : '' ?>">
                        KATEGORI
                    </a>
                </div>

                <!-- MENU ADMIN - LAINNYA -->
                <div class="menu-section">
                    <div class="menu-section-title">LAINNYA</div>
                    <a href="<?= $base_url ?>layanan/index.php" class="<?= $current_dir == 'layanan' ? 'active' : '' ?>">
                        LAYANAN
                    </a>
                    <a href="<?= $base_url ?>pesan/index.php" class="<?= $current_dir == 'pesan' ? 'active' : '' ?>">
                        PESAN
                    </a>
                </div>

                <!-- MENU ADMIN - PENGATURAN -->
                <div class="menu-section">
                    <div class="menu-section-title">PENGATURAN</div>
                    <a href="<?= $base_url ?>user/index.php" class="<?= $current_dir == 'user' ? 'active' : '' ?>">
                        USER
                    </a>
                </div>

            <?php else : ?>
                <!-- MENU UTAMA -->
                <div class="menu-section">
                    <div class="menu-section-title">UTAMA</div>
                    <a href="<?= $url ?>user/dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
                        DASHBOARD
                    </a>
                </div>
                <!-- MENU USER - KONTEN -->
                <div class="menu-section">
                    <div class="menu-section-title">KONTEN</div>
                    <a href="<?= $url ?>user/berita/index.php" class="<?= $current_dir == 'berita' ? 'active' : '' ?>">
                        BERITA SAYA
                    </a>
                </div>

                <!-- MENU USER - LAINNYA (Optional) -->
                <div class="menu-section">
                    <div class="menu-section-title">LAINNYA</div>
                    <a href="<?= $url ?>user/pesan/index.php" class="<?= $current_dir == 'pesan' ? 'active' : '' ?>">
                        PESAN
                    </a>
                </div>

            <?php endif; ?>
        </div>

        <a href="<?= $url ?>auth/logout.php" class="logout">LOGOUT</a>
    </div>

    <div class="content">
        <!-- Konten halaman akan dimuat di sini -->
        <!-- </div> -->
        <script>
            // Alert System - Minimalist
            function showAlert(type, title, message, duration = 4000) {
                const container = document.getElementById('alertContainer');

                const icons = {
                    success: '✓',
                    error: '✕',
                    warning: '⚠'
                };

                const alert = document.createElement('div');
                alert.className = `alert-notification ${type}`;
                alert.innerHTML = `
            <div class="alert-icon">${icons[type]}</div>
            <div class="alert-content">
                <div class="alert-title">${title}</div>
                <div class="alert-message">${message}</div>
            </div>
            <button class="alert-close" onclick="closeAlert(this)">×</button>
        `;

                container.appendChild(alert);

                // Auto close
                setTimeout(() => {
                    closeAlert(alert.querySelector('.alert-close'));
                }, duration);
            }

            function closeAlert(button) {
                const alert = button.closest('.alert-notification');
                alert.classList.add('hiding');
                setTimeout(() => {
                    alert.remove();
                }, 300);
            }

            // Check for session messages
            <?php if (isset($_SESSION['alert'])): ?>
                showAlert(
                    '<?= $_SESSION['alert']['type'] ?>',
                    '<?= $_SESSION['alert']['title'] ?>',
                    '<?= addslashes($_SESSION['alert']['message']) ?>'
                );
                <?php unset($_SESSION['alert']); ?>
            <?php endif; ?>
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>