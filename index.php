<?php
// session_start();
include 'config/koneksi.php';
include 'includes/header_tailwind.php';
?>

<main class="min-h-screen bg-background">
    <?php
    include 'includes/navbar.php';
    include 'includes/home/hero.php';
    include 'includes/home/gallery.php';
    include 'includes/home/about.php';
    include 'includes/home/features.php';
    include 'includes/home/news.php';
    include 'includes/home/services.php';
    include 'includes/home/contact.php';
    include 'includes/home/footer.php';
    ?>
</main>