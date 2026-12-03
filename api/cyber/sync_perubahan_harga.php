
<?php
header('Content-Type: application/json; charset=utf-8');
include "../../config/koneksi.php";

function get_data_api($url)
{
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
    ));

    $response = curl_exec($curl);
    $error = curl_error($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

    curl_close($curl);

    if ($response === false || $httpCode < 200 || $httpCode >= 300) {
        throw new Exception("API gagal: " . $error . " HTTP: " . $httpCode);
    }

    return $response;
}

try {

    // Cek parameter tanggal
    if (empty($_GET['tanggal'])) {
        throw new Exception("Parameter tanggal wajib diisi");
    }

    $tanggal = $_GET['tanggal'];

    // Validasi format tanggal
    $date = DateTime::createFromFormat('Y-m-d', $tanggal);

    if (!$date || $date->format('Y-m-d') !== $tanggal) {
        throw new Exception("Format tanggal harus YYYY-MM-DD");
    }

    $api_url = $base_url . "/store/price/get_price_change.php?tanggal=" . urlencode($tanggal);

    // Ambil data API
    $response = get_data_api($api_url);
    $data_api = json_decode($response, true);

    if (!is_array($data_api)) {
        throw new Exception("Format respons API tidak valid");
    }

    // Persiapkan query insert
    $sql = "
        INSERT INTO public.in_perubahan_harga
        (
            id,
            ns_id,
            sku,
            price,
            tanggal,
            price_level,
            jam
        )
        SELECT
            :id,
            :ns_id,
            :sku,
            :price,
            :tanggal,
            :price_level,
            :jam
        WHERE NOT EXISTS (
            SELECT 1
            FROM public.in_perubahan_harga
            WHERE ns_id = :check_ns_id
              AND sku = :check_sku
              AND tanggal = :check_tanggal
              AND price_level = :check_price_level
              AND jam = :check_jam
              AND price = :check_price
        )
    ";

    $stmt = $connec->prepare($sql);

    $connec->beginTransaction();

    $jumlahInsert = 0;
    $jumlahSkip = 0;
    $sku_list = [];

    foreach ($data_api as $item) {

        if (empty($item['sku']) || !isset($item['price'])) {
            continue;
        }

        $ns_id = $item['ns_id'] ?? null;
        $sku = $item['sku'];
        $price = $item['price'];
        $tanggalData = $item['tanggal'] ?? $tanggal;
        $price_level = $item['price_level'] ?? null;
        $jam = $item['jam'] ?? null;

        $id = bin2hex(random_bytes(16));

        $stmt->execute([
            ':id' => $id,
            ':ns_id' => $ns_id,
            ':sku' => $sku,
            ':price' => $price,
            ':tanggal' => $tanggalData,
            ':price_level' => $price_level,
            ':jam' => $jam,

            ':check_ns_id' => $ns_id,
            ':check_sku' => $sku,
            ':check_tanggal' => $tanggalData,
            ':check_price_level' => $price_level,
            ':check_jam' => $jam,
            ':check_price' => $price
        ]);

        if ($stmt->rowCount() > 0) {
            $jumlahInsert++;
        } else {
            $jumlahSkip++;
        }

        $sku_list[] = $sku . "|" . $price;
    }

    $connec->commit();

    echo json_encode([
        "status" => "OK",
        "tanggal" => $tanggal,
        "jumlah" => count($sku_list),
        "insert" => $jumlahInsert,
        "skip" => $jumlahSkip,
        "data" => $sku_list
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {

    if (isset($connec) && $connec->inTransaction()) {
        $connec->rollBack();
    }

    http_response_code(500);

    echo json_encode([
        "status" => "FAILED",
        "message" => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>
