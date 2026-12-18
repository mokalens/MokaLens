<?php
// Mengambil seluruh data frame
$dataFrame = $db->sql(
    "SELECT * FROM frames ORDER BY id DESC"
);
$totalFrame = count($dataFrame);
?>
<style>
.frame-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}
.frame-title {
    color: #8D737B;
    font-weight: 700;
}
.frame-card {
    background: white;
    border: none;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,.05);
    height: 100%;
    transition: .2s;
}
.frame-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(216,91,138,.12);
}
.frame-image {
    width: 100%;
    height: 230px;
    object-fit: contain;
    background: #fff7fa;
    padding: 15px;
}
.frame-content {
    padding: 18px;
}
.frame-content h5 {
    color: #555;
    font-weight: 700;
}
.frame-content p {
    min-height: 40px;
    overflow-wrap: anywhere;
}
.status-aktif {
    background: #e2f8eb;
    color: #26965a;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
}
.status-nonaktif {
    background: #ffe5e5;
    color: #d9534f;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
}
.frame-empty {
    background: white;
    border-radius: 18px;
    padding: 50px 20px;
    text-align: center;
}
.frame-empty i {
    font-size: 55px;
    color: #e78eae;
}

</style>
<main class="app-main">
    <div class="container-fluid p-4">
        <!-- NOTIFIKASI -->
        <?php if (isset($_GET['success'])): ?>
            <?php if ($_GET['success'] === 'tambah'): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill"></i>
                    Frames successfully added!
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            <?php elseif ($_GET['success'] === 'edit'): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill"></i>
                    Frames successful update!
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert">
                    </button>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        <!-- HEADER -->
        <div class="frame-header">
            <div>
                <h3 class="frame-title">
                    Manage Frames
                </h3>
                <p class="text-muted mb-0">
                    Set the frames available for MokaLens customers.
                </p>
            </div>
            <a href="index.php?page=tambah_frame"
               class="btn btn-pink rounded-pill px-4">
                <i class="bi bi-plus-circle"></i>
                Add Frames
            </a>
        </div>
        <!-- TOTAL FRAME -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-images fs-1"
                       style="color:#e78eae"></i>
                    <div>
                        <h4 class="fw-bold mb-0">
                            <?= $totalFrame ?>
                        </h4>
                        <small class="text-muted">
                            Total Frames
                        </small>
                    </div>
                </div>
            </div>
        </div>
        <!-- DAFTAR FRAME -->
        <div class="row">
            <?php if (empty($dataFrame)): ?>
                <div class="col-12">
                    <div class="frame-empty shadow-sm">
                        <i class="bi bi-image"></i>
                        <h5 class="mt-3 fw-bold">
                            No frame yet
                        </h5>
                        <p class="text-muted">
                            Please add  a MokaLens frame!
                        </p>
                        <a href="index.php?page=tambah_frame"
                           class="btn btn-pink rounded-pill px-4">
                            <i class="bi bi-plus-circle"></i>
                            Add Frames
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($dataFrame as $frame): ?>
                    <div class="col-md-6 col-lg-4 col-xl-3 mb-4">
                        <div class="frame-card">
                            <!-- GAMBAR FRAME -->
                            <img
                                src="../uploads/frames/<?= htmlspecialchars(basename($frame['gambar_frame'])) ?>"
                                class="frame-image"
                                alt="<?= htmlspecialchars($frame['nama_frame']) ?>"
                            >
                            <div class="frame-content">
                                <!-- NAMA FRAME -->
                                <h5>
                                    <?= htmlspecialchars($frame['nama_frame']) ?>
                                </h5>
                                <!-- DESKRIPSI -->
                                <p class="text-muted small mb-3">
                                    <?= htmlspecialchars($frame['deskripsi'] ?? '') ?>
                                </p>
                                <!-- STATUS -->
                                <div class="mb-3">
                                    <?php if ($frame['status'] === 'aktif'): ?>
                                        <span class="status-aktif">
                                            <i class="bi bi-check-circle"></i>
                                            Active
                                        </span>
                                    <?php else: ?>
                                        <span class="status-nonaktif">
                                            <i class="bi bi-x-circle"></i>
                                            Inactive
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <!-- TOMBOL EDIT DAN HAPUS -->
                                <div class="d-flex gap-2">
                                    <a
                                        href="index.php?page=edit_frame&id=<?= (int)$frame['id'] ?>"
                                        class="btn btn-warning btn-sm rounded-pill flex-fill">
                                        <i class="bi bi-pencil"></i>
                                        Edit
                                    </a>
                                    <form
                                        method="POST"
                                        action="index.php?page=hapus_frame"
                                        class="flex-fill"
                                        onsubmit="return confirm('Yakin ingin menghapus frame ini?')">
                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$frame['id'] ?>">
                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm rounded-pill w-100">
                                            <i class="bi bi-trash"></i>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>
