
<?php
$userId = (int) $_SESSION['user_id'];

$dataUser = $db->sql(
    "SELECT * FROM users WHERE id = $userId LIMIT 1"
);

$user = $dataUser[0] ?? null;

if (!$user) {
    echo '<div class="alert alert-danger">Data not found.</div>';
    return;
}

$namaLengkap = htmlspecialchars($user['nama_lengkap'] ?? '', ENT_QUOTES, 'UTF-8');
$username = htmlspecialchars($user['username'] ?? '', ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8');
$role = htmlspecialchars(ucfirst($user['role'] ?? 'user'), ENT_QUOTES, 'UTF-8');
$tanggalBergabung = !empty($user['created_at'])
    ? date('d F Y', strtotime($user['created_at']))
    : '-';
?>

<style>
/* HEADER PROFIL */
.profil-header {
    margin-bottom: 25px;
}

.profil-header h3 {
    color: #C98798 !important;
    font-weight: 700;
    margin-bottom: 8px;
}

.profil-header p {
    color: #80515D !important;
    opacity: 1 !important;
    margin-bottom: 0;
}

/* CONTAINER */
.profil-container {
    max-width: 950px;
    margin: 0 auto;
}

/* KARTU PROFIL */
.profil-card {
    background: #FFFFFF;
    border: 1px solid #F4CEDA;
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 4px 15px rgba(128, 81, 93, 0.08);
}

/* AVATAR */
.profil-avatar {
    width: 100px;
    height: 100px;
    background: #FBE8EF;
    color: #C98798;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 42px;
    margin: 0 auto 15px;
}

/* NAMA PENGGUNA */
.profil-name {
    color: #49352F;
    font-weight: 700;
}

/* ROLE */
.profil-role {
    display: inline-block;
    background: #FBE8EF;
    color: #C98798;
    padding: 8px 20px;
    border-radius: 25px;
    font-size: 13px;
    font-weight: 600;
}

/* INFORMASI AKUN */
.profil-info {
    background: #FFF7FA;
    border: 1px solid #FBE8EF;
    padding: 17px 20px;
    border-radius: 13px;
    margin-top: 15px;
    transition: 0.2s;
}

.profil-info:hover {
    border-color: #E9AFC1;
    background: #FBE8EF;
}

.profil-info small {
    color: #8D737B !important;
    display: block;
    margin-bottom: 7px;
    font-size: 13px;
}

.profil-info strong {
    color: #49352F !important;
    font-size: 15px;
}

/* TOMBOL KEMBALI */
.profil-back {
    display: inline-block;
    background: #80515D;
    color: #FFFFFF;
    padding: 11px 24px;
    border-radius: 30px;
    text-decoration: none;
    transition: 0.2s;
}

.profil-back:hover {
    background: #C98798;
    color: #FFFFFF;
    transform: translateY(-2px);
}

/* RESPONSIVE */
@media (max-width: 576px) {
    .profil-card {
        padding: 22px 18px;
    }

    .profil-container {
        width: 100%;
    }
}
</style>

<main class="app-main">
    <div class="container-fluid p-4">

        <!-- HEADER -->
        <div class="profil-header">
            <h3>My Profile</h3>
            <p>Your Account Information.</p>
        </div>

        <div class="profil-container">

            <div class="profil-card">

                <!-- FOTO PROFIL -->
                <div class="text-center mb-4">

                    <div class="profil-avatar">
                        <i class="bi bi-person-heart"></i>
                    </div>

                    <h4 class="profil-name mb-2">
                        <?= $namaLengkap ?>
                    </h4>

                    <span class="profil-role">
                        <?= $role ?>
                    </span>

                </div>

                <!-- NAMA LENGKAP -->
                <div class="profil-info">
                    <small>Full Name</small>
                    <strong><?= $namaLengkap ?></strong>
                </div>

                <!-- USERNAME -->
                <div class="profil-info">
                    <small>Username</small>
                    <strong><?= $username ?></strong>
                </div>

                <!-- EMAIL -->
                <div class="profil-info">
                    <small>Email</small>
                    <strong><?= $email ?></strong>
                </div>

                <!-- TANGGAL BERGABUNG -->
                <div class="profil-info">
                    <small>Date Joined</small>
                    <strong><?= $tanggalBergabung ?></strong>
                </div>

                <!-- TOMBOL KEMBALI -->
                <div class="text-center mt-4">
                    <a href="index.php?page=dashboard"
                       class="profil-back">
                        <i class="bi bi-arrow-left"></i>
                        Back to Dashboard
                    </a>
                </div>

            </div>

        </div>

    </div>
</main>
