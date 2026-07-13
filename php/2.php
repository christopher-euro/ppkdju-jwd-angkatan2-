<?php
$namaDepan = "Budi";
$namaBelakang = "Sudarsono";
$umur = 25;
$tinggi = 175.5;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar PHP</title>
</head>
<body>
    <h1>Belajar PHP</h1>
 
    <?php
        echo "<p>Nama Depan : " . $namaDepan . "</p>";
        echo "<p>Nama Belakang : " . $namaBelakang . "</p>";
        echo "<p>Umur : " . $umur . "</p>";
        echo "<p>Tinggi : " . $tinggi . "</p>";
    ?>
 
    <p>Nama Depan : <?= $namaDepan ?></p>
    <p>Nama Belakang : <?= $namaBelakang ?></p>
    <p>Umur : <?= $umur ?></p>
    <p>Tinggi : <?= $tinggi ?></p>
</body>
</html>