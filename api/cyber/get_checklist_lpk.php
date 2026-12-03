<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../config/koneksi.php'; // pastikan file ini mendefinisikan $pdo

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Pastikan $pdo ada
if (!isset($connec) || !($connec instanceof PDO)) {
    http_response_code(500);
    echo json_encode(["error" => "Koneksi \$connec tidak tersedia. Cek config/koneksi.php."]);
    exit;
}

try {
    $stmt = $connec->prepare("
        SELECT id, kode, kegiatan, urutan
        FROM pos_mchecklist_lpk
        WHERE is_active = '1'
        ORDER BY urutan ASC
    ");
    $stmt->execute();

    if ($stmt === false) {
        http_response_code(500);
        echo json_encode(["error" => "Query gagal dieksekusi."]);
        exit;
    }

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($data);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "error" => $e->getMessage(),
        "code"  => $e->getCode()
    ]);
}