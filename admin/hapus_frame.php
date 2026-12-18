<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo '<div class="alert alert-danger m-4">Permintaan tidak valid.</div>';
    return;
}
$id = (int) ($_POST['id'] ?? 0);
if ($id <= 0) {
    echo '<div class="alert alert-danger m-4">ID frame tidak valid.</div>';
    return;
}
// Cari frame yang akan dihapus
$hasil = $db->sql(
    "SELECT * FROM frames WHERE id = $id LIMIT 1");
$frame = $hasil[0] ?? null;
if (!$frame) {
    echo '<div class="alert alert-danger m-4">Frame tidak ditemukan.</div>';
    return;
}
// Periksa apakah frame pernah digunakan pada foto pelanggan
$pemakaian = $db->sql(
    "SELECT COUNT(*) AS total FROM photos WHERE frame_id = $id");
$totalPemakaian = (int) ($pemakaian[0]['total'] ?? 0);
if ($totalPemakaian > 0) {
    echo '<script>
        alert("Frame tidak dapat dihapus karena sudah digunakan pada foto pelanggan.");
        window.location.href = "index.php?page=frames";
    </script>';
    return;
}
try {
    // Hapus data dari database
    $jumlahHapus = @$db->del('frames', [
        'id' => $id]);
    if ($jumlahHapus < 1) {
        throw new Exception('Data frame gagal dihapus.');
    }
    // Hapus file gambar
    $namaFile = basename($frame['gambar_frame']);
    $filePath = __DIR__ . '/../uploads/frames/' . $namaFile;
    if (is_file($filePath)) {
        unlink($filePath);
    }
    echo '<script>
        alert("Frame berhasil dihapus!");
        window.location.href = "index.php?page=frames";
    </script>';
    exit;
} catch (Throwable $e) {
    echo '<script>
        alert(' . json_encode('Gagal menghapus frame: ' . $e->getMessage()) . ');
        window.location.href = "index.php?page=frames";
    </script>';
    exit;
}
?>
