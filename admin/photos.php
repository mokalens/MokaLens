<?php
$dataFoto = $db->sql("
    SELECT photos.*, 
        (SELECT users.nama_lengkap
        FROM users
        WHERE users.id = photos.user_id
        LIMIT 1) AS nama_lengkap
    FROM photos
    ORDER BY photos.id DESC");
?>

<main class="app-main">
    <div class="container-fluid p-4">
        <div class="mb-4">
            <h3 class="fw-bold" style="color:#80515D;">
                Photos Data
            </h3>
            <p style="color:#80515D;">
                List of photos stored in MokaLens.
            </p>
        </div>
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3" style="color:#80515D;">
                    Total Photos: <?= count($dataFoto ?? []) ?>
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead style="background:#FBE8EF;">
                            <tr>
                                <th>No</th>
                                <th>Name Photos</th>
                                <th>Customers</th>
                                <th>ID Frame</th>
                                <th>Name File</th>
                                <th>Upload Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($dataFoto)): ?>
                                <?php $no = 1; ?>
                                <?php foreach ($dataFoto as $foto): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($foto['nama_foto']) ?></td>
                                        <td><?= htmlspecialchars($foto['nama_lengkap'] ?? 'Tidak diketahui') ?></td>
                                        <td><?= htmlspecialchars($foto['frame_id'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($foto['file_foto']) ?></td>
                                        <td><?= htmlspecialchars($foto['created_at']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        No photos saved yet.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <a href="index.php?page=dashboard"
                   class="btn btn-pink rounded-pill px-4 mt-3">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>
</main>
