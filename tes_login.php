<?php
$url = "http://localhost/AA253/login.php";

$data = [
    'email' => 'agnes@gmail.com',
    'password' => '123456'
];

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));

$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

echo "Status HTTP: " . $status;
echo "<pre>";
echo $response;
echo "</pre>";
?>
