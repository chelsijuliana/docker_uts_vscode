<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json; charset=UTF-8");

include 'index.php';

// Baca raw JSON dari body
$raw = file_get_contents("php://input");

// Hilangkan karakter non-printable (misal spasi non-breaking, BOM, dll)
$clean = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $raw);

// Decode JSON
$data = json_decode($clean, true);

if ($data === null) {
    echo json_encode([
        "success" => false,
        "message" => "JSON tidak valid.",
        "raw" => $raw
    ]);
    exit;
}

$username = $data["username"] ?? "";
$password = $data["password"] ?? "";

$response = [];

if (!empty($username) && !empty($password)) {
    $check = $con->query("SELECT * FROM users WHERE username='$username'");
    if ($check->num_rows > 0) {
        $response["success"] = false;
        $response["message"] = "Username sudah digunakan!";
    } else {
        $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        if ($con->query($sql) === TRUE) {
            $response["success"] = true;
            $response["message"] = "Registrasi berhasil!";
        } else {
            $response["success"] = false;
            $response["message"] = "Gagal registrasi: " . $con->error;
        }
    }
} else {
    $response["success"] = false;
    $response["message"] = "Data tidak lengkap.";
}

echo json_encode($response);
?>
