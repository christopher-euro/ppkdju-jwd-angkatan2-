<?php
echo "Hello World";
echo '<br>';
 
// variable: penampungan data yang dapat
// berubah-ubah selama program berjalan
 
$variable = 'ini adalah variable'; // string
echo $variable;
echo '<br>';
 
$nama = "Budi Sudarsono"; // string
echo $nama; // output: Budi Sudarsono
echo '<br>';
echo $variable; // output: ini adalah variable
echo '<br>';
 
$namaDepan = "Budi"; // string
$namaBelakang = "Sudarsono"; // string
// concatenation: penggabungan dua string
// menjadi satu string.
echo $namaDepan . " " . $namaBelakang; // output: Budi Sudarsono
echo '<br>';
 
$umur = 25; // integer
$tinggi = 175.5; // float
 
echo "Umur saya adalah " . $umur . " tahun";
echo "<br>";
echo "Tinggi saya adalah " . $tinggi . " cm";
 