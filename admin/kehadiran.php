
<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// ========================================
// HAK AKSES ADMIN
// ========================================

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$error = "";
$success = "";

// ========================================
// PROSES TAMBAH KEHADIRAN
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_kehadiran'])) {

    $id_siswa = (int) ($_POST['id_siswa'] ?? 0);
    $tanggal = $_POST['tanggal'] ?? '';
    $status = $_POST['status'] ?? '';
    $keterangan = trim($_POST['keterangan'] ?? '');

    $status_valid = ['Hadir', 'Izin', 'Sakit', 'Alpha'];

    // Validasi data
    if (
        $id_siswa <= 0 ||
        empty($tanggal) ||
        !in_array($status, $status_valid, true)
    ) {
        $error = "Mohon lengkapi data kehadiran dengan benar.";

    } else {

        // Pastikan siswa tersedia
        $cek_siswa = mysqli_prepare(
            $conn,
            "SELECT id_siswa FROM siswa WHERE id_siswa = ?"
        );

        mysqli_stmt_bind_param($cek_siswa, "i", $id_siswa);
        mysqli_stmt_execute($cek_siswa);

        $hasil_siswa = mysqli_stmt_get_result($cek_siswa);
        $siswa_tersedia = mysqli_num_rows($hasil_siswa) > 0;

        mysqli_stmt_close($cek_siswa);

        if (!$siswa_tersedia) {
            $error = "Data siswa tidak ditemukan.";

        } else {

            $stmt = mysqli_prepare($conn, "
                INSERT INTO kehadiran
                (id_siswa, tanggal, status, keterangan)
                VALUES (?, ?, ?, ?)
            ");

            mysqli_stmt_bind_param(
                $stmt,
                "isss",
                $id_siswa,
                $tanggal,
                $status,
                $keterangan
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);

                header("Location: kehadiran.php?status=berhasil");
                exit;

            } else {
                $error = "Data kehadiran gagal disimpan.";
                mysqli_stmt_close($stmt);
            }
        }
    }
}


// ========================================
// PROSES HAPUS KEHADIRAN
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_kehadiran'])) {

    $id_kehadiran = (int) ($_POST['id_kehadiran'] ?? 0);

    if ($id_kehadiran > 0) {

        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM kehadiran WHERE id_kehadiran = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id_kehadiran);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);

            header("Location: kehadiran.php?status=dihapus");
            exit;

        } else {
            $error = "Data kehadiran gagal dihapus.";
            mysqli_stmt_close($stmt);
        }
    }
}


// ========================================
// PESAN NOTIFIKASI
// ========================================

if (isset($_GET['status'])) {

    if ($_GET['status'] === 'berhasil') {
        $success = "Data kehadiran berhasil ditambahkan.";

    } elseif ($_GET['status'] === 'dihapus') {
        $success = "Data kehadiran berhasil dihapus.";
    }
}


// ========================================
// MENGAMBIL DATA SISWA
// ========================================

