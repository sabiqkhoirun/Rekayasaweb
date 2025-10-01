<?php
// Variabel array
$data = array(
    "nama" => "Sabiq Khoirun Nawa",
    "nim"  => "G.231.23.0036",
    "jurusan" => "Teknik informatika"
);

// Encode ke format JSON
$jsonData = json_encode($data);

// Tampilkan hasil
echo "Hasil JSON Encode: " . $jsonData;
?>
