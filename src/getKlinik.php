<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

include 'index.php'; // file koneksi database

$response = [];

$sql = "SELECT id, name, role, phone, email, department FROM employees";
$result = $con->query($sql);

if ($result && $result->num_rows > 0) {
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    $response = [
        "success" => true,
        "data" => $data
    ];
} else {
    $response = [
        "success" => false,
        "message" => "Tidak ada data pegawai"
    ];
}
echo json_encode($response);
$con->close();
?>
