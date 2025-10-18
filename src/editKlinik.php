<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
include 'index.php';

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? '';
$name = $data['name'] ?? '';
$role = $data['role'] ?? '';
$phone = $data['phone'] ?? '';
$email = $data['email'] ?? '';
$department = $data['department'] ?? '';

if (!empty($id)) {
    $stmt = $con->prepare("UPDATE employees SET name=?, role=?, phone=?, email=?, department=? WHERE id=?");
    $stmt->bind_param("sssssi", $name, $role, $phone, $email, $department, $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Data pegawai berhasil diupdate"]);
    } else {
        echo json_encode(["success" => false, "message" => "Gagal update data"]);
    }

    $stmt->close();
} else {
    echo json_encode(["success" => false, "message" => "ID pegawai tidak ditemukan"]);
}

$con->close();
?>
