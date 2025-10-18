<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json; charset=UTF-8");

include 'index.php';

// Ambil data JSON dari request body
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

// Cek apakah JSON berhasil dibaca
if (!$data) {
    echo json_encode(["success" => false, "message" => "Format JSON tidak valid."]);
    exit;
}

$username = isset($data["username"]) ? trim($data["username"]) : "";
$password = isset($data["password"]) ? trim($data["password"]) : "";

$response = [];

if (!empty($username) && !empty($password)) {
    // Gunakan prepared statement biar lebih aman
    $stmt = $con->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $response["success"] = true;
        $response["message"] = "Login berhasil!";
    } else {
        $response["success"] = false;
        $response["message"] = "Username atau password salah!";
    }

    $stmt->close();
} else {
    $response["success"] = false;
    $response["message"] = "Data tidak lengkap.";
}

echo json_encode($response);
?>
