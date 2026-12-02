<?php
include('../config/koneksi.php');
include('../includes/admin_header.php');

// Ambil data user yang login
$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];

// Query berita terbaru
$query_berita_terbaru = "SELECT b.*, k.nama as kategori 
                         FROM berita b 
                         LEFT JOIN kategori k ON b.id_kategori = k.id 
                         WHERE b.status = 'diterima'
                         ORDER BY b.tanggal DESC 
                         LIMIT 5";
$result_berita_terbaru = mysqli_query($conn, $query_berita_terbaru);

// Query kategori dengan jumlah berita
$query_kategori = "SELECT k.nama, COUNT(b.id) as jumlah 
                   FROM kategori k 
                   LEFT JOIN berita b ON k.id = b.id_kategori 
                   WHERE b.status = 'diterima'
                   GROUP BY k.id, k.nama 
                   ORDER BY jumlah DESC";
$result_kategori = mysqli_query($conn, $query_kategori);

// Query galeri terbaru
$query_galeri = "SELECT * FROM galeri ORDER BY id DESC LIMIT 4";
$result_galeri = mysqli_query($conn, $query_galeri);
?>

<link rel="stylesheet" href="../css/index.css">

<div class="dashboard-container">
    <!-- Welcome Section -->
    <div class="welcome-section">
        <h2>Selamat Datang, <?php echo htmlspecialchars($username); ?>!</h2>
        <p>Portal Berita Lintau Buo Utara</p>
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
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">Belum ada berita</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Kategori Berita -->
        <div class="section-card">
            <div class="section-header">Kategori Berita</div>
            <div class="section-body" style="padding: 0;">
                <?php if (mysqli_num_rows($result_kategori) > 0): ?>
                    <?php while ($kategori = mysqli_fetch_assoc($result_kategori)): ?>
                        <div class="category-item">
                            <span class="category-name"><?php echo htmlspecialchars($kategori['nama']); ?></span>
                            <span class="category-count"><?php echo $kategori['jumlah']; ?> Berita</span>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">Belum ada kategori</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Galeri Section -->
    <?php if (mysqli_num_rows($result_galeri) > 0): ?>
        <div class="section-card" style="margin-top: 20px;">
            <div class="section-header">Galeri Foto Terbaru</div>
            <div class="section-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px;">
                    <?php while ($foto = mysqli_fetch_assoc($result_galeri)): ?>
                        <div style="border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                            <img src="../uploads/<?php echo $foto['gambar']; ?>"
                                class="gallery-img"
                                alt="<?php echo htmlspecialchars($foto['judul']); ?>"
                                style="width: 100%; height: 200px; object-fit: cover;">
                            <div style="padding: 10px; background: white;">
                                <p style="margin: 0; font-size: 14px; color: #333;"><?php echo htmlspecialchars($foto['judul']); ?></p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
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

<?php include('../includes/footer.php'); ?>