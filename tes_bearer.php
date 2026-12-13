<?php
$url = "http://localhost/AA253/auth.php";

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer token-rahasia-123"
]);

$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

echo "Status HTTP: " . $status;
echo "<pre>";
echo $response;
echo "</pre>";
?>
