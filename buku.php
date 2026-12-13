<?php
header('Content-Type: application/json');

try {
    $koneksi = new PDO(
        "mysql:host=localhost;dbname=web_service_db",
        "root",
        ""
    );
    $koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $method = $_SERVER['REQUEST_METHOD'];
    $headers = getallheaders();

    // Fungsi API Key untuk GET
    function authApiKey($headers): void {
        $key = $headers['X-API-Key'] ?? $headers['x-api-key'] ?? '';

        if (!hash_equals('abc123', $key)) {
            http_response_code(401);
            echo json_encode(['error' => 'API Key tidak valid']);
            exit;
        }
    }

    // Fungsi Bearer Token untuk POST, PUT, DELETE
    function authBearer($koneksi, $headers): void {
        $auth = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        if (!preg_match('/Bearer\s+(.+)/i', $auth, $matches)) {
            http_response_code(401);
            echo json_encode(['error' => 'Token tidak ditemukan']);
            exit;
        }

        $stmt = $koneksi->prepare(
            "SELECT id FROM api_tokens
             WHERE token = :token AND expires_at > NOW()"
        );
        $stmt->execute([':token' => trim($matches[1])]);

        if (!$stmt->fetch()) {
            http_response_code(401);
            echo json_encode(['error' => 'Token tidak valid atau kedaluwarsa']);
            exit;
        }
    }

    // GET
    if ($method === 'GET') {
        authApiKey($headers);

        if (isset($_GET['id'])) {
            $stmt = $koneksi->prepare("SELECT * FROM buku WHERE id = ?");
            $stmt->execute([$_GET['id']]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$data) {
                http_response_code(404);
                echo json_encode(['error' => 'Buku tidak ditemukan']);
                exit;
            }

            echo json_encode($data);
            exit;
        }

        $stmt = $koneksi->query("SELECT * FROM buku");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    // POST, PUT, DELETE menggunakan Bearer Token
    if (in_array($method, ['POST', 'PUT', 'DELETE'])) {
        authBearer($koneksi, $headers);
    }

    // POST
    if ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);

        if (empty($data['judul']) || empty($data['penulis'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Judul dan penulis wajib diisi']);
            exit;
        }

        $tahun = $data['tahun'] ?? '';

        if (!preg_match('/^\d{4}$/', (string)$tahun)) {
            http_response_code(422);
            echo json_encode(['error' => 'Tahun harus 4 digit']);
            exit;
        }

        $stmt = $koneksi->prepare(
            "INSERT INTO buku (judul, penulis, tahun)
             VALUES (?, ?, ?)"
        );
        $stmt->execute([$data['judul'], $data['penulis'], $tahun]);

        http_response_code(201);
        echo json_encode(['message' => 'Buku berhasil ditambahkan']);
        exit;
    }

    // PUT
    if ($method === 'PUT') {
        $id = $_GET['id'] ?? null;
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID buku wajib diisi']);
            exit;
        }

        $stmt = $koneksi->prepare("SELECT id FROM buku WHERE id = ?");
        $stmt->execute([$id]);

        if (!$stmt->fetch()) {
            http_response_code(404);
            echo json_encode(['error' => 'Buku tidak ditemukan']);
            exit;
        }

        if (empty($data['judul']) || empty($data['penulis'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Judul dan penulis wajib diisi']);
            exit;
        }

        $tahun = $data['tahun'] ?? '';

        if (!preg_match('/^\d{4}$/', (string)$tahun)) {
            http_response_code(422);
            echo json_encode(['error' => 'Tahun harus 4 digit']);
            exit;
        }

        $stmt = $koneksi->prepare(
            "UPDATE buku SET judul = ?, penulis = ?, tahun = ? WHERE id = ?"
        );
        $stmt->execute([$data['judul'], $data['penulis'], $tahun, $id]);

        echo json_encode(['message' => 'Buku berhasil diperbarui']);
        exit;
    }

    // DELETE
    if ($method === 'DELETE') {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'ID buku wajib diisi']);
            exit;
        }

        $stmt = $koneksi->prepare("DELETE FROM buku WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Buku tidak ditemukan']);
            exit;
        }

        echo json_encode(['message' => 'Buku berhasil dihapus']);
        exit;
    }

    http_response_code(405);
    echo json_encode(['error' => 'Metode tidak diizinkan']);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Terjadi kesalahan database']);
}
?>
