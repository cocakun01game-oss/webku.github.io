
<?php
session_start();
require_once __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: data_siswa.php");
    exit;
}

$id_siswa = (int) ($_POST['id_siswa'] ?? 0);

if ($id_siswa <= 0) {
    header("Location: data_siswa.php");
    exit;
}

$stmt = $conn->prepare(
    "DELETE FROM siswa WHERE id_siswa = ?"
);

$stmt->bind_param("i", $id_siswa);

if ($stmt->execute()) {
    header("Location: data_siswa.php?status=hapus");
    exit;
}

die("Gagal menghapus data siswa: " . $stmt->error);
?>
