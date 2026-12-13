<?php
$url = "http://localhost/AA253/buku.php";

$data = [
    "judul" => "Belajar Web Service",
    "penulis" => "Agnes",
    "tahun" => 2026
];

$token = "0327c9bf0a700606f1585ac5208cc26a6aeae5094ea562846e47275f3f730920";

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer " . $token
]);

$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

echo "Status HTTP: " . $status;
echo "<pre>";
echo $response;
echo "</pre>";
?>
