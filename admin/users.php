<?php
$dataUser = $db->sql(
    "SELECT id, nama_lengkap, username, email, role, created_at
     FROM users
     WHERE role = 'user'
     ORDER BY id DESC");
?>

<main class="app-main">
    <div class="container-fluid p-4">
        <div class="mb-4">
            <h3 class="fw-bold" style="color:#80515D;">
                Customer Data
            </h3>
            <p style="color:#80515D;">
                List of registered customers in MokaLens.
            </p>
        </div>
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3" style="color:#80515D;">
                    Total Customers: <?= count($dataUser ?? []) ?>
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead style="background:#FBE8EF;">
                            <tr>
                                <th>No</th>
                                <th>Full Name</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Registration Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($dataUser)): ?>
                                <?php $no = 1; ?>
                                <?php foreach ($dataUser as $user): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($user['nama_lengkap']) ?></td>
                                        <td><?= htmlspecialchars($user['username']) ?></td>
                                        <td><?= htmlspecialchars($user['email']) ?></td>
                                        <td><?= htmlspecialchars($user['created_at']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        No customers registered yet.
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
