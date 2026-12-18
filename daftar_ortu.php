
<?php
session_start();
require_once __DIR__ . '/koneksi.php';

$error = "";
$berhasil = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $nama_siswa = trim($_POST['nama_siswa'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $no_hp = trim($_POST['no_hp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi_password = $_POST['konfirmasi_password'] ?? '';

    // Validasi data
    if (
        $nama_lengkap === "" ||
        $nama_siswa === "" ||
        $email === "" ||
        $password === "" ||
        $konfirmasi_password === ""
    ) {
        $error = "Mohon lengkapi semua data wajib.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";

   
    } elseif ($password !== $konfirmasi_password) {
        $error = "Konfirmasi password tidak sesuai.";

    } else {

        // Periksa apakah email sudah terdaftar
        $cek = mysqli_prepare(
            $conn,
            "SELECT id_user FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $error = "Email sudah digunakan. Silakan gunakan email lain.";
        } else {

            // Username internal menggunakan nama lengkap
            $username = $nama_lengkap;

            // Enkripsi password
            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            mysqli_begin_transaction($conn);

            try {

                // Simpan akun pengguna
                $stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO users
                    (username, email, password, role)
                    VALUES (?, ?, ?, 'orang_tua')"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "sss",
                    $username,
                    $email,
                    $password_hash
                );

                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception(mysqli_stmt_error($stmt));
                }

                $id_user = mysqli_insert_id($conn);

                // Simpan data orang tua
                $stmt2 = mysqli_prepare(
                    $conn,
                    "INSERT INTO orang_tua
                    (id_user, nama_lengkap, no_hp, alamat)
                    VALUES (?, ?, ?, ?)"
                );

                mysqli_stmt_bind_param(
                    $stmt2,
                    "isss",
                    $id_user,
                    $nama_lengkap,
                    $no_hp,
                    $alamat
                );

                if (!mysqli_stmt_execute($stmt2)) {
                    throw new Exception(mysqli_stmt_error($stmt2));
                }

                // Simpan nama siswa
                $stmt3 = mysqli_prepare(
                    $conn,
                    "INSERT INTO siswa
                    (id_user_orang_tua, nama_siswa)
                    VALUES (?, ?)"
                );

                mysqli_stmt_bind_param(
                    $stmt3,
                    "is",
                    $id_user,
                    $nama_siswa
                );

                if (!mysqli_stmt_execute($stmt3)) {
                    throw new Exception(mysqli_stmt_error($stmt3));
                }

                mysqli_commit($conn);

                header("Location: login.php?daftar=berhasil");
                exit;

            } catch (Exception $e) {

                mysqli_rollback($conn);

                $error = "Pendaftaran gagal. Silakan periksa struktur database.";
            }
        }

        mysqli_stmt_close($cek);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Orang Tua | Lenteraku</title>
    <link rel="stylesheet" href="css/daftar.css">
</head>
<body>

<div class="container">

    <div class="form-box">

        <div class="logo">
            <div class="logo-icon">L</div>
            <div>
                <h2>LENTERAKU</h2>
                <p>RUANG PEMANTAUAN BELAJAR</p>
            </div>
        </div>

        <div class="heading">
            <h1>Daftar Akun </h1>
            <p>Silakan isi data untuk membuat akun Lenteraku.</p>
        </div>

        <?php if ($error !== ""): ?>
            <div class="alert error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <label>Nama Lengkap Orang Tua *</label>
            <input type="text" name="nama_lengkap"
                   placeholder="Masukkan nama lengkap"
                   value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>"
                   required>

            <label>Nama Siswa *</label>
            <input type="text" name="nama_siswa"
                   placeholder="Masukkan nama siswa"
                   value="<?= htmlspecialchars($_POST['nama_siswa'] ?? '') ?>"
                   required>

            <label>Email *</label>
            <input type="email" name="email"
                   placeholder="Masukkan email aktif"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                   required>

            <label>Nomor HP</label>
            <input type="text" name="no_hp"
                   placeholder="Masukkan nomor HP"
                   value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>">

            <label>Alamat</label>
            <textarea name="alamat"
                      placeholder="Masukkan alamat"><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>

            <label>Password *</label>
            <input type="password" name="password"
                   placeholder="Minimal 8 karakter"
                   required>

            <label>Konfirmasi Password *</label>
            <input type="password" name="konfirmasi_password"
                   placeholder="Ulangi password"
                   required>

            <button type="submit">Daftar Sekarang</button>

        </form>

        <p class="footer-text">
            Sudah memiliki akun?
            <a href="login.php">Login di sini</a>
        </p>

    </div>

</div>

</body>
</html>
