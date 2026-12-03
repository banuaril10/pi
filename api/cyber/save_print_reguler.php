<?php
include "../../config/koneksi.php";

header("Content-Type: application/json");

$idstore = $_POST['idstore'] ?? '';
$cashierid = $_POST['cashierid'] ?? '';
$sku_list = $_POST['sku_list'] ?? '';

if ($idstore === '') {
    echo json_encode([
        "status" => "ERROR",
        "message" => "ID toko kosong"
    ]);
    exit;
}

$sql = "
    INSERT INTO pos_reguler_print_log (
        idstore,
        print_date,
        cashierid,
        sku_list,
        created_at
    )
    VALUES (
        :idstore,
        CURRENT_DATE,
        :cashierid,
        :sku_list,
        CURRENT_TIMESTAMP
    )
    ON CONFLICT (idstore, print_date)
    DO UPDATE SET
        cashierid = EXCLUDED.cashierid,
        sku_list = EXCLUDED.sku_list,
        created_at = CURRENT_TIMESTAMP
";

$stmt = $connec->prepare($sql);

$success = $stmt->execute([
    ':idstore' => $idstore,
    ':cashierid' => $cashierid,
    ':sku_list' => $sku_list
]);

echo json_encode([
    "status" => $success ? "SUCCESS" : "ERROR",
    "message" => $success ? "Log print reguler tersimpan" : "Gagal menyimpan log"
]);