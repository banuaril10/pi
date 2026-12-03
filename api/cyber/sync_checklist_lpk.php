<?php 
include "../../config/koneksi.php";

function get_category($url)
{
    $curl = curl_init();
    curl_setopt_array(
        $curl,
        array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
        )
    );

    $response = curl_exec($curl);
    curl_close($curl);
    return $response;
}

$url = $base_url . '/store/checklist/get_master_checklist_lpk_kasir.php';

$hasil = get_category($url);
$j_hasil = json_decode($hasil, true);

if (!is_array($j_hasil)) {
    $json = array(
        "status"  => "FAILED",
        "message" => "Response bukan array / JSON tidak valid",
    );
    echo json_encode($json);
    die();
}

$s = array();

foreach ($j_hasil as $key => $value) {
    $id         = $value['id'];
    $kode       = addslashes($value['kode']);
    $kegiatan   = addslashes($value['kegiatan']);
    $urutan     = $value['urutan'];
    $is_active  = $value['is_active'] ? 'true' : 'false';
    $created_at = $value['created_at'];

    $s[] = "($id, '$kode', '$kegiatan', $urutan, $is_active, '$created_at')";
}

if ($s == null) {
    $json = array(
        "status"  => "FAILED",
        "message" => "Data Not Found",
    );
    echo json_encode($json);
    die();
}

// TRUNCATE - karena PostgreSQL, pakai RESTART IDENTITY agar sequence id reset
$truncate = "TRUNCATE TABLE pos_mchecklist_lpk RESTART IDENTITY";
$statement = $connec->prepare($truncate);
$statement->execute();

$values = implode(", ", $s);
$insert = "INSERT INTO pos_mchecklist_lpk 
           (id, kode, kegiatan, urutan, is_active, created_at) 
           VALUES $values";

$statement = $connec->prepare($insert);
$statement->execute();

// Reset sequence agar insert berikutnya tidak bentrok
$resetSeq = "SELECT setval(
    pg_get_serial_sequence('pos_mchecklist_lpk', 'id'),
    COALESCE((SELECT MAX(id) FROM pos_mchecklist_lpk), 1),
    true
)";
$statement = $connec->prepare($resetSeq);
$statement->execute();

$json = array(
    "status"  => "OK",
    "message" => "Data Inserted",
);

echo json_encode($json);