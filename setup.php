<?php
$host = '127.0.0.1';
$user = 'root';
$pass = 'root';
$port = 3306;

$koneksi = mysqli_connect($host, $user, $pass, null, $port);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = file_get_contents(__DIR__ . '/db_inventaris.sql');

if (mysqli_multi_query($koneksi, $sql)) {
    do {
        if ($result = mysqli_store_result($koneksi)) {
            mysqli_free_result($result);
        }
    } while (mysqli_more_results($koneksi) && mysqli_next_result($koneksi));
    echo "Setup database berhasil!";
} else {
    echo "Setup database gagal: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
