
<?php
session_start();

require_once __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'orang_tua') {
    header("Location: /../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$stmt = $conn->prepare(
    "SELECT id_siswa, nama_siswa
     FROM siswa
     WHERE id_user_orang_tua = ?
     ORDER BY nama_siswa ASC"
);

$stmt->bind_param("i", $id_user);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Anak | Lenteraku</title>
    <link rel="stylesheet" href="../../css/dashboard_orang_tua.css">
</head>
<body>

<div class="parent-page">

    <div class="page-heading">
        <h1>Profil Anak</h1>
        <p>Informasi siswa yang terhubung dengan akun Anda.</p>
    </div>

    <div class="student-list">

        <?php if ($result->num_rows > 0): ?>

            <?php while ($anak = $result->fetch_assoc()): ?>

                <div class="student-card">

                    <div class="student-avatar">S</div>

                    <div>
                        <span class="student-label">Nama Siswa</span>

                        <h3>
                            <?= htmlspecialchars($anak['nama_siswa']); ?>
                        </h3>
                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty-state">
                <h3>Data anak belum tersedia</h3>
                <p>
                    Data anak Anda belum dimasukkan oleh admin.
                    Silakan hubungi admin Lenteraku.
                </p>
            </div>

        <?php endif; ?>

    </div>

    <a href="../orang_tua.php" class="back-link">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>
