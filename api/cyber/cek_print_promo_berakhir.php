<?php
header('Content-Type: application/json; charset=utf-8');

include "../../config/koneksi.php";

try {
    // idstore wajib dikirim
    $idstore = isset($_GET['idstore']) ? trim($_GET['idstore']) : '';

    if ($idstore === '') {
        echo json_encode([
            "status"  => "ERROR",
            "message" => "Parameter idstore wajib diisi",
            "printed" => false
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Cek apakah sudah ada log print promo berakhir HARI INI untuk toko ini
    $sql = "
        SELECT COUNT(*) AS total
        FROM public.log_print_promo_berakhir
        WHERE idstore = :idstore
          AND print_date = CURRENT_DATE
    ";

    $stmt = $connec->prepare($sql);
    $stmt->bindParam(':idstore', $idstore, PDO::PARAM_STR);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $total = $row ? (int)$row['total'] : 0;

    echo json_encode([
        "status"  => "SUCCESS",
        "idstore" => $idstore,
        "date"    => date('Y-m-d'),
        "printed" => ($total > 0),
        "total"   => $total
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status"  => "ERROR",
        "message" => $e->getMessage(),
        "printed" => false
    ], JSON_UNESCAPED_UNICODE);
}
?>