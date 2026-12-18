
<?php
session_start();


require_once __DIR__ . '/../koneksi.php';// Memeriksa hak akses orang tua
if (
    !isset($_SESSION['id_user']) ||
    $_SESSION['role'] !== 'orang_tua'
) {
    header("Location: ../../login.php");
    exit;
}

$id_orang_tua = (int) $_SESSION['id_user'];

// Mengambil data anak milik orang tua yang sedang login
$stmt_anak = $conn->prepare("
    SELECT nama_siswa
    FROM siswa
    WHERE id_user_orang_tua = ?
    ORDER BY nama_siswa ASC
");

$stmt_anak->bind_param("i", $id_orang_tua);
$stmt_anak->execute();
$query_anak = $stmt_anak->get_result();

$daftar_anak = [];
while ($anak = $query_anak->fetch_assoc()) {
    $daftar_anak[] = $anak['nama_siswa'];
}
$stmt_anak->close();

// Mengambil jadwal yang sudah dibuat admin
$query_jadwal = mysqli_query($conn, "
    SELECT
        id_jadwal,
        hari,
        jam_mulai,
        jam_selesai,
        materi,
        keterangan
    FROM jadwal_belajar
    ORDER BY
        FIELD(
            hari,
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu',
            'Minggu'
        ),
        jam_mulai ASC
");

if (!$query_jadwal) {
    die("Gagal mengambil jadwal: " . mysqli_error($conn));
}

// Mengelompokkan jadwal berdasarkan hari
$jadwal_per_hari = [];

while ($jadwal = mysqli_fetch_assoc($query_jadwal)) {
    $jadwal_per_hari[$jadwal['hari']][] = $jadwal;
}

$urutan_hari = [
    'Senin',
    'Selasa',
    'Rabu',
    'Kamis',
    'Jumat',
    'Sabtu',
    'Minggu'
];

$total_jadwal = 0;
foreach ($jadwal_per_hari as $daftar_jadwal) {
    $total_jadwal += count($daftar_jadwal);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Belajar | Lenteraku</title>
    <link rel="stylesheet" href="../css/jadwal_ortu.css">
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

        <p class="sidebar-label">MENU UTAMA</p>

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
                <span class="topbar-label">RUANG ORANG TUA</span>
                <h3>Jadwal Belajar</h3>
            </div>

            <div class="account-label">
                Orang Tua
            </div>
        </header>

        <!-- PENGANTAR -->
        <section class="page-intro">
            <span class="welcome-label">INFORMASI PEMBELAJARAN</span>

            <h1>Jadwal Belajar Anak</h1>

            <p>
                Pantau jadwal kegiatan belajar anak agar orang tua
                dapat mengetahui waktu dan materi pembelajaran.
            </p>
        </section>

        <!-- INFORMASI SISWA -->
        <section class="student-info-card">
            <div class="student-icon">S</div>

            <div class="student-info">
                <span>JADWAL UNTUK</span>

                <?php if (count($daftar_anak) > 0): ?>
                    <?php foreach ($daftar_anak as $nama_anak): ?>
                        <h2><?= htmlspecialchars($nama_anak); ?></h2>
                    <?php endforeach; ?>
                <?php else: ?>
                    <h2>Data anak belum tersedia</h2>
                    <p>Silakan hubungi administrator untuk pemeriksaan data.</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- RINGKASAN -->
        <section class="schedule-summary">
            <div>
                <span class="summary-label">TOTAL JADWAL</span>
                <h2><?= $total_jadwal; ?></h2>
                <p>Kegiatan belajar yang tersedia</p>
            </div>

            <div class="summary-icon">
                <span>J</span>
            </div>
        </section>

        <!-- DAFTAR JADWAL -->
        <section class="schedule-section">

            <div class="section-heading">
                <div>
                    <span class="section-label">AGENDA PEMBELAJARAN</span>
                    <h2>Jadwal Mingguan</h2>
                    <p>Jadwal yang telah ditetapkan oleh admin.</p>
                </div>
            </div>

            <?php if ($total_jadwal > 0): ?>

                <div class="schedule-list">

                    <?php foreach ($urutan_hari as $hari): ?>

                        <?php if (!empty($jadwal_per_hari[$hari])): ?>

                            <div class="day-card">

                                <div class="day-heading">
                                    <div class="day-icon">K</div>
                                    <h3><?= htmlspecialchars($hari); ?></h3>
                                    <span>
                                        <?= count($jadwal_per_hari[$hari]); ?>
                                        kegiatan
                                    </span>
                                </div>

                                <div class="schedule-table-wrapper">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Waktu</th>
                                                <th>Materi Pembelajaran</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php foreach ($jadwal_per_hari[$hari] as $data): ?>
                                                <tr>
                                                    <td class="schedule-time">
                                                        <?= htmlspecialchars(substr($data['jam_mulai'], 0, 5)); ?>
                                                        -
                                                        <?= htmlspecialchars(substr($data['jam_selesai'], 0, 5)); ?>
                                                    </td>

                                                    <td class="schedule-material">
                                                        <?= htmlspecialchars($data['materi']); ?>
                                                    </td>

                                                    <td>
                                                        <?= htmlspecialchars($data['keterangan'] ?: '-'); ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>

                            </div>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-schedule">
                    <div class="empty-icon">J</div>
                    <h3>Jadwal Belum Tersedia</h3>
                    <p>
                        Admin belum menambahkan jadwal belajar.
                        Silakan periksa kembali nanti.
                    </p>
                </div>

            <?php endif; ?>

        </section>

        <footer class="dashboard-footer">
            © <?= date('Y'); ?> Lenteraku - Ruang Pemantauan Belajar
        </footer>

    </main>

</div>

</body>
</html>
