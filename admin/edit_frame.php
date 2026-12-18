<?php
$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    echo '<div class="alert alert-danger m-4">ID frame tidak valid.</div>';
    return;
}
// Ambil data frame
$hasil = $db->sql(
    "SELECT * FROM frames WHERE id = $id LIMIT 1"
);
$frame = $hasil[0] ?? null;
if (!$frame) {
    echo '<div class="alert alert-danger m-4">Frame tidak ditemukan.</div>';
    return;
}
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaFrame = trim($_POST['nama_frame'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $status = $_POST['status'] ?? '';
    if ($namaFrame === '') {
        $pesan = 'Nama frame wajib diisi.';
    } elseif (!in_array($status, ['aktif', 'nonaktif'], true)) {
        $pesan = 'Status frame tidak valid.';
    } else {
        $namaFileBaru = $frame['gambar_frame'];
        $fileUploadBaru = null;
        // Periksa apakah admin memilih gambar baru
        if (
            isset($_FILES['gambar_frame']) &&
            $_FILES['gambar_frame']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            $file = $_FILES['gambar_frame'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $pesan = 'Upload gambar gagal.';
            } elseif ($file['size'] > 5 * 1024 * 1024) {
                $pesan = 'Ukuran gambar maksimal 5 MB.';
            } else {
                $infoGambar = getimagesize($file['tmp_name']);
                $tipe = $infoGambar['mime'] ?? '';
                $ekstensiValid = [
                    'image/png' => 'png',
                    'image/jpeg' => 'jpg',
                    'image/webp' => 'webp'
                ];
                if (!isset($ekstensiValid[$tipe])) {
                    $pesan = 'Format gambar harus PNG, JPG, atau WEBP.';
                } else {
                    $folderUpload = __DIR__ . '/../uploads/frames/';
                    if (!is_dir($folderUpload)) {
                        mkdir($folderUpload, 0775, true);
                    }
                    $namaFileBaru = 'frame_' . uniqid() . '.' .
                        $ekstensiValid[$tipe];
                    $fileUploadBaru = $folderUpload . $namaFileBaru;
                    if (!move_uploaded_file(
                        $file['tmp_name'],
                        $fileUploadBaru
                    )) {
                        $pesan = 'Gagal menyimpan gambar baru.';
                        $fileUploadBaru = null;
                    }
                }
            }
        }
        if ($pesan === '') {
            try {
                // Update data frame menggunakan fungsi save()
                $db->save('frames', [
                    'nama_frame' => $namaFrame,
                    'gambar_frame' => $namaFileBaru,
                    'deskripsi' => $deskripsi,
                    'status' => $status], 
                    ['id' => $id]);
                // Hapus gambar lama jika gambar berhasil diganti
                if ($fileUploadBaru !== null) {
                    $fileLama = __DIR__ . '/../uploads/frames/' .
                        basename($frame['gambar_frame']);
                    if (is_file($fileLama)) {
                        unlink($fileLama);
                    }
                }
                echo "<script>
                    window.location.href ='index.php?page=frames&success=edit';
                </script>";
                exit;
            } catch (Throwable $e) {
                if ($fileUploadBaru !== null && is_file($fileUploadBaru)) 
                {
                    unlink($fileUploadBaru);
                }
                $pesan = 'Gagal mengubah frame: ' . $e->getMessage();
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
/* JUDUL HALAMAN */
.form-frame h3 {
    color: #C36F89 !important;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 8px;
}
.form-frame .text-muted {
    color: #8D737B !important;
    opacity: 1 !important;
    font-size: 14px;
}
/* CARD FORM */
.form-frame .card {
    background: #FFFFFF !important;
    border: 1px solid #F4CEDA !important;
    border-radius: 22px !important;
    box-shadow: 0 5px 20px rgba(73, 53, 47, 0.07) !important;
    overflow: hidden;
}
.form-frame .card-body {
    padding: 32px !important;
}
/* LABEL */
.form-frame label {
    display: block;
    color: #49352F !important;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 9px;
}
/* INPUT DAN TEXTAREA */
.form-frame input.form-control,
.form-frame textarea.form-control,
.form-frame select.form-select {
    width: 100%;
    background-color: #FFFAF8 !important;
    color: #49352F !important;
    border: 1px solid #E8C6CF !important;
    border-radius: 12px !important;
    padding: 13px 15px !important;
    font-size: 14px;
    box-shadow: none !important;
}
/* PLACEHOLDER */
.form-frame input::placeholder,
.form-frame textarea::placeholder {
    color: #B49AA0 !important;
}
/* FOCUS */
.form-frame input.form-control:focus,
.form-frame textarea.form-control:focus,
.form-frame select.form-select:focus {
    background-color: #FFFFFF !important;
    color: #49352F !important;
    border-color: #C98798 !important;
    box-shadow: 0 0 0 3px rgba(201, 135, 152, 0.15) !important;
    outline: none;
}
/* FILE INPUT */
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
/* GAMBAR FRAME */
.form-frame .preview-frame {
    width: auto;
    max-width: 220px;
    max-height: 300px;
    object-fit: contain;
    display: block;
    margin: 12px 0 20px;
    padding: 12px;
    background: #FFF7F8;
    border: 1px solid #F4CEDA;
    border-radius: 15px;
}
/* KETERANGAN FILE */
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
/* TOMBOL SIMPAN */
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
/* TOMBOL KEMBALI */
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
            <div class="mb-4">
                <h3 class="fw-bold" style="color:#d85b8a">
                    Edit Frame
                </h3>
                <p class="text-muted">
                    Update your photobooth frame information.
                </p>
            </div>
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <?php if ($pesan !== ''): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($pesan) ?>
                        </div>
                    <?php endif; ?>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label>Frame Name</label>
                            <input type="text"
                                   name="nama_frame"
                                   class="form-control"
                                   value="<?= htmlspecialchars($_POST['nama_frame'] ?? $frame['nama_frame']) ?>"
                                   required>
                        </div>
                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="deskripsi"
                                      class="form-control"
                                      rows="3"><?= htmlspecialchars($_POST['deskripsi'] ?? $frame['deskripsi']) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Current Image</label>
                            <br>
                            <img
                                src="../uploads/frames/<?= htmlspecialchars(basename($frame['gambar_frame'])) ?>"
                                class="preview-frame"
                                alt="Current frame image">
                            <label class="mt-3">Change Image (Optional)</label>
                            <input type="file"
                                   name="gambar_frame"
                                   class="form-control"
                                   accept="image/png,image/jpeg,image/webp">
                            <small class="text-muted">
                                Leave empty if you don't want to change the image. Maximum size: 5 MB.
                            </small>
                        </div>
                        <div class="mb-4">
                            <label>Frame Status</label>
                            <select name="status" class="form-select">
                                <option value="aktif"
                                    <?= (($_POST['status'] ?? $frame['status']) === 'aktif') ? 'selected' : '' ?>>
                                    Active
                                </option>
                                <option value="nonaktif"
                                    <?= (($_POST['status'] ?? $frame['status']) === 'nonaktif') ? 'selected' : '' ?>>
                                    Inactive
                                </option>
                            </select>
                        </div>
                        <button type="submit"
                                class="btn btn-pink rounded-pill px-4">
                            <i class="bi bi-save"></i>
                            Save Changes
                        </button>
                        <a href="index.php?page=frames"
                           class="btn btn-secondary rounded-pill px-4">
                            Back
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
