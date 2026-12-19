
<?php
session_start();
require_once __DIR__ . '/../koneksi.php';


if (
    !isset($_SESSION['id_user']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: ../../login.php");
    exit;
}

$pesan = "";
$error = "";


if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['kirim_tanggapan'])
) {
    $id_laporan = (int) ($_POST['id_laporan'] ?? 0);
    $tanggapan = trim($_POST['tanggapan_admin'] ?? '');

    if ($id_laporan <= 0) {
        $error = "Laporan tidak valid.";
    } elseif ($tanggapan === '') {
        $error = "Tanggapan tidak boleh kosong.";
    } else {

        // Pastikan laporan tersedia
        $cek = $conn->prepare(
            "SELECT id_laporan FROM laporan
             WHERE id_laporan = ? LIMIT 1"
        );

        $cek->bind_param("i", $id_laporan);
        $cek->execute();
        $hasil_cek = $cek->get_result();

        if ($hasil_cek->num_rows === 0) {
            $error = "Laporan tidak ditemukan.";
        } else {

            // Simpan tanggapan baru atau perbarui tanggapan lama
            $stmt = $conn->prepare(
                "UPDATE laporan
                 SET tanggapan_admin = ?,
                     status = 'Sudah Ditanggapi'
                 WHERE id_laporan = ?"
            );

            $stmt->bind_param("si", $tanggapan, $id_laporan);

            if ($stmt->execute()) {
                $stmt->close();
                $cek->close();

                header(
                    "Location: laporan.php?id=" .
                    $id_laporan . "&status=berhasil"
                );
                exit;
            } else {
                $error = "Tanggapan gagal disimpan.";
            }

            $stmt->close();
        }

        $cek->close();
    }
}


if (
    isset($_GET['status']) &&
    $_GET['status'] === 'berhasil'
) {
    $pesan = "Tanggapan berhasil disimpan.";
}

$query_total = mysqli_query(
    $conn,
    "SELECT
        COUNT(*) AS total,
        SUM(status = 'Menunggu') AS menunggu,
        SUM(status = 'Sudah Ditanggapi') AS ditanggapi
     FROM laporan"
);

$ringkasan = mysqli_fetch_assoc($query_total);

$total_laporan = (int) ($ringkasan['total'] ?? 0);
$total_menunggu = (int) ($ringkasan['menunggu'] ?? 0);
$total_ditanggapi = (int) ($ringkasan['ditanggapi'] ?? 0);


$query_laporan = mysqli_query(
    $conn,
    "SELECT
        laporan.id_laporan,
        laporan.judul,
        laporan.kategori,
        laporan.status,
        laporan.created_at,
        siswa.nama_siswa,
        orang_tua.nama_lengkap
     FROM laporan
     INNER JOIN siswa
        ON laporan.id_siswa = siswa.id_siswa
     INNER JOIN orang_tua
        ON siswa.id_user_orang_tua = orang_tua.id_user
     ORDER BY laporan.created_at DESC"
);


$detail = null;

if (isset($_GET['id'])) {

    $id_pilih = (int) $_GET['id'];

    $stmt_detail = $conn->prepare(
        "SELECT
            laporan.*,
            siswa.nama_siswa,
            orang_tua.nama_lengkap
         FROM laporan
         INNER JOIN siswa
            ON laporan.id_siswa = siswa.id_siswa
         INNER JOIN orang_tua
            ON siswa.id_user_orang_tua = orang_tua.id_user
         WHERE laporan.id_laporan = ?
         LIMIT 1"
    );

    $stmt_detail->bind_param("i", $id_pilih);
    $stmt_detail->execute();

    $result_detail = $stmt_detail->get_result();
    $detail = $result_detail->fetch_assoc();

    $stmt_detail->close();
}

