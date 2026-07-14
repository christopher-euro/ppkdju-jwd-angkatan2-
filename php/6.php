<!-- looping di php -->$_COOKIE

<?php

for ($i =0; $i < 10; $i++) {
    echo "Perulangan ke-$i <br>"; // perulangan for 
}

$k = 1;

do {
  echo "Perulangan ke-$k <br>"; // Perulangan do while
  $k++;
} while ($k < 10);


// tip data array
$buah = array("Apel", "Mangga", "Jeruk");
// 0,1,2
$buah[] = "pisang"; // menambahkan data array
foreach ($buah as $key => $item) {
    echo "Index: $key, Nilai: $item <br>";
}