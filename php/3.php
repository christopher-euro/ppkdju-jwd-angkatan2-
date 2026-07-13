<?php
 
$buah = ["apel", "jeruk", "mangga", "pisang"];
// index dimulai dari 0, 1, 2, 3
echo $buah[0] . " " . $buah[1] . " " . $buah[2] . " " . $buah[3];
echo '<br>';
echo $buah[2];
 
foreach ($buah as $index => $b) {
    echo "<br>Index $index: $b";
}
 
// Array asosiatif
$siswa = [
    "nama" => "Budi Sudarsono",
    "umur" => 25,
    "tinggi" => 175.5,
    "alamat" => "Jl Raya No.123"
];
 
echo '<br><br>';
echo "Nama siswa: " . $siswa['nama'];
 
// Array multidimensi
$peserta = [
    [
        'nama' => 'Reza Ibrahim',
        'umur' => 25,
        'tinggi' => 100.2,
    ],
    [
        'nama' => 'Rudi',
        'umur' => 35,
        'tinggi' => 175.5,
    ],
];
 
echo '<br>';
echo "Peserta 0: " . $peserta[0]['nama'];
echo '<br>';
echo "Peserta 1: " . $peserta[1]['nama'];
 
foreach ($peserta as $index => $value) {
    echo "<br>";
    echo "Peserta ke-" . ($index + 1) . " : " . $value['nama'];
}