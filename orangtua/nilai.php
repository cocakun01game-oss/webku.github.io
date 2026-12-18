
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

// Filter bulan dan tahun
$bulan = isset($_GET['bulan']) ? (int) $_GET['bulan'] : (int) date('m');
$tahun = isset($_GET['tahun']) ? (int) $_GET['tahun'] : (int) date('Y');

if ($bulan < 1 || $bulan > 12) {
    $bulan = (int) date('m');
}

if ($tahun < 2020 || $tahun > 2100) {
    $tahun = (int) date('Y');
}

// Mengambil anak yang terhubung dengan akun orang tua
$stmt_siswa = $conn->prepare("
    SELECT id_siswa, nama_siswa
    FROM siswa
    WHERE id_user_orang_tua = ?
    ORDER BY nama_siswa ASC
");

$stmt_siswa->bind_param("i", $id_orang_tua);
$stmt_siswa->execute();
$result_siswa = $stmt_siswa->get_result();

$daftar_siswa = [];

while ($siswa = $result_siswa->fetch_assoc()) {
    $id_siswa = (int) $siswa['id_siswa'];

    $daftar_siswa[$id_siswa] = [
        'nama' => $siswa['nama_siswa'],
        'nilai' => [],
        'total' => 0,
        'jumlah' => 0,
        'rata_rata' => 0
    ];
}

$stmt_siswa->close();

// Mengambil nilai hanya untuk anak milik orang tua yang login
$stmt_nilai = $conn->prepare("
    SELECT
        nilai.id_nilai,
        nilai.id_siswa,
        nilai.mata_pelajaran,
        nilai.jenis_penilaian,
        nilai.tanggal,
        nilai.nilai,
        nilai.keterangan
    FROM nilai
    INNER JOIN siswa
        ON nilai.id_siswa = siswa.id_siswa
    WHERE siswa.id_user_orang_tua = ?
      AND MONTH(nilai.tanggal) = ?
      AND YEAR(nilai.tanggal) = ?
    ORDER BY nilai.tanggal DESC, nilai.id_nilai DESC
");

$stmt_nilai->bind_param("iii", $id_orang_tua, $bulan, $tahun);
$stmt_nilai->execute();
$result_nilai = $stmt_nilai->get_result();

while ($data = $result_nilai->fetch_assoc()) {
    $id_siswa = (int) $data['id_siswa'];

    if (isset($daftar_siswa[$id_siswa])) {
        $daftar_siswa[$id_siswa]['nilai'][] = $data;
        $daftar_siswa[$id_siswa]['total'] += (float) $data['nilai'];
        $daftar_siswa[$id_siswa]['jumlah']++;
    }
}

$stmt_nilai->close();

// Menghitung rata-rata setiap anak
$total_seluruh_nilai = 0;
$jumlah_seluruh_penilaian = 0;

foreach ($daftar_siswa as &$siswa) {
    if ($siswa['jumlah'] > 0) {
        $siswa['rata_rata'] = $siswa['total'] / $siswa['jumlah'];
    }

    $total_seluruh_nilai += $siswa['total'];
    $jumlah_seluruh_penilaian += $siswa['jumlah'];
}
unset($siswa);

// Ringkasan seluruh anak yang terhubung
$rata_rata_keseluruhan = $jumlah_seluruh_penilaian > 0
    ? $total_seluruh_nilai / $jumlah_seluruh_penilaian
    : 0;

$total_anak = count($daftar_siswa);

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
    <title>Nilai Anak | Lenteraku</title>
    <link rel="stylesheet" href="../css/nilai_ortu.css">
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
                <h3>Pemantauan Hasil Belajar</h3>
            </div>

            <div class="account-label">
                Orang Tua
            </div>
        </header>

        <!-- PENGANTAR -->
        <section class="page-intro">
            <span class="welcome-label">HASIL PEMBELAJARAN</span>

            <h1>Nilai Hasil Belajar Anak</h1>

            <p>
                Lihat hasil penilaian anak sebagai bagian dari
                pemantauan perkembangan belajar di Lenteraku.
            </p>
        </section>

        <!-- FILTER -->
        <section class="filter-card">
            <div class="filter-heading">
                <span class="section-label">PILIH PERIODE</span>
                <h2>Filter Nilai</h2>
            </div>

            <form method="GET" action="nilai.php" class="filter-form">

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

        <!-- RINGKASAN -->
        <section class="summary-section">

            <div class="summary-heading">
                <span class="section-label">RINGKASAN PENILAIAN</span>
                <h2>
                    Periode <?= $nama_bulan[$bulan]; ?> <?= $tahun; ?>
                </h2>
            </div>

            <div class="summary-grid">

                <div class="summary-card">
                    <div class="summary-top">
                        <span>Jumlah Anak</span>
                        <div class="summary-icon anak">S</div>
                    </div>
                    <h3><?= $total_anak; ?></h3>
                    <p>Anak terhubung</p>
                </div>

                <div class="summary-card">
                    <div class="summary-top">
                        <span>Total Penilaian</span>
                        <div class="summary-icon penilaian">N</div>
                    </div>
                    <h3><?= $jumlah_seluruh_penilaian; ?></h3>
                    <p>Data penilaian</p>
                </div>

                <div class="summary-card">
                    <div class="summary-top">
                        <span>Rata-rata Nilai</span>
                        <div class="summary-icon rata">R</div>
                    </div>
                    <h3>
                        <?= number_format($rata_rata_keseluruhan, 2, ',', '.'); ?>
                    </h3>
                    <p>Seluruh penilaian</p>
                </div>

            </div>
        </section>

        <!-- DATA NILAI SETIAP ANAK -->
        <?php if ($total_anak > 0): ?>

            <?php foreach ($daftar_siswa as $siswa): ?>

                <section class="nilai-section">

                    <div class="student-heading">
                        <div class="student-icon">S</div>

                        <div>
                            <span class="section-label">IDENTITAS SISWA</span>
                            <h2><?= htmlspecialchars($siswa['nama']); ?></h2>
                        </div>
                    </div>

                    <!-- RINGKASAN SISWA -->
                    <div class="student-summary">

                        <div class="student-summary-item">
                            <span>Jumlah Penilaian</span>
                            <strong><?= $siswa['jumlah']; ?></strong>
                        </div>

                        <div class="student-summary-item">
                            <span>Rata-rata Nilai</span>
                            <strong>
                                <?= number_format($siswa['rata_rata'], 2, ',', '.'); ?>
                            </strong>
                        </div>

                    </div>

                    <!-- TABEL NILAI -->
                    <div class="table-wrapper">

                        <table>
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Jenis Penilaian</th>
                                    <th>Tanggal</th>
                                    <th>Nilai</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>

                            <tbody>

                            <?php if ($siswa['jumlah'] > 0): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($siswa['nilai'] as $data): ?>

                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td class="subject-name">
                                            <?= htmlspecialchars($data['mata_pelajaran']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($data['jenis_penilaian']); ?>
                                        </td>

                                        <td>
                                            <?= date('d-m-Y', strtotime($data['tanggal'])); ?>
                                        </td>

                                        <td>
                                            <span class="nilai-badge">
                                                <?= number_format((float) $data['nilai'], 2, ',', '.'); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($data['keterangan'] ?: '-'); ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="6" class="empty-table">
                                        Belum ada nilai untuk anak ini pada periode tersebut.
                                    </td>
                                </tr>

                            <?php endif; ?>

                            </tbody>
                        </table>

                    </div>

                </section>

            <?php endforeach; ?>

        <?php else: ?>

            <section class="empty-data">
                <div class="empty-icon">N</div>
                <h2>Data Anak Belum Tersedia</h2>
                <p>
                    Belum ada data anak yang terhubung dengan akun orang tua ini.
                    Silakan hubungi administrator.
                </p>
            </section>

        <?php endif; ?>

        <footer class="dashboard-footer">
            © <?= date('Y'); ?> Lenteraku - Ruang Pemantauan Belajar
        </footer>

    </main>

</div>

</body>
</html>
