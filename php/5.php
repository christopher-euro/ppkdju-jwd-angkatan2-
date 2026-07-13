<?php
// if: logika percabangan yang di gunakan untuk menentukan
// alur program berdasarkan kondisi tertentu.
 
$nama = "Reza";
if ($nama == "Reza") {
    echo "Nama saya adalah Reza";
} else {
    echo "Nama saya bukan Reza";
}
 
$nilai = 80;
if ($nilai >= 75) {
    echo "<br>";
    echo "Selamat, Anda lulus";
} else {
    echo "<br>";
    echo "Maaf, Anda tidak lulus";
}
echo "<br><br>";
 
// Operator perbandingan : digunakan untuk membandingkan dua nilai
// >  : lebih besar
// <  : lebih kecil
// >= : lebih besar atau sama dengan
// <= : lebih kecil atau sama dengan
// == : sama dengan
// != : tidak sama dengan
 
$peserta = [
    ["nama" => "Reza Ibrahim",   "umur" => 25, "tinggi" => 175.5, "alamat" => "Jl. Raya No. 123", "kelas" => "A"],
    ["nama" => "Rudi",           "umur" => 15, "tinggi" => 175.5, "alamat" => "Jl. Raya No. 123", "kelas" => "B"],
    ["nama" => "Budi Sudarsono", "umur" => 25, "tinggi" => 175.5, "alamat" => "Jl. Raya No. 123", "kelas" => "C"],
    ["nama" => "Rizal",          "umur" => 16, "tinggi" => 175.5, "alamat" => "Jl. Raya No. 123", "kelas" => "D"],
    ["nama" => "Jarwo",          "umur" => 20, "tinggi" => 175.5, "alamat" => "Jl. Raya No. 123", "kelas" => "E"],
];
 
$hari = "Selasa";
switch ($hari) {
    case "Senin":
        echo "Hari ini adalah hari senin";
        break;
    case "Selasa":
        echo "Hari ini adalah hari selasa";
        break;
    default:
        echo "Hari ini bukan hari senin atau selasa";
        break;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar PHP</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            padding: 8px;
            text-align: left;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Table Data Peserta</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Umur</th>
                <th>Tinggi</th>
                <th>Jurusan</th>
                <th>Status KTP</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($peserta as $index => $p): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($p['nama']) ?></td>
                <td><?= htmlspecialchars($p['umur']) ?></td>
                <td><?= htmlspecialchars($p['tinggi']) ?></td>
                <td>
                    <?php
                    switch ($p['kelas']) {
                        case "A":
                            echo "Desain Grafis";
                            break;
                        case "B":
                            echo "Junior Web Developer";
                            break;
                        case "C":
                            echo "Cyber Security";
                            break;
                        case "E":
                            echo "Bahasa Inggris";
                            break;
                        default:
                            echo "Jurusan/Kelas tidak terdaftar";
                            break;
                    }
                    ?>
                </td>
                <td>
                    <?php if ($p['umur'] >= 17): ?>
                        Sudah memiliki KTP
                    <?php else: ?>
                        Belum memiliki KTP
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>