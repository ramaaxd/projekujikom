<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "smk_merah_putih";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>