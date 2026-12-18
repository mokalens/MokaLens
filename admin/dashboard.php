<?php
$totalUser = $db->sql(
    "SELECT COUNT(*) AS total FROM users WHERE role = 'user'"
);
$totalFrame = $db->sql(
    "SELECT COUNT(*) AS total FROM frames"
);
$totalFoto = $db->sql(
    "SELECT COUNT(*) AS total FROM photos"
);
$jumlahUser = $totalUser[0]['total'] ?? 0;
$jumlahFrame = $totalFrame[0]['total'] ?? 0;
$jumlahFoto = $totalFoto[0]['total'] ?? 0;
?>

<main class="app-main">
    <div class="container-fluid p-4">
        <!-- WELCOME -->
        <div class="mb-4">
            <h3 class="fw-bold" style="color:#80515D !important;">
                Welcome To MokaLens!
            </h3>
            <p class="mb-1" style="color:#80515D;">
                Capture all the memories!
            </p>
        </div>

        <!-- STATISTIK -->
        <div class="row">
            <!-- TOTAL PELANGGAN -->
            <div class="col-md-4 mb-3">
                <a href="index.php?page=users" class="stat-link">
                    <div class="card border-0 shadow-sm rounded-4 stat-clickable">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="text-muted mb-1">Total Customers</p>
                                    <h2 class="fw-bold"><?= $jumlahUser ?></h2>
                                </div>
                                <i class="bi bi-people-fill fs-1"
                                   style="color:#e78eae"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- TOTAL FRAME -->
            <div class="col-md-4 mb-3">
                <a href="index.php?page=frames" class="stat-link">
                    <div class="card border-0 shadow-sm rounded-4 stat-clickable">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="text-muted mb-1">Total Frames</p>
                                    <h2 class="fw-bold"><?= $jumlahFrame ?></h2>
                                </div>
                                <i class="bi bi-images fs-1"
                                   style="color:#e78eae"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- TOTAL FOTO -->
            <div class="col-md-4 mb-3">
                <a href="index.php?page=photos" class="stat-link">
                    <div class="card border-0 shadow-sm rounded-4 stat-clickable">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="text-muted mb-1">Total Photos</p>
                                    <h2 class="fw-bold"><?= $jumlahFoto ?></h2>
                                </div>
                                <i class="bi bi-camera-fill fs-1"
                                   style="color:#e78eae"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <!-- PENGELOLAAN FRAME -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-2">Frame Management</h5>
                <p class="text-muted">
                    Add and arrange the frames that customers will use when taking photos
                </p>
                <a href="index.php?page=frames"
                   class="btn btn-pink rounded-pill px-4">
                    <i class="bi bi-images"></i>
                    Manage Frames
                </a>
            </div>
        </div>

    </div>
</main>
