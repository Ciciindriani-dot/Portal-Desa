<?php
// 1. Ambil URI saat ini untuk pengecekan
$uri = $_SERVER['REQUEST_URI'];

// 2. Fungsi Helper untuk menentukan class
// $keyword: kata kunci url (misal: 'berita')
// $isMobile: boolean, jika true kita pakai style mobile, jika false pakai desktop
function activeClass($keyword, $uri, $isMobile = false)
{
    // Cek apakah URL saat ini mengandung keyword
    $isActive = strpos($uri, $keyword) !== false;

    // Style dasar (selalu dipakai)
    $base = "text-sm transition-colors duration-200 ";

    // Style Desktop
    if (!$isMobile) {
        if ($isActive) {
            return $base . "text-black font-bold border-b-2 border-black pb-1"; // Style Aktif Desktop
        }
        return $base . "text-gray-700 hover:text-black hover:border-b-2 hover:border-gray-300 pb-1"; // Style Tidak Aktif Desktop
    }

    // Style Mobile
    else {
        $baseMobile = "block text-sm px-2 py-2 rounded-md ";
        if ($isActive) {
            return $baseMobile . "bg-gray-200 text-black font-bold"; // Style Aktif Mobile (Background abu)
        }
        return $baseMobile . "text-gray-700 hover:text-black hover:bg-gray-100"; // Style Tidak Aktif Mobile
    }
}
?>

<header class="sticky w-full top-0 z-50 bg-[#FAF8F3]/95 backdrop-blur supports-[backdrop-filter]:bg-[#FAF8F3]/60 border-b border-gray-300">
    <nav class="flex items-center justify-between px-4 py-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <a href="http://localhost/kuliah/pbl/#" class="text-2xl font-bold tracking-tight font-poppins">Lintau Buo</a>

        <div class="items-center hidden gap-8 md:flex">

            <a href="http://localhost/kuliah/pbl/berita" class="<?= activeClass('/berita', $uri) ?>">
                Berita
            </a>

            <a href="http://localhost/kuliah/pbl/pengaduan" class="<?= activeClass('/pengaduan', $uri) ?>">
                Pengaduan Masyarakat
            </a>

            <a href="http://localhost/kuliah/pbl/ajukan_berita" class="<?= activeClass('/ajukan_berita', $uri) ?>">
                Ajukan Berita
            </a>

            <?php if (isset($_SESSION['username'])) : ?>
                <a href="http://localhost/kuliah/pbl/admin/dashboard.php" class="px-4 py-2 text-sm font-medium text-white transition-colors bg-black rounded-md hover:bg-gray-800">
                    Dashboard
                </a>
            <?php else : ?>
                <a href="http://localhost/kuliah/pbl/auth/login.php" class="<?= activeClass('/login', $uri) ?>">
                    Login
                </a>
            <?php endif; ?>
        </div>

        <button id="menu-btn" class="p-2 text-gray-800 rounded md:hidden focus:outline-none focus:ring-2 focus:ring-gray-300">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </nav>

    <div id="mobile-menu" class="hidden bg-[#FAF8F3] border-t border-gray-300 md:hidden shadow-lg">
        <div class="px-4 py-4 space-y-2">
            <a href="http://localhost/kuliah/pbl/#tentang" class="block px-2 py-2 text-sm text-gray-700 hover:text-black">Tentang</a>
            <a href="http://localhost/kuliah/pbl/#galeri" class="block px-2 py-2 text-sm text-gray-700 hover:text-black">Galeri</a>

            <a href="http://localhost/kuliah/pbl/berita.php" class="<?= activeClass('/berita', $uri, true) ?>">
                Berita
            </a>

            <a href="http://localhost/kuliah/pbl/pengaduan" class="<?= activeClass('/pengaduan', $uri, true) ?>">
                Pengaduan
            </a>

            <?php if (isset($_SESSION['username'])) : ?>
                <a href="http://localhost/kuliah/pbl/admin/dashboard.php" class="block px-2 py-2 text-sm font-bold text-black">Dashboard</a>
            <?php else : ?>
                <a href="http://localhost/kuliah/pbl/admin/login.php" class="<?= activeClass('/login', $uri, true) ?>">
                    Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<script>
    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    menuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });
</script>