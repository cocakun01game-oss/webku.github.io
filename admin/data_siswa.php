<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Hak akses admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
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

$total_siswa = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Siswa | Lenteraku</title>

    <link rel="stylesheet" href="../css/datasiswa.css">
</head>

<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="logo">L</div>

            <div>
                <h2>LENTERAKU</h2>
                <p>RUANG PEMANTAUAN BELAJAR</p>
            </div>
        </div>

        <div class="sidebar-label">MENU UTAMA</div>

       <nav class="sidebar-menu">
            <a href="../dashboard/admin.php" class="menu-link "> Dashboard </a>
            
            <a href="../admin/data_siswa.php" class="menu-link">Data Siswa </a>

            <a href="../admin/jadwal.php" class="menu-link">Pengaturan Jadwal </a>

            <a href="../admin/kehadiran.php" class="menu-link">Kehadiran</a>

            <a href="../admin/nilai.php" class="menu-link"> Data Nilai </a>

            <a href="../admin/laporan.php" class="menu-link"> Laporan</a>
        </nav>


         <div class="sidebar-bottom">
            <a href="../logout.php" class="logout-link">⇥ Keluar</a>
        </div>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="topbar">

            

        </header>


        <!-- JUDUL HALAMAN -->
        <section class="page-intro">

            <div>
                <p class="welcome-label">PENGELOLAAN DATA</p>

                <h1>Data Siswa</h1>

                <p>
                    Kelola dan pantau informasi siswa yang terdaftar
                    dalam sistem pemantauan belajar Lenteraku.
                </p>
            </div>

        </section>


        <!-- RINGKASAN -->
        <section class="student-summary">

            <div class="summary-icon">♙</div>

            <div>
                <p>Total Siswa Terdaftar</p>
                <h2><?= $total_siswa; ?></h2>
                <span>Data siswa dalam sistem Lenteraku</span>
            </div>

        </section>


        <!-- DATA SISWA -->
        <section class="data-section">

            <div class="data-heading">

                <div>
                    <h2>Daftar Siswa</h2>
                    <p>Informasi siswa dan orang tua yang terhubung.</p>
                </div>

                <a href="tambah_siswa.php" class="btn-add">
                    <span>+</span> Tambah Siswa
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

                        <?php if ($total_siswa > 0): ?>

                            <?php $no = 1; ?>

                            <?php while ($data = mysqli_fetch_assoc($query)): ?>

                                <tr>

                                    <td><?= $no++; ?></td>

                                    <td>
                                        <div class="student-name">
                                            <div class="student-avatar">S</div>

                                            <strong>
                                                <?= htmlspecialchars($data['nama_siswa']); ?>
                                            </strong>
                                        </div>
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

                                            <form
                                                action="hapus_siswa.php"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data siswa ini?');">

                                                <input
                                                    type="hidden"
                                                    name="id_siswa"
                                                    value="<?= $data['id_siswa']; ?>">

                                                <button
                                                    type="submit"
                                                    class="btn-delete">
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

                                    <div class="empty-icon">♙</div>

                                    <h3>Belum Ada Data Siswa</h3>

                                    <p>
                                        Silakan tambahkan data siswa
                                        untuk mulai menggunakan fitur ini.
                                    </p>

                                </td>
                            </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>


        <footer class="dashboard-footer">
            © <?= date('Y'); ?> Lenteraku. Ruang Pemantauan Belajar.
        </footer>

    </main>

</div>

</body>
</html>
 buatkan tampilan berbassis cssnya untuk admin