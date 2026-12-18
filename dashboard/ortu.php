
<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Memeriksa hak akses orang tua
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'orang_tua') {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// Mengambil nama orang tua
$stmt_ortu = $conn->prepare(
    "SELECT nama_lengkap FROM orang_tua WHERE id_user = ?"
);
$stmt_ortu->bind_param("i", $id_user);
$stmt_ortu->execute();
$result_ortu = $stmt_ortu->get_result();
$data_ortu = $result_ortu->fetch_assoc();

$nama_ortu = $data_ortu['nama_lengkap'] ?? $_SESSION['username'] ?? 'Orang Tua';

// Mengambil data anak yang terhubung dengan akun orang tua
$stmt_anak = $conn->prepare(
    "SELECT id_siswa, nama_siswa
     FROM siswa
     WHERE id_user_orang_tua = ?"
);
$stmt_anak->bind_param("i", $id_user);
$stmt_anak->execute();
$result_anak = $stmt_anak->get_result();

$total_anak = $result_anak->num_rows;

// Mengambil jadwal umum untuk semua siswa
$query_jadwal = mysqli_query(
    $conn,
    "SELECT hari, jam_mulai, jam_selesai, materi, keterangan
     FROM jadwal_belajar
     ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu',
                    'Kamis', 'Jumat', 'Sabtu', 'Minggu'),
              jam_mulai ASC"
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Orang Tua | Lenteraku</title>
    <link rel="stylesheet" href="../css/dashboard_ortu.css">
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

            <a href="../dashboard/ortu.php" class="menu-link">
                Dashboard
            </a>

            </a>

            <a href="../orangtua/jadwal.php" class="menu-link">
                Jadwal Belajar
            </a>

            <a href="../orangtua/kehadiran.php" class="menu-link">
                 Kehadiran
            </a>

            <a href="../orangtua/nilai.php" class="menu-link">
                 Nilai
            </a>

            <a href="../orangtua/laporan.php" class="menu-link">
                Laporan
            </a>

        </nav>

         <div class="sidebar-bottom">
            <a href="../logout.php" class="logout-link">⇥ Keluar</a>
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <h2>Dashboard</h2>
                <p>Informasi pemantauan perkembangan belajar anak.</p>
            </div>

            <div class="parent-profile">
                <div class="profile-avatar">O</div>
                <div>
                    <strong><?php echo htmlspecialchars($nama_ortu); ?></strong>
                    <span>Orang Tua</span>
                </div>
            </div>
        </header>

        <section class="welcome-section">
            <p class="welcome-label">PORTAL ORANG TUA</p>

            <h1>Selamat Datang</h1>

            <p>
                Selamat datang di Lenteraku.
                Pantau jadwal dan perkembangan belajar anak
                melalui informasi yang tersedia di sini.
            </p>
        </section>

        <!-- PROFIL ANAK -->
        <section class="section-content">

            <div class="section-heading">
                <div>
                    <h2>Informasi Anak</h2>
                    <p>Data anak yang terhubung dengan akun Anda.</p>
                </div>
            </div>

            <div class="student-list">

                <?php if ($total_anak > 0): ?>

                    <?php while ($anak = $result_anak->fetch_assoc()): ?>

                        <div class="student-card">
                            <div class="student-avatar">S</div>

                            <div>
                                <span class="student-label">Nama Siswa</span>
                                <h3>
                                    <?php echo htmlspecialchars($anak['nama_siswa']); ?>
                                </h3>
                            </div>
                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="empty-state">
                        <h3>Data anak belum tersedia</h3>
                        <p>
                            Silakan hubungi admin untuk memastikan
                            data anak telah terhubung dengan akun Anda.
                        </p>
                    </div>

                <?php endif; ?>

            </div>

        </section>

        <!-- JADWAL BELAJAR -->
        <section class="section-content">

            <div class="section-heading">
                <div>
                    <h2>Jadwal Belajar</h2>
                    <p>Jadwal belajar yang berlaku untuk seluruh siswa.</p>
                </div>
            </div>

            <div class="schedule-card">

                <?php if (mysqli_num_rows($query_jadwal) > 0): ?>

                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Hari</th>
                                    <th>Waktu</th>
                                    <th>Materi</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php while ($jadwal = mysqli_fetch_assoc($query_jadwal)): ?>

                                    <tr>
                                        <td>
                                            <?php echo htmlspecialchars($jadwal['hari']); ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo date('H:i', strtotime($jadwal['jam_mulai']));
                                            echo ' - ';
                                            echo date('H:i', strtotime($jadwal['jam_selesai']));
                                            ?>
                                        </td>

                                        <td>
                                            <?php echo htmlspecialchars($jadwal['materi']); ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo htmlspecialchars(
                                                $jadwal['keterangan'] ?? '-'
                                            );
                                            ?>
                                        </td>
                                    </tr>

                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                <?php else: ?>

                    <div class="empty-state">
                        <h3>Jadwal belum tersedia</h3>
                        <p>
                            Jadwal belajar akan ditampilkan setelah
                            admin memasukkan data jadwal.
                        </p>
                    </div>

                <?php endif; ?>

            </div>

        </section>

        <footer class="dashboard-footer">
            © <?php echo date('Y'); ?> Lenteraku. Ruang Pemantauan Belajar.
        </footer>

    </main>

</div>

</body>
</html>
