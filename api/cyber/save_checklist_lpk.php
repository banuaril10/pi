<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../config/koneksi.php'; // sesuaikan

$raw = file_get_contents("php://input");
$input = json_decode($raw, true);
// fallback jika form-urlencoded
if (!$input) { $input = $_POST; }

$cashierid = $input['cashierid'] ?? null;
$salesdate = $input['salesdate'] ?? null;
$checklist = $input['checklist'] ?? [];

if (!$cashierid || !$salesdate) {
    echo json_encode(["success" => false, "message" => "Parameter tidak lengkap"]);
    exit;
}

try {
    // Pastikan tabel audit trail sudah dibuat
    // CREATE TABLE pos_tchecklist_lpk_log ...
    $stmt = $connec->prepare("INSERT INTO pos_tchecklist_lpk_log (cashierid, salesdate, kode, kegiatan, created_at) VALUES (?, ?, ?, ?, NOW())");
    
    foreach ($checklist as $c) {
        $stmt->execute([$cashierid, $salesdate, $c['kode'], $c['kegiatan']]);
    }

    echo json_encode(["success" => true]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}