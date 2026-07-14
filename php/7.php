<!-- 
 function: sekumpulan kode yang dapat digunakan berulang kali 
 -->
 
<?php

function salam($nama)

{
    return "Hallo $nama, selamat datang di Php <br>"; 
};

echo salam("Euro"); // memanggil function salam
echo salam("Lea"); // memanggil function salam
echo salam("Gabby"); // memanggil function salam
echo salam("Nidya"); // memanggil function salam


