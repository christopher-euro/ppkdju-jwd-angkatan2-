<?php

$servername = "localhost";
$_username = "root";
$_password = "";
$database = "db_cms_jwd";

$koneksi = mysqli_connect($servername, $_username, $_password, $database);

if (!$koneksi) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}