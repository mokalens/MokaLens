
<?php
$userId = (int) $_SESSION['user_id'];

$dataFoto = $db->sql(
    "SELECT * FROM photos
     WHERE user_id = $userId
     ORDER BY created_at DESC"
);

$totalGaleri = count($dataFoto);
?>

<style>
/* HEADER GALERI */
.gallery-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.gallery-title {
    color: #80515D;
    font-weight: 700;
}

.gallery-header p {
    color: #8D737B;
    margin-bottom: 0;
}

/* TOMBOL BUAT FOTO */
.gallery-add {
    display: inline-block;
    background: #C98798;
    color: white;
    padding: 10px 22px;
    border-radius: 25px;
    text-decoration: none;
    transition: .2s;
}

.gallery-add:hover {
    background: #80515D;
    color: white;
    transform: translateY(-2px);
}

/* INFORMASI TOTAL FOTO */
.gallery-info {
    background: white;
    border: none;
    border-radius: 18px;
    padding: 22px;
    display: flex;
    align-items: center;
    gap: 18px;
    box-shadow: 0 4px 15px rgba(0,0,0,.05);
    margin-bottom: 25px;
}

.gallery-info-icon {
    width: 60px;
    height: 60px;
    background: #FBE8EF;
    color: #C98798;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 15px;
    font-size: 27px;
}

.gallery-info p {
    color: #8D737B;
    margin: 0;
}

.gallery-info h3 {
    color: #80515D;
    margin: 4px 0 0;
    font-weight: 700;
}

/* KARTU FOTO */
.gallery-card {
    background: white;
    border: none;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,.05);
    height: 100%;
    transition: .2s;
}

.gallery-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(128,81,93,.15);
}

.gallery-image {
    width: 100%;
    height: 260px;
    background: #FBE8EF;
    padding: 15px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.gallery-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    border-radius: 8px;
}

/* DETAIL FOTO */
.gallery-detail {
    padding: 18px;
}

.gallery-detail h6 {
    color: #80515D;
    font-weight: 700;
    margin-bottom: 8px;
    overflow-wrap: anywhere;
}

.gallery-detail p {
    color: #8D737B;
    font-size: 13px;
    margin-bottom: 15px;
}

/* TOMBOL AKSI */
.gallery-actions {
    display: flex;
    gap: 10px;
}

.gallery-download,
.gallery-delete {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: .2s;
}

.gallery-download {
    background: #FBE8EF;
    color: #80515D;
}

.gallery-download:hover {
    background: #E9AFC1;
    color: white;
}

.gallery-delete {
    background: #f8e5e8;
    color: #B65F70;
}

.gallery-delete:hover {
    background: #B65F70;
    color: white;
}

/* GALERI KOSONG */
.gallery-empty {
    background: white;
    border-radius: 18px;
    padding: 50px 20px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,.05);
}

.gallery-empty i {
    font-size: 55px;
    color: #C98798;
}

.gallery-empty h5 {
    color: #80515D;
    margin-top: 15px;
    font-weight: 700;
}

.gallery-empty p {
    color: #8D737B;
    margin-bottom: 20px;
}
</style>

<main class="app-main">
    <div class="container-fluid p-4">

        <!-- HEADER -->
        <div class="gallery-header">
            <div>
                <h3 class="gallery-title">
                    My Gallery
                </h3>

                <p>
                    All the beautiful moments you have captured!
                </p>
            </div>

            <a href="index.php?page=studio"
               class="gallery-add">

                <i class="bi bi-camera-fill"></i>
                Create Photo

            </a>
        </div>

        <!-- TOTAL FOTO -->
        <div class="gallery-info">

            <div class="gallery-info-icon">
                <i class="bi bi-images"></i>
            </div>

            <div>
                <p>Photos Taken</p>

                <h3>
                    <?= $totalGaleri ?> Photo
                </h3>
            </div>

        </div>

        <!-- DAFTAR FOTO -->
        <?php if ($totalGaleri > 0): ?>

            <div class="row">

                <?php foreach ($dataFoto as $foto): ?>

                    <?php
                    $namaFile = basename($foto['file_foto']);
                    $urlFoto = '../uploads/photos/' . rawurlencode($namaFile);
                    ?>

                    <div class="col-6 col-md-4 col-lg-3 mb-4">

                        <div class="gallery-card">

                            <!-- GAMBAR FOTO -->
                            <div class="gallery-image">

                                <img
                                    src="<?= htmlspecialchars($urlFoto) ?>"
                                    alt="Foto Photobooth"
                                    loading="lazy"
                                >

                            </div>

                            <!-- DETAIL FOTO -->
                            <div class="gallery-detail">

                                <h6>
                                    <?= htmlspecialchars($foto['nama_foto']) ?>
                                </h6>

                                <p>
                                    <i class="bi bi-calendar3"></i>

                                    <?= date(
                                        'd M Y',
                                        strtotime($foto['created_at'])
                                    ) ?>
                                </p>

                                <!-- DOWNLOAD DAN HAPUS -->
                                <div class="gallery-actions">

                                    <a
                                        href="<?= htmlspecialchars($urlFoto) ?>"
                                        download="<?= htmlspecialchars($namaFile) ?>"
                                        class="gallery-download"
                                        title="Download foto"
                                    >
                                        <i class="bi bi-download"></i>
                                    </a>

                                    <button
                                        type="button"
                                        class="gallery-delete"
                                        onclick="hapusFoto(<?= (int) $foto['id'] ?>)"
                                        title="Hapus foto"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <!-- JIKA BELUM ADA FOTO -->
            <div class="gallery-empty">

                <i class="bi bi-images"></i>

                <h5>No Photos</h5>

                <p>
                    Let's snap your moments with MokaLens!
                </p>

                <a href="index.php?page=studio"
                   class="gallery-add">

                    <i class="bi bi-camera-fill"></i>
                    Start Photo

                </a>

            </div>

        <?php endif; ?>

    </div>
</main>

<script>
function hapusFoto(id) {

    if (!confirm('Are you sure you want to delete this photo?')) {
        return;
    }

    const form = new FormData();
    form.append('id', id);

    fetch('delete_photo.php', {
        method: 'POST',
        body: form
    })
    .then(response => response.json())
    .then(result => {

        alert(result.message);

        if (result.success) {
            location.reload();
        }

    })
    .catch(() => {
        alert('An error occurred while deleting the photo.');
    });

}
</script>
