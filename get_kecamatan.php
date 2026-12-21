<?php
header('Content-Type: application/json; charset=utf-8');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "webgis_tangerang";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Koneksi database gagal: " . $conn->connect_error]);
    exit;
}

// Ambil data dan samakan alias kolom dengan yang dipakai JavaScript di index.html
$sql = "SELECT 
            kode_kec,
            kecamatan,
            luas_km2 AS luas,
            penduduk,
            kepadatan_km2 AS kepadatan,
            jml_halte,
            jml_halte_aktif,
            halte_per_10rb
        FROM kecamatan
        ORDER BY kode_kec ASC";

$result = $conn->query($sql);
$data = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode($data);
$conn->close();
?>