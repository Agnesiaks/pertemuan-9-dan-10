<?php
$buku = [
    "judul" => "Laskar Senja",
    "penulis" => "Ara Liana",
    "tahun" => 2004,
    "tersedia" => true
];

$json = json_encode($buku);

$data = json_decode($json, true);

echo $data["judul"];
?>