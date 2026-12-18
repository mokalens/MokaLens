
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'user'
) {
    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Silakan login kembali.'
    ]);
    exit;
}

require_once __DIR__ . '/../config.php';

try {
    $id = (int) ($_POST['id'] ?? 0);
    $userId = (int) $_SESSION['user_id'];

    if ($id <= 0) {
        throw new Exception('ID foto tidak valid.');
    }

    $db = new Database();

    // Cari foto berdasarkan ID dan pemiliknya
    $hasil = $db->sql(
        "SELECT * FROM photos
         WHERE id = $id AND user_id = $userId
         LIMIT 1"
    );

    $foto = $hasil[0] ?? null;

    if (!$foto) {
        throw new Exception('Foto tidak ditemukan.');
    }

    // Hapus data foto dari database
    // Tanda @ mencegah warning dari variabel $a
    // yang belum diinisialisasi di config.php.
    $jumlahHapus = @$db->del('photos', [
        'id' => $id,
        'user_id' => $userId
    ]);

    if ($jumlahHapus < 1) {
        throw new Exception('Data foto gagal dihapus dari database.');
    }

    // Hapus file foto dari folder uploads/photos
    $namaFile = basename($foto['file_foto']);
    $filePath = __DIR__ . '/../uploads/photos/' . $namaFile;

    if (is_file($filePath)) {
        unlink($filePath);
    }

    echo json_encode([
        'success' => true,
        'message' => 'Foto berhasil dihapus.'
    ]);

} catch (Throwable $e) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
