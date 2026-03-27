<?php
// mengaktifkan session php
session_start();

//menambahkan file koneksi
include 'koneksi.php';

if (!isset($_POST['username'], $_POST['password'])) {
    header("location:index.php?pesan=gagal");
    exit();
}

// menangkap data yang dikirim dari form login atau index.php
//di bagian ini yg ditangkap harus sesuai dengan NAME yang ada pada field INPUT
$username = trim($_POST['username']);
//penambahan md5 adalah untuk melakukan enkripsi data password, agar sama pada sisi database
$password_raw = $_POST['password'];
$password_md5 = md5($password_raw);

if ($username === '' || $password_raw === '') {
    header("location:index.php?pesan=gagal");
    exit();
}

// menyeleksi data admin dengan username dan password yang sesuai
$stmt = mysqli_prepare($con, "SELECT username FROM tb_user WHERE username = ? AND (password = ? OR password = ?) LIMIT 1");
mysqli_stmt_bind_param($stmt, "sss", $username, $password_md5, $password_raw);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);

// menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($data);

if ($cek > 0) {
    $_SESSION['username'] = $username;
    $_SESSION['status'] = "login";
    header("location:dashboard.php");
    exit();
} else {
    header("location:index.php?pesan=gagal");
    exit();
}
