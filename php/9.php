<?php

$peserta = [

    ['nama' => 
     'Budi Santoso',
     'umur' => 20,
     'tinggi' => 170],
    ['nama' => 'Ani Wijaya', 
     'umur' => 22,
     'tinggi' => 160],
    ['nama' => 'Citra Dewi', 
     'umur' => 21, 
     'tinggi' => 165],

];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta</title>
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
        .btn {
            background-color: #3F2446;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color: #230B49;
        }

        .form-group {
             margin-bottom: 15px;
        }

        .text-information {
             color: blue;
              text-decoration: none;
        }
    </style>
</head>
<body>

    <?php if (isset($_GET['tambah'])): ?>
        <h1>Tambah Data Peserta</h1>
        <?php include 'form.php' ?>


    <?php else: ?>
        <h1>Data Peserta</h1>
        <?php include 'table.php'; ?>
    <?php endif; ?>

</body>
</html>