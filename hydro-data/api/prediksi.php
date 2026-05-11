<?php
header("Content-Type: application/json");
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Method tidak diizinkan"]);
    exit;
}

$inputData = json_decode(file_get_contents("php://input"), true);

if (!isset($inputData['ph'], $inputData['lembap_udara'])) {
    http_response_code(400);
    echo json_encode(["error" => "Bad Request: Data tidak lengkap"]);
    exit;
}

if (!is_numeric($inputData['ph']) || !is_numeric($inputData['lembap_udara'])) {
    http_response_code(400);
    echo json_encode(["error" => "ph dan lembap_udara harus berupa angka"]);
    exit;
}

$ph = (float) $inputData['ph'];
$lembap = (float) $inputData['lembap_udara'];
$confidence = 0.85;

if ($ph < 5.5) {
    $prediksi = "Terlalu Asam";
} elseif ($ph > 7.5) {
    $prediksi = "Terlalu Basa";
} elseif ($lembap < 60) {
    $prediksi = "Kering";
} elseif ($lembap > 90) {
    $prediksi = "Terlalu Lembap";
} else {
    $prediksi = "Ideal";
}

try {
    $sql = "INSERT INTO monitoring_log (ph, lembap_udara, prediksi, nilai_confidence) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$ph, $lembap, $prediksi, $confidence]);

    echo json_encode([
        "prediksi" => $prediksi,
        "nilai_confidence" => $confidence
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Gagal simpan ke database"]);
}
?>