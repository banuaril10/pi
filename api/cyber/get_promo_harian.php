<?php
header('Content-Type: application/json; charset=utf-8');

include "../../config/koneksi.php";

try {
    $sql = "
        SELECT
            'PROMO' AS jenis_data,
            d.pos_mproductdiscount_key,
            NULL AS ns_id,
            d.sku,
            p.name AS product_name,
            p.price AS normal_price,
            d.discount,
            (p.price - d.discount) AS after_discount,
            d.discountname,
            d.discounttype,
            d.typepromo,
            d.jenis_promo,
            d.maxqty,
            d.fromdate,
            d.todate,
            d.insertdate,
            NULL AS price_level,
            NULL AS jam

        FROM pos_mproductdiscount d
        INNER JOIN pos_mproduct p
            ON p.sku = d.sku

        WHERE d.isactived = '1'
          AND CURRENT_DATE = d.fromdate

        UNION ALL

        SELECT
            'PERUBAHAN_HARGA' AS jenis_data,
            NULL AS pos_mproductdiscount_key,
            h.ns_id,
            h.sku,
            p.name AS product_name,
            p.price AS normal_price,
            NULL AS discount,
            h.price AS after_discount,
            NULL AS discountname,
            NULL AS discounttype,
            NULL AS typepromo,
            NULL AS jenis_promo,
            NULL AS maxqty,
            h.tanggal AS fromdate,
            h.tanggal AS todate,
            h.tanggal AS insertdate,
            h.price_level,
            h.jam

        FROM public.in_perubahan_harga h
        INNER JOIN pos_mproduct p
            ON p.sku = h.sku

        WHERE h.tanggal = CURRENT_DATE
          AND h.price_level = 'Nasional'

        UNION ALL

        -- BARU: promo yang berakhir HARI INI
        -- Harga setelah promo berakhir = harga normal (p.price)
        SELECT
            'PROMO_BERAKHIR' AS jenis_data,
            d.pos_mproductdiscount_key,
            NULL AS ns_id,
            d.sku,
            p.name AS product_name,
            p.price AS normal_price,
            d.discount,
            p.price AS after_discount,   -- harga kembali normal
            d.discountname,
            d.discounttype,
            d.typepromo,
            d.jenis_promo,
            d.maxqty,
            d.fromdate,
            d.todate,
            d.insertdate,
            NULL AS price_level,
            NULL AS jam

        FROM pos_mproductdiscount d
        INNER JOIN pos_mproduct p
            ON p.sku = d.sku

        WHERE d.isactived = '1'
          AND CURRENT_DATE = d.todate
          -- hindari duplikasi: kalau promo mulai & berakhir di hari yang sama,
          -- sudah masuk blok PROMO di atas
          AND NOT (CURRENT_DATE = d.fromdate)

        ORDER BY insertdate DESC, sku
    ";

    $stmt = $connec->prepare($sql);
    $stmt->execute();

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $totalPromo = 0;
    $totalPerubahanHarga = 0;
    $totalPromoBerakhir = 0;

    foreach ($products as $product) {
        if ($product['jenis_data'] === 'PROMO') {
            $totalPromo++;
        } else if ($product['jenis_data'] === 'PERUBAHAN_HARGA') {
            $totalPerubahanHarga++;
        } else if ($product['jenis_data'] === 'PROMO_BERAKHIR') {
            $totalPromoBerakhir++;
        }
    }

    echo json_encode([
        "status" => "SUCCESS",
        "date" => date('Y-m-d'),
        "total" => count($products),
        "total_promo" => $totalPromo,
        "total_perubahan_harga" => $totalPerubahanHarga,
        "total_promo_berakhir" => $totalPromoBerakhir,
        "products" => $products
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);

    echo json_encode([
        "status" => "ERROR",
        "message" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>