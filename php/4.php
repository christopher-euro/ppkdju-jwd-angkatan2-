<?php
// Data peserta
$peserta = [
    ['nama' => 'Reza Ibrahim', 'umur' => 25, 'tinggi' => 100.2],
    ['nama' => 'Rudi',         'umur' => 35, 'tinggi' => 175.5],
    ['nama' => 'Reza Ibrahim', 'umur' => 25, 'tinggi' => 100.2],
    ['nama' => 'Rudi',         'umur' => 35, 'tinggi' => 175.5],
    ['nama' => 'Rudi',         'umur' => 35, 'tinggi' => 175.5],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 600px;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #fafafa;
        }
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
                <th>Tinggi (cm)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($peserta) > 0): ?>
                <?php foreach ($peserta as $index => $p): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($p['nama']) ?></td>
                    <td><?= htmlspecialchars($p['umur']) ?></td>
                    <td><?= htmlspecialchars($p['tinggi']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align:center;">Belum ada data peserta</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
 