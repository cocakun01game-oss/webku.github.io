
<?php
session_start();
include ("koneksi.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === "" || $password === "") {

        $error = "Email dan password wajib diisi.";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT id_user, username, email, password, role
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {

            if ($user['role'] === 'admin' ||
                $user['role'] === 'orang_tua') {

                session_regenerate_id(true);

                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header("Location: dashboard/admin.php");
                    exit;
                }

                if ($user['role'] === 'orang_tua') {
                    header("Location: dashboard/ortu.php");
                    exit;
                }

            } else {
                $error = "Peran akun tidak dikenali.";
            }

        } else {
            $error = "Email atau password salah.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Lenteraku</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

<div class="container">

    <div class="login-box">

        <div class="logo">
            <div class="logo-icon">L</div>
            <div>
                <h2>LENTERAKU</h2>
                <p>RUANG PEMANTAUAN BELAJAR</p>
            </div>
        </div>

        <div class="heading">
            <h1>Selamat Datang</h1>
            <p>Silakan login untuk mengakses Lenteraku.</p>
        </div>

        <?php if (isset($_GET['daftar']) && $_GET['daftar'] === 'berhasil'): ?>
            <div class="alert success">
                Pendaftaran berhasil. Silakan login menggunakan akun Anda.
            </div>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <div class="alert error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <label>Email</label>
            <input type="email" name="email"
                   placeholder="Masukkan email"
                   required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Masukkan password"
                   required>

            <button type="submit">Login</button>

        </form>

        <p class="footer-text">
            Belum memiliki akun orang tua?
            <a href="daftar_ortu.php">Daftar di sini</a>
        </p>

    </div>

</div>

</body>
</html>
