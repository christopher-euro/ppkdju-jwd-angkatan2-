<?php
include 'koneksi.php';

$peserta = $peserta ?? []; // pastikan $peserta selalu ada sebagai array

// jika button submit diklik
if (isset($_POST['submit'])) {
    // ambil data dari form dengan attribute name=""
    $nama   = $_POST['nama'];
    $umur   = $_POST['umur'];
    $tinggi = $_POST['tinggi'];

    $peserta[] = [
        'nama'   => $nama,
        'umur'   => $umur,
        'tinggi' => $tinggi
    ];

$insert = mysqli_query($koneksi, "INSERT INTO peserta (nama, umur, tinggi) VALUES ('$nama', '$umur', '$tinggi');");
;
     header ("location:9.php");
}





?>

<!-- sql : 
 Structured Query Language (SQL) adalah bahasa yang digunakan untuk mengelola
dan memanipulasi basis data relasional.

SQL memungkinkan pengguna melakukan berbagai operasi pada basis data,
termasuk membuat, membaca, memperbarui, dan menghapus data.

DDL: Data Definition Language
DDL adalah bagian dari SQL yang digunakan untuk mendefinisikan struktur
basis data.

DML: Data Manipulation Language
DML adalah bagian dari SQL yang digunakan untuk memanipulasi data
dalam basis data.

- INSERT: digunakan untuk menambahkan data baru ke dalam tabel.
- UPDATE: digunakan untuk memperbarui data yang sudah ada dalam tabel.
- SELECT: digunakan untuk mengambil data dari tabel.
- DELETE: digunakan untuk menghapus data dari tabel.
 -->




<form method="post">
    <div class="form-group">
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" required>
    </div>

    <div class="form-group">
        <label for="umur">Umur:</label>
        <input type="text" id="umur" name="umur" required>
    </div>

    <div class="form-group">
        <label for="tinggi">Tinggi:</label>
        <input type="text" id="tinggi" name="tinggi" required>
    </div>

    <div class="form-group">
        <button type="submit" id="submit" name="submit">Submit</button>
        <a href="9.php" class="text-information">Kembali</a>
    </div>
</form>
