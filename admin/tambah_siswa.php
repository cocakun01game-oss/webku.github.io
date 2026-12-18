
<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Hak akses admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: /../login.php");
    exit;
}

// Mengambil seluruh data siswa dan orang tua
$query = mysqli_query($conn, "
    SELECT
        siswa.id_siswa,
        siswa.nama_siswa,
        orang_tua.nama_lengkap
    FROM siswa
    INNER JOIN orang_tua
        ON siswa.id_user_orang_tua = orang_tua.id_user
    ORDER BY siswa.id_siswa DESC
");

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa | Lenteraku</title>
    <link rel="stylesheet" href="../../css/dashboard_admin.css">
</head>
<body>

<div class="page-container">

    <div class="page-header">
        <div>
            <h1>Data Siswa</h1>
            <p>Kelola informasi siswa Lenteraku.</p>
        </div>

        <a href="tambah_siswa.php" class="btn-primary">
            + Tambah Siswa
        </a>
    </div>

    <div class="data-card">

        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Siswa</th>
                        <th>Nama Orang Tua</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($query) > 0): ?>

                    <?php $no = 1; ?>

                    <?php while ($data = mysqli_fetch_assoc($query)): ?>

                    <tr>
                        <td><?= $no++; ?></td>

                        <td>
                            <?= htmlspecialchars($data['nama_siswa']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data['nama_lengkap']); ?>
                        </td>

                        <td>
                            <div class="action-buttons">

                                <a
                                    href="edit_siswa.php?id=<?= $data['id_siswa']; ?>"
                                    class="btn-edit">
                                    Edit
                                </a>

                                <form action="hapus_siswa.php" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data siswa ini?');">

                                    <input type="hidden" name="id_siswa"
                                           value="<?= $data['id_siswa']; ?>">

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="empty-data">
                            Belum ada data siswa.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>
        </div>

    </div>

    <a href="../admin.php" class="back-link">
        ← Kembali ke Dashboard
    </a>

</div>

</body>
</html>
