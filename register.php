<?php
$koneksi = new PDO(
    "mysql:host=localhost;dbname=web_service_db",
    "root",
    ""
);

$nama = "Agnes";
$email = "agnes@gmail.com";
$password = password_hash("123456", PASSWORD_DEFAULT);

$sql = "INSERT INTO users (nama, email, password)
        VALUES (:nama, :email, :password)";

$stmt = $koneksi->prepare($sql);

$stmt->execute([
    ':nama' => $nama,
    ':email' => $email,
    ':password' => $password
]);

echo "Pengguna berhasil didaftarkan!";
?>
