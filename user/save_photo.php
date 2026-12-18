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
        'message' => 'Silakan login kembali.']);
    exit;
}
require_once __DIR__ . '/../config.php';
$filePath = null;
try {

    // =====================================
    // 1. MEMBACA DATA DARI JAVASCRIPT
    // =====================================

    $input = json_decode(
        file_get_contents('php://input'),
        true);
    if (!is_array($input)) {
        throw new Exception('Data yang dikirim tidak valid.');
    }
    if (empty($input['image'])) {
        throw new Exception('Data foto tidak ditemukan.');
    }
    $image = $input['image'];

    // =====================================
    // 2. VALIDASI FORMAT FOTO
    // =====================================

    if (!preg_match('/^data:image\/png;base64,/', $image)) {
        throw new Exception('Format foto harus PNG.');
    }
    $image = substr(
        $image,
        strpos($image, ',') + 1);
    $imageData = base64_decode($image, true);
    if (
        $imageData === false ||
        strlen($imageData) > 8 * 1024 * 1024
    ) {
        throw new Exception('Ukuran atau data foto tidak valid.');
    }
    $imageInfo = getimagesizefromstring($imageData);
    if (
        $imageInfo === false ||
        $imageInfo['mime'] !== 'image/png'
    ) {
        throw new Exception('File bukan gambar PNG yang valid.');
    }

    // =====================================
    // 3. MEMERIKSA FRAME YANG DIPILIH
    // =====================================

    $db = new Database();
    $frameId = null;
    if (
        isset($input['frame_id']) &&
        $input['frame_id'] !== null &&
        $input['frame_id'] !== ''
    ) {
        $frameId = filter_var(
            $input['frame_id'],
            FILTER_VALIDATE_INT);
        if ($frameId === false || $frameId <= 0) {
            throw new Exception('ID frame tidak valid.');
        }
        // Memastikan frame masih tersedia dan aktif
        $cekFrame = $db->sql("
            SELECT id
            FROM frames
            WHERE id = $frameId
            AND status = 'aktif'
            LIMIT 1");
        if (empty($cekFrame)) {
            throw new Exception(
                'Frame tidak ditemukan atau sudah tidak aktif.');
        }
    }

    // =====================================
    // 4. MENYIMPAN FILE FOTO
    // =====================================

    $folder = __DIR__ . '/../uploads/photos/';
    if (!is_dir($folder)) {
        if (!mkdir($folder, 0775, true)) {
            throw new Exception(
                'Folder penyimpanan foto gagal dibuat.');
        }
    }
    $fileName = 'photo_' .
        (int)$_SESSION['user_id'] . '_' .
        time() . '_' .
        bin2hex(random_bytes(4)) . '.png';
    $filePath = $folder . $fileName;
    if (file_put_contents($filePath, $imageData) === false) {
        throw new Exception('Gagal menyimpan file foto.');
    }

    // =====================================
    // 5. MENYIMPAN DATA KE DATABASE
    // =====================================

    $db->insert('photos', [
        'user_id' => (int)$_SESSION['user_id'],
        'frame_id' => $frameId,
        'nama_foto' => 'Photobooth MokaLens',
        'file_foto' => $fileName]);

    // =====================================
    // 6. RESPON BERHASIL
    // =====================================

    echo json_encode([
        'success' => true,
        'message' => 'Foto berhasil disimpan ke galeri.',
        'frame_id' => $frameId]);
} catch (Throwable $e) {
    // Menghapus file jika penyimpanan database gagal
    if (
        $filePath !== null &&
        file_exists($filePath)
    ) {
        unlink($filePath);
    }
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()]);
}
?>
