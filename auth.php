<?php
function authBearerToken(): void {
    header('Content-Type: application/json');

    $headers = getallheaders();
    $header = $_SERVER['HTTP_AUTHORIZATION']
        ?? $headers['Authorization']
        ?? $headers['authorization']
        ?? '';

    if (!preg_match('/Bearer\s+(.+)/', $header, $matches)) {
        http_response_code(401);
        echo json_encode([
            'error' => 'Token tidak ditemukan'
        ]);
        exit;
    }

    $token = trim($matches[1]);

    $koneksi = new PDO(
        "mysql:host=localhost;dbname=web_service_db",
        "root",
        ""
    );

    $sql = "SELECT * FROM api_tokens
            WHERE token = :token
            AND expires_at > NOW()";

    $stmt = $koneksi->prepare($sql);
    $stmt->execute([':token' => $token]);

    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        http_response_code(401);
        echo json_encode([
            'error' => 'Token tidak valid atau sudah kedaluwarsa'
        ]);
        exit;
    }
}
?>
