<?php
$url = "http://localhost/AA253/buku.php?id=1";

$data = [
    "judul" => "Laskar Senja Edisi Revisi",
    "penulis" => "Ara Liana",
    "tahun" => 2026
];

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer MASUKKAN_TOKEN_LOGIN"
]);

$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

echo "Status HTTP: " . $status;
echo "<pre>";
echo $response;
echo "</pre>";
?>
