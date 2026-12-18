
<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Hak akses admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

// Mengambil seluruh jadwal belajar
$query = mysqli_query($conn, "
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

if (!$query) {
    die("Gagal mengambil data jadwal: " . mysqli_error($conn));
}

$total_jadwal = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pengaturan Jadwal | Lenteraku</title>

    <link rel="stylesheet" href="../css/jadwal.css">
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

            <div>
                <h2>Pengaturan Jadwal</h2>
                <p>Kelola jadwal kegiatan belajar siswa.</p>
            </div>

            <div class="admin-profile">
                <div class="profile-avatar">A</div>

                <div>
                    <strong>Administrator</strong>
                    <span>Admin</span>
                </div>
            </div>

        </header>

        <!-- JUDUL HALAMAN -->
        <section class="page-intro">

            <div>
                <p class="welcome-label">PENGELOLAAN PEMBELAJARAN</p>

                <h1>Jadwal Belajar</h1>

                <p>
                    Atur hari, waktu, dan materi pembelajaran
                    sebagai panduan kegiatan belajar seluruh siswa Lenteraku.
                </p>
            </div>

        </section>

        <!-- RINGKASAN -->
        <section class="schedule-summary">

            <div class="summary-icon">▣</div>

            <div>
                <p>Total Jadwal Belajar</p>
                <h2><?= $total_jadwal; ?></h2>
                <span>Jadwal yang tersedia dalam sistem</span>
            </div>

        </section>

        <!-- DAFTAR JADWAL -->
        <section class="data-section">

            <div class="data-heading">

                <div>
                    <h2>Daftar Jadwal Belajar</h2>
                    <p>Jadwal ini berlaku untuk seluruh siswa.</p>
                </div>

                <a href="tambah_jadwal.php" class="btn-add">
                    <span>+</span> Tambah Jadwal
                </a>

            </div>

            <div class="data-card">

                <div class="table-wrapper">

                    <table class="data-table schedule-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Hari</th>
                                <th>Waktu</th>
                                <th>Materi Pembelajaran</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if ($total_jadwal > 0): ?>

                            <?php $no = 1; ?>

                            <?php while ($data = mysqli_fetch_assoc($query)): ?>

                                <tr>

                                    <td><?= $no++; ?></td>

                                    <td>
                                        <span class="day-label">
                                            <?= htmlspecialchars($data['hari']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <div class="schedule-time">
                                            <?= htmlspecialchars(substr($data['jam_mulai'], 0, 5)); ?>
                                            <span>sampai</span>
                                            <?= htmlspecialchars(substr($data['jam_selesai'], 0, 5)); ?>
                                        </div>
                                    </td>

                                    <td>
                                        <strong class="schedule-material">
                                            <?= htmlspecialchars($data['materi']); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= $data['keterangan'] !== ''
                                            ? nl2br(htmlspecialchars($data['keterangan']))
                                            : '<span class="no-description">-</span>'; ?>
                                    </td>

                                    <td>
                                        <div class="action-buttons">

                                            <a
                                                href="edit_jadwal.php?id=<?= (int) $data['id_jadwal']; ?>"
                                                class="btn-edit">
                                                Edit
                                            </a>

                                            <form
                                                action="hapus_jadwal.php"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');">

                                                <input
                                                    type="hidden"
                                                    name="id_jadwal"
                                                    value="<?= (int) $data['id_jadwal']; ?>"
                                                >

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
                                <td colspan="6" class="empty-data">

                                    <div class="empty-icon">▣</div>

                                    <h3>Belum Ada Jadwal Belajar</h3>

                                    <p>
                                        Silakan tambahkan jadwal belajar
                                        untuk mulai mengatur kegiatan siswa.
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
