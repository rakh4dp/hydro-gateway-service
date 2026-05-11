<?php
header("Content-Type: application/json");
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["error" => "Method tidak diizinkan"]);
    exit;
}

try {
    $stmt = $pdo->query("SELECT * FROM monitoring_log ORDER BY created_at DESC");
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "total" => count($logs),
        "data" => $logs
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Gagal ambil history"]);
}
?>