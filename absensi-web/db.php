<?php
$host = 'mysql-db';
$user = 'root';
$pass = 'password_mysql';
$db   = 'absensi_db';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}
?>
