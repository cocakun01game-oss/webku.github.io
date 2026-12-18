
<?php
require_once __DIR__ . '/koneksi.php';

// Data akun admin
$nama_admin = "Administrator Lenteraku";
$email = "admin@lenteraku.com";
$password = "AdminLenteraku123!";

// Periksa apakah email sudah digunakan
$cek = mysqli_prepare(
    $conn,
    "SELECT id_user FROM users WHERE email = ?"
);

mysqli_stmt_bind_param($cek, "s", $email);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    die("Akun admin sudah tersedia.");
}

// Enkripsi password
$password_hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

// Simpan akun admin
$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO users (username, email, password, role)
     VALUES (?, ?, ?, 'admin')"
);

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $nama_admin,
    $email,
    $password_hash
);

if (mysqli_stmt_execute($stmt)) {
    echo "Akun admin berhasil dibuat.<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
    echo "Password: " . htmlspecialchars($password) . "<br>";
    echo "Silakan login melalui halaman login Lenteraku.";
} else {
    echo "Gagal membuat akun admin: " . htmlspecialchars(mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);
mysqli_stmt_close($cek);
?>
