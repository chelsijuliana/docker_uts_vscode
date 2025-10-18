<?php
$host = "db";          
$db   = "uts_microservices_chelsi";  
$user = "userku";      
$pass = "passku";      

$con = new mysqli($host, $user, $pass, $db);

if ($con->connect_error) {
    // lempar error ke file lain, jangan echo
    die("Koneksi gagal: " . $con->connect_error);
}
?>