
<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// 1. Pemeriksaan hak akses
if (
    !isset($_SESSION['id_user']) ||
    $_SESSION['role'] !== 'orang_tua'
) {
    header("Location: ../../login.php");
    exit;
}

$id_orang_tua = (int) $_SESSION['id_user'];

$pesan = "";
$jenis_pesan = "";

// 2. Token keamanan formulir
if (empty($_SESSION['csrf_laporan'])) {
    $_SESSION['csrf_laporan'] = bin2hex(random_bytes(32));
}

// 3. Mengambil daftar anak milik orang tua yang login
$stmt_anak = mysqli_prepare($conn, "
    SELECT id_siswa, nama_siswa
    FROM siswa
    WHERE id_user_orang_tua = ?
    ORDER BY nama_siswa ASC
");

mysqli_stmt_bind_param($stmt_anak, "i", $id_orang_tua);
mysqli_stmt_execute($stmt_anak);

$result_anak = mysqli_stmt_get_result($stmt_anak);
$daftar_anak = mysqli_fetch_all($result_anak, MYSQLI_ASSOC);

// 4. Proses pengiriman laporan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_laporan'], $token)) {
        $pesan = "Permintaan tidak valid. Silakan muat ulang halaman.";
        $jenis_pesan = "error";

    } else {
        $id_siswa = filter_input(INPUT_POST, 'id_siswa', FILTER_VALIDATE_INT);
        $judul = trim($_POST['judul'] ?? '');
        $kategori = trim($_POST['kategori'] ?? '');
        $isi_laporan = trim($_POST['isi_laporan'] ?? '');

        $kategori_valid = [
            'Perkembangan Belajar',
            'Kesulitan Belajar',
            'Kehadiran',
            'Perilaku Anak',
            'Pertanyaan',
            'Lainnya'
        ];

        // Pastikan anak benar-benar milik orang tua yang login
        $anak_valid = false;

        foreach ($daftar_anak as $anak) {
            if ((int) $anak['id_siswa'] === (int) $id_siswa) {
                $anak_valid = true;
                break;
            }
        }

        if (!$id_siswa || !$anak_valid) {
            $pesan = "Silakan pilih anak yang terdaftar pada akun Anda.";
            $jenis_pesan = "error";

        } elseif ($judul === '' || mb_strlen($judul) > 150) {
            $pesan = "Judul laporan wajib diisi dan maksimal 150 karakter.";
            $jenis_pesan = "error";

        } elseif (!in_array($kategori, $kategori_valid, true)) {
            $pesan = "Kategori laporan tidak valid.";
            $jenis_pesan = "error";

        } elseif ($isi_laporan === '') {
            $pesan = "Isi laporan tidak boleh kosong.";
            $jenis_pesan = "error";

        } else {
            $stmt_insert = mysqli_prepare($conn, "
                INSERT INTO laporan
                (id_siswa, judul, kategori, isi_laporan)
                VALUES (?, ?, ?, ?)
            ");

            mysqli_stmt_bind_param(
                $stmt_insert,
                "isss",
                $id_siswa,
                $judul,
                $kategori,
                $isi_laporan
            );

            if (mysqli_stmt_execute($stmt_insert)) {
                $_SESSION['csrf_laporan'] = bin2hex(random_bytes(32));

                header("Location: laporan.php?terkirim=1");
                exit;
            } else {
                $pesan = "Laporan gagal dikirim. Silakan coba kembali.";
                $jenis_pesan = "error";
            }

            mysqli_stmt_close($stmt_insert);
        }
    }
}

// 5. Pesan setelah laporan berhasil dikirim
if (isset($_GET['terkirim']) && $_GET['terkirim'] === '1') {
    $pesan = "Laporan berhasil dikirim. Silakan tunggu tanggapan admin.";
    $jenis_pesan = "success";
}

