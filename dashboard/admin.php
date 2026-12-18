
<?php
session_start();

require_once __DIR__ . '/../koneksi.php';

// Memeriksa hak akses
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Mengambil jumlah data siswa
$query_siswa = mysqli_query($conn, "SELECT COUNT(*) AS total FROM siswa");
$data_siswa = mysqli_fetch_assoc($query_siswa);
$total_siswa = $data_siswa['total'];

// Mengambil jumlah orang tua
$query_ortu = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orang_tua");
$data_ortu = mysqli_fetch_assoc($query_ortu);
$total_ortu = $data_ortu['total'];

// Mengambil jumlah jadwal
$query_jadwal = mysqli_query($conn, "SELECT COUNT(*) AS total FROM jadwal_belajar");
$data_jadwal = mysqli_fetch_assoc($query_jadwal);
$total_jadwal = $data_jadwal['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Lenteraku</title>
   <link rel="stylesheet" href="../css/dashboard_admin.css">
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
            <a href="../admin/data_siswa.php" class="menu-link "> Dashboard </a>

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

        <header class="topbar">
            <div>
                <h2>Dashboard</h2>
                <p>Selamat datang di ruang pengelolaan Lenteraku.</p>
            </div>

            <div class="admin-profile">
                <div class="profile-avatar">A</div>
                <div>
                    <strong>Administrator</strong>
                    <span>Admin</span>
                </div>
            </div>
        </header>

        <section class="welcome-section">
            <div>
                <p class="welcome-label">PENGELOLAAN PENDIDIKAN</p>
                <h1>Selamat Datang, Admin</h1>
                <p>
                    Pantau dan kelola perkembangan belajar siswa
                    melalui sistem Lenteraku.
                </p>
            </div>
        </section>

        <!-- RINGKASAN DATA -->
        <section class="section-content">
            <div class="section-heading">
                <div>
                    <h2>Ringkasan Data</h2>
                    <p>Informasi keseluruhan sistem Lenteraku.</p>
                </div>
            </div>

            <div class="stat-grid">

                <div class="stat-card">
                    <div class="stat-icon">♙</div>
                    <p>Total Siswa</p>
                    <h3><?php echo $total_siswa; ?></h3>
                    <span>Siswa terdaftar</span>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">♧</div>
                    <p>Total Orang Tua</p>
                    <h3><?php echo $total_ortu; ?></h3>
                    <span>Akun orang tua</span>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">▣</div>
                    <p>Jadwal Belajar</p>
                    <h3><?php echo $total_jadwal; ?></h3>
                    <span>Jadwal tersedia</span>
                </div>

            </div>
        </section>

        <!-- INFORMASI MENU -->
        <section class="section-content">
            <div class="section-heading">
                <div>
                    <h2>Pengelolaan Belajar</h2>
                    <p>Pilih bagian yang ingin dikelola.</p>
                </div>
            </div>

            <div class="management-grid">

                <a href="../admin/data_siswa.php" class="management-card">
                    <span>♙</span>
                    <h3>Data Siswa</h3>
                    <p>Kelola informasi siswa yang terdaftar.</p>
                </a>

                <a href="../admin/jadwal.php" class="management-card">
                    <span>▣</span>
                    <h3>Jadwal Belajar</h3>
                    <p>Atur jadwal belajar yang berlaku untuk siswa.</p>
                </a>

                <a href="../admin/kehadiran.php" class="management-card">
                    <span>✓</span>
                    <h3>Kehadiran</h3>
                    <p>Kelola catatan kehadiran siswa.</p>
                </a>

                <a href="../admin/nilai.php" class="management-card">
                    <span>▤</span>
                    <h3>Data Nilai</h3>
                    <p>Kelola hasil penilaian belajar siswa.</p>
                </a>

                <a href="../admin/laporan.php" class="management-card">
                    <span>▧</span>
                    <h3>Laporan</h3>
                    <p>Kelola laporan perkembangan belajar.</p>
                </a>

            </div>
        </section>

        <footer class="dashboard-footer">
            © <?php echo date('Y'); ?> Lenteraku. Ruang Pemantauan Belajar.
        </footer>

    </main>

</div>

</body>
</html>
