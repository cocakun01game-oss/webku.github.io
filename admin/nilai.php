
<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

// Memeriksa hak akses admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

$pesan = "";
$jenis_pesan = "";

// PROSES TAMBAH NILAI
if (isset($_POST['tambah_nilai'])) {
    $id_siswa = (int) $_POST['id_siswa'];
    $mata_pelajaran = trim($_POST['mata_pelajaran']);
    $jenis_penilaian = $_POST['jenis_penilaian'];
    $tanggal = $_POST['tanggal'];
    $nilai = $_POST['nilai'];
    $keterangan = trim($_POST['keterangan']);

    if (
        $id_siswa <= 0 ||
        $mata_pelajaran === "" ||
        $tanggal === "" ||
        !is_numeric($nilai) ||
        $nilai < 0 ||
        $nilai > 100
    ) {
        $pesan = "Periksa kembali data yang dimasukkan. Nilai harus 0–100.";
        $jenis_pesan = "error";
    } else {
        // Pastikan siswa tersedia
        $cek = $conn->prepare(
            "SELECT id_siswa FROM siswa WHERE id_siswa = ?"
        );
        $cek->bind_param("i", $id_siswa);
        $cek->execute();
        $hasil_cek = $cek->get_result();

        if ($hasil_cek->num_rows === 0) {
            $pesan = "Data siswa tidak ditemukan.";
            $jenis_pesan = "error";
        } else {
            $stmt = $conn->prepare("
                INSERT INTO nilai
                (id_siswa, mata_pelajaran, jenis_penilaian, tanggal, nilai, keterangan)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $nilai = (float) $nilai;
            $stmt->bind_param(
                "isssds",
                $id_siswa,
                $mata_pelajaran,
                $jenis_penilaian,
                $tanggal,
                $nilai,
                $keterangan
            );

            if ($stmt->execute()) {
                header("Location: nilai.php?status=berhasil");
                exit;
            } else {
                $pesan = "Gagal menyimpan nilai: " . $stmt->error;
                $jenis_pesan = "error";
            }
            $stmt->close();
        }
        $cek->close();
    }
}

// PROSES HAPUS NILAI
if (isset($_POST['hapus_nilai'])) {
    $id_nilai = (int) $_POST['id_nilai'];

    $stmt = $conn->prepare(
        "DELETE FROM nilai WHERE id_nilai = ?"
    );
    $stmt->bind_param("i", $id_nilai);

    if ($stmt->execute()) {
        header("Location: nilai.php?status=terhapus");
        exit;
    } else {
        $pesan = "Gagal menghapus data nilai.";
        $jenis_pesan = "error";
    }
    $stmt->close();
}

// Pesan setelah proses
if (isset($_GET['status']) && $_GET['status'] === 'berhasil') {
    $pesan = "Nilai berhasil ditambahkan.";
    $jenis_pesan = "success";
} elseif (isset($_GET['status']) && $_GET['status'] === 'terhapus') {
    $pesan = "Data nilai berhasil dihapus.";
    $jenis_pesan = "success";
}

// Mengambil data siswa untuk pilihan form
$query_siswa = mysqli_query(
    $conn,
    "SELECT id_siswa, nama_siswa FROM siswa ORDER BY nama_siswa ASC"
);

// Mengambil seluruh data nilai
$query_nilai = mysqli_query($conn, "
    SELECT
        nilai.id_nilai,
        nilai.id_siswa,
        nilai.mata_pelajaran,
        nilai.jenis_penilaian,
        nilai.tanggal,
        nilai.nilai,
        nilai.keterangan,
        siswa.nama_siswa
    FROM nilai
    INNER JOIN siswa ON nilai.id_siswa = siswa.id_siswa
    ORDER BY nilai.tanggal DESC, nilai.id_nilai DESC
");

if (!$query_siswa || !$query_nilai) {
    die("Terjadi kesalahan saat mengambil data: " . mysqli_error($conn));
}

$total_nilai = mysqli_num_rows($query_nilai);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Nilai | Lenteraku</title>
    <link rel="stylesheet" href="../css/nilai.css">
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
                <span class="topbar-label">HALAMAN ADMINISTRATOR</span>
                <h3>Pengelolaan Nilai Siswa</h3>
            </div>
            <div class="admin-info">
                Administrator
            </div>
        </header>

        <section class="page-intro">
            <span class="welcome-label">PENGELOLAAN AKADEMIK</span>
            <h1>Data Nilai Siswa</h1>
            <p>
                Masukkan dan kelola hasil penilaian siswa sebagai
                bahan pemantauan perkembangan belajar oleh orang tua.
            </p>
        </section>

        <!-- RINGKASAN -->
        <section class="student-summary">
            <div class="summary-icon">N</div>
            <div>
                <p>Total Data Nilai</p>
                <h2><?= $total_nilai; ?></h2>
            </div>
        </section>

        <!-- PESAN -->
        <?php if ($pesan !== ""): ?>
            <div class="message <?= htmlspecialchars($jenis_pesan); ?>">
                <?= htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <!-- FORM INPUT NILAI -->
        <section class="form-card">
            <div class="form-title">
                <div>
                    <span class="section-label">FORMULIR PENILAIAN</span>
                    <h2>Input Nilai Siswa</h2>
                    <p>Lengkapi informasi hasil penilaian siswa.</p>
                </div>
            </div>

            <?php if (mysqli_num_rows($query_siswa) > 0): ?>
                <form action="" method="POST" class="nilai-form">

                    <div class="form-grid">

                        <div class="form-group">
                            <label for="id_siswa">Nama Siswa</label>
                            <select name="id_siswa" id="id_siswa" required>
                                <option value="">-- Pilih Siswa --</option>
                                <?php while ($siswa = mysqli_fetch_assoc($query_siswa)): ?>
                                    <option value="<?= (int) $siswa['id_siswa']; ?>">
                                        <?= htmlspecialchars($siswa['nama_siswa']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="mata_pelajaran">Mata Pelajaran</label>
                            <input
                                type="text"
                                name="mata_pelajaran"
                                id="mata_pelajaran"
                                placeholder="Contoh: Matematika"
                                maxlength="100"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="jenis_penilaian">Jenis Penilaian</label>
                            <select name="jenis_penilaian" id="jenis_penilaian" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="Tugas">Tugas</option>
                                <option value="Ulangan Harian">Ulangan Harian</option>
                                <option value="Ujian Tengah Semester">Ujian Tengah Semester</option>
                                <option value="Ujian Akhir Semester">Ujian Akhir Semester</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="tanggal">Tanggal Penilaian</label>
                            <input
                                type="date"
                                name="tanggal"
                                id="tanggal"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="nilai">Nilai (0–100)</label>
                            <input
                                type="number"
                                name="nilai"
                                id="nilai"
                                min="0"
                                max="100"
                                step="0.01"
                                placeholder="Masukkan nilai"
                                required
                            >
                        </div>

                        <div class="form-group full-width">
                            <label for="keterangan">Keterangan</label>
                            <textarea
                                name="keterangan"
                                id="keterangan"
                                rows="3"
                                placeholder="Tambahkan catatan mengenai hasil belajar siswa (opsional)"
                            ></textarea>
                        </div>

                    </div>

                    <button type="submit" name="tambah_nilai" class="btn-primary">
                        Simpan Nilai
                    </button>

                </form>
            <?php else: ?>
                <p class="empty-message">
                    Belum ada data siswa. Tambahkan data siswa terlebih dahulu
                    sebelum menginput nilai.
                </p>
            <?php endif; ?>
        </section>

        <!-- TABEL DATA NILAI -->
        <section class="table-card">

            <div class="table-heading">
                <div>
                    <span class="section-label">REKAPITULASI</span>
                    <h2>Daftar Nilai Siswa</h2>
                    <p>Seluruh hasil penilaian yang telah dimasukkan.</p>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Siswa</th>
                            <th>Mata Pelajaran</th>
                            <th>Jenis Penilaian</th>
                            <th>Tanggal</th>
                            <th>Nilai</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (mysqli_num_rows($query_nilai) > 0): ?>
                        <?php $no = 1; ?>
                        <?php while ($data = mysqli_fetch_assoc($query_nilai)): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td class="student-name">
                                    <?= htmlspecialchars($data['nama_siswa']); ?>
                                </td>
                                <td><?= htmlspecialchars($data['mata_pelajaran']); ?></td>
                                <td><?= htmlspecialchars($data['jenis_penilaian']); ?></td>
                                <td>
                                    <?= date('d-m-Y', strtotime($data['tanggal'])); ?>
                                </td>
                                <td>
                                    <span class="nilai-badge">
                                        <?= number_format((float) $data['nilai'], 2, ',', '.'); ?>
                                    </span>
                                </td>
                                <td>
                                    <?= htmlspecialchars($data['keterangan'] ?? '-'); ?>
                                </td>
                                <td>
                                    <form method="POST" action=""
                                        onsubmit="return confirm('Yakin ingin menghapus nilai ini?');">
                                        <input
                                            type="hidden"
                                            name="id_nilai"
                                            value="<?= (int) $data['id_nilai']; ?>"
                                        >
                                        <button
                                            type="submit"
                                            name="hapus_nilai"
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
                            <td colspan="8" class="empty-table">
                                Belum ada data nilai yang dimasukkan.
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
