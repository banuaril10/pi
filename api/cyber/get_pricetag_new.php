
<?php
include "../../config/koneksi.php";

header("Content-Type: application/json");

$arrproduct = $_POST['arrproduct'] ?? [];
$arrcopy = $_POST['arrcopy'] ?? [];

if (!is_array($arrproduct) || empty($arrproduct)) {
    echo json_encode([
        "status" => "ERROR",
        "message" => "Daftar SKU kosong",
        "products" => []
    ]);
    exit;
}

// Bersihkan SKU
$arrproduct = array_values(array_unique(array_filter(array_map('strval', $arrproduct))));

// Ambil kode toko
$storecode = "";

$stmtStore = $connec->query("SELECT value FROM ad_morg LIMIT 1");
if ($stmtStore) {
    $storecode = $stmtStore->fetchColumn() ?: "";
}

// Siapkan placeholder SKU
$placeholders = implode(",", array_fill(0, count($arrproduct), "?"));

// Ambil produk dan harga perubahan hari ini
$sql = "
SELECT
    p.sku,
    p.name,
    p.rack,
    p.shortcut,
    p.tag,
    p.barcode,
    COALESCE(h.price, p.price) AS price_print
    FROM pos_mproduct p
    LEFT JOIN LATERAL (
        SELECT ih.price
        FROM public.in_perubahan_harga ih
        WHERE ih.sku = p.sku
          AND ih.tanggal = CURRENT_DATE
        ORDER BY ih.jam DESC NULLS LAST
        LIMIT 1
    ) h ON TRUE
    WHERE p.isactived = '1'
      AND p.sku IN ($placeholders)
";

$stmt = $connec->prepare($sql);
$stmt->execute($arrproduct);

$date_now = date('d/m/Y');
$products = [];

while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {

    $copy = 1;

    foreach ($arrcopy as $rcopy) {
        if ((string)$r['sku'] === (string)($rcopy['sku'] ?? '')) {
            $copy = max(1, (int)($rcopy['copy'] ?? 1));
            break;
        }
    }

    $harga = $r['price_print'];

    for ($i = 0; $i < $copy; $i++) {
        $products[] =
            $r['sku'] . "|" .
            $r['name'] . "|" .
            $harga . "|" .
            $date_now . "|" .
            $r['rack'] . "|" .
            $r['shortcut'] . "|" .
            $harga . "|" .
            $r['tag'] . "|" .
            $storecode . "/" . date('dmy') . "|" .
            $r['barcode'];
    }
}

echo json_encode([
    "status" => "SUCCESS",
    "total" => count($products),
    "products" => $products
]);