// 6. Mengambil riwayat laporan milik orang tua yang login
$stmt_laporan = mysqli_prepare($conn, "
    SELECT
        laporan.id_laporan,
        laporan.judul,
        laporan.kategori,
        laporan.isi_laporan,
        laporan.tanggapan_admin,
        laporan.status,
        laporan.created_at,
        laporan.updated_at,
        siswa.nama_siswa
    FROM laporan
    INNER JOIN siswa
        ON laporan.id_siswa = siswa.id_siswa
    WHERE siswa.id_user_orang_tua = ?
    ORDER BY laporan.created_at DESC, laporan.id_laporan DESC
");

mysqli_stmt_bind_param($stmt_laporan, "i", $id_orang_tua);
mysqli_stmt_execute($stmt_laporan);

$result_laporan = mysqli_stmt_get_result($stmt_laporan);
$daftar_laporan = mysqli_fetch_all($result_laporan, MYSQLI_ASSOC);

// 7. Menghitung jumlah laporan
$total_laporan = count($daftar_laporan);
$total_menunggu = 0;
$total_ditanggapi = 0;

foreach ($daftar_laporan as $laporan) {
    if ($laporan['status'] === 'Menunggu') {
        $total_menunggu++;
    } else {
        $total_ditanggapi++;
    }
}

// Fungsi untuk mengamankan tampilan teks
function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Orang Tua | Lenteraku</title>

    <link rel="stylesheet" href="../css/laporan_ortu.css">
</head>

<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="logo">L</div>
            <div>
                <h2>LENTERAKU</h2>
                <span>RUANG PEMANTAUAN BELAJAR</span>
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
                <span class="topbar-label">PORTAL ORANG TUA</span>
                <h3>Komunikasi dan Laporan</h3>
            </div>

            <div class="user-info">
                <div class="user-avatar">O</div>
                <span>
                    <?= e($_SESSION['username'] ?? 'Orang Tua') ?>
                </span>
            </div>
        </header>

        <section class="page-intro">
            <span class="eyebrow">LAYANAN ORANG TUA</span>
            <h1>Laporan dan Komunikasi</h1>
            <p>
                Sampaikan informasi, pertanyaan, atau kendala mengenai
                perkembangan belajar anak kepada guru Lenteraku.
            </p>
        </section>

        <!-- PESAN -->
        <?php if ($pesan !== ''): ?>
            <div class="message <?= e($jenis_pesan) ?>">
                <?= e($pesan) ?>
            </div>
        <?php endif; ?>

        <!-- RINGKASAN -->
        <section class="summary-grid">

            <div class="summary-card">
                <span class="summary-label">Total Laporan</span>
                <strong><?= $total_laporan ?></strong>
                <small>Seluruh laporan terkirim</small>
            </div>

            <div class="summary-card">
                <span class="summary-label">Menunggu Tanggapan</span>
                <strong><?= $total_menunggu ?></strong>
                <small>Laporan belum dibalas admin</small>
            </div>

            <div class="summary-card">
                <span class="summary-label">Sudah Ditanggapi</span>
                <strong><?= $total_ditanggapi ?></strong>
                <small>Laporan telah dibalas admin</small>
            </div>

        </section>

        <!-- FORM LAPORAN -->
        <section class="form-card">

            <div class="section-heading">
                <div>
                    <span class="section-label">FORMULIR</span>
                    <h2>Kirim Laporan Baru</h2>
                    <p>
                        Isi formulir berikut dengan informasi yang jelas
                        agar guru dapat memberikan tanggapan.
                    </p>
                </div>
            </div>

            <?php if (count($daftar_anak) > 0): ?>

                <form method="POST" action="laporan.php" class="report-form">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e($_SESSION['csrf_laporan']) ?>"
                    >

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="id_siswa">Nama Anak</label>

                            <select name="id_siswa" id="id_siswa" required>
                                <option value="">Pilih nama anak</option>

                                <?php foreach ($daftar_anak as $anak): ?>
                                    <option
                                        value="<?= (int) $anak['id_siswa'] ?>"
                                        <?= (isset($id_siswa) && (int)$id_siswa === (int)$anak['id_siswa']) ? 'selected' : '' ?>
                                    >
                                        <?= e($anak['nama_siswa']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="form-group">
                            <label for="kategori">Kategori Laporan</label>

                            <select name="kategori" id="kategori" required>
                                <option value="">Pilih kategori</option>
                                <option value="Perkembangan Belajar">Perkembangan Belajar</option>
                                <option value="Kesulitan Belajar">Kesulitan Belajar</option>
                                <option value="Kehadiran">Kehadiran</option>
                                <option value="Perilaku Anak">Perilaku Anak</option>
                                <option value="Pertanyaan">Pertanyaan</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="form-group full-width">
                            <label for="judul">Judul Laporan</label>

                            <input
                                type="text"
                                name="judul"
                                id="judul"
                                maxlength="150"
                                placeholder="Contoh: Perkembangan belajar anak"
                                value="<?= e($judul ?? '') ?>"
                                required
                            >
                        </div>

                        <div class="form-group full-width">
                            <label for="isi_laporan">Isi Laporan</label>

                            <textarea
                                name="isi_laporan"
                                id="isi_laporan"
                                rows="6"
                                placeholder="Tuliskan informasi atau pertanyaan Anda secara jelas..."
                                required
                            ><?= e($isi_laporan ?? '') ?></textarea>
                        </div>

                    </div>

                    <div class="form-footer">
                        <p>
                            <strong>Catatan:</strong>
                            Laporan akan diterima oleh admin untuk ditinjau
                            dan diberikan tanggapan.
                        </p>

                        <button type="submit" class="btn-primary">
                            Kirim Laporan
                        </button>
                    </div>

                </form>

            <?php else: ?>

                <div class="empty-message">
                    <h3>Data anak belum tersedia</h3>
                    <p>
                        Akun Anda belum terhubung dengan data siswa.
                        Silakan hubungi admin Lenteraku.
                    </p>
                </div>

            <?php endif; ?>

        </section>

        <!-- RIWAYAT LAPORAN -->
        <section class="history-section">

            <div class="section-heading">
                <div>
                    <span class="section-label">RIWAYAT</span>
                    <h2>Laporan Saya</h2>
                    <p>
                        Pantau laporan yang telah Anda kirim dan baca
                        tanggapan dari admin.
                    </p>
                </div>
            </div>

            <?php if (count($daftar_laporan) > 0): ?>

                <div class="history-list">

                    <?php foreach ($daftar_laporan as $item): ?>

                        <article class="report-card">

                            <div class="report-top">
                                <div>
                                    <span class="report-category">
                                        <?= e($item['kategori']) ?>
                                    </span>

                                    <h3><?= e($item['judul']) ?></h3>

                                    <p class="report-meta">
                                        Anak: <?= e($item['nama_siswa']) ?>
                                        <span>•</span>
                                        <?= date('d-m-Y H:i', strtotime($item['created_at'])) ?>
                                    </p>
                                </div>

                                <span class="status-badge <?= $item['status'] === 'Menunggu' ? 'waiting' : 'answered' ?>">
                                    <?= e($item['status']) ?>
                                </span>
                            </div>

                            <div class="report-content">
                                <h4>Isi Laporan</h4>
                                <p><?= nl2br(e($item['isi_laporan'])) ?></p>
                            </div>

                            <div class="admin-response">
                                <div class="response-heading">
                                    <span class="response-icon">L</span>
                                    <div>
                                        <strong>Tanggapan Admin Lenteraku</strong>
                                        <small>
                                            <?php if ($item['status'] === 'Sudah Ditanggapi'): ?>
                                                <?= date('d-m-Y H:i', strtotime($item['updated_at'])) ?>
                                            <?php else: ?>
                                                Menunggu balasan
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                </div>

                                <?php if (
                                    $item['status'] === 'Sudah Ditanggapi' &&
                                    !empty($item['tanggapan_admin'])
                                ): ?>

                                    <p>
                                        <?= nl2br(e($item['tanggapan_admin'])) ?>
                                    </p>

                                <?php else: ?>

                                    <p class="waiting-text">
                                        Laporan Anda sedang menunggu tanggapan
                                        dari admin. Terima kasih telah menghubungi
                                        Lenteraku.
                                    </p>

                                <?php endif; ?>
                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-message">
                    <h3>Belum ada laporan</h3>
                    <p>
                        Laporan yang Anda kirim akan muncul di bagian ini.
                    </p>
                </div>

            <?php endif; ?>

        </section>

        <footer class="dashboard-footer">
            © <?= date('Y') ?> Lenteraku. Ruang Pemantauan Belajar.
        </footer>

    </main>

</div>

</body>
</html>
