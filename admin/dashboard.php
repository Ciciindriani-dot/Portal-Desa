<?php
include('../config/koneksi.php');
include('../includes/admin_header.php');

// Query untuk statistik
$query_berita = "SELECT COUNT(*) as total FROM berita WHERE status = 'diterima'";
$query_kategori = "SELECT COUNT(*) as total FROM kategori";
$query_galeri = "SELECT COUNT(*) as total FROM galeri";
$query_layanan = "SELECT COUNT(*) as total FROM layanan";
$query_kontak = "SELECT COUNT(*) as total FROM kontak";

$result_berita = mysqli_query($conn, $query_berita);
$result_kategori = mysqli_query($conn, $query_kategori);
$result_galeri = mysqli_query($conn, $query_galeri);
$result_layanan = mysqli_query($conn, $query_layanan);
$result_kontak = mysqli_query($conn, $query_kontak);

$total_berita = mysqli_fetch_assoc($result_berita)['total'];
$total_kategori = mysqli_fetch_assoc($result_kategori)['total'];
$total_galeri = mysqli_fetch_assoc($result_galeri)['total'];
$total_layanan = mysqli_fetch_assoc($result_layanan)['total'];
$total_kontak = mysqli_fetch_assoc($result_kontak)['total'];

// Query untuk berita terbaru
$query_berita_terbaru = "SELECT b.*, k.nama as kategori, u.username 
                         FROM berita b 
                         LEFT JOIN kategori k ON b.id_kategori = k.id 
                         LEFT JOIN users u ON b.id_user = u.id 
                         WHERE b.status = 'diterima'
                         ORDER BY b.tanggal DESC 
                         LIMIT 5";
$result_berita_terbaru = mysqli_query($conn, $query_berita_terbaru);

// Query untuk statistik per kategori
$query_stats_kategori = "SELECT k.nama, COUNT(b.id) as jumlah 
                         FROM kategori k 
                         LEFT JOIN berita b ON k.id = b.id_kategori 
                         GROUP BY k.id, k.nama 
                         ORDER BY jumlah DESC";
$result_stats_kategori = mysqli_query($conn, $query_stats_kategori);
?>

<link rel="stylesheet" href="../css/index.css">

<div class="dashboard-container">
    <!-- Welcome Section -->
    <div class="welcome-section">
        <h2>Dashboard Admin</h2>
        <p>Portal Berita Lintau Buo Utara</p>
    </div>

    <!-- Statistics Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">Total Berita</div>
            <div class="stat-body">
                <div class="stat-number"><?php echo $total_berita; ?></div>
                <div class="stat-label">Artikel</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">Kategori</div>
            <div class="stat-body">
                <div class="stat-number"><?php echo $total_kategori; ?></div>
                <div class="stat-label">Kategori</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">Galeri</div>
            <div class="stat-body">
                <div class="stat-number"><?php echo $total_galeri; ?></div>
                <div class="stat-label">Foto</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">Layanan</div>
            <div class="stat-body">
                <div class="stat-number"><?php echo $total_layanan; ?></div>
                <div class="stat-label">Layanan</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">Pesan Kontak</div>
            <div class="stat-body">
                <div class="stat-number"><?php echo $total_kontak; ?></div>
                <div class="stat-label">Pesan</div>
            </div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Berita Terbaru -->
        <div class="section-card">
            <div class="section-header">Berita Terbaru</div>
            <div class="section-body">
                <?php if (mysqli_num_rows($result_berita_terbaru) > 0): ?>
                    <?php while ($berita = mysqli_fetch_assoc($result_berita_terbaru)): ?>
                        <div class="news-item">
                            <?php if ($berita['gambar']): ?>
                                <img src="../uploads/<?php echo $berita['gambar']; ?>"
                                    alt="<?php echo htmlspecialchars($berita['judul']); ?>"
                                    class="news-image">
                            <?php else: ?>
                                <div class="news-image" style="background: #f5f5f5; display: flex; align-items: center; justify-content: center; color: #999;">
                                    No Image
                                </div>
                            <?php endif; ?>
                            <div class="news-content">
                                <h4 class="news-title"><?php echo htmlspecialchars($berita['judul']); ?></h4>
                                <div class="news-meta">
                                    <span><?php echo $berita['kategori'] ?? 'Tanpa Kategori'; ?></span>
                                    <span><?php echo date('d/m/Y', strtotime($berita['tanggal'])); ?></span>
                                    <span><?php echo $berita['username']; ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">Belum ada berita</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Statistik per Kategori -->
        <div class="section-card">
            <div class="section-header">Berita per Kategori</div>
            <div class="section-body" style="padding: 0;">
                <?php if (mysqli_num_rows($result_stats_kategori) > 0): ?>
                    <?php while ($stat = mysqli_fetch_assoc($result_stats_kategori)): ?>
                        <div class="category-item">
                            <span class="category-name"><?php echo htmlspecialchars($stat['nama']); ?></span>
                            <span class="category-count"><?php echo $stat['jumlah']; ?></span>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">Belum ada data</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>