$query_siswa = mysqli_query($conn, "
    SELECT id_siswa, nama_siswa
    FROM siswa
    ORDER BY nama_siswa ASC
");

if (!$query_siswa) {
    die("Gagal mengambil data siswa: " . mysqli_error($conn));
}


// ========================================
// MENGAMBIL DATA KEHADIRAN
// ========================================

$query_kehadiran = mysqli_query($conn, "
    SELECT
        kehadiran.id_kehadiran,
        kehadiran.tanggal,
        kehadiran.status,
        kehadiran.keterangan,
        siswa.nama_siswa
    FROM kehadiran
    INNER JOIN siswa
        ON kehadiran.id_siswa = siswa.id_siswa
    ORDER BY
        kehadiran.tanggal DESC,
        kehadiran.id_kehadiran DESC
");

if (!$query_kehadiran) {
    die("Gagal mengambil data kehadiran: " . mysqli_error($conn));
}

$total_kehadiran = mysqli_num_rows($query_kehadiran);
$total_siswa = mysqli_num_rows($query_siswa);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Kehadiran | Lenteraku</title>

    <link rel="stylesheet" href="../css/kehadiran.css">
</head>

<body>

<div class="dashboard-container">

    

    <aside class="sidebar">

        <!-- BRAND LENTERAKU -->
        <div class="brand">

            <div class="logo">L</div>

            <div>
                <h2>LENTERAKU</h2>
                <p>RUANG PEMANTAUAN BELAJAR</p>
            </div>

        </div>

        <p class="sidebar-label">MENU UTAMA</p>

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


    <!-- ==================================
         KONTEN UTAMA
    =================================== -->

    <main class="main-content">


        <!-- TOPBAR -->

        <header class="topbar">

            <div>
                <h2>Data Kehadiran</h2>
                <p>Kelola catatan kehadiran siswa Lenteraku.</p>
            </div>

            <div class="admin-profile">

                <div class="profile-avatar">A</div>

                <div>
                    <strong>Administrator</strong>
                    <span>Admin</span>
                </div>

            </div>

        </header>


        <!-- ==================================
             JUDUL HALAMAN
        =================================== -->

        <section class="page-heading">

            <span class="eyebrow">PENGELOLAAN PEMBELAJARAN</span>

            <h1>Kehadiran Siswa</h1>

            <p>
                Catat dan pantau kehadiran siswa dalam kegiatan belajar
                untuk memastikan perkembangan kedisiplinan setiap siswa.
            </p>

        </section>


        <!-- ==================================
             NOTIFIKASI
        =================================== -->

        <?php if (!empty($error)): ?>

            <div class="message error">
                <?= htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>


        <?php if (!empty($success)): ?>

            <div class="message success">
                <?= htmlspecialchars($success); ?>
            </div>

        <?php endif; ?>


        <!-- ==================================
             RINGKASAN KEHADIRAN
        =================================== -->

        <section class="schedule-summary">

            <div class="summary-icon">✓</div>

            <div>
                <p>Total Catatan Kehadiran</p>

                <h2><?= $total_kehadiran; ?></h2>

                <span>
                    Seluruh catatan kehadiran siswa dalam sistem
                </span>
            </div>

        </section>


        <!-- ==================================
             FORM TAMBAH KEHADIRAN
        =================================== -->

        <section class="form-card">

            <div class="form-heading">

                <div>
                    <h3>Tambah Kehadiran</h3>

                    <p class="form-description">
                        Masukkan informasi kehadiran siswa pada kegiatan belajar.
                    </p>
                </div>

            </div>


            <?php if ($total_siswa > 0): ?>

                <form method="POST" action="">

                    <div class="form-grid">


                        <!-- NAMA SISWA -->

                        <div class="form-group">

                            <label for="id_siswa">
                                Nama Siswa
                            </label>

                            <select
                                name="id_siswa"
                                id="id_siswa"
                                required
                            >

                                <option value="">
                                    Pilih siswa
                                </option>

                                <?php while ($siswa = mysqli_fetch_assoc($query_siswa)): ?>

                                    <option value="<?= (int) $siswa['id_siswa']; ?>">

                                        <?= htmlspecialchars($siswa['nama_siswa']); ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>


                        <!-- TANGGAL -->

                        <div class="form-group">

                            <label for="tanggal">
                                Tanggal Kehadiran
                            </label>

                            <input
                                type="date"
                                name="tanggal"
                                id="tanggal"
                                value="<?= date('Y-m-d'); ?>"
                                required
                            >

                        </div>


                        <!-- STATUS -->

                        <div class="form-group">

                            <label for="status">
                                Status Kehadiran
                            </label>

                            <select
                                name="status"
                                id="status"
                                required
                            >

                                <option value="">
                                    Pilih status
                                </option>

                                <option value="Hadir">Hadir</option>
                                <option value="Izin">Izin</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Alpha">Alpha</option>

                            </select>

                        </div>


                        <!-- KETERANGAN -->

                        <div class="form-group">

                            <label for="keterangan">
                                Keterangan
                            </label>

                            <input
                                type="text"
                                name="keterangan"
                                id="keterangan"
                                placeholder="Keterangan tambahan (opsional)"
                            >

                        </div>


                    </div>


                    <button
                        type="submit"
                        name="tambah_kehadiran"
                        class="btn-primary"
                    >
                        Simpan Kehadiran
                    </button>

                </form>

            <?php else: ?>

                <p class="empty-message">
                    Belum ada data siswa. Tambahkan data siswa terlebih dahulu
                    sebelum mencatat kehadiran.
                </p>

            <?php endif; ?>

        </section>


        <!-- ==================================
             RIWAYAT KEHADIRAN
        =================================== -->

        <section class="table-card">

            <div class="table-heading">

                <div>
                    <h3>Riwayat Kehadiran</h3>

                    <p>
                        Daftar catatan kehadiran seluruh siswa Lenteraku.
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
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>


                    <tbody>

                    <?php if ($total_kehadiran > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($data = mysqli_fetch_assoc($query_kehadiran)): ?>

                            <tr>

                                <td>
                                    <?= $no++; ?>
                                </td>


                                <td>
                                    <strong class="student-name">
                                        <?= htmlspecialchars($data['nama_siswa']); ?>
                                    </strong>
                                </td>


                                <td>
                                    <?= date('d-m-Y', strtotime($data['tanggal'])); ?>
                                </td>


                                <td>

                                    <span class="status <?= strtolower($data['status']); ?>">

                                        <?= htmlspecialchars($data['status']); ?>

                                    </span>

                                </td>


                                <td>
                                    <?= !empty($data['keterangan'])
                                        ? htmlspecialchars($data['keterangan'])
                                        : '<span class="no-description">-</span>'; ?>
                                </td>


                                <td>

                                    <form
                                        action="kehadiran.php"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus catatan kehadiran ini?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="id_kehadiran"
                                            value="<?= (int) $data['id_kehadiran']; ?>"
                                        >

                                        <button
                                            type="submit"
                                            name="hapus_kehadiran"
                                            class="btn-delete"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endwhile; ?>


                    <?php else: ?>

                        <tr>

                            <td colspan="6" class="empty-table">

                                <div class="empty-icon">✓</div>

                                <h3>Belum Ada Catatan Kehadiran</h3>

                                <p>
                                    Catatan kehadiran siswa yang telah
                                    ditambahkan akan ditampilkan di sini.
                                </p>

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- FOOTER -->

        <footer class="dashboard-footer">

            © <?= date('Y'); ?> Lenteraku.
            Ruang Pemantauan Belajar.

        </footer>

    </main>

</div>

</body>
</html>
