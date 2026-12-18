<?php
// Menghitung jumlah foto milik pelanggan
$totalFoto = $db->sql(
    "SELECT COUNT(*) AS total
     FROM photos
     WHERE user_id = " . (int) $_SESSION['user_id']
);

// Menghitung jumlah frame aktif
$totalFrame = $db->sql(
    "SELECT COUNT(*) AS total
     FROM frames
     WHERE status = 'aktif'"
);

$jumlahFoto = $totalFoto[0]['total'] ?? 0;
$jumlahFrame = $totalFrame[0]['total'] ?? 0;
$nama = htmlspecialchars($_SESSION['nama_lengkap'] ?? 'user');
?>

<main class="app-main">
    <div class="container-fluid p-4">

        <!-- Welcome Card -->
        <div class="welcome-card mb-4">
            <div class="welcome-content">

                <h2>Hello <?= $nama ?>!</h2>

                <p>
                    Ready to capture your best moments today? Let's make every frame unforgettable with MokaLens!
                </p>

                <a href="index.php?page=studio" class="btn-start">
                    Let's Snap
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Statistik -->
        

<div class="row">

    <!-- TOTAL FOTO SAYA -->
    <div class="col-md-4 mb-3">
        <a href="index.php?page=galeri" class="customer-stat-link">
            <div class="card border-0 shadow-sm rounded-4 customer-stat-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-4">
                        <div class="stat-icon pink">
                            <i class="bi bi-camera-fill"></i>
                        </div>

                        <div>
                            <p class="mb-1">Photos Taken</p>
                            <h2 class="fw-bold"><?= $jumlahFoto ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- FRAME TERSEDIA -->
    <div class="col-md-4 mb-3">
        <a href="index.php?page=studio" class="customer-stat-link">
            <div class="card border-0 shadow-sm rounded-4 customer-stat-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-4">
                        <div class="stat-icon mauve">
                            <i class="bi bi-images"></i>
                        </div>

                        <div>
                            <p class="mb-1">Available Frames</p>
                            <h2 class="fw-bold"><?= $jumlahFrame ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- STATUS AKUN -->
    <div class="col-md-4 mb-3">
        <a href="index.php?page=profil" class="customer-stat-link">
            <div class="card border-0 shadow-sm rounded-4 customer-stat-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-4">
                        <div class="stat-icon blush">
                            <i class="bi bi-person-check-fill"></i>
                        </div>

                        <div>
                            <p class="mb-1">Account Status</p>
                            <h2 class="fw-bold">Active</h2>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

</div>

        <!-- Fitur -->
        <div class="mb-3">
            <h4 class="fw-bold">Explore MokaLens</h4>
            <p class="feature-subtitle mb-4">
                Choose how you want to create today.
            </p>
        </div>

        <div class="row g-3">

            <!-- Studio Foto -->
            <div class="col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-camera"></i>
                    </div>

                    <h5>Studio Photobooth</h5>

                    <p>
                        Snap live moments right through your webcam with fun, custom frames.
                    </p>

                    <a href="index.php?page=studio" class="feature-link">
                        Go to Studio
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Galeri -->
            <div class="col-md-6">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-images"></i>
                    </div>

                    <h5>My Gallery</h5>

                    <p>
                        Browse and keep all your favorite shots in one place.
                    </p>

                    <a href="index.php?page=galeri" class="feature-link">
                        See Photos
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

        </div>

    </div>
</main>
