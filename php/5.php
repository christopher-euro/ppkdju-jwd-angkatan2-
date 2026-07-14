<?php

// if: logika percabangan yang digunakan untuk menentukan
// alur program berdasarkan kondisi tertentu

$nama = "reza";
if ($nama == "reza") {
    echo "nama saya adalah reza";
} else {
    echo "nama saya bukan reza";
}

$nilai = 80;
if ($nilai >= 75) {
    echo "<br>";
    echo "selamat anda lulus";
} else {
    echo "<br>";
    echo "maaf anda tidak lulus";
}

// operator perbandingan digunakan untuk membandingkan dua nilai
// >: lebih besar
// <: lebih kecil
//>=: lebih besar atau sama dengan
//<=: lebih kecil atau sama dengan
// ==: sama dengan
// !=: tidak sama dengan

$peserta =[
    [
        'nama' => 'reza audiotore',
        'umur' => '34',
        'tinggi' => '118.4',
        'kelas' => 'A',
    ],
    [
        'nama' => 'rusdi',
        'umur' => '45',
        'tinggi'=> '119,5',
        'kelas' => 'B',
    ],
    [
        'nama' => 'agus',
        'umur' => '45',
        'tinggi'=> '119,5',
        'kelas' => 'C',
    ],
    [
        'nama' => 'ferry',
        'umur' => '45',
        'tinggi'=> '119,5',
        'kelas' => 'D',
    ],
    [
        'nama' => 'justin',
        'umur' => '45',
        'tinggi'=> '119,5',
        'kelas' => 'E',
    ],
];
echo "<br>";
echo "<br>";
$hari = "senin";
switch ($hari) {
    case "senin":
        echo "hari ini adalah hari senin";
        break;
        case "selasa":
            echo "hari ini adalah hari selasa";
            break;
            default:
            echo "hari ini bukan hari senin atau selasa";
            break;
}

function cekumur ($age) {
    return ($age >= 17) ? "memiliki ktp" : "belum memiliki ktp";
}

function namakelas($kelas) {
    switch ($kelas) {
                        case "A":
                            echo "desain grafis";
                            break;
                        case "B":
                            echo "web junior developer";
                            break;
                            case "C":
                            echo "cyber security";
                            break;
                            case "D":
                            echo "Bahasa inggris";
                            break;    
                          default:
                               echo "jurusan/kelas tidak terdaftar";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar php</title>

    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
            th, td {
                border: 1px solid black;
                padding: 8px;
                text-align: left;
            }
    </style>
</head>
<body>
   <h1>Table data peserta</h1> 
   <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Umur</th>
                <th>Tinggi</th>
                <th>keterangan</th>
                <th>kelas</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($peserta as $index => $p): ?>
            <tr>
                <td><?= $index +1 ?></td>
                <td><?= $p['nama'] ?></td>
                <td><?= $p['umur'] ?></td>
                <td><?= $p['tinggi'] ?></td>
                <td>
                    <?php 
                    echo cekumur($p['umur']);
                    ?>
                    <?php ($p['umur'] >= 17) ? 'sudah memiliki KTP' : 'belum memiliki KTP' ?>
                </td>
                <td>
                    <?php 
                   echo namakelas($p['kelas']);
                    ?>
                </td>
            </tr>
            <?php endforeach; ?>

        </tbody>
   </table>
</body>
</html>