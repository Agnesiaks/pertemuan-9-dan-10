<?php
header('Content-Type: application/json');

$koneksi = new PDO(
    "mysql:host=localhost;dbname=web_service_db",
    "root",
    ""
);

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$sql = "SELECT * FROM users WHERE email = :email";
$stmt = $koneksi->prepare($sql);
$stmt->execute([':email' => $email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {

    // Membuat token acak
    $token = bin2hex(random_bytes(32));

    // Masa berlaku token: 1 jam
    $expiresAt = date('Y-m-d H:i:s', time() + 3600);

    // Menyimpan token ke database
    $sql = "INSERT INTO api_tokens (user_id, token, expires_at)
            VALUES (:user_id, :token, :expires_at)";

    $stmt = $koneksi->prepare($sql);

    $stmt->execute([
        ':user_id' => $user['id'],
        ':token' => $token,
        ':expires_at' => $expiresAt
    ]);

    echo json_encode([
        'message' => 'Login berhasil',
        'nama' => $user['nama'],
        'token' => $token,
        'expires_at' => $expiresAt
    ]);

} else {
    http_response_code(401);

    echo json_encode([
        'error' => 'Email atau password salah'
    ]);
}
?>