function e($value) {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan | Lenteraku</title>

    <link rel="stylesheet" href="../css/laporan_admin.css">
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

            <a href="../dashboard/admin.php" class="menu-link">
                Dashboard
            </a>

            <a href="../admin/data_siswa.php" class="menu-link">
                Data Siswa
            </a>

            <a href="../admin/jadwal.php" class="menu-link">
                Pengaturan Jadwal
            </a>

            <a href="../admin/kehadiran.php" class="menu-link">
                Kehadiran
            </a>

            <a href="../admin/nilai.php" class="menu-link">
                Data Nilai
            </a>

            <a href="../admin/laporan.php" class="menu-link active">
                Laporan
            </a>

        </nav>

        <div class="sidebar-bottom">
            <a href="../logout.php" class="logout-link">
                ⇥ Keluar
            </a>
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <header class="topbar">

            <div>
                <h2>Pengelolaan Laporan</h2>
                <p>Baca dan berikan tanggapan terhadap laporan orang tua.</p>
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
        <section class="page-heading">

            <p class="eyebrow">LAYANAN ORANG TUA</p>

            <h1>Laporan Orang Tua</h1>

            <p>
                Kelola laporan yang dikirimkan orang tua dan berikan
                tanggapan sebagai bentuk tindak lanjut.
            </p>

        </section>

        <!-- NOTIFIKASI -->
        <?php if ($pesan !== ''): ?>

            <div class="message success">
                <?php echo e($pesan); ?>
            </div>

        <?php endif; ?>

        <?php if ($error !== ''): ?>

            <div class="message error">
                <?php echo e($error); ?>
            </div>

        <?php endif; ?>

        <!-- RINGKASAN -->
        <section class="summary-grid">

            <div class="summary-card">
                <div class="summary-icon">▧</div>

                <div>
                    <p>Seluruh Laporan</p>
                    <h3><?php echo $total_laporan; ?></h3>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon waiting">◷</div>

                <div>
                    <p>Menunggu Tanggapan</p>
                    <h3><?php echo $total_menunggu; ?></h3>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon completed">✓</div>

                <div>
                    <p>Sudah Ditanggapi</p>
                    <h3><?php echo $total_ditanggapi; ?></h3>
                </div>
            </div>

        </section>

        <!-- DAFTAR LAPORAN -->
        <section class="data-section">

            <div class="data-heading">

                <div>
                    <h2>Daftar Laporan</h2>
                    <p>Laporan yang telah dikirimkan oleh orang tua.</p>
                </div>

            </div>

            <div class="data-card">

                <div class="table-wrapper">

                    <table class="data-table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Orang Tua</th>
                                <th>Nama Siswa</th>
                                <th>Judul Laporan</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (
                                $query_laporan &&
                                mysqli_num_rows($query_laporan) > 0
                            ): ?>

                                <?php $no = 1; ?>

                                <?php while (
                                    $laporan = mysqli_fetch_assoc($query_laporan)
                                ): ?>

                                    <tr>

                                        <td><?php echo $no++; ?></td>

                                        <td>
                                            <?php echo e($laporan['nama_lengkap']); ?>
                                        </td>

                                        <td>
                                            <?php echo e($laporan['nama_siswa']); ?>
                                        </td>

                                        <td class="report-title">
                                            <?php echo e($laporan['judul']); ?>
                                        </td>

                                        <td>
                                            <?php echo e($laporan['kategori']); ?>
                                        </td>

                                        <td>
                                            <?php
                                            echo date(
                                                'd-m-Y',
                                                strtotime($laporan['created_at'])
                                            );
                                            ?>
                                        </td>

                                        <td>

                                            <span class="status <?php
                                                echo $laporan['status'] === 'Menunggu'
                                                    ? 'waiting'
                                                    : 'completed';
                                            ?>">

                                                <?php echo e($laporan['status']); ?>

                                            </span>

                                        </td>

                                        <td>

                                            <a
                                                href="laporan.php?id=<?php echo (int) $laporan['id_laporan']; ?>#detail-laporan"
                                                class="btn-detail"
                                            >
                                                Lihat Detail
                                            </a>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="8">

                                        <div class="empty-table">

                                            <div class="empty-icon">▧</div>

                                            <h3>Belum Ada Laporan</h3>

                                            <p>
                                                Laporan dari orang tua akan muncul
                                                di halaman ini.
                                            </p>

                                        </div>

                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

        <!-- DETAIL DAN TANGGAPAN ADMIN -->
        <?php if ($detail): ?>

            <section class="detail-section" id="detail-laporan">

                <div class="detail-heading">

                    <div>
                        <p class="eyebrow">TINDAK LANJUT</p>
                        <h2>Detail Laporan Orang Tua</h2>
                    </div>

                    <a href="laporan.php" class="btn-back">
                        Kembali
                    </a>

                </div>

                <div class="detail-card">

                    <!-- INFORMASI LAPORAN -->
                    <div class="detail-info">

                        <div class="info-item">
                            <span>Nama Orang Tua</span>

                            <strong>
                                <?php echo e($detail['nama_lengkap']); ?>
                            </strong>
                        </div>

                        <div class="info-item">
                            <span>Nama Siswa</span>

                            <strong>
                                <?php echo e($detail['nama_siswa']); ?>
                            </strong>
                        </div>

                        <div class="info-item">
                            <span>Kategori</span>

                            <strong>
                                <?php echo e($detail['kategori']); ?>
                            </strong>
                        </div>

                        <div class="info-item">
                            <span>Status Laporan</span>

                            <strong>
                                <?php echo e($detail['status']); ?>
                            </strong>
                        </div>

                    </div>

                    <!-- ISI LAPORAN -->
                    <div class="report-content">

                        <span>Judul Laporan</span>

                        <h3>
                            <?php echo e($detail['judul']); ?>
                        </h3>

                        <span>Isi Laporan</span>

                        <p>
                            <?php
                            echo nl2br(e($detail['isi_laporan']));
                            ?>
                        </p>

                    </div>

                    <!-- TANGGAPAN ADMIN -->
                    <div class="response-heading">

                        <h3>
                            <?php
                            echo !empty($detail['tanggapan_admin'])
                                ? 'Edit Tanggapan Admin'
                                : 'Berikan Tanggapan';
                            ?>
                        </h3>

                        <p>
                            <?php
                            echo !empty($detail['tanggapan_admin'])
                                ? 'Perbarui tanggapan sebelumnya apabila diperlukan.'
                                : 'Tuliskan jawaban atau tindak lanjut untuk orang tua.';
                            ?>
                        </p>

                    </div>

                    <?php if (!empty($detail['tanggapan_admin'])): ?>

                        <div class="previous-response">

                            <span>Tanggapan Sebelumnya</span>

                            <p>
                                <?php
                                echo nl2br(e($detail['tanggapan_admin']));
                                ?>
                            </p>

                        </div>

                    <?php endif; ?>

                    <form
                        method="POST"
                        action="laporan.php?id=<?php echo (int) $detail['id_laporan']; ?>#detail-laporan"
                    >

                        <input
                            type="hidden"
                            name="id_laporan"
                            value="<?php echo (int) $detail['id_laporan']; ?>"
                        >

                        <div class="form-group">

                            <label for="tanggapan_admin">

                                <?php
                                echo !empty($detail['tanggapan_admin'])
                                    ? 'Perbarui Tanggapan'
                                    : 'Tanggapan Admin';
                                ?>

                            </label>

                            <textarea
                                id="tanggapan_admin"
                                name="tanggapan_admin"
                                rows="6"
                                placeholder="Tuliskan tanggapan terhadap laporan orang tua..."
                                required
                            ><?php echo e($detail['tanggapan_admin']); ?></textarea>

                        </div>

                        <button
                            type="submit"
                            name="kirim_tanggapan"
                            class="btn-primary"
                        >

                            <?php
                            echo !empty($detail['tanggapan_admin'])
                                ? 'Simpan Perubahan'
                                : 'Kirim Tanggapan';
                            ?>

                        </button>

                    </form>

                </div>

            </section>

        <?php elseif (isset($_GET['id'])): ?>

            <div class="message error">
                Laporan yang dipilih tidak ditemukan.
            </div>

        <?php endif; ?>

        <footer class="dashboard-footer">

            © <?php echo date('Y'); ?>
            Lenteraku. Ruang Pemantauan Belajar.

        </footer>

    </main>

</div>

</body>
</html>
