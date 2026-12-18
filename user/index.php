<?php
session_start();
date_default_timezone_set("Asia/Jakarta");
if (
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'user'
) {
    header("Location: ../index.php");
    exit;
}

// [TETAP] Menggunakan koneksi database
require_once '../config.php';
$db = new Database();

// [BARU] Mengambil nama pelanggan
$nama = htmlspecialchars($_SESSION['nama_lengkap'] ?? 'User');

// [BARU] Mengatur halaman aktif
$page = $_GET['page'] ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MokaLens | Dashboard User</title>

    <!-- [TETAP] CSS AdminLTE dari SIAKAD -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <!-- [BARU] Icon Bootstrap -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- [BARU] CSS khusus Photobooth -->
    <link rel="stylesheet" href="../assets/css/custom-font.css">
    <link rel="stylesheet" href="../assets/css/theme.css">


</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- [DIUBAH] NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link"
                       data-lte-toggle="sidebar"
                       href="#"
                       role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link">
                        <i class="bi bi-person-circle"></i>
                        <?= $nama ?>
                    </span>
                </li>

                <li class="nav-item">
                    <a href="../logout.php" class="nav-link">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </a>
                </li>
            </ul>

        </div>
    </nav>


    <!-- [DIUBAH] SIDEBAR -->
    <aside class="app-sidebar shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="index.php" class="brand-link">
                <span class="brand-text fw-bold">
                    MokaLens
                </span>
            </a>
        </div>

        <div class="sidebar-wrapper">

            <nav class="mt-3">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu">

                    <li class="nav-header">
                        MAIN MENU
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=dashboard"
                           class="nav-link <?= $page === 'dashboard' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-grid"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=studio"
                           class="nav-link <?= $page === 'studio' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-camera"></i>
                            <p>Photo Studio</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=galeri"
                           class="nav-link <?= $page === 'galeri' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-images"></i>
                            <p>My Gallery</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="index.php?page=profil"
                           class="nav-link <?= $page === 'profil' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-person"></i>
                            <p>My Profile</p>
                        </a>
                    </li>

                    <li class="nav-header">
                        Accout
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>

            </nav>

        </div>

    </aside>


    <!-- [TETAP] AREA KONTEN UTAMA -->
    <?php
    require_once 'route.php';
    ?>


    <!-- [DIUBAH] FOOTER -->
    <footer class="app-footer">
        <strong>MokaLens</strong>
    </footer>

</div>


<!-- [TETAP] JavaScript AdminLTE -->
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
