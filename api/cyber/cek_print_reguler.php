<?php
include "../../config/koneksi.php";

header("Content-Type: application/json");

$idstore = $_GET['idstore'] ?? '';

if ($idstore === '') {
    echo json_encode([
        "status" => "ERROR",
        "printed" => false,
        "message" => "ID toko kosong"
    ]);
    exit;
}

$sql = "
    SELECT pos_reguler_print_log_key
    FROM pos_reguler_print_log
    WHERE idstore = :idstore
      AND print_date = CURRENT_DATE
    LIMIT 1
";

$stmt = $connec->prepare($sql);
$stmt->execute([
    ':idstore' => $idstore
]);

$printed = $stmt->fetchColumn() !== false;

echo json_encode([
    "status" => "SUCCESS",
    "printed" => $printed
]);