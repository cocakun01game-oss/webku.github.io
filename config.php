<?php

class Database
{
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "webku";
    private $port = 3306;
    private $db;

    public function __construct()
    {
        $this->db = mysqli_connect(
            $this->servername,
            $this->username,
            $this->password,
            $this->dbname,
            $this->port
        );

        if (!$this->db) {
            die("Koneksi database gagal: " . mysqli_connect_error());
        }

        mysqli_set_charset($this->db, "utf8mb4");
    }

    public function getConnection()
    {
        return $this->db;
    }

    public function __destruct()
    {
        if ($this->db) {
            mysqli_close($this->db);
        }
    }
}
?>
<?php
session_start();
include 'koneksi.php';

// Fungsi cek login
function cek_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../index.php");
        exit;
    }
}

// Fungsi cek admin
function cek_admin() {
    cek_login();
    if ($_SESSION['role'] != 'admin') {
        header("Location: ../walimurid/dashboard.php");
        exit;
    }
}

// Fungsi cek wali murid
function cek_walimurid() {
    cek_login();
    if ($_SESSION['role'] != 'walimurid') {
        header("Location: ../admin/dashboard.php");
        exit;
    }
}
?>