<?php
$pesan = '';
$jenisPesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaFrame = trim($_POST['nama_frame'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $status = $_POST['status'] ?? 'aktif';
    if ($namaFrame === '') {
        $pesan = 'Frame name is required.';
        $jenisPesan = 'danger';
    } elseif (!in_array($status, ['aktif', 'nonaktif'], true)) {
        $pesan = 'Invalid frame status.';
        $jenisPesan = 'danger';
    } elseif (
        !isset($_FILES['gambar_frame']) ||
        $_FILES['gambar_frame']['error'] !== UPLOAD_ERR_OK) {
        $pesan = 'Please select a frame image.';
        $jenisPesan = 'danger';
    } else {
        $file = $_FILES['gambar_frame'];
        $ukuranMaksimal = 5 * 1024 * 1024;
        if ($file['size'] > $ukuranMaksimal) {
            $pesan = 'Maximum image size is 5 MB.';
            $jenisPesan = 'danger';
        } else {
            $infoGambar = getimagesize($file['tmp_name']);
            $tipe = $infoGambar['mime'] ?? '';
            $ekstensiValid = [
                'image/png' => 'png',
                'image/jpeg' => 'jpg',
                'image/webp' => 'webp'];
            if (!$infoGambar || !isset($ekstensiValid[$tipe])) {
                $pesan = 'Image format must be PNG, JPG, or WEBP.';
                $jenisPesan = 'danger';
            } else {
                $folderUpload = __DIR__ . '/../uploads/frames/';
                if (!is_dir($folderUpload)) {
                    mkdir($folderUpload, 0775, true);
                }
                $namaFile = 'frame_' . uniqid() . '.' .
                $ekstensiValid[$tipe];
                $tujuan = $folderUpload . $namaFile;
                if (move_uploaded_file($file['tmp_name'], $tujuan)) {
                    try {
                        $db->insert('frames', [
                            'nama_frame' => $namaFrame,
                            'gambar_frame' => $namaFile,
                            'deskripsi' => $deskripsi,
                            'status' => $status]);
                        echo "<script>
                            window.location.href =
                            'index.php?page=frames&success=tambah';
                        </script>";
                        exit;
                    } catch (Throwable $e) {
                        if (is_file($tujuan)) {
                            unlink($tujuan);
                        }
                        $pesan = 'Failed to save frame data: ' .
                        $e->getMessage();
                        $jenisPesan = 'danger';
                    }
                } else {
                    $pesan = 'Failed to upload image.';
                    $jenisPesan = 'danger';
                }
            }
        }
    }
}
?>

<style>
.form-frame {
    max-width: 850px;
    margin: 15px auto 40px;
}
/* PAGE TITLE */
.form-frame h3 {
    color: #C36F89 !important;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 8px;
}
.form-frame .text-muted {
    color: #8D737B !important;
    opacity: 1 !important;
}
/* FORM CARD */
.form-frame .card {
    background: #FFFFFF !important;
    border: 1px solid #F4CEDA !important;
    border-radius: 22px !important;
    box-shadow: 0 5px 20px rgba(73, 53, 47, 0.07) !important;
}
.form-frame .card-body {
    padding: 32px !important;
}
/* LABEL */
.form-frame label {
    display: block;
    color: #49352F !important;
    font-weight: 700;
    font-size: 14px;
    margin-bottom: 9px;
}
/* INPUT AND TEXTAREA */
.form-frame .form-control,
.form-frame .form-select {
    background-color: #FFFAF8 !important;
    color: #49352F !important;
    border: 1px solid #E8C6CF !important;
    border-radius: 12px !important;
    padding: 13px 15px !important;
    font-size: 14px;
    box-shadow: none !important;
}
.form-frame .form-control:focus,
.form-frame .form-select:focus {
    background-color: #FFFFFF !important;
    color: #49352F !important;
    border-color: #C98798 !important;
    box-shadow: 0 0 0 3px rgba(201, 135, 152, 0.15) !important;
}
/* PLACEHOLDER */
.form-frame input::placeholder,
.form-frame textarea::placeholder {
    color: #B49AA0 !important;
}
/* FILE UPLOAD */
.form-frame input[type="file"] {
    padding: 9px !important;
    cursor: pointer;
}
.form-frame input[type="file"]::file-selector-button {
    background: #FBE8EF;
    color: #80515D;
    border: none;
    border-radius: 8px;
    padding: 8px 13px;
    margin-right: 12px;
    font-weight: 600;
    cursor: pointer;
}
.form-frame input[type="file"]::file-selector-button:hover {
    background: #F4CEDA;
}
/* IMAGE PREVIEW */
.form-frame .preview-frame {
    max-width: 220px;
    max-height: 300px;
    width: auto;
    height: auto;
    object-fit: contain;
    display: none;
    margin-top: 15px;
    border-radius: 15px;
    background: #FFF7F8;
    border: 1px solid #F4CEDA;
    padding: 10px;
}
/* SMALL TEXT */
.form-frame small {
    display: block;
    color: #8D737B !important;
    margin-top: 8px;
    font-size: 12px;
}
/* ALERT */
.form-frame .alert-danger {
    background: #FFF0F2 !important;
    color: #A34F65 !important;
    border: 1px solid #F4CEDA !important;
    border-radius: 12px;
}
/* SAVE BUTTON */
.form-frame .btn-pink {
    background: #80515D !important;
    color: #FFFFFF !important;
    border: 1px solid #80515D !important;
    border-radius: 25px !important;
    padding: 11px 23px !important;
    font-weight: 600;
    transition: 0.2s ease;
}
.form-frame .btn-pink:hover {
    background: #49352F !important;
    border-color: #49352F !important;
    transform: translateY(-2px);
}
/* BACK BUTTON */
.form-frame .btn-secondary {
    background: #FBE8EF !important;
    color: #80515D !important;
    border: 1px solid #E8C6CF !important;
    border-radius: 25px !important;
    padding: 11px 23px !important;
    font-weight: 600;
}
.form-frame .btn-secondary:hover {
    background: #F4CEDA !important;
    color: #49352F !important;
}
/* RESPONSIVE */
@media (max-width: 576px) {
    .form-frame {
        margin: 5px auto 25px;
    }
    .form-frame .card-body {
        padding: 20px !important;
    }
    .form-frame h3 {
        font-size: 23px;
    }
    .form-frame .d-flex {
        flex-direction: column;
    }
    .form-frame .btn-pink,
    .form-frame .btn-secondary {
        width: 100%;
        margin-bottom: 8px;
    }
}
</style>

<main class="app-main">
    <div class="container-fluid p-4">
        <div class="form-frame">
            <!-- PAGE HEADING -->
            <div class="mb-4">
                <h3 class="fw-bold">
                    Add New Frame
                </h3>
                <p class="text-muted">
                    Add a new frame to MokaLens photobooth.
                </p>
            </div>
            <!-- FORM CARD -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <?php if ($pesan !== ''): ?>
                        <div class="alert alert-<?= htmlspecialchars($jenisPesan) ?>">
                            <?= htmlspecialchars($pesan) ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST"
                          enctype="multipart/form-data">
                        <!-- FRAME NAME -->
                        <div class="mb-3">
                            <label>Frame Name</label>
                            <input type="text"
                                   name="nama_frame"
                                   class="form-control"
                                   placeholder="Example: Pink Love"
                                   value="<?= htmlspecialchars($_POST['nama_frame'] ?? '') ?>"
                                   required>
                        </div>
                        <!-- DESCRIPTION -->
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="deskripsi"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Frame description..."><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                        </div>
                        <!-- FRAME IMAGE -->
                        <div class="mb-3">
                            <label>Frame Image</label>
                            <input type="file"
                                   name="gambar_frame"
                                   class="form-control"
                                   accept="image/png,image/jpeg,image/webp"
                                   onchange="previewGambar(event)"
                                   required>
                            <small>
                                PNG, JPG, or WEBP format. Maximum size: 5 MB.
                            </small>
                            <img id="preview"
                                 class="preview-frame"
                                 alt="Frame preview">
                        </div>
                        <!-- FRAME STATUS -->
                        <div class="mb-4">
                            <label>Frame Status</label>
                            <select name="status"
                                    class="form-select">
                                <option value="aktif"
                                    <?= (($_POST['status'] ?? 'aktif') === 'aktif') ? 'selected' : '' ?>>
                                    Active
                                </option>
                                <option value="nonaktif"
                                    <?= (($_POST['status'] ?? '') === 'nonaktif') ? 'selected' : '' ?>>
                                    Inactive
                                </option>
                            </select>
                        </div>
                        <!-- BUTTONS -->
                        <div class="d-flex gap-2">
                            <button type="submit"
                                    class="btn btn-pink rounded-pill px-4">
                                <i class="bi bi-save"></i>
                                Save Frame
                            </button>
                            <a href="index.php?page=frames"
                               class="btn btn-secondary rounded-pill px-4">
                                Back
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function previewGambar(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview');
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
}
</script>
