<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Pastikan pengguna sudah login sebagai admin
if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'admin'
) {
    header("Location: ../index.php");
    exit;
}
require_once __DIR__ . '/../config.php';
$db = new Database();
$nama = $_SESSION['nama_lengkap'] ?? 'Admin';
$page = $_GET['page'] ?? 'dashboard';
// Daftar halaman yang boleh diakses
$allowedPages = ['dashboard', 'frames', 'tambah_frame', 'edit_frame', 'hapus_frame', 'users', 'photos'];
if (!in_array($page, $allowedPages, true)) {
    $page = 'dashboard';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin MokaLens</title>
    <link rel="stylesheet"
          href="../assets/css/adminlte.css">
    <link rel="stylesheet" href="../assets/css/custom-font.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body {
            background: #fff7fa;
        }
        .app-sidebar {
            background: #fff !important;
        }
        .sidebar-brand {
            background: #fff !important;
        }
        .brand-text {
            color: #d85b8a !important;
            font-weight: 800 !important;
        }
        .sidebar-menu .nav-link {
            color: #777 !important;
            border-radius: 10px;
            margin: 4px 10px;
        }
        .sidebar-menu .nav-link.active {
            background: #ffe1ec !important;
            color: #d85b8a !important;
        }
        .sidebar-menu .nav-link:hover {
            background: #fff0f5 !important;
            color: #d85b8a !important;
        }
        .app-header {
            background: white !important;
        }
        .app-main {
            background: #fff7fa;
            min-height: calc(100vh - 120px);
        }
        .btn-pink {
            background: #e78eae;
            color: white;
            border: none;
        }
        .btn-pink:hover {
            background: #d8759b;
            color: white;
        }
        .app-footer {
            background: white;
            color: #999;
        }
    </style>
    <link rel="stylesheet" href="../assets/css/theme.css">
</head>
<body class="layout-fixed sidebar-expand-lg">
<div class="app-wrapper">
    <!-- NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-white">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar"
                       href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link">
                        <i class="bi bi-person-circle"></i>
                        <?= htmlspecialchars($nama) ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-danger"
                       href="../logout.php"
                       onclick="return confirm('Yakin ingin logout?')">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    <!-- SIDEBAR -->
    <aside class="app-sidebar shadow">
        <div class="sidebar-brand">
            <a href="index.php?page=dashboard"
               class="brand-link text-decoration-none">
                <span class="brand-text fs-4">
                    <i class="bi bi-camera-fill"></i>
                    MokaLens
                </span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-3">
                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu">
                    <li class="nav-item">
                        <a href="index.php?page=dashboard"
                           class="nav-link <?= $page === 'dashboard' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?page=frames"
                           class="nav-link <?= $page === 'frames' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-images"></i>
                            <p>Manage Frames</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../logout.php"
                           class="nav-link text-danger"
                           onclick="return confirm('Yakin ingin logout?')">
                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>
    <!-- KONTEN -->
    <?php
    require_once __DIR__ . '/route.php';
    ?>
    <!-- FOOTER -->
    <footer class="app-footer">
        <strong>MokaLens</strong>
        <span class="float-end d-none d-sm-inline">
            Capture Your Beautiful Moment
        </span>
    </footer>
</div>
<script src="../assets/js/adminlte.js"></script>
</body>
</html>
