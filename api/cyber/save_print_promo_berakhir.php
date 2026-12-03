<?php
header('Content-Type: application/json; charset=utf-8');

include "../../config/koneksi.php";

try {
    // Ambil parameter POST
    $idstore   = isset($_POST['idstore'])   ? trim($_POST['idstore'])   : '';
    $cashierid = isset($_POST['cashierid']) ? trim($_POST['cashierid']) : '';
    $skuList   = isset($_POST['sku_list'])  ? trim($_POST['sku_list'])  : '';

    // Validasi wajib
    if ($idstore === '') {
        echo json_encode([
            "status"  => "ERROR",
            "message" => "Parameter idstore wajib diisi"
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($skuList === '') {
        echo json_encode([
            "status"  => "ERROR",
            "message" => "Parameter sku_list kosong"
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Simpan log print
    $sql = "
        INSERT INTO public.log_print_promo_berakhir
            (idstore, cashierid, sku_list, print_date, insertdate)
        VALUES
            (:idstore, :cashierid, :sku_list, CURRENT_DATE, NOW())
    ";

    $stmt = $connec->prepare($sql);
    $stmt->bindParam(':idstore',   $idstore,   PDO::PARAM_STR);
    $stmt->bindParam(':cashierid', $cashierid, PDO::PARAM_STR);
    $stmt->bindParam(':sku_list',  $skuList,   PDO::PARAM_STR);
    $stmt->execute();

    echo json_encode([
        "status"  => "SUCCESS",
        "message" => "Log print promo berakhir berhasil disimpan",
        "idstore" => $idstore,
        "date"    => date('Y-m-d')
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status"  => "ERROR",
        "message" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>