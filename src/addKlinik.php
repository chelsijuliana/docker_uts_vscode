<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
include 'index.php';

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'] ?? '';
$role = $data['role'] ?? '';
$phone = $data['phone'] ?? '';
$email = $data['email'] ?? '';
$department = $data['department'] ?? '';

if (!empty($name) && !empty($role)) {
    $stmt = $con->prepare("INSERT INTO employees (name, role, phone, email, department) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $role, $phone, $email, $department);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Pegawai berhasil ditambahkan"]);
    } else {
        echo json_encode(["success" => false, "message" => "Gagal menambahkan pegawai"]);
    }
    $stmt->close();
} else {
    echo json_encode(["success" => false, "message" => "Data tidak lengkap (nama dan role wajib diisi)"]);
}

$con->close();
?>
