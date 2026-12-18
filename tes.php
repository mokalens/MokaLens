

<?php
require_once 'config.php';

try {
    $db = new Database();
    var_dump($db);

    echo "<h3>Koneksi database berhasil!</h3>";
    echo "Class Database berhasil dibuat.";

} catch (Exception $e) {
    echo "<h3>Koneksi database gagal!</h3>";
    echo $e->getMessage();
}
?>
