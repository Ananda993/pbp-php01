<?php
//deklarasi variabel dimana ini adalah database kita
$db_username = "root"; //secara default menggunakan root
$db_hostname = "localhost"; //alamat database
$db_password = ""; //secara default password database adalah blank atau kosong, jika database kalian sudah diberikan password silahkan ditambahkan di dalam tanda ""
// Coba beberapa nama database umum yang dipakai pada project ini.
$db_candidates = ["pbp-tugas", "pbp"];
$con = false;
foreach ($db_candidates as $db_name) {
    $con = @mysqli_connect($db_hostname, $db_username, $db_password, $db_name);
    if ($con) {
        break;
    }
}

// Check connection
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal : " . mysqli_connect_error();
}
// } else {
//     echo "Koneksi Berhasil";
// }
