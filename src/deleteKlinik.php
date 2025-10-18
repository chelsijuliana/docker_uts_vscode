<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
include 'index.php';

$data = json_decode(file_get_contents("php://input"));
$id = $data->id ?? '';

if (!empty($id)) {
    $stmt = $con->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Data pegawai berhasil dihapus"]);
    } else {
        echo json_encode(["success" => false, "message" => "Gagal menghapus data"]);
    }

    $stmt->close();
} else {
    echo json_encode(["success" => false, "message" => "ID tidak ditemukan"]);
}

$con->close();
?>
