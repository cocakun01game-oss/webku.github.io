
<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Memeriksa hak akses orang tua
if (
    !isset($_SESSION['id_user']) ||
    $_SESSION['role'] !== 'orang_tua'
) {
    header("Location: ../../login.php");
    exit;
}

$id_orang_tua = (int) $_SESSION['id_user'];

// Mengambil filter bulan dan tahun
$bulan = isset($_GET['bulan']) ? (int) $_GET['bulan'] : (int) date('m');
$tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : (int) date('Y');

if ($bulan < 1 || $bulan > 12) {
    $bulan = (int) date('m');
}

if ($tahun < 2020 || $tahun > 2100) {
    $tahun = (int) date('Y');
}

// Mengambil data anak milik orang tua yang login
$stmt_anak = $conn->prepare("
    SELECT id_siswa, nama_siswa
    FROM siswa
    WHERE id_user_orang_tua = ?
    ORDER BY nama_siswa ASC
");

$stmt_anak->bind_param("i", $id_orang_tua);
$stmt_anak->execute();
$query_anak = $stmt_anak->get_result();

$daftar_anak = [];
while ($anak = $query_anak->fetch_assoc()) {
    $daftar_anak[] = $anak;
}
$stmt_anak->close();

// Mengambil riwayat kehadiran berdasarkan akun orang tua,
// bulan, dan tahun yang dipilih
$stmt_kehadiran = $conn->prepare("
    SELECT
        kehadiran.id_kehadiran,
        kehadiran.tanggal,
        kehadiran.status,
        kehadiran.keterangan,
        siswa.nama_siswa
    FROM kehadiran
    INNER JOIN siswa
        ON kehadiran.id_siswa = siswa.id_siswa
    WHERE siswa.id_user_orang_tua = ?
      AND MONTH(kehadiran.tanggal) = ?
      AND YEAR(kehadiran.tanggal) = ?
    ORDER BY kehadiran.tanggal DESC, kehadiran.id_kehadiran DESC
");

$stmt_kehadiran->bind_param("iii", $id_orang_tua, $bulan, $tahun);
$stmt_kehadiran->execute();
$query_kehadiran = $stmt_kehadiran->get_result();

// Menghitung ringkasan kehadiran
$total_hadir = 0;
$total_izin = 0;
$total_sakit = 0;
$total_alpha = 0;
$riwayat_kehadiran = [];

while ($data = $query_kehadiran->fetch_assoc()) {
    $riwayat_kehadiran[] = $data;

    switch (strtolower($data['status'])) {
        case 'hadir':
            $total_hadir++;
            break;

        case 'izin':
            $total_izin++;
            break;

        case 'sakit':
            $total_sakit++;
            break;

        case 'alpha':
            $total_alpha++;
            break;
    }
}

$stmt_kehadiran->close();

$total_kehadiran = count($riwayat_kehadiran);

$nama_bulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kehadiran Anak | Lenteraku</title>
    <link rel="stylesheet" href="../css/kehadiran_ortu.css">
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
                <h3>Pemantauan Kehadiran</h3>
            </div>

            <div class="account-label">
                Orang Tua
            </div>
        </header>

        <!-- PENGANTAR -->
        <section class="page-intro">
            <span class="welcome-label">PEMANTAUAN KEHADIRAN</span>

            <h1>Riwayat Kehadiran Anak</h1>

            <p>
                Pantau catatan kehadiran anak dalam kegiatan belajar
                berdasarkan data yang telah dicatat oleh admin.
            </p>
        </section>

        <!-- INFORMASI ANAK -->
        <section class="student-info-card">
            <div class="student-icon">S</div>

            <div class="student-info">
                <span>DATA ANAK TERHUBUNG</span>

                <?php if (count($daftar_anak) > 0): ?>
                    <?php foreach ($daftar_anak as $anak): ?>
                        <h2><?= htmlspecialchars($anak['nama_siswa']); ?></h2>
                    <?php endforeach; ?>
                <?php else: ?>
                    <h2>Data anak belum tersedia</h2>
                    <p>Silakan hubungi administrator untuk pemeriksaan data.</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- FILTER PERIODE -->
        <section class="filter-card">
            <div class="filter-heading">
                <span class="section-label">PILIH PERIODE</span>
                <h2>Filter Kehadiran</h2>
            </div>

            <form method="GET" action="kehadiran.php" class="filter-form">

                <div class="filter-group">
                    <label for="bulan">Bulan</label>
                    <select name="bulan" id="bulan">
                        <?php foreach ($nama_bulan as $nomor => $nama): ?>
                            <option
                                value="<?= $nomor; ?>"
                                <?= $bulan === $nomor ? 'selected' : ''; ?>
                            >
                                <?= $nama; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="tahun">Tahun</label>
                    <select name="tahun" id="tahun">
                        <?php for ($t = (int) date('Y') - 3; $t <= (int) date('Y') + 1; $t++): ?>
                            <option
                                value="<?= $t; ?>"
                                <?= $tahun === $t ? 'selected' : ''; ?>
                            >
                                <?= $t; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <button type="submit" class="btn-filter">
                    Tampilkan
                </button>

            </form>
        </section>

        <!-- RINGKASAN KEHADIRAN -->
        <section class="summary-section">

            <div class="summary-heading">
                <span class="section-label">REKAPITULASI</span>
                <h2>
                    Kehadiran <?= $nama_bulan[$bulan]; ?> <?= $tahun; ?>
                </h2>
            </div>

            <div class="summary-grid">

                <div class="summary-card">
                    <div class="summary-top">
                        <span>Hadir</span>
                        <div class="summary-icon hadir">H</div>
                    </div>
                    <h3><?= $total_hadir; ?></h3>
                    <p>Hari hadir</p>
                </div>

                <div class="summary-card">
                    <div class="summary-top">
                        <span>Izin</span>
                        <div class="summary-icon izin">I</div>
                    </div>
                    <h3><?= $total_izin; ?></h3>
                    <p>Hari izin</p>
                </div>

                <div class="summary-card">
                    <div class="summary-top">
                        <span>Sakit</span>
                        <div class="summary-icon sakit">S</div>
                    </div>
                    <h3><?= $total_sakit; ?></h3>
                    <p>Hari sakit</p>
                </div>

                <div class="summary-card">
                    <div class="summary-top">
                        <span>Alpha</span>
                        <div class="summary-icon alpha">A</div>
                    </div>
                    <h3><?= $total_alpha; ?></h3>
                    <p>Tanpa keterangan</p>
                </div>

            </div>
        </section>

        <!-- RIWAYAT KEHADIRAN -->
        <section class="attendance-card">

            <div class="attendance-heading">
                <div>
                    <span class="section-label">CATATAN KEHADIRAN</span>
                    <h2>Riwayat Kehadiran</h2>
                    <p>
                        <?= $nama_bulan[$bulan]; ?> <?= $tahun; ?>
                        · <?= $total_kehadiran; ?> catatan
                    </p>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Siswa</th>
                            <th>Tanggal</th>
                            <th>Status Kehadiran</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($total_kehadiran > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($riwayat_kehadiran as $data): ?>

                            <?php
                                $status_class = strtolower($data['status']);
                            ?>

                            <tr>
                                <td><?= $no++; ?></td>

                                <td class="student-name">
                                    <?= htmlspecialchars($data['nama_siswa']); ?>
                                </td>

                                <td>
                                    <?= date('d-m-Y', strtotime($data['tanggal'])); ?>
                                </td>

                                <td>
                                    <span class="status-badge <?= htmlspecialchars($status_class); ?>">
                                        <?= htmlspecialchars($data['status']); ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars($data['keterangan'] ?: '-'); ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="empty-table">
                                Belum ada catatan kehadiran pada periode ini.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </section>

        <footer class="dashboard-footer">
            © <?= date('Y'); ?> Lenteraku - Ruang Pemantauan Belajar
        </footer>

    </main>

</div>

</body>
</html>
