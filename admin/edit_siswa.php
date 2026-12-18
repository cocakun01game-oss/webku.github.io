<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Memeriksa hak akses admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

// Memeriksa ID siswa
$id_siswa = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id_siswa <= 0) {
    header("Location: data_siswa.php");
    exit;
}

$error = "";

// Mengambil daftar orang tua
$query_orang_tua = $conn->query("
    SELECT id_user, nama_lengkap
    FROM orang_tua
    ORDER BY nama_lengkap ASC
");

$daftar_orang_tua = [];

while ($orang_tua = $query_orang_tua->fetch_assoc()) {
    $daftar_orang_tua[] = $orang_tua;
}

// Memproses perubahan data siswa
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama_siswa = trim($_POST['nama_siswa'] ?? '');
    $id_orang_tua = (int) ($_POST['id_user_orang_tua'] ?? 0);

    if ($nama_siswa === '') {
        $error = "Nama siswa wajib diisi.";
    } elseif (strlen($nama_siswa) > 100) {
        $error = "Nama siswa maksimal 100 karakter.";
    } elseif ($id_orang_tua <= 0) {
        $error = "Silakan pilih orang tua.";
    } else {

        // Memastikan orang tua benar-benar terdaftar
        $stmt_cek = $conn->prepare("
            SELECT id_user
            FROM orang_tua
            WHERE id_user = ?
            LIMIT 1
        ");

        $stmt_cek->bind_param("i", $id_orang_tua);
        $stmt_cek->execute();

        $hasil_cek = $stmt_cek->get_result();

        if ($hasil_cek->num_rows === 0) {
            $error = "Akun orang tua tidak ditemukan.";
        } else {

            // Memperbarui data siswa
            $stmt_update = $conn->prepare("
                UPDATE siswa
                SET nama_siswa = ?, id_user_orang_tua = ?
                WHERE id_siswa = ?
            ");

            $stmt_update->bind_param(
                "sii",
                $nama_siswa,
                $id_orang_tua,
                $id_siswa
            );

            if ($stmt_update->execute()) {
                $stmt_update->close();
                $stmt_cek->close();

                header("Location: data_siswa.php?status=edit_berhasil");
                exit;
            } else {
                $error = "Data siswa gagal diperbarui.";
            }

            $stmt_update->close();
        }

        $stmt_cek->close();
    }
}

// Mengambil data siswa yang akan diedit
$stmt_siswa = $conn->prepare("
    SELECT
        id_siswa,
        id_user_orang_tua,
        nama_siswa
    FROM siswa
    WHERE id_siswa = ?
    LIMIT 1
");

$stmt_siswa->bind_param("i", $id_siswa);
$stmt_siswa->execute();

$result_siswa = $stmt_siswa->get_result();
$data_siswa = $result_siswa->fetch_assoc();

$stmt_siswa->close();

// Jika siswa tidak ditemukan
if (!$data_siswa) {
    header("Location: data_siswa.php");
    exit;
}

// Nilai form setelah validasi gagal
$nama_tampil = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? ($_POST['nama_siswa'] ?? '')
    : $data_siswa['nama_siswa'];

$orang_tua_tampil = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? (int) ($_POST['id_user_orang_tua'] ?? 0)
    : (int) $data_siswa['id_user_orang_tua'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Data Siswa | Lenteraku</title>

    <link rel="stylesheet" href="../css/edit.css">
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

        <header class="topbar">
            <div>
                <h2>Edit Data Siswa</h2>
                <p>Perbarui informasi siswa yang terdaftar di Lenteraku.</p>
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
            <p class="eyebrow">MANAJEMEN DATA</p>
            <h1>Perbarui Data Siswa</h1>
            <p>
                Silakan periksa dan ubah informasi siswa pada formulir
                berikut.
            </p>
        </section>

        <!-- FORM EDIT -->
        <section class="form-section">

            <div class="form-card">

                <div class="form-heading">
                    <div class="form-icon">♙</div>
                    <div>
                        <h2>Informasi Siswa</h2>
                        <p>Lengkapi informasi dengan benar.</p>
                    </div>
                </div>

                <?php if ($error !== ''): ?>
                    <div class="message error">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="edit_siswa.php?id=<?php echo $id_siswa; ?>">

                    <div class="form-group">
                        <label for="id_siswa">ID Siswa</label>
                        <input
                            type="text"
                            id="id_siswa"
                            value="<?php echo $id_siswa; ?>"
                            readonly
                        >
                        <small>ID siswa tidak dapat diubah.</small>
                    </div>

                    <div class="form-group">
                        <label for="nama_siswa">Nama Lengkap Siswa</label>
                        <input
                            type="text"
                            id="nama_siswa"
                            name="nama_siswa"
                            maxlength="100"
                            value="<?php echo htmlspecialchars($nama_tampil); ?>"
                            placeholder="Masukkan nama lengkap siswa"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="id_user_orang_tua">Orang Tua</label>

                        <select
                            name="id_user_orang_tua"
                            id="id_user_orang_tua"
                            required
                        >
                            <option value="">-- Pilih Orang Tua --</option>

                            <?php foreach ($daftar_orang_tua as $ortu): ?>
                                <option
                                    value="<?php echo (int) $ortu['id_user']; ?>"
                                    <?php echo $orang_tua_tampil === (int) $ortu['id_user'] ? 'selected' : ''; ?>
                                >
                                    <?php echo htmlspecialchars($ortu['nama_lengkap']); ?>
                                </option>
                            <?php endforeach; ?>

                        </select>

                        <small>
                            Pilih akun orang tua yang terhubung dengan siswa.
                        </small>
                    </div>

                    <div class="form-actions">
                        <a href="data_siswa.php" class="btn-cancel">
                            Batal
                        </a>

                        <button type="submit" class="btn-save">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>

        </section>

        <footer class="dashboard-footer">
            © <?php echo date('Y'); ?> Lenteraku. Ruang Pemantauan Belajar.
        </footer>

    </main>

</div>

</body>
</html>