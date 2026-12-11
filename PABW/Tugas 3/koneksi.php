
<?php

$server = "localhost";
$user = "root";
$password = "";
$nama_database = "tugas 3";

// Menghubungkan PHP dengan database
$db = mysqli_connect(
    $server,
    $user,
    $password,
    $nama_database
);

// Memeriksa koneksi
if (!$db) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>
